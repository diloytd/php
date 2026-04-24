<?php
class Validator {
    public function isEmail($email) {
        $res = preg_match("#[a-z0-9$-_]+\@[a-z]+\.[a-z]+#",$email);
        return $res;
    }
    public function isDomain($domain) {
        $resDomain =  preg_match("#[a-zа-я]+\.[a-zа-я]#",$domain);
        return $resDomain;
    }
    public function isNumber($num) {
        return is_numeric($num); 
    }
}
?>