<?php
    function ob ($file) {
        ob_start();
        include $file;
       return ob_get_clean();
       

    };

    function fact ($num) {
        if($num == 1) {
            return 1;
        }
       return  fact($num) * fact($num - 1);
    };
   
function predict($arr){
    $randomNum = rand(0, count($arr)-1);
    //$arr[array_rand($arr)];
    return $arr[$randomNum];
}

    
?>