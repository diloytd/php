<?php
class Employee2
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
    	$arr = [
		'prop1' => 'name',
		'prop2' => 'salary', 
		'prop3' => 'position'
	];
    $employee21 = new Employee2('john', 40000, "developer");
    echo $employee21->{$arr['prop1']};
     //echo $employee21->{$arr[0]};

?>