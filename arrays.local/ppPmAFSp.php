<?php
    //1
    $arr = [1, 2, 3, 4, 5];
    //[1,4,5]
    $res = array_splice($arr, 1,2);
    var_dump($arr);


    //2
    $arr2 = [1, 2, 3, 4, 5];
    $res2 = array_splice($arr2, 1, 3 );
    var_dump($res2);

    //3
    $arr3 = [1, 2, 3, 4, 5];
    //[1, 2, 3, 'a', 'b', 'c', 4, 5]
    $arr31 = array_splice($arr3, 3, 0, ['a', 'b', 'c']);
    var_dump($arr3);

    //4
    $arr4 = [1, 2, 3, 4, 5];
    //[1, 'a', 'b', 2, 3, 4, 'c',  5, 'e']
    $arr41 = array_splice($arr4, 1,0, ['a', 'b']);
    $arr42 = array_splice($arr4, 3,0, ['c']);
    var_dump($arr4);
?>