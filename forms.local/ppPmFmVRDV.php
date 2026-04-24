<?php
$currentYear = date("Y")
?>
<form action="" method="GET">
    <input type="text" placeholder="какой сейчас год?" name="years" value="<?php if(isset($_GET['years'])) {
        echo $_GET['years'];
    } else {
        echo $currentYear;
     } ?>">
    <input type="submit" value="check">
    </form>

<?php
 
 if(!empty($_GET['years'])) {
    $checkYear = date('L', mktime(0,0,0,1,1,$_GET['years']));
    if($checkYear == 1) {
        echo "Год високосный";
    } else {
       echo "Год невисокосный"; 
    }
  } else {
    echo date('L', mktime(0,0,0,1,1,$currentYear));
  }
   
?> 