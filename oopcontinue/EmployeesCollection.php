<?php
//Сделайте класс EmployeesCollection, который будет содержать массив работников.
class Employee5 {
    private $name;
    private $salary;
    public function __construct($name, $salary) {
            $this->name = $name;
            $this->salary = $salary;
    }
    public function getName() {
        return $this->name;
    }
    public function getSalary() {
        return $this->salary;
    }
}
// class Salary5 {
//     private $salary;
//      public function __construct($salary) {
//            $this->salary = $salary;
//     }
//      public function getSalary() {
//         return $this->salary;
//     }
// } 
class EmployeesCollection {
        private $employees;
        public function __construct() {
            $this->employees = []; 
        }
        public function addEmployee($person) {
            $this->employees[] = $person;
        }
        public function showEmployees() {
            foreach($this->employees as $employee) {
                echo $employee->getName() . "<br>";
            }
        }
        public function sumSalary () {
            $sum = 0;
            foreach ($this->employees as $employee) {
                $sum += $employee->getSalary();
                ;
            }
            echo $sum;
          }
        public function avgSalary () {
            $avg = 0;
            foreach($this->employees as $employee) {
                $avg += $employee->getSalary();
            }
            $avg = $avg / count($this->employees);
            echo $avg;
        }  
      
}
$employee = new EmployeesCollection;
$employee -> addEmployee(new Employee5("john",1000));
$employee -> addEmployee(new Employee5("eric", 2000));
$employee -> showEmployees();
$employee -> sumSalary();
$employee -> avgSalary();
//     


// class User {
//     private $name;
//     public function __construct($name) {
//         $this->name =$name;
//     }
//     public function getName() {
//         return $this->name;
//     }
// }

// class UsersCollection {
//     private $users;
//     public function __construct() {
//         $this->users = [];
//     } 
//     public function add($user) {
//         $this->users[] = $user
// }
// }

?>

