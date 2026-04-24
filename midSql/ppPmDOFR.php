<?php
// Пусть у нас есть категории. Каждая категория может принадлежать родительской категории, та в свою очередь своей родительской и так далее. Распишите структуру хранения.
//ОТВЕТ: Взять одну таблицу и исделать, чтобы она ссылалась на саму себя, где указывать подкатегория к какой категории отеосится.

//2
//Напишите запрос, который достанет категорию вместе с ее родительской категорией.

$query = "SELECT categories.name as parent_name, child.name as child_name FROM categories LEFT JOIN categories as child ON child.id= categories.child_id";

$query = "SELECT categories.name as child_name, parent.name as parent_name,grandparent.name as grandparent_name FROM categories LEFT JOIN categories as parent ON parent.id= categories.parent_id LEFT JOIN parent as grandparent ON grandparent.id= grandparent.parent_id";

$query= "SELECT child.name as child_name, parent.name as parent_name, grandparent.name as grandparent_name FROM categories as child LEFT JOIN categories as parent  ON parent.id as categories.parent.id, LEFT JOIN categories as grandparent ON categories.id = categories.grandparent.id";
?>