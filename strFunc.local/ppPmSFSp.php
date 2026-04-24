<?php
    //1
    $str = 'aaa bbb ccc';
    echo explode(" ", $str);

    //2
    $arr = ['a', 'b', 'c', 'd', 'e'];
    echo implode(",", $arr);

    //3
    $str3 = '1234567890';
    var_dump(str_split($str3, 2));

    //4
    $str4 = '1234567890';
    var_dump(str_split($str4, 1));

    //5
   $str5 = '1234567890';
    $newStr5 = chunk_split($str5,2,"-");
    $newStr5 = substr($newStr5,0, -1);
    echo $newStr5;

    //6
    // В переменной $date лежит дата в формате год-месяц-день. Преобразуйте эту дату в формат день.месяц.год.

    $date = "2025-11-20";
    $arrDate = explode("-", $date);
    $strDate = $arrDate[2] . "." . $arrDate[1] . "." . $arrDate[0];
    echo $strDate;

    //7
     $str7 = 'word※word※word※word';
    var_dump(mb_split("※", $str7));

    //8
    $str8 = 'программирование';
    var_dump(mb_str_split($str8, 1));

    //9
    $str = 'кириллица';
    var_dump(mb_str_split($str, 2));
?>