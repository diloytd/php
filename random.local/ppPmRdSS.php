<?php

    $str = "ppPmRdsS.php";
    $str1 = str_shuffle($str);
    $str2 = strtolower(substr($str1,0,6));
    echo $str2;

?>