<?php
//Сделайте класс Test с публичными свойствами prop1 и prop2, а также с приватными свойствами prop3 и prop4.
class Test {
    public $prop1;
    public $prop2;
    private $prop3;
    private $prop4;
    public function __construct($prop3, $prop4)
    {
        $this->prop3 = $prop3;
        $this->prop4 = $prop4;
         var_dump(get_class_vars("Test"));

    }
    public function getProp3() {
        return $this->prop3;
    }
      public function getProp4() {
        return $this->prop4;
    }
 }
 //var_dump(get_class_vars("Test"));
 $test = new Test(1,2);
 echo $test->getProp3();
  echo $test->getProp4();
?>