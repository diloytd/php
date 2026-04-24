<?php
    
   $arr = ['text1', 'text2', 'text3'];
$tag =  "<select>"; 
foreach($arr as $i => $elem) {
   $tag .= "<option>$elem</option>";
  
    }
     echo  $tag .= "</select>";
?>