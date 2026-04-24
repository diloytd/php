<?php
    //1
    $arr = ['a', 'b', 'c'];
    var_dump(array_pad($arr,6, "-"));

    //2
    
    $arr2 = array_fill(0, 10, "x");
    var_dump($arr2);
?>