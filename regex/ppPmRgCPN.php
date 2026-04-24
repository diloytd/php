<?php
    //1
    $arr = [
		'31-12-2025',
		'30-11-1995',
		'29-10-1990',
	];

    $reg = "#(\d{2})-(\d{2})-(?|19(9\d)|20(\d\d))#";
    foreach($arr as $elem) {
        preg_match($reg, $elem, $res[]);
    }
    var_dump($res);
?>