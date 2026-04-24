<?php

//echo($_GET['num']);

//2
//echo(pow((int)$_GET['num'],2));

//3
//echo(array_sum($_GET));

//4
// if($_GET['num'] ==1) {
//     echo 'hello';
// } elseif($_GET['num'] == 2) {
//     echo 'bye';
// } else  {
//     echo "'don't know what to say";
// }

//5
$arr = ['a', 'b', 'c', 'd', 'e'];
for($i = 0; $i <count($arr); $i++){
    if($i == $_GET['num'])
   echo $arr[$_GET['num']];
}

?>