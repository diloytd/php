<?php
    //1
    $str = "apple,banana;cherry|date orange";
    print_r(preg_split('#\,\;\|#', $str));

    //2
    $str = '2025-12-31 12:30:45';
    print_r(preg_split("#[\-\:\s]#", $str));

    //3
    $str = 'first.second.third.forth';
    print_r(preg_split("#\.#", $str, 3));
?>