<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    require_once("./Employee6.php");
    require_once("./user.php");
    require_once("./admin.php");
    require_once("./Employee.php");
    require_once("./City.php");
    require_once("./Department.php");
    require_once("./Employee1.php");
    require_once("./EmployeesCollection.php");
    require_once("./Product.php");
    $cities = [];
    $user = new User;
    $admin = new Admin;
    $employee = new Employee;
    $employee->setName("John")->setSalary(100);
    echo $employee->getName();
    echo $employee->getSalary();
    $cities[] = new City("Москва", 12500000);
    $cities[] = new City("Санкт-Петербург", 5400000);
    $cities[] = new City("Новосибирск", 1620000);
    $cities[] = new City("Екатеринбург", 1500000);
    $cities[] = new City("Казань", 1250000);
    foreach($cities as $city) {
        echo $city->name . ":" . $city->population . "<br>";
    }
    $department = new Department("selling");
    $employee1 = new Employee1("John", $department);
    echo $employee1->name;
    echo $employee1->department->name;
    ?>
</body>

</html>