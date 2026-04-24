<?php
    //1
    $str = 'aaa bbb ccc xyz';
    echo preg_replace('#([a-z])\1{3}#', "this", $str);

    //2
    $str = 'a aa aaa abab bbbb';
    echo preg_replace('#([a-z])\1+#', "!", $str);

    //3
    $str = 'aaa aaa bbb bbb ccc ddd';
    echo preg_replace('#([a-z]+)\s\1#', '!', $str);
?>