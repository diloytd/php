<?php
    //1
    	$str = 'document.pdf';
        var_dump(str_contains($str, "pdf"));

    //2
    $str2 = 'https://example.com';
    var_dump(str_starts_with($str2, "https:"));    

    //3
    $str3 = 'The quick brown fox';
    var_dump(str_contains($str3, "fox"));

    //4
    $str = 'image.png';
    if(str_ends_with($str, "png") || str_ends_with($str, "jpg")) {
        echo "true";
    }

    //5
    $str5 = 'admin@example.com';
    var_dump(str_contains($str5, "@"));
?>