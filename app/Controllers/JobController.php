<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Job;
use app\Core\Application;

class JobController extends Controller
{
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

             // If proof image is provided (via base64 or file upload, simplified here)
             if (isset($data['proof_image'])) {
                  $job->proof_image = $data['proof_image'];
             }
             if (isset($data['remarks'])) {
                  $job->remarks = $data['remarks'];
             }

             // Since we don't have an update method in the base Model yet, we use direct query for update
             $sql = "UPDATE jobs SET status = :status, proof_image = :proof, remarks = :remarks WHERE id = :id";
             $stmt = Job::prepare($sql);
             $stmt->bindValue(':status', $status);
             $stmt->bindValue(':proof', $job->proof_image);
             $stmt->bindValue(':remarks', $job->remarks);
             $stmt->bindValue(':id', $jobId);

             if ($stmt->execute()) {
                 return $this->json(['status' => 'success', 'message' => 'Job updated']);
             }
             return $this->json(['status' => 'error', 'message' => 'Update failed'], 500);
        }
    }
}
