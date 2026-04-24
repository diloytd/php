<?php
class Employee {
    public $department;
    public $job;

    public function worktime() {
        $start = 08;
        $time = date("H") - $start;
        if(date("H") < 8){
            echo "go home";
        }
        return $time;
    }

}

$ivanov = new Employee;
$ivanov -> $department='sales dapartment';
$ivanov -> $job = "seller";
$ivanov -> worktime();
?>