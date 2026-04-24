<?php
class User {
		private $name;
		
		public function setName($name) {
			$this->name = $name;
		}
		public function getName() {
			return $this->name;
		}
	}
	
	class Employee extends User {
		public function setName($name) {
			if (strlen($name) > 1) {
				$this->setName($name); 
                $this->getName()
;			} else {
            echo "введите корректное имя";
}
		}
	}
    $employee5 = new Employee;
$employee5->setName("l");
echo $employee5->getName();
?>

