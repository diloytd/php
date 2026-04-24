<?php
    //1
    $arr = [1, 2, 3, 4, 5];
    var_dump(array_shift($arr));
    var_dump(array_pop($arr));
    var_dump($arr);
    
    //2
    var_dump(array_unshift($arr, 0));
    var_dump(array_push($arr, 6));
    var_dump($arr);
?>