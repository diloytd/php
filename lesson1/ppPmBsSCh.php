<?php
    //1
        	$str = 'abcde';
            echo $str[0], $str[2], $str[4];
            
    //2
            echo $str[-1];
           
    //3
            $strrev = '';
            for($i = strlen($str) -1 ; $i >= 0 ; $i--) {
                $strrev .= $str[$i];
            };
            echo $strrev;   
    
    //4
           $num = 3;
           echo $str[$num];
?>