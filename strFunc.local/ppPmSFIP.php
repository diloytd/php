<?php
        //1
        $price = 19.99;
        printf("Price: %.2f $", $price);

        //2
        $name = "John";
	    $age = 25;
        $str = sprintf("name : %s, age: %d", $name, $age);
        echo $str;

        //3
        $name = 'John';
	    $score = 95;
        $str3 = sprintf('student %s scored %d points', $name, $score);
        echo $str3;

        //4
        $product = "Laptop";
	    $price = 1299.99;
	    $discount = 15;
        printf("Product: %s | Price: $%.2f | Discount: %s%%", $product, $price, $discount);

        //5
        $x = 10;
	    $y = 20;
	    $z = 30;
        printf("Sum: %d +  %d + %d = %d", $x, $y, $x, $x + $y + $z);

        //6
        $day = 15;
	    $month = "March";
	    $year = 2023;
        printf('Date: %2$s %1$d, %3$d', $day, $month, $year);

?>