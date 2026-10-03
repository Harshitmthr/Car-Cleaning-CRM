<?php

namespace app\Models;

use app\Core\Model;

class Job extends Model
{
    public $id;
    public $customer_id;
    public $vehicle_id;
    public $cleaner_id;
    public $job_date;
    public $expected_departure_time;
    public $status;
    public $proof_image;
    public $remarks;
    public $lat;
    public $lng;
    public $created_at;

    public static function tableName(): string
    {
        return 'jobs';
    }

    public function attributes(): array
    {
        return [
            'customer_id', 'vehicle_id', 'cleaner_id', 'job_date',
            'expected_departure_time', 'status', 'proof_image',
            'remarks', 'lat', 'lng'
        ];
    }
}
