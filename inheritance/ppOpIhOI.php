<?php
class User {
		public $name;
		public $surn;
        public function __construct($name,$surn)
        {
            $this->name = $name;
            $this->surn =$surn;
        }
        public function getName() {
            return $this->name;
        }
} 

class Employee extends User{
    public $salary;
    public function __construct($name, $surn, $salary){
        parent::__construct($name,$surn);
        $this->salary = $salary;
    }
}
class City {
		public $name;
		public $population;
        public function __construct($name,$population)
        {
            $this->name = $name;
            $this->population =$population;
        }
} 

$arr = [
    new User("Анна", "Иванова"),
    new Employee("Иван", "Петров", 50000),
    new City("Москва", 12500000),
    new User("Ольга", "Сидорова"),
    new City("СПб", 5400000),
    new Employee("Петр", "Смирнов", 60000),
    new City("Казань", 1250000),
    new Employee("Мария", "Кузнецова", 55000),
    new User("Дмитрий", "Васильев")
];
foreach($arr as $e) {
    if($e instanceof User) {
       echo $e->getName();
    }
}

//Переберите циклом массив $arr и выведите на экран столбец свойств name тех объектов, которые принадлежат именно классу User, то есть не классу City и не классу Employee.
foreach($arr as $e) {
    if(!($e instanceof Employee) and $e instanceof User ) {
      echo $e->getName();
    }
}
?>