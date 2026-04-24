<?php
    //1
    $str = 'a1a a2a a3a a4a a5a aba aca';
    echo preg_replace("#a\da#", "!", $str);

    //2
    $str2 = 'a1a a22a a333a a4444a a55555a aba aca';
    echo preg_replace("#a\d+a#", "!", $str2);

    //3
    $str3 = 'aa a1a a22a a333a a4444a a55555a aba aca';
    echo preg_replace("#a\d*a#", "!", $str3);

    //4
    $str4 = 'avb a1b a2b a3b a4b a5b abb acb';
    echo preg_replace("#a\Db#", "!", $str);

    //5
    $str5 = 'ave a#b a2b a$b a4b a5b a-b acb';
    echo preg_replace("#a\Wb#", "!", $str);

    //6
    $str6 = 'ave a#a a2a a$a a4a a5a a-a aca';
    echo preg_replace("/\s+/", "!", $str6);
?>