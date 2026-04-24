<?php
echo "<hr>";
// $arr = [
//     [
//         'name'   => 'user1',
//         'age'    => 30,
//         'salary' => 1000,
//     ],
//     [
//         'name'   => 'user2',
//         'age'    => 31,
//         'salary' => 2000,
//     ],
//     [
//         'name'   => 'user3',
//         'age'    => 32,
//         'salary' => 3000,
//     ],
// ];
// foreach ($arr as $elem) {
//     echo "<table>";
//     foreach ($elem as $key => $e) {
//         echo "<th>$key $e</th>";
//     }
//     echo "</table>";
//}
	$arr2 = [
		'group1'  => ['user11', 'user12', 'user13', 'user43'],
		'group2'  => ['user21', 'user22', 'user23'],
		'group3'  => ['user31', 'user32', 'user33'],
		'group4'  => ['user41', 'user42', 'user43'],
		'group5'  => ['user51', 'user52'],
	];
    
    // С помощью двух вложенных циклов выведите элементы этого массива в формате имя группы - имя юзера.
echo "<hr>";
echo "<hr>";
foreach($arr2 as $key => $elem) {
    foreach($elem as $e) {
        echo "$key : $e <br>"; 
    }

}
