<?php
    //1
    $arr = range(1,100);
    var_dump($arr);

    //2
    $arr2 = range("a","z");
    var_dump($arr2);

    //3
    //'1-2-3-4-5-6-7-8-9' 
   $arr3 = range(1,9);
    $str3 = implode("-", $arr3); 
    echo $str3;

    //4
    $arr4 = range(1,100);
    $sum4 = array_sum($arr4);
    echo $sum4;

    //4
    $arr5 = range(1,10);
    $m4 = array_product($arr5);
    echo $m4;
?>