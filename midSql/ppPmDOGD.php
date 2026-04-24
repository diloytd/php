<?php

//Пусть у вас есть таблица с товарами и таблица с их категориями. Напишите запрос, который достанет названия товаров вместе с их категориями.
$query = "SELECT product.name, category.name as category_name FROM product LEFT JOIN category ON category.id = product.category_id"
?>