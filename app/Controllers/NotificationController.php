<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\PushSubscription;

class NotificationController extends Controller
{
    public function subscribe(Request $request)
    {
        if ($request->isPost()) {
            $data = $request->getBody();

            if (empty($data['endpoint']) || empty($data['keys']['p256dh']) || empty($data['keys']['auth'])) {
                 return $this->json(['error' => 'Invalid subscription data'], 400);
            }

            $userId = Application::$app->session->get('user_id');
            $userType = Application::$app->session->get('user_type');

            if (!$userId) {
                return $this->json(['error' => 'Unauthorized'], 401);
            }

            // Upsert logic for endpoints
            $existing = PushSubscription::findOne(['endpoint' => $data['endpoint']]);

            if ($existing) {
                // Update ownership if it changed, though unusual
                $existing->user_id = $userType === 'staff' ? $userId : null;
                $existing->customer_id = $userType === 'customer' ? $userId : null;
                $existing->p256dh = $data['keys']['p256dh'];
                $existing->auth = $data['keys']['auth'];
                $existing->update();
            } else {
                $sub = new PushSubscription();
                $sub->user_id = $userType === 'staff' ? $userId : null;
                $sub->customer_id = $userType === 'customer' ? $userId : null;
                $sub->endpoint = $data['endpoint'];
                $sub->p256dh = $data['keys']['p256dh'];
                $sub->auth = $data['keys']['auth'];
                $sub->save();
            }

            return $this->json(['status' => 'success', 'message' => 'Subscribed to push notifications']);
        }
    }

    /**
     * Triggered internally or by a background cron job to send web pushes to VAPID endpoints.
     */
    public function broadcast(Request $request)
    {
        // Require Admin/Manager or let internal CLI trigger it
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();
            $title = $data['title'] ?? 'Notification';
            $body = $data['body'] ?? 'You have a new message.';
            $targetAudience = $data['audience'] ?? 'all'; // simplified targeting

            // Fetch VAPID keys from DB settings
            $vapidSubject = \app\Models\Setting::get('vapid_subject', 'mailto:admin@example.com');
            $vapidPublicKey = \app\Models\Setting::get('vapid_public_key', '');
            $vapidPrivateKey = \app\Models\Setting::get('vapid_private_key', '');

            if (empty($vapidPublicKey) || empty($vapidPrivateKey)) {
                return $this->json(['error' => 'VAPID keys not configured in settings.'], 500);
            }

            // Fetch subscriptions
            // In a real scenario, this queries based on $targetAudience
            $subscriptions = PushSubscription::findAll();
            $successCount = 0;

            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'icon' => '/icon-192.png'
            ]);

            // Include the bundled web-push library autoloader
            $autoloadPath = ROOT_DIR . '/lib/web-push/vendor/autoload.php';
            if (file_exists($autoloadPath)) {
                require_once $autoloadPath;

                $auth = [
                    'VAPID' => [
                        'subject' => $vapidSubject,
                        'publicKey' => $vapidPublicKey,
                        'privateKey' => $vapidPrivateKey,
                    ],
                ];

                $webPush = new \Minishlink\WebPush\WebPush($auth);

                foreach ($subscriptions as $sub) {
                    $subscription = \Minishlink\WebPush\Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->p256dh,
                        'authToken' => $sub->auth,
                    ]);

                    $webPush->queueNotification($subscription, $payload);
                }

                // Send and track results
                foreach ($webPush->flush() as $report) {
                    if ($report->isSuccess()) {
                        $successCount++;
                    } else {
                        error_log("Push Failed for endpoint {$report->getRequest()->getUri()}: {$report->getReason()}");
                    }
                }
            } else {
                 return $this->json(['error' => 'Web Push library missing from /lib.'], 500);
            }

            Application::$app->logAudit('Push Broadcast Sent', 'Notification', null, null, ['audience' => $targetAudience, 'sent' => $successCount]);

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 Application::$app->session->setFlash('success', "Push broadcast queued for $successCount subscribers.");
                 $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
            }
            return $this->json(['status' => 'success', 'sent_count' => $successCount]);
        }
    }
}
