<?php
    //1
    function func() {
        echo "diana";
    }

    //2
    function sum() {
        $sum = 0;
        for($i = 1; $i <=100; $i++){
            $sum += $i;
        }
        echo $sum;
    }

    sum()
?>