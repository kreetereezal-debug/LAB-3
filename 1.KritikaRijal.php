<?php
interface Vehicle {
    public function startEngine();
    public function stopEngine();
}

class Car implements Vehicle {
    private $make;
    private $model;
    private $year;

    public function __construct($make, $model, $year) {
        $this->make = $make;
        $this->model = $model;
        $this->year = $year;
    }

    public function getMake() { return $this->make; }
    public function getModel() { return $this->model; }
    public function getYear() { return $this->year; }
    public function setMake($make) { $this->make = $make; }
    public function setModel($model) { $this->model = $model; }
    public function setYear($year) { $this->year = $year; }

    public function start() { echo "Car started.<br>"; }
    public function displayInfo() {
        echo "$this->make $this->model ($this->year)<br>";
    }
    public function getDescription() { return "This is a car."; }
    public function startEngine() { echo "Engine started.<br>"; }
    public function stopEngine() { echo "Engine stopped.<br>"; }
}

class ElectricCar extends Car {
    private $batteryCapacity;

    public function __construct($make, $model, $year, $batteryCapacity) {
        parent::__construct($make, $model, $year);
        $this->batteryCapacity = $batteryCapacity;
    }

    public function charge() {
        echo "Charging $this->batteryCapacity kWh battery.<br>";
    }
    public function getDescription() {
        return "This is an electric car.";
    }
}

$car = new Car("Toyota", "Corolla", 2022);
$car->start();
$car->displayInfo();
$car->setYear(2024);
echo "New year: " . $car->getYear() . "<br>";
echo $car->getDescription() . "<br>";
$car->startEngine();
$car->stopEngine();

$ev = new ElectricCar("Tesla", "Model 3", 2025, 60);
$ev->displayInfo();
echo $ev->getDescription() . "<br>";
$ev->charge();
