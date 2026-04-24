<?php
session_start();
if (!empty($_SESSION['authorization'])) {
    echo "доступ открыт";
} 
