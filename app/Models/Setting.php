<?php

namespace app\Models;

use app\Core\Model;

class Setting extends Model
{
    public $id;
    public $setting_key;
    public $setting_value;
    public $category;

    public static function tableName(): string
    {
        return 'settings';
    }

    public function attributes(): array
    {
        return ['setting_key', 'setting_value', 'category'];
    }

    /**
     * Retrieve a setting value by its key.
     */
    public static function get($key, $default = null)
    {
        $setting = self::findOne(['setting_key' => $key]);
        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Set a setting value by its key. Updates if exists, creates if not.
     */
    public static function set($key, $value, $category = 'General')
    {
        $setting = self::findOne(['setting_key' => $key]);
        if ($setting) {
            $sql = "UPDATE settings SET setting_value = :val, category = :cat WHERE setting_key = :key";
            $stmt = self::prepare($sql);
            return $stmt->execute([
                ':val' => $value,
                ':cat' => $category,
                ':key' => $key
            ]);
        } else {
            $newSetting = new self();
            $newSetting->setting_key = $key;
            $newSetting->setting_value = $value;
            $newSetting->category = $category;
            return $newSetting->save();
        }
    }
}
