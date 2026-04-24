<?php
        //1
        $arr = [1, 2, 3, 4, 5];
        shuffle($arr);
        var_dump($arr);

        //2
        $arr2 = range(1,25);
        shuffle($arr2);
        var_dump($arr2);
?>