<?php
    //1

    /* [
	'country1'=> [
		'city1', 'city3', 'city4',
	],
	'country2'=> [
		'city2', 'city6'
	],
	'country3'=> [
		'city7', 'city5'
	],
]*/
  $countries =   [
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
	],
];
$sortCountry = [];
foreach($countries as $country) {
    
    if($country['country'] == 'country1' ) {
        echo $sortCountry[$country['country']][] = $country['city'];
    }
    elseif($country['country'] == 'country2' ) {
        echo $sortCountry[$country['country']][] = $country['city'];
    }elseif ($country['country'] == 'country3' ) {
        echo $sortCountry[$country['country']][] = $country['city'];
    }
    
}
var_dump($sortCountry);

///2
/*[
	'2019-12-29'=> ['name1', 'name3', 'name5', 'name7'],
	'2019-12-30'=> ['name4', 'name8', 'name9'],
	'2019-12-31'=> ['name2', 'name6'],
] */
$arr2 = [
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


$sortArr = [];
    foreach($arr2 as $dates) {
        if($dates['date'] == '2019-12-29' ) {
            $sortArr[$dates['date']][] = $dates['event'];
        }
        elseif($dates['date'] == '2019-12-30') {
            $sortArr[$dates['date']][] = $dates['event'];
        }
        elseif($dates['date'] == '2019-12-31') {
            $sortArr[$dates['date']][] = $dates['event'];
        }
    }
var_dump($sortArr);



///3
$arr3 = [
	'2019-12-29'=> ['name1', 'name2', 'name3', 'name4'],
	'2019-12-30'=> ['name5', 'name6', 'name7'],
	'2019-12-31'=> ['name8', 'name9'],
];
$newArr = [];
  foreach($arr3 as $key => $elem) {
         foreach ($elem as $e){
          $newArr[]= ['date' => $key, 'event' => $e];
         }}
?>

