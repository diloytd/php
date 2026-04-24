<?php
    //1
    //Определите, есть ли в строке 3 цифры подряд.
    echo preg_match("#\d{3}#", "123 123");

    //2
    //Определите, начинается ли переданная строка с http.
    echo preg_match("#^http$#", "https/mail.");

    //3
    //Определите, начинается ли переданная строка с http или с https.
    echo preg_match("#^(https|http)#", "http://");

    //4
    /*Определите, заканчивается ли переданная строка расширением txt, html или php.*/
    echo preg_match("#(txt|html|php)$#", "ppPmRgSCh.php");

    //5
    /*Определите, заканчивается ли переданная строка расширением jpg или jpeg.*/
    echo preg_match("#(jpg|jpeg)$#", "spring.pgn");
?>