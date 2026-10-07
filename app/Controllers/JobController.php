<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Job;
use app\Core\Application;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager', 'Supervisor']);

        $today = date('Y-m-d');

        $sql = "SELECT j.*, c.name as customer_name, c.customer_code, v.registration_number, v.model, u.name as cleaner_name
                FROM jobs j
                JOIN customers c ON j.customer_id = c.id
                JOIN vehicles v ON j.vehicle_id = v.id
                JOIN users u ON j.cleaner_id = u.id
                ORDER BY j.job_date DESC LIMIT 100";

        $stmt = Application::$app->db->pdo->prepare($sql);
        $stmt->execute();
        $jobs = $stmt->fetchAll();

        return $this->render('operations/index', ['jobs' => $jobs]);
    }

    public function assign(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();

            $job = new Job();
            $job->customer_id = $data['customer_id'];
            $job->vehicle_id = $data['vehicle_id'];
            $job->cleaner_id = $data['cleaner_id'];
            $job->job_date = $data['job_date'] ?? date('Y-m-d');
            $job->expected_departure_time = $data['expected_departure_time'] ?? null;
            $job->status = 'Pending';

            // Check if vehicle is already assigned for this date
            $existingJob = Job::findOne(['vehicle_id' => $job->vehicle_id, 'job_date' => $job->job_date]);

            if ($existingJob) {
                Application::$app->session->setFlash('error', 'This vehicle is already assigned for ' . $job->job_date . '.');
            } else {
                if ($job->save()) {
                    Application::$app->session->setFlash('success', 'Job assigned successfully.');
                } else {
                    Application::$app->session->setFlash('error', 'Failed to assign job.');
                }
            }

            $this->redirect('/daily-operations');
        }
    }

    public function delete(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);
        if ($request->isPost()) {
            $data = $request->getBody();
            if (isset($data['id'])) {
                $stmt = Job::prepare("DELETE FROM jobs WHERE id = :id");
                $stmt->execute([':id' => $data['id']]);
                Application::$app->session->setFlash('success', 'Job deleted successfully.');
            }
            $this->redirect('/daily-operations');
        }
    }

    public function dailyAssignment(Request $request)
    {
        // For cleaner dashboard: daily morning assignment
        $userId = Application::$app->session->get('user_id');
        if (!$userId) {
            return $this->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $today = date('Y-m-d');
        $jobs = Job::findAll(['cleaner_id' => $userId, 'job_date' => $today]);

        // Add server time for client sync
        return $this->json([
            'status' => 'success',
            'server_time' => time(),
            'data' => $jobs
        ]);
    }

    public function updateStatus(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager', 'Supervisor', 'Cleaner']);

        if ($request->isPost()) {
             $data = $request->getBody();
             $jobId = $data['job_id'] ?? null;
             $status = $data['status'] ?? null;

             if (!$jobId || !$status) {
                 return $this->json(['status' => 'error', 'message' => 'Job ID and status required'], 400);
             }

             $job = Job::findOne(['id' => $jobId]);
             if (!$job) {
                 return $this->json(['status' => 'error', 'message' => 'Job not found'], 404);
             }

             // Authorization check: Cleaners can only update their own jobs
             $userId = Application::$app->session->get('user_id');
             $userRole = Application::$app->session->get('user_role');

             if ($userRole === 'Cleaner' && $job->cleaner_id != $userId) {
                 return $this->json(['status' => 'error', 'message' => 'Unauthorized to update this job'], 403);
             }

             $job->status = $status;
             $job->lat = $data['lat'] ?? $job->lat;
             $job->lng = $data['lng'] ?? $job->lng;

             // Handle actual image upload and conversion
             if (isset($_FILES['proof_image']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
                 $job->proof_image = $this->handleImageUpload($_FILES['proof_image'], $job->lat, $job->lng);
             }

             if (isset($data['remarks'])) {
                  $job->remarks = $data['remarks'];
             }

             // Now using the base Model update method
             if ($job->update()) {
                 if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     Application::$app->session->setFlash('success', 'Job marked as ' . $status);
                     $this->redirect('/cleaner/dashboard');
                 }
                 return $this->json(['status' => 'success', 'message' => 'Job updated']);
             }

             if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 Application::$app->session->setFlash('error', 'Update failed');
                 $this->redirect('/cleaner/dashboard');
             }
             return $this->json(['status' => 'error', 'message' => 'Update failed'], 500);
        }
    }

    private function handleImageUpload($file, $lat, $lng)
    {
        $uploadDir = ROOT_DIR . '/uploads/proofs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '.webp';
        $destination = $uploadDir . $fileName;

        $info = getimagesize($file['tmp_name']);
        if ($info === false) return null;

        if ($info[2] == IMAGETYPE_JPEG) {
            $image = imagecreatefromjpeg($file['tmp_name']);
        } elseif ($info[2] == IMAGETYPE_PNG) {
            $image = imagecreatefrompng($file['tmp_name']);
        } elseif ($info[2] == IMAGETYPE_WEBP) {
            // Already WebP, just copy
            move_uploaded_file($file['tmp_name'], $destination);
            return 'uploads/proofs/' . $fileName;
        } else {
            return null;
        }

        // Add Timestamp and GPS overlay
        $color = imagecolorallocate($image, 255, 255, 255);
        $timestamp = date('Y-m-d H:i:s');
        $geoText = "GPS: " . ($lat ?? 'Unknown') . ", " . ($lng ?? 'Unknown');

        imagestring($image, 5, 10, 10, $timestamp, $color);
        imagestring($image, 5, 10, 30, $geoText, $color);

        $success = imagewebp($image, $destination, 80);
        imagedestroy($image);

        return $success ? 'uploads/proofs/' . $fileName : null;
    }
}
