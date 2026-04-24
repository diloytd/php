<?php
    //1
    $str = 'file.*.txt';
    echo preg_quote($str);

    $str = 'price+[10-20]';
    echo preg_quote($str);

    $str = 'user\name@domain.com';
    echo preg_quote($str);
?>