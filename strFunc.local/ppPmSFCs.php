<?php
        //1
        $str= 'php';
        echo strtoupper($str);

        //2
        $str2 = 'PHP';
        echo strtolower($str2);

        //3
        $str3 = 'london';
        echo ucfirst($str);

        //4
        $str4 = 'London';
        echo lcfirst($str4);

        //5
        $str5 = 'london is the capital of great britain';
        echo ucwords($str5);

        //6
        $str6 = 'LONDON';
        echo strtolower($str6);

        //7
        $str7 = 'привет';
        echo mb_strtoupper($str7);

        //8
        $str8 = 'ПРИВЕТ';
        echo mb_strtolower($str8);
?>