<?php
class Employee3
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
	}
    function getProp1()
	{
		return 'name';
	}
	function getProp2()
	{
		return 'salary';
	}
$employee31 = new Employee3("kisa", 1000, "housewife");
echo $employee31->{getProp1()};
?>