<?php

namespace app\Models;

use app\Core\Model;

class Attendance extends Model
{
    public $id;
    public $user_id;
    public $date;
    public $check_in;
    public $check_out;
    public $lat;
    public $lng;
    public $photo_in;
    public $photo_out;
    public $status;
    public $created_at;

    public static function tableName(): string
    {
        return 'attendance';
    }

    public function attributes(): array
    {
        return [
            'user_id', 'date', 'check_in', 'check_out',
            'lat', 'lng', 'photo_in', 'photo_out', 'status'
        ];
    }
}
