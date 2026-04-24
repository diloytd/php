<?php 
    /*
    	if (isset($user['name'])) {
		$res = $user['name'];
	} elseif (isset($user['surname'])) {
		$res = $user['surname'];
	} else {
		$res = '';
	}
    */

    echo $user['name'] ?? $user['surname'] ??  '';
?>