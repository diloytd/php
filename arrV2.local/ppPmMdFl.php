<?php
//  //[[1, 2, 3, 4, 5], [1, 2, 3, 4, 5], [1, 2, 3, 4, 5]]
//  for($arr = []; $subArr = range(1,5); $arr[] = $subArr);
// if(count($arr) > 3) {
//     die();
// }
//  print_r($arr);

$arr = array_fill(0,3, range(1,5));
print_r($arr);

//[['x', 'x', 'x', 'x'], ['x', 'x', 'x', 'x'], ['x', 'x', 
//	'x', 'x']]
$arr2 = [];
for($i = 0; $i < 3; $i++) {
    for($j = 0; $j <=4; $j++) {
        $arr2[$i][$j] = "x";
    }
}
print_r($arr2);
echo "<hr>";
// // [
// 	[
// 		[1, 2, 3, 4, 5],
// 		[1, 2, 3, 4, 5],
// 	// ],

$arr = array_fill(0,3,array_fill(0,2, range(1,5)));
print_r($arr);

?>