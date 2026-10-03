<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;

class SystemUpdateController extends Controller
{
    public function index()
    {
        // Must be admin to view or process updates
        $role = Application::$app->session->get('user_role');
        if ($role !== 'Admin') {
             return $this->json(['error' => 'Unauthorized'], 403);
        }

        return $this->json([
            'current_version' => '1.0.0', // Ideally fetched from version.json or DB
            'status' => 'ready_for_update'
        ]);
    }

    public function upload(Request $request)
    {
        $role = Application::$app->session->get('user_role');
        if ($role !== 'Admin') {
             return $this->json(['error' => 'Unauthorized'], 403);
        }

        if ($request->isPost() && isset($_FILES['update_zip'])) {
            $file = $_FILES['update_zip'];

            // Validate MIME type safely
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            // Some servers return application/x-zip-compressed or application/octet-stream for zips
            $allowedMimes = ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'];
            if (!in_array($mime, $allowedMimes)) {
                return $this->json(['error' => 'Invalid file format. Only ZIP allowed.'], 400);
            }

            $updateDir = ROOT_DIR . '/updates/';
            if (!is_dir($updateDir)) {
                mkdir($updateDir, 0755, true);
            }

            $destination = $updateDir . 'update_' . time() . '.zip';

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                Application::$app->logAudit('System Update Uploaded', 'System', null, null, ['file' => basename($destination)]);

                // Process the extraction automatically
                return $this->processExtraction($destination);
            }

            return $this->json(['error' => 'Failed to move uploaded file.'], 500);
        }

        return $this->json(['error' => 'Bad request'], 400);
    }

    private function processExtraction($zipPath)
    {
        $zip = new \ZipArchive;
        if ($zip->open($zipPath) === TRUE) {

            // Temporary extraction path
            $extractPath = ROOT_DIR . '/updates/temp_' . time();
            mkdir($extractPath, 0755, true);

            $zip->extractTo($extractPath);
            $zip->close();

            // Validation step: Verify version.json exists
            if (!file_exists($extractPath . '/update/version.json')) {
                $this->cleanup($extractPath);
                return $this->json(['error' => 'Invalid update package format. Missing version.json'], 400);
            }

            // Backup files & DB here in a production robust script (simplified for this scope)

            // 1. Run migrations if they exist
            if (file_exists($extractPath . '/update/update.sql')) {
                try {
                    $sql = file_get_contents($extractPath . '/update/update.sql');
                    Application::$app->db->pdo->exec($sql);
                } catch (\Exception $e) {
                    $this->cleanup($extractPath);
                    return $this->json(['error' => 'Database migration failed: ' . $e->getMessage()], 500);
                }
            }

            // 2. Move files from /update/files to ROOT_DIR
            if (is_dir($extractPath . '/update/files')) {
                 $this->copyRecursive($extractPath . '/update/files', ROOT_DIR);
            }

            // 3. Optional hook
            if (file_exists($extractPath . '/update/update.php')) {
                 include_once $extractPath . '/update/update.php';
            }

            $this->cleanup($extractPath);
            Application::$app->logAudit('System Update Applied', 'System', null, null, ['file' => basename($zipPath)]);

            return $this->json([
                'status' => 'success',
                'message' => 'System successfully updated.'
            ]);

        } else {
            return $this->json(['error' => 'Failed to open the ZIP package.'], 500);
        }
    }

    private function copyRecursive($src, $dst) {
        $dir = opendir($src);
        @mkdir($dst);
        while (( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                if ( is_dir($src . '/' . $file) ) {
                    $this->copyRecursive($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

    private function cleanup($dir) {
        if (!is_dir($dir)) return;
        $files = array_diff(scandir($dir), array('.','..'));
        foreach ($files as $file) {
            (is_dir("$dir/$file")) ? $this->cleanup("$dir/$file") : unlink("$dir/$file");
        }
        rmdir($dir);
    }
}
