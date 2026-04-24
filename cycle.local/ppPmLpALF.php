<?php 
    //1
    $arr = ['a', 'b', 'c', 'd', 'e'];
      for($i = 0; $i < count($arr); $i++) {
        echo $arr[$i];
    }

    //2
         for($i = 0; $i < count($arr); $i++) {
            if( $i == count($arr) -1 ) {
                break;
            }
        echo $arr[$i];
    }

    //3
    for($i = 0; $i < (count($arr)/2 ); $i++) {
         echo $arr[$i];
    }
    
?>