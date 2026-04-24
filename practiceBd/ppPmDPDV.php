<?php
require_once("connect.php");

echo "<hr>";
if(isset($_GET['id'])){
    $id = $_GET['id'];
$query = "SELECT * FROM test WHERE id=$id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
$user = mysqli_fetch_assoc($res);
print_r($user);
echo "
    <div>
	<p>
		имя: <span class='name'>$user[name]</span>
	</p>
	<p>
		возраст: <span class='age'>$user[age]</span>,
		зарплата: <span class='salary'>$user[salary]</span>,
	</p>
</div>
";
}
?>