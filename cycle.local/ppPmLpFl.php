<?php 
    //1
    $arr = ['a', 'c', 'e', 'd', 'c'];
    $flag = false;
    foreach($arr as $elem) {
        if($elem == 'c') {
            $flag = true;
           break;
    }}
    if($flag == true){
        echo "+++";
    }
    else {
        echo "---";
    };

    //2
    /* Напишите код, который будет проверять число на то, простое оно или нет. Простое число делится только на единицу и на само себя, и не делится на другие числа.*/

    // $num = 5;
    
    // $flag2 = false;
    // if( $num % 1 == 0 && $num % $num == 0 && ($num % 2 !==0 || $num % 3 !==0) ){
    //     $flag2 = true;
    //  }
    //  else {$flag = false;}
?>