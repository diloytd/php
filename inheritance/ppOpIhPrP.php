<?php
    
	class User {
		private $name;
		private $surn;
		
		public function setName($name) {
			$this->name = $name;
		}
		public function getName() {
			return $this->name;
		}
		
		public function setSurn($surn) {
			$this->surn = $surn;
		}
		public function getSurn() {
			return $this->surn;
		}
	}


class Employee2 extends User {
    // public function getFull() {
	// 	return $this->name . ' ' . $this->surn; 
	// }
}

$employee22= new Employee2;
$employee22->setName("Jhon");
$employee22->getName();
?>