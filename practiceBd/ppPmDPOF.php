<?php
require_once("connect.php");
//1
$query = "SELECT name,age,salary FROM test";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($users = []; $row = mysqli_fetch_assoc($res); $users[] = $row);
print_r($users);
foreach ($users as $user) {
    echo "<div>
    <h2>$user[name]</h2>
    <p>$user[age], <b>$user[salary]</p>
    </div>";
}
echo "<hr style='border-width: 3px'>";

//2 ИСПРАВИТЬ!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!НЕ ЗАБЫТЬ!!!!!!!!!!!!!!
$query2 = "SELECT * FROM test";
$res2 = mysqli_query($link, $query2) or die(mysqli_error($link));
for ($users2 = []; $row = mysqli_fetch_assoc($res2); $users2[] = $row);

echo "<table style='border:1px solid black;border-spacing: 30px';>";
echo "<tr>";
    foreach(array_keys($users2[0]) as $key){
        echo " <th>$key</th> ";
        }
echo "<tr>";
    foreach($users2 as $user) {
        echo "
        <tr>
        <td> $user[id]</td>
        <td> $user[name]</td>
        <td> $user[age]</td>
        <td> $user[salary]</td>
        </tr>";
    }
    
echo "</table>";

//3
$query3 = "SELECT name FROM test";
$res3 = mysqli_query($link, $query3) or die(mysqli_error($link));
$users3 = [];
echo "<hr style='border-width: 3px'>";
while($row = mysqli_fetch_assoc($res3)) {
    $users3[] = $row;
}
echo "<ul>";
foreach($users3 as $user) {
    echo "<li>$user[name]</li>";
}
echo "</ul>";
