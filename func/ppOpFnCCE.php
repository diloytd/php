<?php
class Test1 {
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
    public function method1() {
        echo "method1";
    }
};
//echo class_exists('Test1', true);
var_dump(class_exists('Test2'));
var_dump(class_exists('Test1'));
// Пусть GET параметром в адресную строку передается название класса. Проверьте, существует ли такой класс. Выведите соответствующее сообщение на экран.echo class_exists
 $test = $_GET['Test1'];
 $method = $_GET['method'];
// echo class_exists($test);
if ($test && class_exists($test)) {
    echo "Класс $test существует";
} else {
    echo "Класс $test не существует";
}
if(method_exists("Test1", "method1")){
    echo "метод существует";
}
if(property_exists("Test1","name")) {
   echo "свойство существует";
}


?>