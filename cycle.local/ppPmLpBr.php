<?php 
    //1
    $arr= [1,3,5,0,6,9];
    foreach($arr as $num) {
        if($num == 0) {
            echo $num;
            break;
        }
        echo $num;
    }

    //2
    //3
    $arr3 = [2,4,6,-3,-9, 3];
    foreach($arr3 as $i => $num) {
        if($num == 3) {
            echo $i;
            break;
        }
    }

    //4
    $sum4 = 0;
    $i4 = 1;
    while ($sum4 <= 100){
        $sum4 += $i4;
        $i4++;
    }
    echo $i4;
?>