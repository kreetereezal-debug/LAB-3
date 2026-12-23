<?php
class Bicycle {
    public $brand;
    public $model;
    public $year;
    public $description = "Used bicycle";
    public $weight; // in grams

    public function getInfo() {
        return "$this->brand $this->model ($this->year)";
    }
    public function getWeight($inKg = false) {
        return $inKg ? $this->weight / 1000 : $this->weight;
    }
    public function setWeight($grams) {
        $this->weight = $grams;
    }
}

$bike1 = new Bicycle();
$bike1->brand = "Hero";
$bike1->model = "Sprint";
$bike1->year = 2021;
$bike1->description = "Road bicycle";
$bike1->setWeight(12500);

$bike2 = new Bicycle();
$bike2->brand = "Giant";
$bike2->model = "Talon";
$bike2->year = 2023;
$bike2->description = "Mountain bicycle";
$bike2->setWeight(14200);

foreach ([$bike1, $bike2] as $bike) {
    echo $bike->getInfo() . "<br>";
    echo $bike->getWeight(true) . " kg<br>";
    echo $bike->getWeight() . " g<br>";
}
