<?php
    //1
    $date1 = '2020-11-30';
    $date2 = '2020-12-01';
    $time1 = explode("-", $date1);
    $time2 = explode("-", $date2);
    $time11 = mktime(0,0,0, $time1[1], $time1[2], $time1[0]);
    $time22 = mktime(0,0,0, $time2[1], $time2[2], $time2[0]);
    var_dump($time11 > $time22 );
?>