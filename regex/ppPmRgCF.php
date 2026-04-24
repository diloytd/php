<?php
    //1
    $str = 'wйw wяw wёw wqw';
    echo preg_replace("#w[а-яё]w#u", "!", $str);

    //2
    $str2 = 'ааа ббб ёёё ззз ййй ААА БББ ЁЁЁ ЗЗЗ ЙЙЙ';
    echo preg_replace("#[A-Яа-яёЁ]+#u", "!", $str2);

?>