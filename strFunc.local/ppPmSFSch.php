<?php
    //1
    $str = 'abc abc abc';
    echo strpos($str, "b");

    //2
    $str2 = 'abc abc abc';
    echo strrpos($str2, "b");

    //3
    $str3 = 'abc abc abc';
       echo strpos($str, "b", 3);

    //4
    $str4 = 'aaa aaa aaa aaa aaa';   
    echo strpos($str4, " ", 4);

    //5
    $str5 = 'example..com';
    var_dump(str_contains($str5, ".."));

    //6
    $str = 'http://example.com';
    var_dump(str_starts_with($str, "http://"));
?>