<?php
require_once("connect.php");
///1
// echo $_GET['id'];
// $user = $_GET['id'];
// $query = "DELETE  FROM test WHERE id=$user";
// mysqli_query($link, $query);

// $queryAdd = "INSERT into test (name, age, salary) VALUES('user2', 35,350)";
// mysqli_query($link, $queryAdd);

//2
$query = "SELECT id, name FROM test";

$res = mysqli_query($link, $query);
for($users = []; $row = mysqli_fetch_assoc($res);$users[] = $row);

foreach($users as $user) {
    echo "<a href='?id={$user['id']}'>$user[name]</a> <br>";
 }

foreach($users as $user) {
    if($_GET['id'] == $user['id']) {
        $getId = $_GET['id'];
        $queryDel = "DELETE from test WHERE id = $getId";
        mysqli_query($link, $queryDel);
    }
}
//$getId = $_GET['id'];
//$queryDel = "DELETE from test WHERE id = $getId";
echo "<hr>";
//3
echo "<ul>";
foreach($users as $user) {
    echo "<li>$user[name] <a href='?id={$user['id']}'>DELETE</a></li>";
};
echo "</ul>";
if(isset($_GET['id'])) {
    $del = $_GET['id'];
    $queryDel = "DELETE from test WHERE id=$del";
    mysqli_query($link, $queryDel);
  };

//4
echo "<hr>";
$query4 = "SELECT * FROM test";
$res4 = mysqli_query($link, $query4);
for($users4 = []; $row4 = mysqli_fetch_assoc($res4); $users4[] = $row4);
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $queryDel = "DELETE FROM test WHERE id=$id";
    mysqli_query($link, $queryDel);
}
echo "<table border='1px'>";
echo "<tr>";
    foreach($users4[0] as $key =>$user) {
         echo "<th>$key</th>";
        
    }
echo "</tr>";   

    foreach($users4 as $user) {
        echo "<tr>";
            foreach($user as $key =>$elem) {
                echo "<td>$elem</td>";
            }
        echo "<td> <a href='?id={$user['id']}'>DELETE</a></td>";
        echo "</tr>"; 
    }

echo "</table>";



?>

