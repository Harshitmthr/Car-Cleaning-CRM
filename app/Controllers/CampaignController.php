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

    protected function beforeCreate($record, $data): bool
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

                // Simple simulated dispatch routing based on Audience
                if ($campaign->audience === 'All Customers') {
                    $customers = \app\Models\Customer::findAll();
                    foreach ($customers as $c) {
                        if ($c->email) {
                            if (\app\Core\MailService::send($c->email, $campaign->subject, $campaign->body)) {
                                $sentCount++;
                            }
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
