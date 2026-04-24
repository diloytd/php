<form action="" method="POST">
    <p>Кто вы?</p>
    <input type="radio" name="place" value="alien" checked>инопланетянин
    <input type="radio" name="place" value="earth">землянин
    <input type="submit">
</form>

<?php
if(!empty($_GET['place']) || !empty($_POST['place'])){
echo $_SERVER['REQUEST_METHOD'];
}
echo "<hr>";


///⊗ppPmHpRH
echo $_SERVER['HTTP_ACCEPT'] . "<br>";;
echo $_SERVER['HTTP_ACCEPT_LANGUAGE']. "<br>";
//var_dump($_SERVER);
///["REQUEST_METHOD"]=> string(4) "POST" ["SERVER_PROTOCOL"]=> string(8) "HTTP/1.1" ["GATEWAY_INTERFACE"]=> string(7) "CGI/1.1" ["REMOTE_PORT"]=> string(5) "49755"
///["REMOTE_ADDR"]=> string(9) "127.0.0.1" ["SERVER_PORT"]=> string(3) "443" ["SERVER_ADDR"]=> string(10) "127.0.1.11" ["SERVER_NAME"]=> string(10) "http.local" ["SERVER_SOFTWARE"]=> string(6) "Apache" ["SERVER_SIGNATURE"]=> string(0) ""
//["HTTP_ACCEPT_LANGUAGE"]=> string(35) "ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7" ["HTTP_ACCEPT_ENCODING"]=> string(23) "gzip, deflate, br, zstd"
//"text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7" ["CONTENT_TYPE"]=> string(33) "application/x-www-form-urlencoded" ["HTTP_ORIGIN"]=> string(18) "https://http.local" ["HTTP_USER_AGENT"]=> string(111) "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36" ["HTTP_UPGRADE_INSECURE_REQUESTS"]=> string(1) "1" ["HTTP_SEC_CH_UA_PLATFORM"]=> string(9) ""Windows"" ["HTTP_SEC_CH_UA_MOBILE"]=> string(2) "?0" ["HTTP_SEC_CH_UA"]=> string(64) ""Not(A:Brand";v="8", "Chromium";v="144", "Google Chrome";v="144"" ["HTTP_CACHE_CONTROL"]=> string(9) "max-age=0" ["CONTENT_LENGTH"]=> string(2) "11" ["HTTP_CONNECTION"]=> string(10) "keep-alive" ["HTTP_HOST"]=> string(10) 
 
echo "<hr>";
echo "<hr>";


///⊗ppPmHpRHA    
$arr = getallheaders();
foreach($arr as $key => $e) {
 echo $key . ":" . $e . "<br>";
}

echo "<hr>";
echo "<hr>";