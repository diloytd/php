<?php
class Employee
{
    private $name;
    private $salary;

    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }
    public function setSalary($salary)
    {
        $this->salary = $salary;
        return $this;
    }
    public function getName(){
        return $this->name;
    }
    public function getSalary(){
        return $this->salary;
    }
}
