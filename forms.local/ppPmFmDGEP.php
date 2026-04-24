<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- 1 -->
    <form action="./result.php" method="POST">
        <input type="text" name="name" value="name">
        <input type="number" name="age" value="age" placeholder="age">
        <input type="submit" name="send" value="send">
    </form>

    <!-- 2 -->
     <form action="./result.php" method="POST">
	    <input type="password" name="pass">
	    <input type="submit">
    </form>

    <!-- 3 -->
      <form action="./result.php" method="POST">
	    <input type="number" name="date" placeholder="date">
        <input type="number" name="month" placeholder="month">
        <input type="number" name="year" placeholder="year">
	    <input type="submit">
    </form>
</body>
</html>