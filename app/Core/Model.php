<?php

namespace app\Core;

#[\AllowDynamicProperties]
abstract class Model
{
    abstract public static function tableName(): string;
    abstract public function attributes(): array;

    public function loadData($data)
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }
    }

    public function save()
    {
        $tableName = $this->tableName();
        $attributes = $this->attributes();

        // Remove empty values that might cause insertion errors for auto-increment fields
        $filteredAttributes = [];
        foreach ($attributes as $attr) {
             if (isset($this->{$attr}) && $this->{$attr} !== '') {
                 $filteredAttributes[] = $attr;
             }
        }

        $params = array_map(fn($attr) => ":$attr", $filteredAttributes);
        $statement = self::prepare("INSERT INTO $tableName (" . implode(',', $filteredAttributes) . ")
                VALUES(" . implode(',', $params) . ")");

        foreach ($filteredAttributes as $attribute) {
            $statement->bindValue(":$attribute", $this->{$attribute});
        }

        $statement->execute();
        return true;
    }

    public function update()
    {
        $tableName = $this->tableName();
        $attributes = $this->attributes();

        // Remove empty values or primary keys from update set if necessary,
        // but for a true update we typically bind everything except 'id'
        $filteredAttributes = array_filter($attributes, fn($attr) => $attr !== 'id');

        $params = array_map(fn($attr) => "$attr = :$attr", $filteredAttributes);
        $sql = "UPDATE $tableName SET " . implode(', ', $params) . " WHERE id = :id";

        $statement = self::prepare($sql);

        foreach ($filteredAttributes as $attribute) {
            $statement->bindValue(":$attribute", $this->{$attribute});
        }
        $statement->bindValue(":id", $this->id);

        return $statement->execute();
    }

    public static function prepare($sql)
    {
        return Application::$app->db->pdo->prepare($sql);
    }

    public static function findOne($where)
    {
        $tableName = static::tableName();
        $attributes = array_keys($where);

        // Handle IS NULL dynamically for soft deletes
        $conditions = array_map(function($attr) use ($where) {
            return $where[$attr] === null ? "$attr IS NULL" : "$attr = :$attr";
        }, $attributes);

        $sql = implode(" AND ", $conditions);
        $statement = self::prepare("SELECT * FROM $tableName WHERE $sql");

        foreach ($where as $key => $item) {
            if ($item !== null) {
                $statement->bindValue(":$key", $item);
            }
        }

        $statement->execute();
        return $statement->fetchObject(static::class);
    }

    public static function findAll($where = [])
    {
        $tableName = static::tableName();

        if (empty($where)) {
            $statement = self::prepare("SELECT * FROM $tableName");
            $statement->execute();
            return $statement->fetchAll(\PDO::FETCH_CLASS, static::class);
        }

        $attributes = array_keys($where);

        // Handle IS NULL dynamically for soft deletes
        $conditions = array_map(function($attr) use ($where) {
            return $where[$attr] === null ? "$attr IS NULL" : "$attr = :$attr";
        }, $attributes);

        $sql = implode(" AND ", $conditions);
        $statement = self::prepare("SELECT * FROM $tableName WHERE $sql");

        foreach ($where as $key => $item) {
            if ($item !== null) {
                $statement->bindValue(":$key", $item);
            }
        }

        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_CLASS, static::class);
    }
}
