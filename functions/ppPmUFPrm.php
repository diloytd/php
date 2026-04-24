<?php
    //1
    /*Сделайте функцию, которая параметром будет принимать число и возвращать массив его делителей.*/ 

    function getDivider($num) {
        $arr = [];
        for($i = 1; $i <= $num; $i++) {
            if($num % $i == 0) {
                array_push($arr, $i);
            }
        }
        return $arr;
    }

    //2
    /*Сделайте функцию, которая параметром будет принимать два числа и возвращать массив их общих делителей.*/

    function getDrivers ($num1, $num2) {
        $arr = [];
        $res1  = getDivider($num1);
        $res2 = getDivider($num2);
        $getCommonNum = array_intersect($res1, $res2);
        array_push($arr, $getCommonNum);
        return $arr;
}

    //3
    /*Сделайте функцию, которая параметром будет принимать число и возвращать сумму его цифр. */

     function getSum($num) {
        $num = str_split((string)$num);
        $sum = 0;
        foreach($num as $elem){
            $sum += $elem;
        }
        return $sum;
        
     }  

     //4
     /*Сделайте функцию, которая вернет текущий день недели словом. */

     function getCurrentDay() {
        $time = mktime(0,0,0);
        $date = date("w", $time);
        return $date;
     }


     //5
     /*Сделайте функцию, которая параметром будет получать дату, а возвращать день недели словом, соответствующий этой дате. */

   function getCurrentDayWord($date) {
        $currentDay = "";
        $daysOfWeek = [
            'воскресенье',
            'понедельник',
            'вторник', 
            'среда',
            'четверг',
            'пятница',
            'суббота'
            
    ];
    $time = strtotime($date);
        $day = date('N', $time);
         foreach($daysOfWeek as $i => $el) {
             if ($i == $day){
                $currentDay .= $el;
             }
         }
         return $currentDay;
 }
 
 echo getCurrentDayWord("25.12.2025");
	
 //6
 /**Сделайте функцию, которая параметром будет принимать секунды, а возвращать количество суток, соответствующих этим секундам. */

 function getSec($sec) {
    $day = (60 * 60 * 24) / $sec;
    return $day;
 }

 //7
 //Сделайте функцию, которая параметром будет год и проверять, високосный он или нет.

 function checkYear($year) {
    $getYear = strtotime("$year-01-01");
    $date = date('L', $getYear);
     return $date;
 }

 //8
 /**Сделайте функцию, которая параметром будет принимать число и проверять, простое оно или нет. */

 function checkNum($num) {
    for($i = 2; $i < $num; $i++) {
        if($num % $i == 0) {
            return false;
        }
    }
return true;
 }
?>