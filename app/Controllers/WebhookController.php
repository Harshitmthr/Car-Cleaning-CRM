<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Payment;
use app\Core\Application;

class WebhookController extends Controller
{
    public $enableCsrfValidation = false; // Webhooks bypass CSRF

    private function getRazorpaySecret() {
        return \app\Models\Setting::get('razorpay_webhook_secret', '');
    }

    private function getCashfreeSecret() {
        return \app\Models\Setting::get('cashfree_webhook_secret', '');
    }

    public function razorpay(Request $request)
    {
        if (!$request->isPost()) {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        $payload = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

        if (!$this->verifyRazorpaySignature($payload, $signature)) {
            Application::$app->logAudit('Webhook Failed', 'Payment', null, null, ['gateway' => 'razorpay', 'error' => 'Invalid signature']);
            return $this->json(['error' => 'Invalid signature'], 400);
        }

        $event = json_decode($payload, true);

        // Handle idempotent event processing
        if (isset($event['event']) && $event['event'] === 'payment.captured') {
            $paymentData = $event['payload']['payment']['entity'];
            $this->processSuccessfulPayment('Razorpay', $paymentData['id'], $paymentData['notes']['internal_txn_id'] ?? null, $payload);
        }

        return $this->json(['status' => 'ok']);
    }

    public function cashfree(Request $request)
    {
        if (!$request->isPost()) {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        $payload = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
        $timestamp = $_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '';

        if (!$this->verifyCashfreeSignature($payload, $timestamp, $signature)) {
            Application::$app->logAudit('Webhook Failed', 'Payment', null, null, ['gateway' => 'cashfree', 'error' => 'Invalid signature']);
            return $this->json(['error' => 'Invalid signature'], 400);
        }

        $event = json_decode($payload, true);

        if (isset($event['type']) && $event['type'] === 'PAYMENT_SUCCESS_WEBHOOK') {
             $paymentData = $event['data']['payment'];
             $this->processSuccessfulPayment('Cashfree', $paymentData['cf_payment_id'], $event['data']['order']['order_id'] ?? null, $payload);
        }

        return $this->json(['status' => 'ok']);
    }

    private function processSuccessfulPayment($gateway, $gatewayTxnId, $internalTxnId, $fullPayload)
    {
        if (!$internalTxnId) return false;

        $payment = Payment::findOne(['internal_txn_id' => $internalTxnId]);
        if (!$payment) return false;

        // Idempotency check: don't process if already success
        if ($payment->status === 'Success') return true;

        $prevStatus = $payment->status;
        $payment->status = 'Success';
        $payment->gateway_txn_id = $gatewayTxnId;
        $payment->gateway_response = $fullPayload;

        // Use raw query for update since base Model update is not fully mapped for selective fields
        $sql = "UPDATE payments SET status = :status, gateway_txn_id = :gtxn, gateway_response = :resp WHERE internal_txn_id = :itxn";
        $stmt = Payment::prepare($sql);
        $stmt->execute([
            ':status' => 'Success',
            ':gtxn' => $gatewayTxnId,
            ':resp' => $fullPayload,
            ':itxn' => $internalTxnId
        ]);

        Application::$app->logAudit('Payment Updated via Webhook', 'Payment', $payment->id, ['status' => $prevStatus], ['status' => 'Success', 'gateway_txn_id' => $gatewayTxnId]);
        return true;
    }

    private function verifyRazorpaySignature($payload, $signature)
    {
        $secret = $this->getRazorpaySecret();
        if (empty($secret)) return false;
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expectedSignature, $signature);
    }

    private function verifyCashfreeSignature($payload, $timestamp, $signature)
    {
        $secret = $this->getCashfreeSecret();
        if (empty($secret)) return false;
        $data = $timestamp . $payload;
        $expectedSignature = base64_encode(hash_hmac('sha256', $data, $secret, true));
        return hash_equals($expectedSignature, $signature);
    }
}
