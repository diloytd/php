<?php
$show = true;
?>

<?php if ($show) {
	?>
	<div>
		<p>
			text1
		</p>
		<p>
			text2
		</p>
		<p>
			text3
		</p>
	</div>
	<?php
} elseif (!$show) {
	?>
	<div>
		<p>
			text3
		</p>
		<p>
			text2
		</p>
		<p>
			text1
		</p>
	</div>
	<?php
} ?>