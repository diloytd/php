<?php 
    //1
    $arr = [1, 2, 3, 4, 5];
    foreach ($arr as $elem) {
        if($elem % 2 == 1) {
            echo $elem . ",";
        }
    }

    //2
    $arr2 = [2, 5, 9, 15, 1, 4];
    foreach ($arr2 as $elem) {
        if ($elem > 3 && $elem < 10) {
            echo $elem;
        }
    }

    //3
    $arr3 = [-2, 5, -9, 15, -1, 4];
    $sum = 0;
    foreach ($arr3 as $elem) {
        if ($elem > 0) {
            $sum += $elem;
        }
    }
    echo $sum;
    
    //4
    $arr4 = [10, 20, 30, 50, 235, 3000];
    foreach($arr4 as $elem){
        $elem = (string)$elem;
        if($elem[0] == 1 || $elem[0] == 2 || $elem[0] == 5 ) {
            echo $elem . ";" . "<br>";
        }
    }

    //5
   $days = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];
    foreach($days as $day) {
     if($day === 'Суббота' || $day === 'Воскресенье'){
        echo  "<i>" . "$day " . "</i>" ;
    } else {
        echo  "$day " ; 
    }
   }

   //6
   foreach($days as $i => $day) {
    $i = $i + 1;
     if(date('w') == $i){
        echo "<i>" . $day . "</i>";
   }}
?>