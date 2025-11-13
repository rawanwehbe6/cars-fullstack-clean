<?php
require_once(__DIR__ . "/../models/Car.php");
require_once(__DIR__ . "/../connection/connection.php");
require_once(__DIR__ . "/../services/ResponseService.php");
require_once __DIR__ . "/../services/CarServices.php";

class CarController
{

    public function handle(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                $this->handleGet();
                break;
            case 'POST':
                $this->handlePost();
                break;
            case 'PUT':
                $this->handlePut();
                break;
            case 'DELETE':
                $this->handleDelete();
                break;
            case 'OPTIONS':
                // for CORS preflight
                http_response_code(204);
                break;
            default:
                echo ResponseService::response(405, "Method Not Allowed");
        }
    }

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

    private function handlePost(): void
    {
        $data = $this->getJsonBody();

        $name  = trim($data['name'] ?? '');
        $year  = trim($data['year'] ?? '');
        $color = trim($data['color'] ?? '');

        if ($name === '' || $year === '' || $color === '') {
            echo ResponseService::response(400, "name, year and color are required");
            return;
        }

        $car = CarService::createCar($name, $year, $color);

        echo ResponseService::response(201, $car);
    }

    private function getJsonBody(): array
    {
        $raw = file_get_contents('php://input');

        if ($raw === false || $raw === '') {
            return [];
        }

        $data = json_decode($raw, true);

        if (!is_array($data)) {
            return [];
        }

        return $data;
    }
    private function handlePut(): void
    {
        if (!isset($_GET['id'])) {
            echo ResponseService::response(400, "ID is missing");
            return;
        }

        $id   = (int) $_GET['id'];
        $data = $this->getJsonBody();

        $name  = trim($data['name'] ?? '');
        $year  = trim($data['year'] ?? '');
        $color = trim($data['color'] ?? '');

        if ($name === '' || $year === '' || $color === '') {
            echo ResponseService::response(400, "name, year and color are required");
            return;
        }

        $car = CarService::updateCar($id, $name, $year, $color);

        if ($car === null) {
            echo ResponseService::response(404, "Car not found");
            return;
        }

        echo ResponseService::response(200, $car);
    }
    private function handleDelete(): void
    {
        if (!isset($_GET['id'])) {
            echo ResponseService::response(400, "ID is missing");
            return;
        }

        $id = (int) $_GET['id'];

        $deleted = CarService::deleteCar($id);

        if (!$deleted) {
            echo ResponseService::response(404, "Car not found");
            return;
        }

        echo ResponseService::response(200, ["message" => "Car deleted"]);
    }
}
