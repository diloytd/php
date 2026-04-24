<!-- /*Сделайте форму с тремя инпутами. Пусть в эти инпуты вводятся числа. После отправки формы выведите на экран сумму этих чисел.*/ -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="./result.php" method="GET">
        <input name="1_btn" type="number" placeholder="num_1 ">
        <input name="2_btn" type="number" placeholder="num_2 ">
        <input name="3_btn" type="number" placeholder="num_3 ">
        <button type="submit" name="btn" value="отправить"> send </button>
     </form>
</body>
</html>
<?php

?>