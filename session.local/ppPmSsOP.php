<?php
if(!isset($_SESSION['sec'])) {
    $_SESSION['sec'] = date('s');
} elseif (date('s') - $_SESSION['sec'] < 0) {
    echo (date('s') - $_SESSION['sec']) + 60;
} else {
    echo (date('s') - $_SESSION['sec']);
}

?>