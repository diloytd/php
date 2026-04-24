<?php
    //1
    $arr = [1, 2, 3, 4, 5];
    $sumArr = array_sum($arr);
    $multiArr = array_product($arr);
    $mid = array_sum($arr) / count($arr);
    echo $sumArr;
    echo $multiArr;
    echo $mid;
?>