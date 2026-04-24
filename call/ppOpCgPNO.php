<?php
class Employee4
	{
		public $name;
		public $salary;
		public $position;
		
		public function __construct($name, $salary, $position)
		{
			$this->name = $name;
			$this->salary = $salary;
			$this->position = $position;
		}
	};
    class Data
	{
		public $prop1 = 'name';
		public $prop2 = 'salary';
		public $prop3 = 'position';
	}
$employee41 = new Employee4("kisa", 1000, "housecat");
$data1 = new Data("salary");
echo $employee41->{$data1->prop2}

?>