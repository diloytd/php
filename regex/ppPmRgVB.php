<?php
    //1
    $str = '$aaa $bbb $ccc';
    $reg = '#(?<=\$)[a-z]{3}#';
    preg_match($reg, $str,$res);
    var_dump($res);
?>