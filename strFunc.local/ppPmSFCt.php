<?php
        //1
        $str = 'html css php';
        echo substr($str, 0,4);
        echo substr($str, 5,3);
        echo substr($str, -1,3);

        //2
        $str2 = 'abcdefgh';
        echo substr($str2, -3);

        //3
        $str3 = 'http://example.com';
        if(substr($str3,0,7) == "http://") {
            echo "ok";
        } else {
            "error";
        }

        //4
        $str4 = 'htpps://example.com';
        $substr4 = substr($str4, 0,8);
        if(substr($str4, 0,7) == 'http://' || substr($str4, 0,8) == 'https://') {
            echo "ok";
        } else{
            echo 'no';
        }

        //5
        $str5 = 'image.png';
        if(substr($str5, -3) == 'png') {
            echo 'yes';
        }
        else{
            echo "no";
        }

        //6
        $str6 = 'photo.jpg';
        if(substr($str5, -3) == 'png' || substr($str5, -3) == 'jpg') {
            echo 'yes';
        }
        else{
            echo "no";
        }

        //7
        	$str7 = 'This is a long string';
            if(strlen($str7) > 5) {
                echo substr($str7, 0,4) . "...";
            }
            else {
                echo $str7;
            }

        //8
        	$str8 = 'многобайтовые строки требуют особого подхода';
            echo mb_substr($str8, -7);

         //9
         $str9 = 'пример работы с кириллическими символами';   
          echo mb_substr($str9, 7,6) ."<br>";
         echo mb_substr($str9, 16,15);
         
         


?>