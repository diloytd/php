<?php
    //1
   	$products = [
		[
			'name'   => 'product1',
			'price'  => 100,
			'amount' => 5,
		],
		[
			'name'   => 'product2',
			'price'  => 200,
			'amount' => 6,
		],
		[
			'name'   => 'product3',
			'price'  => 300,
			'amount' => 7,
		],
	];

    echo '<table>';
    foreach($products as $prod) {
        echo '<tr>'; 
            foreach($prod as $key => $elem) {
                if($key === 'price') {
                   echo "<td> {$key}{$elem} $ </td>";
                } else {
                echo "<td> {$key}:{$elem} </td>";
                }
            }
        echo '</tr>';    
    }
    echo "</table>";
?>