<!-- Проверьте, лежит ли в корне вашего сайта файл file.txt.
Проверьте, лежит ли в корне вашего сайта файл file.txt. Если нет - создайте его и запишите в него текст '!'.
Проверьте, лежит ли в корне вашего сайта файл message.txt. Если такой файл есть - выведите текст этого файла на экран.
 -->
<?php

echo '<br>';
file_put_contents('message.txt', 'текст этого файла');
echo file_exists('file.txt') ? "yes" : "doen't exist";
echo '<br>';
/////2
if(!file_exists('file.txt')) {
    file_put_contents('file.txt', '!');
}
//////3
if(file_exists('message.txt')) {
    echo file_get_contents('message.txt');
} else {
    file_put_contents('message.txt', 'текст этого файла');
}

?>