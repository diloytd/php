<?php
$str = 'x[]z x{}z x.z x()z';
echo preg_replace("/x[\[\]{}()]+z/", "!", $str);

//2
$str2 = '[abc] {abc} abc (abc) [abc]';
/**Напишите регулярку, которая найдет строки в любых скобках и заменят их на '!'. */

echo preg_replace("#[\[{(]abc[\]})]#", "!", $str2);
?>