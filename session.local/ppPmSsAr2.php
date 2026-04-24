<?php
session_start();
if(!empty($_SESSION)) {
    foreach($_SESSION['data'] as $elem) {
        echo "<ul> <li>$elem</li></ul>";
    }
}
?>