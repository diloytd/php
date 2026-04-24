<?php
    echo  "<hr>";
    $arr = [[1, 2, 3, [4, 5, [6, 7]]], [8, [9, 10]]];
    $sum=0;
    array_walk_recursive($arr, function ($elem) use (&$sum){
    $sum += $elem;
    });
    echo $sum;
?>