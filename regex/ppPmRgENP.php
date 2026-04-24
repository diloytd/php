<?php
    //1
 $str = '12:59:59 10:59:10 09:45:09';
     preg_match_all("#(?<hour>\d{2}):(?<minute>\d{2}):(?<second>\d{2})#", $str, $res, PREG_SET_ORDER);
     
     $arr =[];
     for($i = 0; $i < count($res); $i++) {
            if( $res[$i]['hour'] == $res[$i]['second']) {
     		$arr = [
                $arr[] =  $res[$i]['hour'],
     			$arr[] =  $res[$i]['minute'],
     			$arr[] =  $res[$i]['second'],
            ];	
     			
     	}
     }
?>