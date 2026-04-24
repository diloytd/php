<?php
class Employee1 {
    public $name;
    public $salary;

    public function showName() {
        return $this-> name;
    }
    public function showSalary() {
        return $this-> salary;
    }
}

$jhon = new Employee1;
$jhon -> name =  "Jhon";
echo $jhon -> salary = 2000;
echo $jhon -> showName();
echo $jhon -> showSalary()
?>