<?php
    //1
    /**Напишите регулярку, которая найдет строки 'a.a', 'a+a', 'a*a', не затронув остальных. */
    $str = 'aba aea aca aza axa a.a a+a a*a';
    echo preg_replace("/a[.+*]a/", "!", $str);

    //2
    $str2 = 'xaz x.z x3z x@z x$z xrz';
    echo preg_replace("/x[^.$@]z/", "!", $str);

?>