<?php

require_once __DIR__ . '/../models/Car.php';
require_once __DIR__ . '/../connection/connection.php';

class CarService
{
    public static function findCarByID(int $id): ?array
    {
        global $connection;

        $car = Car::find($connection, $id);

        return $car ? $car->toArray() : null;
    }

    public static function findAllCars(): array
    {
        global $connection;

        $cars = Car::findAll($connection);

        return array_map(
            fn(Car $car) => $car->toArray(),
            $cars
        );
    }

    public static function createCar(string $name, string $year, string $color): array
    {
        global $connection;

        $sql = "INSERT INTO cars (name, year, color) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("sss", $name, $year, $color);
        $stmt->execute();

        $id = (int) $connection->insert_id;

        return self::findCarByID($id);
    }

    public static function updateCar(int $id, string $name, string $year, string $color): ?array
    {
        global $connection;

        $sql = "UPDATE cars SET name = ?, year = ?, color = ? WHERE id = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("sssi", $name, $year, $color, $id);
        $stmt->execute();

        $car = self::findCarByID($id);

        return $car;
    }

    public static function deleteCar(int $id): bool
    {
        global $connection;

        $sql = "DELETE FROM cars WHERE id = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }
}
