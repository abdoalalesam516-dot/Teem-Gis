<?php
// كلمة مرور مكشوفة
$password = "SuperSecret123";

// SQL Injection
$id = $_GET['id'];
$conn = mysqli_connect("localhost", "root", $password, "test");
$sql = "SELECT * FROM users WHERE id = " . $id;
mysqli_query($conn, $sql);

// XSS
$name = $_GET['name'];
echo "<h1>Hello " . $name . "</h1>";

// Command Injection
$file = $_GET['file'];
system("cat /var/www/" . $file);

// خطأ منطقي: = بدل ==
if ($id = 5) {
    echo "ok";
}
