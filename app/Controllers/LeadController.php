<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Lead;

class LeadController extends CrudController
{
    protected function getModelClass(): string
    {
        return Lead::class;
    }

    protected function getViewPath(): string
    {
        return 'leads/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }

    public function convert(\app\Core\Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();
            $leadId = $data['id'] ?? null;

            if (!$leadId) {
                \app\Core\Application::$app->session->setFlash('error', 'Lead ID is required.');
                $this->redirect('/leads');
            }

            $lead = \app\Models\Lead::findOne(['id' => $leadId]);
            if (!$lead) {
                \app\Core\Application::$app->session->setFlash('error', 'Lead not found.');
                $this->redirect('/leads');
            }

            // Create Customer
            $customer = new \app\Models\Customer();
            $customer->name = $lead->name;
            $customer->mobile = $lead->mobile;
            $customer->email = $lead->email;
            $customer->address = $lead->address;
            $customer->area_id = $lead->area_id;
            $customer->status = 'Active';

            if ($customer->save()) {
                // Create Vehicle
                $vehicle = new \app\Models\Vehicle();
                $vehicle->customer_id = \app\Core\Application::$app->db->pdo->lastInsertId();
                $vehicle->brand = $lead->vehicle_brand;
                $vehicle->model = $lead->vehicle_model;
                $vehicle->registration_number = $lead->vehicle_reg_number;
                $vehicle->color = $lead->vehicle_color;
                $vehicle->save();

                // Update Lead Status
                $lead->stage = 'Converted';
                $lead->update();

                \app\Core\Application::$app->session->setFlash('success', 'Lead converted to customer successfully.');
            } else {
                \app\Core\Application::$app->session->setFlash('error', 'Failed to convert lead.');
            }
            $this->redirect('/customers');
        }
    }
}
