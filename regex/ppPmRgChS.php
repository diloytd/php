<?php
    //1
    $str = 'aba aea aca aza axa';
    echo preg_replace("/a[bez]a/", "!", $str);

    //2
    $str2 = 'a1a a3a a7a a9a aba';
    echo preg_replace("/a[3-6]a/", "!", $str2);

    //3
    $str3 = 'aba aea afa aha aga';
    echo preg_replace("/a[a-g]a/", "!", $str3);

    //4
    $str4 = 'aba aea afa aha aga';
/*
Напишите регулярку, которая найдет по следующему шаблону: по краям стоят буквы 'a', а между ними - буква от a до f и от j до z. */

    echo preg_replace("/a[a-fj-z]a/", "!", $str4);

    //5
    $str5 = 'aAa aea aEa aJa a3a';
    echo preg_replace("/a[a-fA-D]a/", "!", $str4);

    //6
    $str6 = 'aAXa aeffa aGha aza ax23a a3sSa';
    echo preg_replace("/a[a-z]+a/", "!", $str6);

    //7
    $str7 = 'aAXa aeffa aGha aza ax23a a3sSa';
    echo preg_replace("/a[a-zA-Z]+a/", "!", $str7);

    //8
    $str8 = 'aAXa aeffa aGha aza ax23a a3sSa';
    echo preg_replace("/a[a-z0-9]+a/", "!", $str8);

?>