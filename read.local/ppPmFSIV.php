<?php
$days = [
    'Понедельник',
    'Вторник',
    'Среда',
    'Четверг',
    'Пятница',
    'Суббота',
    'Воскресенье'
];
?>

<form action="" method="GET">
    <select name="day">
    <?php 
        foreach($days as $day) {
    ?>
     <option value=<?= $day ?>><?= $day ?> </option>";
     <?php } ?>
        </select>
    <input type="submit">    
</form>
<?php
if(!empty($_GET['day'])){
echo ($_GET['day']);
}else {
    echo "nothing";
}

?>