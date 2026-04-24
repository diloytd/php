<?php
    //1
    $arr = ['3'=>'a', '2'=>'d', '1'=>'c', '5'=>'e', '4'=>'b'];
    asort($arr);

    //2
    $arr2 = [10, 2, 35, 4, 15];
    rsort($arr2);
    print_r($arr2);

    //3
    $arr3 = ['z'=>'a', 'y'=>'d', 'x'=>'c', 'w'=>'b'];
    ksort($arr3);
    print_r($arr3);

    //4
    $arr4 = ['a'=>1, 'c'=>3, 'b'=>2, 'e'=>5, 'd'=>4];
    krsort($arr4);

    //5
    $arr5 = ['a'=>5, 'b'=>2, 'c'=>4, 'd'=>1, 'e'=>3];
    asort($arr5);

    //6
    $arr6 = ['a'=>10, 'b'=>40, 'c'=>20, 'd'=>30];
    arsort($arr6);

    //7
    $arr7 = ['img12.png', 'img10.png', 'img2.png', 'img1.png'];
    natsort($arr7);

    //8
    	$arr8 = ['IMG12.png', 'img10.png', 'img2.png', 'IMG1.png'];
        natcasesort($arr8);
?>