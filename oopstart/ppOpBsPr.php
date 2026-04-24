<?php
class Employee {
    public $name;
    public $age;
    public $salary;
    public function sumSalary(...$num) {
    return array_sum($num);}

    public function show() {
        echo " лучший сотрудник";
    }
}


// Создайте объект класса Employee, затем установите его свойства в следующие значения - имя 'john', возраст 25, зарплата 1000.

$john = new Employee;
$john -> name= "John";
$john -> age = 25;
$john -> salary = 1000;

$eric = new Employee;
$eric -> name =  "Eric";
$eric -> age = 26;
$eric -> salary = 2000;
$eric -> show();
echo $john -> salary + $eric -> salary;




?>