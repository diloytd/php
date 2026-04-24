<?php
class StringProcess {
    private $str = "";
    public function __construct($text) {
        $this->str = $text;
    }
    public function append($text) {
        $this->str .= $text;
        return $this;
    }
    public function getStr(){
        return $this->str;
    }
    public function getLength() {
        return strlen($this->str);
    }
}
$str = new StringProcess('aaa');
	echo $str->append('bbb')->append('ccc')->getLength();
	//echo $str->getLength();

?>