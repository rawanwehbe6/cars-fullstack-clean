<?php

class CarService
{
    require_once __DIR__ . '/../models/Car.php';
require_once __DIR__ . '/../connection/connection.php';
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
}
