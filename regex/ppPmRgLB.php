<?php
    //1
    $str = 'abc def xyz';
    echo preg_replace("#^[a-z]+#", "!", $str);

    //2
    $str2 = 'abc def xyz';
    echo preg_replace("#[a-z]+$#", "!", $str2);

    //3
    $str3 = '$aaa$ $bbb$ $ccc$';
    echo preg_replace("#\$[a-z]+\$$#", "!", $str3);

?>