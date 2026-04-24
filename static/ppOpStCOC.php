<?php
	class Test
	{
		public static function show()
		{
			return '+++';
		}
	}
    echo Test::show() . "<br>";
    $test = new Test;
    echo $test::show();
?>