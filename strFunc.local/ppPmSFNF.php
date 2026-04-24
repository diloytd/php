<?php
    //1
    $str = '12345678';
    echo number_format($str, 0, 0, " ");

    //2
    $number = 9876543.21;
    echo number_format($number, 2,".", " ");

    //3
    $price = 1234.5678;
    //'€1.234,57'
    $str = "€" . number_format($price, 2, ",", ".");
    var_dump($str);
?>