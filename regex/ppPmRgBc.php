<?php
    //1
     $str = 'a\\b c\\d e\\f';
     echo preg_replace("#\w\\\\\w#", "!", $str);

     //2
     $str2 = 'a\\b c\\\\d e\\\\\\f';
     echo preg_replace("#\w\\\\+\w#", "!", $str2);
?>