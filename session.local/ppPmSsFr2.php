<?php
session_start();
if(!empty($_SESSION['name']) and !empty($_SESSION['surname']) and !empty($_SESSION['patr'])){
    echo $_SESSION['name'] . " " . $_SESSION['surname'] . " " . $_SESSION['patr'];
}
?>