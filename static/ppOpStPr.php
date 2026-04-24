<?php
//Сделайте класс Num, у которого будут два публичных статических свойства: num1 и num2. Запишите в первое свойство число 2, а во второе - число 3. Выведите сумму значений свойств на экран.

class Num {
    public static $num1=1;
    public static $num2=2;
    public static function sum() {
        return self::$num1 + self::$num2;
    }
}

echo Num::sum();
?>