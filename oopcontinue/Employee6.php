<?php
class Employee6 {
		public $name;
		public $salary;
	
		public function __construct($name, $salary) {
			$this->name = $name;
			$this->salary = $salary;
		}
	}
class Student6 {
		public $name;
		public $scholarship;
	
		public function __construct($name, $scholarship) {
			$this->name = $name;
			$this->scholarship = $scholarship;
		}
	} 
$arr = [] ;
$arr[]= new Employee6("Анна", 50000);
$arr[]= new Employee6("Иван", 60000);
$arr[]= new Employee6("Мария", 55000);
$arr[] = new Student6("Петр", 2000);
$arr[] = new Student6("Ольга", 2500);
$arr[] = new Student6("Дмитрий", 1800);

foreach($arr as $e) {
    if($e instanceof Employee6) {
        echo "this is employee" . $e->name . "<br>";
    } ;

}
$sumSalary = 0;
$sumScholarship = 0;
foreach($arr as $e) {
    if($e instanceof Employee6) {
        $sumSalary += $e->salary;
    }
    elseif($e instanceof Student6) {
        $sumScholarship += $e->scholarship;
    }

}
echo "this is salary" . $sumSalary . "<br>";
echo $sumScholarship;
// echo json_encode($arr, JSON_PRETTY_PRINT)
?>