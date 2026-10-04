<?php

namespace app\Models;

use app\Core\Model;
use app\Core\Application;

class User extends Model
{
    public $id;
    public $role_id;
    public $supervisor_id;
    public $area_id;
    public $name;
    public $mobile;
    public $email;
    public $password;
    public $status;
    public $force_password_change;
    public $aadhaar;
    public $address;
    public $emergency_contact;
    public $joining_date;
    public $salary;
    public $photo;
    public $created_at;

    // For related data
    public $role_name;
    public $permissions = [];

    public static function tableName(): string
    {
        return 'users';
    }

    public function attributes(): array
    {
        return ['role_id', 'supervisor_id', 'area_id', 'name', 'mobile', 'email', 'password', 'status', 'force_password_change', 'aadhaar', 'address', 'emergency_contact', 'joining_date', 'salary', 'photo', 'created_at'];
    }

    public function loadRoleAndPermissions()
    {
        if (!$this->role_id) return;

        $sql = "SELECT name, permissions FROM roles WHERE id = :id";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':id', $this->role_id);
        $stmt->execute();
        $role = $stmt->fetch();

        if ($role) {
            $this->role_name = $role['name'];
            $this->permissions = json_decode($role['permissions'], true) ?? [];
        }
    }

    public function hasPermission($permission)
    {
        if (in_array('*', $this->permissions)) {
            return true;
        }
        return in_array($permission, $this->permissions);
    }

    public function isRole($roleName)
    {
         return $this->role_name === $roleName;
    }
}
