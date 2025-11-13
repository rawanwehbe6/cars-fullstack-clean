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
}
