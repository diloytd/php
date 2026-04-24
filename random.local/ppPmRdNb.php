<?php
    //1
    echo mt_rand(1,100);

    //2
    $arr = [];
    for($i = 0; $i < 10; $i++) {
        $arr[$i] += mt_rand(1, 100);
    }
    print_r($arr);
?>