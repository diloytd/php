<?php
class User1 {
    private $name;
    public function __construct($name) {
        $this->name = $name;
    }
    public function setName($name) {
        $this->name = $name;
    }
    public function getName () {
        return $this->name;
    }
}

class Employee1 extends User1 {
    private $age;
    private $salary;
    public function __construct($name,$age, $salary)
    {
        parent::__construct($name);
        $this->age = $age;
        $this->salary = $salary; 
    }
    public function getAge() {
        return $this->age;
    }
     public function getSalary() {
        return $this->salary;
    }
}
?>