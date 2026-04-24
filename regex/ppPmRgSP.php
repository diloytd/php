<?php
    //1
    $str = '2025-12-31';
    $reg = "#(\d{4})\-(\d{2})\-(\d{2})#";
    preg_match($str, $reg, $res);

    //2
    $str = 'index.html';
    $reg = "#([a-z]+)\.([a-z]+)#";
    preg_match($reg, $str,$res);
?>