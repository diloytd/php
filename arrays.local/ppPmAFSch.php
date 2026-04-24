<?php
    //1
    $arr = [1, 2, 3, 4, 5];
    echo in_array(3, $arr);

    //2
    $arr2 = ['a', '-', 'b', '-', 'c', '-', 'd'];
    echo array_search("-", $arr2);

    //3
    $arr3 = ['a', '-', 'b', '-', 'c', '-', 'd']; 
    $arr4 = array_splice($arr3,array_search("-", $arr3),1);
    var_dump($arr3);
?>