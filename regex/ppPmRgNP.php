<?php
    //1
    $str = '12:59:59';
    echo preg_match('#(?<hour>\d{2}):(?<minute>\d{2}):(?<second>\d{2})#', $str, $arr );
    print_r($arr);

    //Напишите функцию, которая в массиве с результатом удалит все нумерованные карманы, оставив только именованные.

       for($i = 0; $i < count($arr); $i++) {
    	if(is_numeric($i)) {
    		unset($arr[$i]);
    	}
    }
    
print_r($arr);
?>