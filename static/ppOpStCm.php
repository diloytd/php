<?php
class Test {
    public $num1;
    public static $num2;
    public function __construct($num1, $num2)
    {
        $this->$num1 = $num1;
        self::$num2 = $num2;
    }
}


?>