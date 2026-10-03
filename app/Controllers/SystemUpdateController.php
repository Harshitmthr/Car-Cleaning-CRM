<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;

class SystemUpdateController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAuth(['Admin']);

        $currentVersion = \app\Models\Setting::get('system_version', '1.0.0');

        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            return $this->json([
                'current_version' => $currentVersion,
                'status' => 'ready_for_update'
            ]);
        }

        return $this->render('updates/index', ['currentVersion' => $currentVersion]);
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
                $result = $this->processExtraction($destination);
                if (isset($result['error'])) {
                     Application::$app->session->setFlash('error', $result['error']);
                } else {
                     Application::$app->session->setFlash('success', 'System updated successfully.');
                }
                $this->redirect('/system/updates');
            }

            Application::$app->session->setFlash('error', 'Failed to move uploaded file.');
            $this->redirect('/system/updates');
        }

        Application::$app->session->setFlash('error', 'Bad request');
        $this->redirect('/system/updates');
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

            // Create a pre-update backup of ROOT_DIR to enable safe rollback
            $safeHash = bin2hex(random_bytes(16));
            $backupFile = ROOT_DIR . '/backups/backup_pre_update_' . $safeHash . '.zip';
            if (!is_dir(ROOT_DIR . '/backups')) {
                 mkdir(ROOT_DIR . '/backups', 0755, true);
            }
            $this->createBackup(ROOT_DIR, $backupFile);

            try {
                // 1. Run migrations if they exist
                if (file_exists($extractPath . '/update/update.sql')) {
                    $sql = file_get_contents($extractPath . '/update/update.sql');
                    // In a true atomic system, PDO transactions should wrap this,
                    // but some DDL statements implicitly commit.
                    Application::$app->db->pdo->exec($sql);
                }

                // 2. Move files from /update/files to ROOT_DIR
                if (is_dir($extractPath . '/update/files')) {
                     $this->copyRecursive($extractPath . '/update/files', ROOT_DIR);
                }

                // 3. Optional hook
                if (file_exists($extractPath . '/update/update.php')) {
                     include_once $extractPath . '/update/update.php';
                }

            } catch (\Exception $e) {
                // Rollback procedure
                Application::$app->logAudit('System Update Failed, Rolling Back', 'System', null, null, ['error' => $e->getMessage()]);

                // Extract backup over the ROOT_DIR
                $rollbackZip = new \ZipArchive;
                if ($rollbackZip->open($backupFile) === TRUE) {
                    $rollbackZip->extractTo(ROOT_DIR);
                    $rollbackZip->close();
                }

                $this->cleanup($extractPath);
                return $this->json(['error' => 'Update failed and system rolled back. Reason: ' . $e->getMessage()], 500);
            }

            $this->cleanup($extractPath);
            Application::$app->logAudit('System Update Applied', 'System', null, null, ['file' => basename($zipPath)]);

            return ['status' => 'success'];

        } else {
            return ['error' => 'Failed to open the ZIP package.'];
        }
    }

    private function createBackup($source, $destination) {
        $zip = new \ZipArchive();
        if (!$zip->open($destination, \ZipArchive::CREATE | \ZipArchive::OVERWRITE)) {
            return false;
        }

        $source = realpath($source);
        if (is_dir($source)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($source), \RecursiveIteratorIterator::SELF_FIRST);
            foreach ($files as $file) {
                $file = realpath($file);
                // Exclude backups, cache, and updates folders from recursive backup to prevent loop/bloat
                if (strpos($file, realpath(ROOT_DIR . '/backups')) === 0 ||
                    strpos($file, realpath(ROOT_DIR . '/updates')) === 0 ||
                    strpos($file, realpath(ROOT_DIR . '/cache')) === 0 ||
                    $file === $source) {
                    continue;
                }

                if (is_dir($file)) {
                    $zip->addEmptyDir(str_replace($source . '/', '', $file . '/'));
                } else if (is_file($file)) {
                    $zip->addFromString(str_replace($source . '/', '', $file), file_get_contents($file));
                }
            }
        } else if (is_file($source)) {
            $zip->addFromString(basename($source), file_get_contents($source));
        }

        return $zip->close();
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
