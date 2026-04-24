<!-- Пусть в корне вашего сайта лежит папка dir, а в ней какие-то текстовые файлы. Выведите на экран столбец имен этих файлов. -->

<?php
mkdir('dir');
for ($i = 2021; $i <= 2026; $i++) {
    file_put_contents("dir/$i.txt", $i);
}
if (count(scandir('dir')) > 2) {
    $arr = array_diff(scandir('dir'), ['..', '.']);
    foreach ($arr as $e) {
        echo "<li> <ul> $e</ul></li>";
    }
}

///2
//Пусть в корне вашего сайта лежит папка dir, а в ней какие-то текстовые файлы. Переберите эти файлы циклом и выведите их тексты в браузер.
if (count(scandir('dir')) > 2) {
    $arr = array_diff(scandir('dir'), ['..', '.']);

    for ($i = 2; $i <= count($arr); $i++) {
        $a = file_get_contents("dir/" . $arr[$i]);
         echo "<p>" . $a . "<p> <br>";
    }
}

//Пусть в корне вашего сайта лежит папка dir, а в ней какие-то текстовые файлы. Переберите эти файлы циклом, откройте каждый из них и запишите в конец восклицательный знак.

if(count(scandir('dir')) > 2) {
    $arr = array_diff(scandir('dir'), ['..', '.']);
    
    foreach($arr as $key => $elem) {
        $content = file_get_contents("dir/".$elem);
        file_put_contents("dir/".$elem,$content."!");
    }
    
}
?>