<?php
//В классе Employee сделайте три приватных свойства: имя, зарплату и возраст.
class Employee4 {
    private $name;
    private $salary;
    private $age;
    //Передайте параметром конструктора значения этих свойств.
    public function __construct($name,$salary,$age)
    {
        $this->name = $name;
        $this->salary = $salary;
        $this->age = $age;
    }
    public function setName($name) {
        return $this-> name = $name;
    }
    public function setSalary($salary) {
        $this-> salary = $salary;
        return $salary ."$";
    }
    public function setAge($age) {
        if($this->age > 0 and $this->age<120) {
            return $this->age = $age;
        } else {
            throw new Error("error");
        }
    }
    public function getName () {
        return $this->name;
    }
    public function getSalary () {
        return $this->salary;
    }
}

$employee4 = new Employee4("lola", 1000,32);
print_r($employee4->getName());


?>