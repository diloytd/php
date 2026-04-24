<?php
    //1
    echo round(sqrt(379),1);
    echo round(sqrt(379),2);
    echo round(sqrt(379),3);

    //2
    $num = sqrt(587);
    $sqrtResults = [
        "floor" => floor($num),
        "ceil" =>ceil($num)
    ];
    echo $sqrtResults;
?>