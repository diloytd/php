<?php
    //1
    $str = 'func1() func2() func3()';
    $reg = "#func(\d)(?=\(\))#";
    preg_match_all($reg, $str,$res);
    var_dump($res);

    //2
    $str = '<a href="" class="eee" id="zzz">';
    $reg = "#[a-z]{1,}(?=\=)#";
    preg_match_all($reg, $str,$res);
    var_dump($res);
?>