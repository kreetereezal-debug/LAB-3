<?php
class Student {
    public $name;
    public $surname;
    public $country;
    private $tuition = 50000;
    protected $indexNumber;

    public function getName() { return $this->name; }
    public function getSurname() { return $this->surname; }
    public function helloWorld() { return "Hello World"; }
    protected function helloFamily() { return "Hello Family"; }
    private function helloMe() { return "Hello me!"; }
    private function getTuition() { echo $this->tuition . "<br>"; }

    // Private and protected methods can only be called inside the class
    public function callHidden() {
        echo $this->helloFamily() . "<br>";
        echo $this->helloMe() . "<br>";
        $this->getTuition();
    }
}

class PartTimeStudent extends Student {
    public function helloParent() { return $this->helloFamily(); }
}

$s = new Student();
$s->name = "Mingyu";
$s->surname = "Kim";
echo $s->getName() . " " . $s->getSurname() . "<br>";
echo $s->helloWorld() . "<br>";
$s->callHidden();

$p = new PartTimeStudent();
$p->name = "Wonwoo";
$p->surname = "Jeon";
echo $p->getName() . " " . $p->getSurname() . "<br>";
echo $p->helloWorld() . "<br>";
echo $p->helloParent() . "<br>";
$p->callHidden();
?>
