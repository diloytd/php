<?php
//Сделайте два класса: Test1 и Test2. Пусть оба класса имеют свойство name. Создайте некоторое количество объектов этих классов и запишите в массив $arr в произвольном порядке. Переберите этот массив циклом и для каждого объекта выведите значение его свойства name и имя класса, которому принадлежит объект.

class Test1 {
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
};

class Test2 {
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
}

$arr = [];
$arr[] = new Test1("one");
$arr[] = new Test2("two");
$arr[] = new Test1("three");
$arr[] = new Test2("four");

foreach($arr as $e) {
    echo $e->name;
    
    echo "<br>////";
    echo get_class($e);
    
}
?>