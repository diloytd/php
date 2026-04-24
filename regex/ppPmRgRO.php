<?php
    //1
    $str = 'aa aba abba abbba abca abea';
    echo preg_replace("#ab+a#", "!", $str);
    //2
    echo preg_replace("#ab*a#", "!", $str);
    //3
    echo preg_replace("#ab?a#", "!", $str);
    //4Напишите регулярку, которая найдет строки 'aa', 'aba', 'abba', 'abbba', не захватив 'abca' и 'abea'.
    echo preg_replace("#ab*a#", "!", $str)
?>