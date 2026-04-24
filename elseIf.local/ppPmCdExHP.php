<?php 
    $min = 30;
   echo match(true){
    $min > 0 and $min <= 19 => "1",
    $min >= 20 and $min <= 39 => "2",
    $min >= 40 and $min <= 60  => "3"
    
   }
?>