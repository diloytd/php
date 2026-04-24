<?php 
    //1
    $arr = ['a', 'b', 'c'];
    echo $arr[0], $arr[1], $arr[2];

    //2
   $arr2 = ['a', 'b', 'c', 'd', 'e'];
    $str = '';
    foreach ($arr2 as $letter) {
        if ($letter == end($arr2)){
            $str .= "$letter ";
            break;
        }
       $str .= "$letter + ";
       
    }
    echo $str;

    //3
    $arr3 = [1, 2, 3, 4, 5];
    $sum= 0;
    foreach ($arr3 as $num) {
      $sum += $num;
  }
    echo $sum;

    //4
    $arr = [2, 5, 3, 9];
    $multi1 = $arr[0] * $arr[1];
    $multi2 = $arr[2] * $arr[3];
    $res = $multi1 + $multi2;
    echo $res;

?>