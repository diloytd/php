<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?num1=1">ссылка1</a>
     <a href="?num2=2">ссылка2</a>
      <a href="?num3=3">ссылка3</a>
</body>
</html> -->


<?php
  //var_dump($_GET['num1'])

//   Сформируйте в цикле 10 ссылок. Пусть каждая ссылка передает свое число. Сделайте так, чтобы по нажатию на ссылку на экран выводилось ее число.

// $i = 1;
// while ($i <=10) {
//     echo "<a href=\"?num=$i\">$i </a>";
//     $i++;
// }
// var_dump($_GET['num']);
// ?>
<!-- Сделайте так, чтобы с помощью GET запроса можно было вывести любой элемент этого массива. Для этого с помощью цикла foreach сделайте ссылку для каждого элемента массива. -->

<?php
$arr = ['a', 'b', 'c', 'd', 'e'];

foreach($arr as $key => $elem) {
    echo "<a href=\"?key=$elem\">$key</a> <br>";
    
}
if(!empty($_GET['key'])) {
        echo "<h1> {$_GET['key']} </h1>";
    }

?>    