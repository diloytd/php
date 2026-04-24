<?php
    //1
    $str = 'a.a aba aea';
    echo preg_replace("/a\.a/", "!", $str);

    //2
    $str1 = '2+3 223 2223';
    echo preg_replace("/2\+3/", "!", $str1);

    //3
    $str3 = '23 2+3 2++3 2+++3 345 567';
    echo preg_replace("/2\++3/", "!", $str3);

    //4
    $str4 = '23 2+3 2++3 2+++3 445 677';
    echo preg_replace("/2\+*3/", "!", $str4);

    //5
    $str5 = '*+ *q+ *qq+ *qqq+ *qqq qqq+';
    //Напишите регулярку, которая найдет строки '*q+', '*qq+', '*qqq+', не захватив остальные.
    echo preg_replace("/\*q+\+/", "!", $str5);

    //6
    $str6 = '[abc] {abc} abc (abc) [abc]';
    echo preg_replace("#\[abc\]#", "!", $str6);

?>
