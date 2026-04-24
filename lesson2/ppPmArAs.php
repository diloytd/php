<?php 
    //1
        $user = [
            'name' => 'Alice',
            'surname' => 'Lloyt',
            'patronymic' => NULL
        ];
        echo $user['name'], "\n";
        echo $user['surname'];
        echo $user['patronymic'];

     //2
        $days = [
            "Sunday" => 1,
            "Monday" => 2,
            "Tuesday" => 3,
            "Wednesday" => 4,
            "Thursday" => 5,
            "Friday" => 6,
            "Saturday" => 7
];

    foreach ($days as $day => $num) {
        echo "$day : $num <br>";
    }
?>