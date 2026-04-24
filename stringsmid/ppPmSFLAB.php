<?php $arr = ['user1', 'user2', 'user3'];
?>

<?php foreach($arr as $elem) { ?>
    <div>
	<h2><?= $elem ?></h2>
	<p>text</p>
</div>
<?php }?>

//2
<?php
	$arr = [
		[
			'name' => 'user1',
			'age'  => 30,
		],
		[
			'name' => 'user2',
			'age'  => 31,
		],
		[
			'name' => 'user3',
			'age'  => 32,
		],
	];
?>
<?php foreach($arr as $key => $elem) { ?>
   <div>
	<p><?=  "name:{$elem['name']}" ?></p>
	<p><?=  "age: {$elem['age']}" ?></p>
</div>
<?php }?> 