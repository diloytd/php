<?php
    //1
    //	[[1, 2], [3, 4], [5, 6], [7, 8]]
    $arr = [];
    $count = 1;
    for($i = 0; $i < 4; $i++) {
        for($j = 0; $j < 2; $j++) {
            $arr[$i][$j]= $count;
            $count++;
        }
    }

    //2
    $arr2 = [];
    $count2 = 2;
    for($i = 0; $i < 4; $i++) {
        for($j = 0; $j < 3; $j++) {
            $arr[$i][$j]= $count2;
            $count2 += 2;
        }
    }
    var_dump($arr2);

    //3
    //[[1, 2], [3, 4]], [[5, 6], [7, 8]]]
    $arr3 = [];
    $count = 1;
     for($i = 0; $i < 2; $i++) {
        for($j = 0; $j < 2; $j++) {
            for($k = 0; $k < 2; $k++) {
                $arr3[$i][$j][$k] = $count;
                $count++;
            }
        }
     }
     var_dump($arr3);        
?>