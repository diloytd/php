<?php
class Product {
    public $name;
    public $price;
    public function __construct($name, $price)
    {
        $this->name = $name;
        $this->price = $price;
    }
}

$product1 = new Product("rice", 150);
$product2 = $product1;
$product2->price = 250;
print_r($product1);
print_r($product2);
?>