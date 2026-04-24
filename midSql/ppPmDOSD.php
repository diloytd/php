<?php
//Пусть у нас есть юзеры. Каждый юзер имеет отца и мать. Распишите структуру хранения.
//ОТВЕТ: создать  таблицу всех users, где указать чтобы ссылалось на id отца и мать

$query = "SELECT user.name as child_name, father.name as father_name, mother.name as mother_name FROM user LEFT JOIN user as father ON user.father_id = father.id LEFT JOIN user as mother ON user.mather_id = mather.id"
?>