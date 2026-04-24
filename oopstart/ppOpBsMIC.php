<?php
class User1 {
    public $name;
    public function show() {
        return $this->cape($this->name);
    }
    public function cape($str) {
        return mb_strtoupper(mb_substr($str, 0,1)) . mb_substr($str,1);
    }
}

class Student {
    public $name;
    public $surn;

    public function upper($str){
        return mb_strtoupper(mb_substr($str, 0,1));
    }
    public function name() {
        return $this->upper($this->name) . "."  . $this->upper($this->surn). ".";
    }
}

$student1 = new Student;
$student1 ->name = "Ivan";
$student1 ->surn = "Ivanov";
echo $student1 -> name();
?>