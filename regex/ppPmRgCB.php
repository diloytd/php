<?php
    //1
    	$str = 'aa aba abba abbba abbbba abbbbba';
/*Напишите регулярку, которая найдет строки 'abba', /'abbba', 'abbbba' и только их.*/

echo preg_replace("/ab{2,4}a/", "!", $str);

//2
$str2 = 'aa aba abba abbba abbbba abbbbba';
/*Напишите регулярку, которая найдет строки вида 'aba', в которых 'b' встречается менее трех раз (включительно). */

echo preg_replace("/ab{1,3}a/", "!", $str2);

//3
$str3 = 'aa aba abba abbba abbbba abbbbba';
echo preg_replace("/ab{4,}a/", "!", $str3);

?>