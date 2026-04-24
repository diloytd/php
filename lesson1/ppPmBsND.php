<?php
    // 1
    $str = 12345;
    $str = (string)$str;
    $sum = $str[0] + $str[1] + $str[2] + $str[3] + $str[4];
    echo $sum;

    //2
    $multi = $str[0] * $str[1] * $str[2] * $str[3] * $str[4];
    echo $multi;

    //3
    $rev = $str[-1] . $str[-2] . $str[-3] . $str[-4] . $str[-5];
    echo $rev;
?>