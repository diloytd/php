<form action="" method="GET">
    <textarea name="text"><?= $_GET['text'] ?? "put your comment" ?></textarea>
    <input type="submit" value="btn" name="btn">
</form>

<?php
$arrUser = mb_str_split($_GET['text']);
//var_dump($arrUser);
$converter = array(
    'а' => 'a',
    'б' => 'b',
    'в' => 'v',
    'г' => 'g',
    'д' => 'd',
    'е' => 'e',
    'ё' => 'e',
    'ж' => 'zh',
    'з' => 'z',
    'и' => 'i',
    'й' => 'y',
    'к' => 'k',
    'л' => 'l',
    'м' => 'm',
    'н' => 'n',
    'о' => 'o',
    'п' => 'p',
    'р' => 'r',
    'с' => 's',
    'т' => 't',
    'у' => 'u',
    'ф' => 'f',
    'х' => 'h',
    'ц' => 'c',
    'ч' => 'ch',
    'ш' => 'sh',
    'щ' => 'sch',
    'ь' => '',
    'ы' => 'y',
    'ъ' => '',
    'э' => 'e',
    'ю' => 'yu',
    'я' => 'ya',

    'А' => 'A',
    'Б' => 'B',
    'В' => 'V',
    'Г' => 'G',
    'Д' => 'D',
    'Е' => 'E',
    'Ё' => 'E',
    'Ж' => 'Zh',
    'З' => 'Z',
    'И' => 'I',
    'Й' => 'Y',
    'К' => 'K',
    'Л' => 'L',
    'М' => 'M',
    'Н' => 'N',
    'О' => 'O',
    'П' => 'P',
    'Р' => 'R',
    'С' => 'S',
    'Т' => 'T',
    'У' => 'U',
    'Ф' => 'F',
    'Х' => 'H',
    'Ц' => 'C',
    'Ч' => 'Ch',
    'Ш' => 'Sh',
    'Щ' => 'Sch',
    'Ь' => '',
    'Ы' => 'Y',
    'Ъ' => '',
    'Э' => 'E',
    'Ю' => 'Yu',
    'Я' => 'Ya',
);
$transl = "";
// foreach ($arrUser as $elem) {
//     if ($elem == " ") {
//         $transl .= " ";
//     }
//     foreach ($converter as $key => $e) {
//         if ($elem == $key) {
//             $transl .= $e;
//         }
//     }
// }
foreach ($arrUser as $elem) {
   if(isset($converter[$elem])){
    $transl .= $converter[$elem];
   }
   else {
    $transl .= $elem;
   }
    
}
echo $transl;

//ВАРИАНТ НЕЙРОНКИ!!!!!!!!!!!!
$str= strtr($_GET['text'], $converter);
//echo $str; 

?>