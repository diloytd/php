<?php
    //1
    $str = " hello ";
    echo trim($str);

    //2
    $str2 = "/php/";
    echo trim($str2, "/");

    //3
    $str3 =  'text text text.';
    $str3 = rtrim($str3, ".");
    $str3 = $str3 .  ".";
    echo $str3;
?>