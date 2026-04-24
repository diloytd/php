<!-- С помощью трех инпутов спросите у пользователя год, месяц и день. После отправки формы выведите на экран, сколько дней осталось от введенной даты до Нового Года. По заходу на страницу сделайте так, чтобы в инпутах стояла текущая дата.

 -->

 <!-- Вопрос!!!!!!! Почему без trim уезжает в инпуте в сторону? -->
<?php
    $year = trim(date('Y'));
    $month = date('m');
    $date = date('d')
?>
<form action="" method="GET">
    <input type="text" name="year" placeholder="year" value="
    <?=  trim($_GET['year'] ?? $year) ?>">
    <input type="text" name="month" placeholder="year" value="
    <?=  trim($_GET['month'] ?? $month)?>">
    <input type="text" name="date" placeholder="year" value="
    <?=  trim($_GET['date'] ?? $date) ?>">
    <input type="submit" value="check">
</form> 

<?php
    if(!empty($_GET)) {
    $newYear = strtotime("1 January next year");
    $dateOfUser = date("d.m.Y", mktime(0,0,0,$_GET['month'], $_GET['date'], $_GET['year']));
    $dateOfUserTimestamp = strtotime($dateOfUser);
    $dif = $newYear -$dateOfUserTimestamp;
    echo $dif / (24 * 60 * 60);
    }
?>