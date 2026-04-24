<!-- Напишите скрипт, который будет преобразовывать температуру из градусов Цельсия в градусы Фарингейта. Для этого сделайте инпут и кнопку -->
 <div>Преобразовывать температуру из градусов Цельсия в градусы Фарингейта.</div>
 <form method="GET">
<input type="text" name="temp" placeholder="введите температуру" 
value="<?php if(!empty($_GET['temp'])) {echo$_GET['temp']; } ?>">
<input type="submit">
</form>
<?php
    if(!empty($_GET['temp'])) {
        $faring = ( $_GET['temp']* 1.8) + 32;
        echo $faring;
    }
?>

<!-- 2 Напишите скрипт, который будет считать факториал числа. Само число вводится в инпут и после нажатия на кнопку пользователь должен увидеть результат. -->
<h2>факториал числа.</h2>
<form method="GET" action="">
    <input type="number" name="factor">
    <input type="submit">
</form>

<?php
    function fact($a){
        if($a <= 1) {
            return 1;
        }
       return $a * fact($a-1);
    }
    //echo "here is" . fact(5);
   
    if(!empty($_GET['factor'])) {
        $a = $_GET['factor'];
        
       echo fact($a);
    }
?>

<!-- Дан инпут и кнопка. В инпут вводится число. По нажатию на кнопку выведите список делителей этого числа. -->

<h2>делители числа.</h2>
<form method="GET" action="">
    <input type="number" name="devide">
    <input type="submit">
</form>

<?php
    $arr=[];
    $i=1;
    if(!empty($_GET['devide'])) {
        while($i <= $_GET['devide']){
        if($_GET['devide'] % $i == 0) {
            array_push($arr, $i);
        }
        $i++;
    }

    }
    
    print_r($arr);
     
?>


<!-- Даны 2 инпута и кнопка. В инпуты вводятся числа. По нажатию на кнопку выведите список общих делителей этих двух чисел. -->

 <h2>делители 2 чисел.</h2>
<form method="GET" action="">
    <input type="number" name="num1">
    <input type="number" name="num2">
    <input type="submit">
</form>

<?php
    $arr1=[];
    $j=1;
    if(!empty($_GET['num1']) || !empty($_GET['num2'])) {
        $min = min($_GET['num1'], $_GET['num2']);
        while($j <= $min){
        if($_GET['num1'] % $j == 0 and $_GET['num2'] % $j == 0) {
            array_push($arr1, $j);
        }
        $j++;
    }
    }
    print_r($arr1);
     
?>

<!-- Напишите скрипт, который будет находить корни квадратного уравнения. Для этого сделайте 3 инпута, в которые будут вводиться коэффициенты уравнения. -->

<!-- Даны 3 инпута. В них вводятся числа. Проверьте, что эти числа являются тройкой Пифагора: квадрат самого большого числа должен быть равен сумме квадратов двух остальных. -->

 <h2>Пифагор.</h2>
<form method="GET" action="">
    <input type="number" name="n1">
    <input type="number" name="n2">
    <input type="number" name="n3">
    <input type="submit">
</form>

<?php
$arr3 = [];
if(!empty($_GET['n1']) || !empty($_GET['n2']) || !empty($_GET['n3']) ) {
    $maxNum = max($_GET['n1'], $_GET['n2'],$_GET['n3'] );
    $minNum = min($_GET['n1'], $_GET['n2'],$_GET['n3'] );
    $sum = $_GET['n1'] + $_GET['n2'] + $_GET['n3'];
    $medium = $sum - $maxNum - $minNum;
        if(pow($maxNum,2) == (pow($minNum,2) + pow($medium,2))) {
            echo "yes";
        } else{
            echo "no";
        }

}
    
?>


<!-- Дан инпут и кнопка. В этот инпут вводится дата рождения в формате '01.12.1990'. По нажатию на кнопку выведите на экран сколько дней осталось до дня рождения пользователя. -->

<h2>дата рождения.</h2>
<form method="GET" action="">
    <input type="text" name="date" placeholder="d.m.y">
    <input type="submit">
</form>

<?php
if(!empty($_GET['date'])) {
    $birthday = $_GET['date'];
    $arr4= explode('.',$birthday);
    $secBirth = mktime(0,0,0, $arr4[1], $arr4[0]);
    $diffrence = $secBirth - time() ;
   //echo time() . "<br>";
   //echo $secBirth;
    if(time() > $secBirth) {
         echo "this work" . floor(($diffrence /(24 * 60  * 60)) + 365);
         
    } elseif(time() < $secBirth) {
        echo floor($diffrence /(24 * 60  * 60));
    }
}

?>

    <!-- // Дан текстареа и кнопка. В текстареа вводится текст. По нажатию на кнопку выведите количество слов и количество символов в тексте. -->
<h2>количество слов</h2>
<form action="" method="GET">
    <textarea name="text"></textarea>
    <input type="submit">
</form>

<?php
    if(!empty($_GET['text'])) {
    $word = preg_match_all('#[а-яА-ЯЁёA-Za-z]+#',$_GET['text']);
    $simbol = preg_match_all('#.#u',$_GET['text']);
    echo $word . '<br>';
    echo $simbol;
    }
?>

