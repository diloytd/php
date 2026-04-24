<?php
class Employee3 {
    private $name;
    private $salary;
    public function __construct($name, $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
        echo $name, $salary;
    }
    public function show(){
         $name =    $this->name ;
         $salary = $this->salary;
        echo $name, $salary;
    }

}

$employee3 = new Employee3("dina", 30);

?>