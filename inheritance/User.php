<?php
 class User {
    private $name;
    private $age;
    public function setName($name) {
        echo $this-> name = $name;
    }
    public function getName() {
        echo $this->name;
    }
     public function setAge($age) {
        echo $this-> age = $age;
    }
      public function getAge() {
        echo $this-> age;
    }
    
 }

 class Employee extends User {
    private $salary;
    public function setSalary($salary) {
        echo $this-> salary = $salary;
    }
    public function getSalary() {
        echo $this->salary;
    }
    public function setAge($age) {
        if($age >= 18 and $age <=65) {
        //    echo $this->age = $age;
        parent::setAge($age);
        }
        else {
            echo " возраст за пределами допустимых значений";
        }
    }
 }

 $employee = new Employee;
 $employee->setName("john");
 $employee->getName();
 $employee->setSalary(800);
 $employee->setAge(25);
?>