<?php
    //1
    $arr = ['a' => 1, 'b' => 2, 'c' => 3];
    echo array_rand($arr);

    //2
    $arr2 = ['a' => 1, 'b' => 2, 'c' => 3];
    $el = array_rand($arr2);
    echo $arr2[$el];
?>