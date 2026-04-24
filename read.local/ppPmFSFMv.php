<!-- Пусть в корне вашего сайта лежит файл file.txt. Пусть также в корне вашего сайта лежит папка dir. Переместите файл в эту папку. -->

<?php
mkdir('dir');
file_put_contents("file.txt", "test");
rename("file.txt", "dir/file.txt");
?>

<!-- Пусть в корне вашего сайта лежит папка dir1, а в ней файл file.txt. Пусть также в корне вашего сайта лежит папка dir2. Переместите файл в эту папку. -->

<?php
mkdir('dir1');
mkdir('dir2');
file_put_contents('file1.txt', "text");
rename("file1.txt", "dir1/file1.txt");
//rename("file1.txt", "./file1.txt");
rename("dir1/file1.txt", "dir2/file1.txt");
?>