<?php
if(file_exists("./newpage.php")) {
header("Location: newpage.php");
//header("Refresh: 3; url=newpage.php");
  exit(); 

}
echo "this page doesn't exist";
