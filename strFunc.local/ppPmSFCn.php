<?php
    //1
    $str = 'aaa bbb ccc';
    echo str_word_count($str);

    //2
    $str2 = 'hello hello world hello';
    echo substr_count($str2, "hello");

    //3
    $str3 = '※※※';
    echo mb_substr_count($str3,"※" );

    //4
    $str4 = 'abracadabra';
    var_dump(strlen(count_chars($str4,3)));

    //5
    $ff = "The quick brown fox jumps over the lazy dog";
    $arr = str_word_count($ff,1);
    $i = 0;
    foreach ($arr as $elem) {
    if(strlen($elem) > 3) {
        $i++;
    }
}
echo $i;

?>