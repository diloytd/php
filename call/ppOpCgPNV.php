<?php
    class Employee1 {
        public $name;
        public $surn;
        public function __construct($name, $surn)
        {
            $this->name = $name;
            $this->surn = $surn;
        }
    }
    $prop1 = 'name';
	$prop2 = 'surn';
    $employee1 = new Employee1("kisa", "meaw");
    echo $employee1->$prop1 . "<br>";
    echo $employee1->$prop2

?>