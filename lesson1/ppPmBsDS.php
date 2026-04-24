<?php
    //1
    $str = '12345';
    $sum = 0;
    for ($i = 0; $i < strlen($str); $i++) {
    $sum += $str[$i];
}

echo $sum;
?>