<!-- Дан текстареа и кнопка. В текстареа вводится текст. По нажатию на кнопку нужно посчитать процентное содержание каждого символа в тексте. -->
 <!-- Подсказка:
Разбей строку на символы (str_split).
Пройдись циклом по массиву символов.
Используй ассоциативный массив, где ключ — символ, значение — сколько раз встретился.
Для процента: (количество_символа / всего_символов) * 100. -->
<h2>Проуенты символов</h2>
<form action="" method="GET">
    <textarea name="percent"></textarea>
    <input type="submit">
</form>
<?php
$arr5 = [];
    if(!empty($_GET['percent'])) {
      $str = str_split($_GET['percent']);
      //print_r($str);
      $i = 0;
      $per = '';
      foreach($str as $elem) {
        if(empty($arr5[$elem])){
            $arr5[$elem] = 1;
        } else {
            $arr5[$elem] ++;
        }
      }
      foreach($arr5 as $key => $e) {
        $per .= ($e / count($arr5)) * 100 . ";";
        
        }

      
    }
    print_r($arr5) . "<br>";
   echo "here is $per";  

?>   

<!-- //    Даны 3 селекта и кнопка. Первый селект - это дни от 1 до 31, второй селект - это месяцы от января до декабря, а третий - это годы от 1990 до 2025. С помощью этих селектов можно выбрать дату. По нажатию на кнопку выведите на экран день недели, соответствующий этой дате.// -->
<?php
$months = [
    'Январь', 'Февраль', 'Март', 'Апрель',
    'Май', 'Июнь', 'Июль', 'Август',
    'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

$days = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];
?>
<h2>День недели</h2>
<form action="" method="GET">
    <select name="day">
        <?php for($i = 1; $i <= 31; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
    <select name='month'>
        <?php for($i = 1; $i <= 12; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
     <select name="year">
        <?php for($i = 1990; $i <= 2025; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
    <input type="submit">
</form>

<?php
 if(isset($_GET['day']) && isset($_GET['month']) && isset($_GET['year'])){
    $checkDay = date('N', mktime(0,0,0,(int)$_GET['month'],(int)$_GET['day'], (int)$_GET['year']));
    echo $days[$checkDay - 1];
 }
?>    


<!-- Сделайте скрипт-гороскоп. Внутри него хранится массив гороскопов на несколько дней вперед для каждого знака зодиака. По заходу на страницу спросите у пользователя дату рождения, определите его знак зодиака и выведите предсказание для этого знака зодиака на текущий день. -->

<?php
$zodiac = [
    'Овен'       => ['03.21', '04.20'],
    'Телец'      => ['04.21', '05.20'],
    'Близнецы'   => ['05.21', '06.20'],
    'Рак'        => ['06.21', '07.22'],
    'Лев'        => ['07.23', '08.22'],
    'Дева'       => ['08.23', '09.22'],
    'Весы'       => ['09.23', '10.22'],
    'Скорпион'   => ['10.23', '11.21'],
    'Стрелец'    => ['11.22', '12.21'],
    'Козерог'    => ['12.22', '01.19'],
    'Водолей'    => ['01.20', '02.18'],
    'Рыбы'       => ['02.19', '03.20']
];
$predictions = [
    'Овен'       => 'Сегодня вы полны энергии. Рискуйте!',
    'Телец'      => 'День для завершения старых дел. Не начинайте новое.',
    'Близнецы'   => 'Вас ждёт неожиданное сообщение.',
    'Рак'        => 'Побудьте сегодня с семьёй — это важно.',
    'Лев'        => 'Вас заметят начальство. Проявите себя.',
    'Дева'       => 'Лучший день для учёбы и планирования.',
    'Весы'       => 'Придётся делать трудный выбор.',
    'Скорпион'   => 'Старая проблема разрешится сама собой.',
    'Стрелец'    => 'Ждите приятных перемен в личной жизни.',
    'Козерог'    => 'Финансы пойдут вверх, но будьте экономны.',
    'Водолей'    => 'Друг попросит о помощи — не откажите.',
    'Рыбы'       => 'Творческий день. Займитесь хобби.'
];
?>

<h2>Гороскоп</h2>
<form action="" method="GET">
    <select name="dayBirth">
        <?php for($i = 1; $i <= 31; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
    <select name='monthBirth'>
        <?php for($i = 1; $i <= 12; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
     <select name="yearBirth">
        <?php for($i = 1945; $i <= 2025; $i++) {
            echo "<option>$i</option>";
        }?>
    </select>
    <input type="submit">
</form>

<?php
//$yourZodiak = '';
 if(isset($_GET['dayBirth']) && isset($_GET['monthBirth']) && isset($_GET['yearBirth'])){
    $str = sprintf("%02d.%02d", $_GET['monthBirth'], $_GET['dayBirth']);
    $yourZodiak = '';

   foreach($zodiac as $key => $elem) {
    $start = $elem[0];
    $end = $elem[1];
    if ($start > $end) {
    // Знак переходит через год
    // Дата должна быть >= начала ИЛИ <= конца
    if ($str >= $start || $str <= $end) {
        $yourZodiak = $key;
    }
}
        elseif($str >= $start && $str <= $end) {
             $yourZodiak = $key;
             break;
        }
    }
     print_r ($yourZodiak . ":" . $predictions[$yourZodiak]);
 }
?> 




