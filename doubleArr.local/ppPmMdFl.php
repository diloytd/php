<?php
    //1
    //[[1, 2, 3, 4, 5], [1, 2, 3, 4, 5], [1, 2, 3, 4, 5]]

    $arr = [];
    for($i = 0; $i < 3; $i++ ) {
        for($j = 0; $j < 6; $j++) {
            $arr[$i][$j] = $j + 1;
        }
    }
    var_dump($arr);

    //2
    $arr2 = [];

    for($i = 0; $i < 3; $i++){
        for($j = 0; $j < 4; $j++){
            $arr2[$i][$j] = 'x'; 
        }
    }
    var_dump($arr2);

    //3
    $arr3 = [];

    for($i = 0; $i < 3; $i++){
        for($j = 0; $j < 2; $j++){
            for($k = 0; $k < 5; $k++) {
                $arr3[$i][$j][$k] = $k + 1;
            }
        }}
    var_dump($arr3);    

?>