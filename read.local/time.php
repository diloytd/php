<?php

function minutesToDay($date) {
   $now = time();
    $datetoSec = strtotime($date);
    $diff = $datetoSec - $now;
   return floor($diff /  60);
}
$s = "29.08.2026";
$res =  minutesToDay($s);
echo $res;
?>