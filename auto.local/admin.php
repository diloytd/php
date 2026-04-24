<?php
session_start();
require_once("./link.php");
if ($_SESSION['authorization'] == true and $_SESSION['status'] == 'admin') {
    //echo "страница для админов";
}
$query = "SELECT login, status FROM logins";
$res = mysqli_query($link, $query);
for ($users = []; $row =  mysqli_fetch_assoc($res); $users[] = $row);
if (isset($_POST['user_login'])) {
    $log  = $_POST['user_login'];
    $status = $_POST['status'];
    $queryChangeStatus = "UPDATE logins SET status='$status' WHERE login='$log'";
    $resDel = mysqli_query($link, $queryChangeStatus);
    header("Refresh:0");
}
if (isset($_POST['delete_login'])) {
    $login = $_POST['delete_login'];
    $queryDelete = "DELETE FROM logins WHERE login='$login'";

    $resDel = mysqli_query($link, $queryDelete);
    header("Refresh:0");
}
if (isset($users)) {
    echo "<table>";
    echo "<tr>";
    echo "<th>login</th>";
    echo "<th>status</th>";
    echo "<th>delete</th>";
    echo "</tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>$user[login]</td>";
        echo $user['status'] == 'admin' ? "<td bgcolor={'white'}>$user[status]</td>" : "<td bgcolor={'green'}>$user[status]</td>";
        echo "<td>
        <form method='POST'>
              <input type='hidden' name='delete_login' value='{$user['login']}'>
            <button type='submit' name='delete'>Del</button>
        </form>
        </td>";
        echo "<td>
          <form method='POST'>
          <input type='hidden' name='user_login' value='{$user['login']}'>
              <select name='status'>
                <option value=admin>admin</option>
                <option value=user>user</option>
              </select>
            <button type='submit' name='delete'>Change status</button>
        </form>
        </td>";
        echo "<tr>";
    }
    echo "</table>";
}
