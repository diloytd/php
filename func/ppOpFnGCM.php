<?php
//Сделайте класс Test с методами method1, method2 и method3. С помощью функции get_class_methods получите массив названий методов класса Test.

class Test {
    	public function method1() {echo 1;}
		public function method2() {echo 2;}
		public function method3() {echo 3;}
}

$test = new Test;
 $arr = get_class_methods('Test');
var_dump($arr);
 //Создайте объект класса Test, запишите его в переменную $test. С помощью функции get_class_methods получите массив названий методов объекта. Переберите этот массив циклом и в этом цикле вызовите каждый метод объекта.
foreach($arr as $e) {
   echo $test->$e();
}
?>