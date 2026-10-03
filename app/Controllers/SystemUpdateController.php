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

            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if ($mime !== 'application/zip') {
                return $this->json(['error' => 'Invalid file format. Only ZIP allowed.'], 400);
            }

            $updateDir = ROOT_DIR . '/updates/';
            if (!is_dir($updateDir)) {
                mkdir($updateDir, 0755, true);
            }

            $destination = $updateDir . 'update_' . time() . '.zip';

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                Application::$app->logAudit('System Update Uploaded', 'System', null, null, ['file' => basename($destination)]);

                // Return success for upload. The actual extraction and processing
                // would be handled in a separate step/AJAX call to prevent timeout.
                return $this->json([
                    'status' => 'success',
                    'message' => 'Update package uploaded successfully. Ready to install.',
                    'file' => basename($destination)
                ]);
            }

            return $this->json(['error' => 'Failed to move uploaded file.'], 500);
        }

        return $this->json(['error' => 'Bad request'], 400);
    }
}
