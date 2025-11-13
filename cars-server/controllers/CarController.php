<?php
require_once(__DIR__ . "/../models/Car.php");
require_once(__DIR__ . "/../connection/connection.php");
require_once(__DIR__ . "/../services/ResponseService.php");
require_once __DIR__ . "/../services/CarServices.php";

class CarController
{

    private function getCarByID(): void
    {
        if (!isset($_GET["id"])) {
            echo ResponseService::response(400, "ID is missing");
            return;
        }

        $id = (int) $_GET["id"];
        $car = CarService::findCarByID($id);

        if ($car === null) {
            echo ResponseService::response(404, "Car not found");
            return;
        }

        echo ResponseService::response(200, $car);
    }

    private function getAllCars(): void
    {
        $cars = CarService::findAllCars();
        echo ResponseService::response(200, $cars);
    }

    private function handleGet(): void
    {
        if (isset($_GET['id'])) {
            $this->getCarByID();
        } else {
            $this->getAllCars();
        }
    }
}
