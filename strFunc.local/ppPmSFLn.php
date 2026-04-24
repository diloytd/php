<?php
    //1
    $str = 'abcde';
    echo strlen($str);

    //2
    $str = 'привет';
    echo mb_strlen($str);

    //3
    $password = '12345';
    if(strlen($password) > 5 && strlen($password)< 10) {
        echo "ok";
    } else {
        echo "error";
    }
?>