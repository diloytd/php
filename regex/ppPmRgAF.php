<?php
    //1
    $array = ['apple', 'banana', 'cherry', 'date', 'fig'];
    print_r(preg_grep("#^b#", $array));

    //2
    $arr = ['error404', 'success', 'warning', 'info', 
		'error500'];
     print_r(preg_grep("#error[0-9]{3}#", $arr));  

     //3
    $arr = ['123', '45.6', '78', '9.0', 'text'];
     print_r(preg_grep("#([a-z]+)|(\.)#", $arr, PREG_GREP_INVERT));

    //4
     $arr = [
		'user1@example.com',
		'invalid',
		'user2@test.org',
		'not-email'
	];
   print_r(preg_grep("#[a-z0-9]+\@[a-z]+\.[a-z]+#", $arr))
     
     
?>