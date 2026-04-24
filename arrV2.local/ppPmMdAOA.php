<?php
	$products = [
		[
			'name'   => 'prod1',
			'price'  => 100,
			'amount' => 5,
		],
		[
			'name'   => 'prod2',
			'price'  => 200,
			'amount' => 6,
		],
		[
			'name'   => 'prod3',
			'price'  => 300,
			'amount' => 7,
		],
	];
    //$er = array_merge(...$products);
  // echo json_encode($er, JSON_PRETTY_PRINT);
        foreach($products as  $product) {
        echo $product['name'];
        
    }