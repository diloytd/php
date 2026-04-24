<?php
/*Дана дата в формате 2025-12-31. С помощью функции strtotime и функции date преобразуйте ее в формат 31-12-2025. */

$date = strtotime("2025-12-31");
$newDate = date('d-m-Y', $date);
echo $newDate;

//2
/*Получите дату следующего понедельника в формате месяц.день.год.*/
  $monday = strtotime("next Monday");
  echo date('m.d.Y', $monday);

  //3
  /*Получите дату первого числа следующего месяца в формате месяц.день.год. */

  $firstDate = strtotime("first day of next month");
  echo date('m.d.Y', $firstDate);

  //4
  /*Дана дата '2023-12-25'. Узнайте, какой день недели был в эту дату.

 */
    $date4 = strtotime('2023-12-25');
  echo date('w', $date4);
?>