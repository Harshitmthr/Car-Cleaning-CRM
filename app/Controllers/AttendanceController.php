<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Attendance;
use app\Core\Application;

class AttendanceController extends Controller
{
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

            $attendance = new Attendance();
            $attendance->user_id = $userId;
            $attendance->date = date('Y-m-d');
            $attendance->check_in = date('Y-m-d H:i:s');
            $attendance->lat = $data['lat'];
            $attendance->lng = $data['lng'];
            $attendance->photo_in = $imagePath;
            $attendance->status = 'Present';

            if ($attendance->save()) {
                return $this->json(['status' => 'success', 'message' => 'Checked in successfully.']);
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
