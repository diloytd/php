<?php 
        //1
        $arr = [1,2,3,4,5];
        $sum;
        if(count($arr) > 3 ) {
           for ($i = 0; $i < count($arr)-1; $i++) {
                 $sum += $arr[$i];
                
           }
          echo "Сумма: $sum";} 
           else {
            echo 'too short array';
           }
?>