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
}
