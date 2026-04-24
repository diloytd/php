<!-- Пусть у вас есть файл, в котором записано некоторое число. Откройте этот файл, возведите число в квадрат и запишите обратно в файл. -->

<?php

$sum = file_get_contents("sum.txt");
file_put_contents("sum.txt", pow($sum, 2))
?>

<!-- Пусть в корне вашего сайта лежит файл count.txt. Изначально в нем записано число 0. Сделайте так, чтобы при обновлении страницы наш скрипт каждый раз увеличивал это число на 1. To есть у нас получится счетчик обновления страницы в виде файла. -->

<?php
file_put_contents("count.txt", 0);
    if(!isset($_SESSION['count'])) {
        $_SESSION['count'] = 1;
    }
    else {
        $_SESSION['count'] ++;
    }
    $num = file_get_contents("count.txt");
    echo file_put_contents("count.txt", $_SESSION['count']);
?>

<!-- Пусть в корне вашего сайта лежат файлы 1.txt, 2.txt и 3.txt. Вручную сделайте массив с именами этих файлов. Переберите его циклом, прочитайте содержимое каждого из файлов, слейте его в одну строку и запишите в новый файл new.txt. Изначально этого файла не должно быть. -->

<?php
$str = '';
for($i = 1; $i <= 3; $i++) {
    file_put_contents("{$i}.txt", $i+5);
}
for($i = 1; $i <= 3; $i++) {
    $content = file_get_contents("{$i}.txt");
    $str .= $content;
}
file_put_contents('new.txt', $str);
?>