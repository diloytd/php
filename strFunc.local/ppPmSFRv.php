<?php
    //1
    $str = '12345';
    echo strrev($str);

    //2
    /*Проверьте, является ли слово палиндромом (одинаково читается во всех направлениях, примеры таких слов: madam, otto, kayak, nun, level).*/

    $str2 = 'otto';
    echo $str2 == strrev($str2) ? true : false;


?>