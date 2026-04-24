<?php

$place = [
	[
		'country' => 'country1',
		'city' =>    'city1',
	],
	[
		'country' => 'country2',
		'city' =>    'city2',
	],
	[
		'country' => 'country1',
		'city' =>    'city3',
	],
	[
		'country' => 'country1',
		'city' =>    'city4',
	],
	[
		'country' => 'country3',
		'city' =>    'city5',
	],
	[
		'country' => 'country2',
		'city' =>    'city6',
	],
	[
		'country' => 'country3',
		'city' =>    'city7',
	]
];
$groups = [];  

// // [
// 	'country1'=> [
// 		'city1', 'city3', 'city4',
// 	],
// 	'country2'=> [
// 		'city2', 'city6'
// 	],
// 	'country3'=> [
// 		'city7', 'city5'
// 	],
// ]
echo "<hr>";
echo "<hr>";
echo "<hr>";
foreach($place as $elem) {
    $i = 0;
    if(!isset($groups[$elem['country']])){
        $groups[$elem['country']] =[$elem['city']];
    }
    else {
         $groups[$elem['country']][] =$elem['city'];
    }
      
    
}
echo json_encode($groups, JSON_PRETTY_PRINT);

echo "<hr>";
echo "<hr>";
echo "<hr>";

//2
$dates = [
	[
		'date'  => '2019-12-29',
		'event' => 'name1'
	],
	[
		'date'  => '2019-12-31',
		'event' => 'name2'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name3'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name4'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name5'
	],
	[
		'date'  => '2019-12-31',
		'event' => 'name6'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name7'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name8'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name9'
	],
];

/* [
	'2019-12-29'=> ['name1', 'name3', 'name5', 
		'name7'], 
	'2019-12-30'=> ['name4', 'name8', 
		'name9'], 
	'2019-12-31'=> ['name2', 'name6'],
]*/
$events = [];
foreach($dates as $date) {
    $events[$date['date']][] = $date['event'];
};
echo json_encode($events,JSON_PRETTY_PRINT);

//3
$arr = [
	'2019-12-29'=> ['name1', 'name2', 'name3', 
		'name4'], 
	'2019-12-30'=> ['name5', 'name6', 
		'name7'], 
	'2019-12-31'=> ['name8', 'name9'],
];
$newArr = [];  
/*[
	[
		'date'  => '2019-12-29',
		'event' => 'name1'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name2'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name3'
	],
	[
		'date'  => '2019-12-29',
		'event' => 'name4'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name5'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name6'
	],
	[
		'date'  => '2019-12-30',
		'event' => 'name7'
	],*/
echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
foreach($arr as $key =>$elem){
    foreach($elem as $e)
    $newArr[]= ['date' => $key, 
    'event' => $e];
}
echo json_encode($newArr, JSON_PRETTY_PRINT);

