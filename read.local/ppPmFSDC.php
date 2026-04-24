<?php
//1
mkdir("dir_ppPmFSDC");
//2
$folders = [
    'documents',
    'images',
    'videos',
    'music',
    'downloads',
    'projects',
    'backup',
    'temp'
];
foreach($folders as $e) {
    mkdir($e);
}
//3
mkdir('test');
for($i = 1;$i<=3; $i++) {
    file_put_contents("test/$i.txt", $i);
}

//ppPmFSDRm
var_dump(scandir('test'));
if(count(scandir('test')) >= 1){
    for($i = 1;$i<=3; $i++) {
        unlink("test/$i.txt");
    }
}
rmdir('test');
?>