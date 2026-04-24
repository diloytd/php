<?php 
    //1
    for ($i = 0; $i <= 100; $i++) {
        echo $i . "<br>";
    }

    //2

    //3
    for($i = 1; $i <= 100; $i++) {
        echo $i % 2 == 0 ? $i : null; 
    }

    //4
     for($i = 1; $i <= 100; $i++) {
        echo $i % 2 == 1 ? $i : null; 
    }

    //5
    for ($i = 100; $i >= 0; $i--) {
        echo $i . "<br>";
    }
?>