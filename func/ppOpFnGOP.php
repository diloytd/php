<?php
class Test {
    public $prop1;
    public $prop2;
    private $prop3;
    private $prop4;
    public function __construct($prop1, $prop2,$prop3, $prop4)
    {
    $this->prop1 = $prop1;
    $this->prop2 = $prop2;    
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
 $test = new Test(1,2,3,4);
 var_dump(get_object_vars($test));


?>