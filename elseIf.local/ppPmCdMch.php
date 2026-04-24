<?php 
    $num = 3;
    $season = match($num){
        1 => "winter",
        2 => "spring",
        3 => "summer",
        4 => "autumn",
        default => "wrong var"
    };
echo $season;
?>