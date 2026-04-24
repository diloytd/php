<?php
//Пусть товары принадлежат определенной подкатегории, а подкатегории принадлежат определенной категории. Распишите структуру хранения.
//ОТВЕТ: товары подут связаны с подкатегорями, подкатегории с категориями, и автоматически товары будут связаны с категориями через связь товар-подкатегория



//Напишите запрос, который достанет товары, вместе с их подкатегориями и категориями.
$query = "SELECT product.name,subcategory.name as subcategory_name, category.name as category_name FROM product LEFT JOIN subcategory ON subcategory.id = product.subcategory_id LEFT JOIN category ON category.id = subcategory.category_id";

//Напишите запрос, который достанет подкатегории вместе с их категориями.
$query = "SELECT subcategory.name as subcategory_name, category.name as category_name FROM subcategory LEFT JOIN category ON category.id = subcategory.category_id ";
?>