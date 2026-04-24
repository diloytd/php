<?php
    ///1
   $str = 'The numbers are 3, 7 and 12';
    
    $res = preg_replace_callback("#([1-9]+)#", function($num) {
        return ($num[1] * $num[1]);
    }, $str);
    echo $res;

    //2
    $str = '2023-01-15 2022-12-31 2024-05-20';
    $res = preg_replace_callback("#(\d{4})-(\d{2})-(\d{2})#", function($match) {
        return $match[3]. "." . $match[2]. "." .$match[1];
    },$str);
    echo $res;

    //3
    $str = 'Costs: $15, $20, $100';
    $reg = '#(?<=\$)([0-9]+)#';
    $res = preg_replace_callback($reg, function($num){
        return $num[1] * 1.10;
    },$str);
    echo $res;
?>