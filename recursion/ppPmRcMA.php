<?php
    //1
 $arr = [1, 2, 3, [4, 5, [6, 7]], [8, [9, 10]]];
    function getNumber($arr) {
        foreach($arr as $elem) {
            if(is_array($elem)) {
                getNumber($elem);
            }
            else {
                echo $elem;
            }
        }
    }
    getNumber($arr);
?>