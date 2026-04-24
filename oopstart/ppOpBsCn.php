<?php 
class Employee2 {
    public $name;
    public $salary;
    public function __construct($name, $salary)
    {
       $this-> name = $name;
       $this->salary = $salary;
    }
    public function increaseSalary() {
      echo  $salary =  $this-> salary;
       echo  $salary = $salary * 1.10;
      
    }
}

 $empl =  new Employee2("kisa", 1000);
$empl -> increaseSalary();
//$employee21 ->name = "kisa";


?>