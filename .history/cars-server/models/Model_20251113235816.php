<?php
abstract class Model
{

    protected static string $table;
    //protected static string $primary_key = "id";

    public static function find(mysqli $connection, string $id, string $primary_key = "id")
    {
        $sql = sprintf(
            "SELECT * from %s WHERE %s = ?",
            static::$table,
            $primary_key
        );
        //static::$primary_key);

        $query = $connection->prepare($sql);
        $query->bind_param("i", $id);
        $query->execute();

        $data = $query->get_result()->fetch_assoc();

        return $data ? new static($data) : null;
    }

    public static function findAll(mysqli $connection)
    {
        $sql = sprintf("SELECT * FROM %s", static::$table);
        $result = $connection->query($sql);

        if (!$result) {
            return [];
        }

        $rows = $result->fetch_all(MYSQLI_ASSOC);

        return array_map(
            fn(array $row) => new static($row),
            $rows
        );
    }

    public function save() {}
}
