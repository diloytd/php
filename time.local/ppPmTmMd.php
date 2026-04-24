<?php
    //1
    $date = '2025-12-31';
    $a = date_create($date);
    $b = date_modify($a, "2 days");
    $c = date_format($b, 'd.m.Y');
    echo $c;

    //2
    $date2 = '2025-12-31';
    $a1 = date_create($date2);
    $b2 = date_modify($a1, "1 month 3 days");
    $c2 = date_format($b2, 'd.m.Y');
    echo $c2;

    //3
    $date3 = '2025-12-31';
    $a3 = date_create($date3);
    $b3 = date_modify($a3, "1 year");
    $c3 = date_format($b3, 'd.m.Y');
    echo $c3;

    //4
    $date4 = '2025-12-31';
    $a4 = date_create($date4);
    $b4 = date_modify($a4, "-3 days");
    $c4 = date_format($b4, 'd.m.Y');
    echo $c4;

    //5
    $date5 = '2025-12-31';
    $a5 = date_create($date5);
    $b5 = date_modify($a5, '-1 month 3 days');
    $c5 = date_format($b5, 'd.m.Y');
    echo $c5; 

?>