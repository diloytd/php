<?php
///////////////ppPmFmDGEG.php//////////////////
$sum = 0;
    foreach($_GET as $key => &$elem) {
         $elem = (int) $elem;
        $sum += $elem;
    }
echo "SUM: $sum";  



////////////////ppPmFmDGEP////////////////
//1
var_dump($_POST);

//2
$pass = '12345';

foreach($_POST as $key => $elem) {
    if($_POST[$key] === $pass) {
        echo "ok";
    } else {
        echo "error";
    }
}

//3
$birthday = [];
$days = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
foreach ($_POST as $key => &$value) {
    $birthday[] = $value;
};
unset($value);

$day =  date("N", mktime(0, 0, 0, $birthday[1], $birthday[0], $birthday[2]));

foreach ($days as $key => $elem) {
    if ($key == $day - 1) {
        echo $elem;
    }
}
?>