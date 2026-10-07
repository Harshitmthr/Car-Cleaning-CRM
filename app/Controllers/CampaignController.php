<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Core\Request;
use app\Core\Application;
use app\Models\Campaign;

class CampaignController extends CrudController
{
    protected function getModelClass(): string
    {
        return Campaign::class;
    }

    protected function getViewPath(): string
    {
        return 'campaigns/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }

    protected function beforeCreate($record, &$data): bool
    {
        $record->created_by = Application::$app->session->get('user_id');
        $record->status = 'Draft';
        $record->sent_count = 0;
        return true;
    }

    // Handle dispatching logic
    public function send(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);
        if ($request->isPost()) {
            $data = $request->getBody();
            $id = $data['id'] ?? null;

            $campaign = Campaign::findOne(['id' => $id]);
            if ($campaign && $campaign->status === 'Draft') {
                $campaign->status = 'Processing';
                $campaign->update();

                $sentCount = 0;

                // Advanced dispatch routing based on Audience
                $recipients = [];

                if ($campaign->audience === 'All Customers') {
                    $recipients = \app\Models\Customer::findAll();
                } elseif ($campaign->audience === 'Active Customers') {
                    $recipients = \app\Models\Customer::findAll(['status' => 'Active']);
                } elseif ($campaign->audience === 'Specific Area' || $campaign->audience === 'Specific Location') {
                    $recipients = \app\Models\Customer::findAll(['area_id' => $campaign->filter_id]);
                } elseif ($campaign->audience === 'All Staff') {
                    $recipients = \app\Models\User::findAll();
                } elseif ($campaign->audience === 'Cleaners') {
                    $recipients = \app\Models\User::findAll(['role_id' => 4]); // 4 is cleaner
                } elseif ($campaign->audience === 'Specific Supervisor') {
                    $recipients = \app\Models\User::findAll(['supervisor_id' => $campaign->filter_id]);
                }

                foreach ($recipients as $recipient) {
                    if (!empty($recipient->email)) {
                        // In a real app, you would send HTML email here
                        // MailService::sendHtml(...)
                        if (\app\Core\MailService::send($recipient->email, $campaign->subject, $campaign->body)) {
                            $sentCount++;
                        }
                    }
                }

                $campaign->status = 'Completed';
                $campaign->sent_count = $sentCount;
                $campaign->update();

                Application::$app->session->setFlash('success', "Campaign sent to $sentCount recipients.");
            }
            $this->redirect('/campaigns');
        }
    }
}
