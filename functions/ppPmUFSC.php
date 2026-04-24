<?php
    //1
    function root($num) {
		return pow($num, 1/3);
	}
	
	function norm($num) {
		return round($num, 3);
	}

    echo norm(root(2));
?>