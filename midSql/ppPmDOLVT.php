<?php
//Пусть товар может принадлежать нескольким категориям. Распишите структуру хранения.
//ОТВЕТ:Создать таблицу product, создать таблицу category, создать таблицу связи producr_category.В product_category будет id, product_id, category id. В запросе кproduct надо присоединить  product_category а потом к product_category присоед category

//2
//Напишите запрос, который достанет товары вместе с их категориями.
$query = "SELECT products.name as product_name, categories.name as category_name FROM products LEFT JOIN products_categories ON products_categories.product_id = products.id LEFT JOIN categories ON product_categories.category_id = categories.id";

//3
// Выведите полученные данные в виде списка ul так, чтобы в каждой li вначале стояло имя продукта, а после двоеточия через запятую перечислялись категории этого продукта. Примерно так:
// <ul>
// 	<li>product1: category1, category2, category3</li>
// 	<li>product2: category1, category3</li>
// 	<li>product3: category1</li>
// </ul>

$arr= [
    ['product_name' => 'iPhone 15', 'category_name' => 'Электроника'],
    ['product_name' => 'iPhone 15', 'category_name' => 'Смартфоны'],
    ['product_name' => 'MacBook Air', 'category_name' => 'Электроника'],
    ['product_name' => 'MacBook Air', 'category_name' => 'Ноутбуки'],
    ['product_name' => 'Наушники', 'category_name' => 'Электроника'],
    ['product_name' => 'Наушники', 'category_name' => 'Аксессуары']
];
$res = [];
foreach($arr as $elem){
    $res[$elem['product_name']][] = $elem['category_name'];
}

$res = [
    'iPhone 15' => ['Электроника', 'Смартфоны'],
    'MacBook Air' => ['Электроника', 'Ноутбуки'],
    'Наушники' => ['Электроника', 'Аксессуары']
];

// 	<li>product1: category1, category2, category3</li>
// 	<li>product2: category1, category3</li>
// 	<li>product3: category1</li>
// </ul>

foreach($res as $key => $elem) {
    echo "<ul>";
    echo "<li> $key:";
    foreach ($elem as $subelem) {
    echo $subelem  . ", ";
   
    }
    echo "</li>";
     echo "</ul>";
}


?>