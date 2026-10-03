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

    // A mock action to simulate sending the campaign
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

                // Real system would dispatch to a background job here.
                // We'll simulate instant completion.
                $campaign->status = 'Completed';
                $campaign->sent_count = rand(5, 50); // mock recipients
                $campaign->update();

                Application::$app->session->setFlash('success', 'Campaign queued for sending.');
            }
            $this->redirect('/campaigns');
        }
    }
}
