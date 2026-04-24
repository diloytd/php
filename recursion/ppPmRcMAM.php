<?php
    //1
    $arr = [1, [2, 7, 8], [3, 4], [5, [6, 7]]];

    function getSquare ($arr) {
        for($i = 0; $i < count($arr); $i++) {
            if(is_array($arr[$i])) {
                $arr[$i] = pow($arr[$i], 2);
                getSquare($arr[$i]);
            }
             $arr[$i] = pow($arr[$i], 2);
        }
    }
?>