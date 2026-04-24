<?php
setcookie('name', 'test');
if(!$_COOKIE['str']) {
setcookie('str', 'aaa');
$_COOKIE['str'] = 'aaa';
}
//var_dump($_COOKIE['str']);
if(!isset($_COOKIE['time'])) {
setcookie('time', time());
$_COOKIE['time'] = time();
} else {
$dif = floor((time() - $_COOKIE['time']));
echo "прошло " . floor($dif / 60) . " мин";
};
if(!isset($_COOKIE['month'])) {
    setcookie('month', 'test1', time() + 60 * 60 * 24 * 30);
    $_COOKIE['month'] = 'test1';
}
if(!isset($_COOKIE['year'])) {
    setcookie('year', 'test2', time() + 60 * 60 * 24 * 30 * 12);
    $_COOKIE['year'] = 'test2';
}
if(!isset($_COOKIE['10year'])) {
    setcookie('10year', 'test3', time() + 60 * 60 * 24 * 30 * 12 * 10);
    $_COOKIE['10year'] = 'test3';
}
if(isset($_COOKIE['10year'])) {
setcookie('10year', '', time());
unset($_COOKIE['10year']);
}

    include "ppPmCkInr2.php";
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
</body>
</html>