<?php
    //1
    $str = 'ab-cd-ef';
    echo strchr($str, "-");

    //2
    echo strrchr($str, "-");

    //3
    $str3 = 'ab--cd--ef';
    echo strstr($str3, "-");

    //4
    $str4 = 'программирование-на-php';
    echo mb_strrchr($str4, "-");

    //5
    $str5 = 'Привет-Мир-Пока';
    echo mb_strrichr($str5, "-мир");

    //6
    $str6 = 'Функции-для-работы-со-строками';
    echo mb_strstr($str6, "-раб");

    //7
    $str7 = 'ппп ррр ссс ттт ууу';
    echo mb_stristr($str7, "ррр");

    //8
    $str8 = 'Тестирование-многобайтовых-функций';
    echo mb_strrchr($str8, "-");
?>