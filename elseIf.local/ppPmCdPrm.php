<?php 
        //1 В переменной $month лежит какое-то число из интервала от 1 до 12. Определите в какую пору года попадает этот месяц (зима, лето, весна, осень).

        $month= 2;
        echo match(true) {
            $month >=3 or $month<=5 => "spring",
             $month >=6 or $month<=8 => "summer",
             $month >=9 or $month<=11=> "autumn",
             $month == 12 or ($month >=1 or $month<=2) => "winter"
        };

        //2
        $str2 = 'abcde';
        if($str2[0] === 'a') {
            echo "a";
        }

        //3
        $num = 12345;
        $str3 = (string)$num;
        if($str3[0] == 1 || $str3[0] == 2 || $str3[0] == 3) {
            echo "ok";
        }
        else {
            echo "error";
        }

        //4
        $num4 = 123;
        $sum = 0;
        $str4 = (string)$num4;
        $sum += ($str4[0] + $str4[1] + $str4[2]);
        echo $sum;
       
        //5
        /*Дано число из 6-ти цифр. Проверьте, что сумма первых трех цифр равняется сумме вторых трех цифр.*/

        $num5 = 123123;
        $str5 = (string)$num5;
        var_dump(($str5[0] + $str5[1] + $str5[2]) === ($str5[3] + $str5[4] + $str5[5]));