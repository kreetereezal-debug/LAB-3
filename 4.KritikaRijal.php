<?php
class Product {
    private $description;
    private $quantity;
    private $price;

    public function __construct($description, $quantity, $price) {
        if (!is_string($description)) {
            echo "Error: description must be a string.<br>";
        }
        if (!is_numeric($quantity) || !is_numeric($price)) {
            echo "Error: quantity and price must be numbers.<br>";
        }
        $this->description = $description;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    public function getDescription() { return $this->description; }
    public function getQuantity() { return $this->quantity; }
    public function getPrice() { return $this->price; }
    public function setDescription($description) { $this->description = $description; }
    public function setQuantity($quantity) { $this->quantity = $quantity; }
    public function setPrice($price) { $this->price = $price; }

    public function calculatePrice() {
        return $this->quantity * $this->price;
    }
}

$p = new Product("Notebook", 5, 80);
echo $p->getDescription() . "<br>";
echo $p->getQuantity() . "<br>";
echo $p->getPrice() . "<br>";
echo $p->calculatePrice() . "<br>";
?>