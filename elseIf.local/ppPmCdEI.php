<?php 
    //1
      $day = 45;
    if($day >= 1 and $day <= 10) {
        echo 'first';
    }
    elseif($day >= 11 and $day <= 20) {
        echo 'second';
    }
    elseif($day >= 21 and $day <= 30) {
        echo 'third';
    }
    else {
       echo "invalid day";
    }
?>