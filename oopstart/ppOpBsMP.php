<?php
//Не подсматривая в мой код реализуйте такой же класс User с методом show.

class User {
    public $name;
    public function hi($str) {
        echo "hello " . $str;
    }
}

$user = new User;
$user -> name = "Dina";
$user -> hi('user');
?>