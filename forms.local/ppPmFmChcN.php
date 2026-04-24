<form action="" method="GET">
    <input type="hidden" name="flag" value="0">
    <input type="checkbox" name="flag" value="1">
    <span>Вам 18 лет?</span>
    <input type="submit">
</form>

<?php
var_dump($_GET);
    if (!empty($_GET)) { // если форма была отправлена
		if ($_GET['flag'] == "1") { // если флажок отмечен
			echo 'входите';
		} else {
			echo 'подрастите';
		}
	}


   
    /*
Просто запомни ОДНУ ФОРМУ:

html
<!-- ШАБЛОН ДЛЯ ВСЕХ ЧЕКБОКСОВ -->
<form>
    <input type="hidden" name="form_id" value="1"> <!-- Свидетель -->
    <input type="checkbox" name="agree"> Согласен <!-- Чекбокс -->
    <button>Отправить</button>
</form>
php
<!-- ШАБЛОН ОБРАБОТКИ -->
<?php
if (isset($_GET['form_id'])) {
    $checked = isset($_GET['agree']);
    // $checked = true (галочка есть)
    // $checked = false (галочки нет)
}
?>
?>
*/