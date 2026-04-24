<?php
///1
if(is_dir('images')) {
    $dir = array_diff(scandir('images'), ['..', '.']);
    foreach($dir as $e) {
        echo "<p> $e </p><br>";
    }
};
///2
$dir = 'dir';
if(is_dir($dir)) {
    $arr = array_diff(scandir($dir), ['..', '.']);
    foreach($arr as $file) {
        $path = $dir . '/' . $file;
        if(is_file($path)) {
            echo "<p>" . file_get_contents($path) .  "</p><br>";
        }
    }
};
///3 Дана папка. Запишите в конец каждого файла этой папки текущий момент времени.
if(is_dir($dir)) {
    $files = array_diff(scandir($dir), ['..', '.']);
    foreach($files as $file) {
        if(is_file($file)) {
            $content = file_get_contents($dir."/".$file);
            file_put_contents($dir."/".$file, $content . date('H:i:s') );
        }
    }
}
?>