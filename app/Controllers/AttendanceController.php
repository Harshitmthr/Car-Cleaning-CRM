<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Attendance;
use app\Core\Application;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager', 'Supervisor']);

        // Fetch all attendance records ordered by date descending
        $sql = "SELECT a.*, u.name, u.mobile
                FROM attendance a
                JOIN users u ON a.user_id = u.id
                ORDER BY a.date DESC, a.check_in DESC";
        $stmt = Attendance::prepare($sql);
        $stmt->execute();
        $records = $stmt->fetchAll();

        return $this->render('attendance/index', ['records' => $records]);
    }

    public function checkIn(Request $request)
    {
        $userId = Application::$app->session->get('user_id');
        if (!$userId) {
            return $this->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        if ($request->isPost()) {
            $data = $request->getBody();

            // Require GPS
            if (empty($data['lat']) || empty($data['lng'])) {
                return $this->json(['status' => 'error', 'message' => 'GPS coordinates are mandatory.'], 400);
            }

            // Handle image upload & WebP conversion
            $imagePath = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                 $imagePath = $this->handleImageUpload($_FILES['photo']);
                 if (!$imagePath) {
                     return $this->json(['status' => 'error', 'message' => 'Image processing failed.'], 500);
                 }
            } else {
                 return $this->json(['status' => 'error', 'message' => 'Camera capture is mandatory.'], 400);
            }

            $type = $data['type'] ?? 'in';
            $today = date('Y-m-d');

            if ($type === 'out') {
                // Find existing record
                $sql = "SELECT id FROM attendance WHERE user_id = :uid AND date = :date LIMIT 1";
                $stmt = Attendance::prepare($sql);
                $stmt->execute([':uid' => $userId, ':date' => $today]);
                $record = $stmt->fetch();

                if (!$record) {
                    return $this->json(['status' => 'error', 'message' => 'No check-in record found for today.'], 400);
                }

                $updateSql = "UPDATE attendance SET check_out = :time, photo_out = :photo WHERE id = :id";
                $updateStmt = Attendance::prepare($updateSql);
                if ($updateStmt->execute([':time' => date('Y-m-d H:i:s'), ':photo' => $imagePath, ':id' => $record['id']])) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                        Application::$app->session->setFlash('success', 'Checked out successfully.');
                        $this->redirect('/cleaner/attendance');
                    }
                    return $this->json(['status' => 'success', 'message' => 'Checked out successfully.']);
                }
            } else {
                $attendance = new Attendance();
                $attendance->user_id = $userId;
                $attendance->date = $today;
                $attendance->check_in = date('Y-m-d H:i:s');
                $attendance->lat = $data['lat'];
                $attendance->lng = $data['lng'];
                $attendance->photo_in = $imagePath;
                $attendance->status = 'Present';

                if ($attendance->save()) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                        Application::$app->session->setFlash('success', 'Checked in successfully.');
                        $this->redirect('/cleaner/attendance');
                    }
                    return $this->json(['status' => 'success', 'message' => 'Checked in successfully.']);
                }
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                Application::$app->session->setFlash('error', 'Database error.');
                $this->redirect('/cleaner/attendance');
            }
            return $this->json(['status' => 'error', 'message' => 'Database error.'], 500);
        }
    }

    private function handleImageUpload($file)
    {
        $uploadDir = ROOT_DIR . '/uploads/attendance/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '.webp';
        $destination = $uploadDir . $fileName;

        // Convert to WebP using GD
        $info = getimagesize($file['tmp_name']);
        if ($info === false) return false;

        if ($info[2] == IMAGETYPE_JPEG) {
            $image = imagecreatefromjpeg($file['tmp_name']);
        } elseif ($info[2] == IMAGETYPE_PNG) {
            $image = imagecreatefrompng($file['tmp_name']);
        } else {
            return false;
        }

        // Add Timestamp overlay (simplified version)
        $color = imagecolorallocate($image, 255, 255, 255);
        $timestamp = date('Y-m-d H:i:s');
        imagestring($image, 5, 10, 10, $timestamp, $color);

        // Save as WebP with 80% quality (iterative quality compression simulation)
        $success = imagewebp($image, $destination, 80);
        imagedestroy($image);

        return $success ? 'uploads/attendance/' . $fileName : false;
    }
}
