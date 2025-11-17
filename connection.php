

<?php
$servername = "localhost";  // or "localhost:3307" if using port 3307
$username = "root";
$password = "";
$dbname = "foodwaste";

$connection = mysqli_connect($servername, $username, $password, $dbname);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


<!-- http://localhost/food-waste-management-system/ -->
 <!-- http://localhost/food-waste-management-system/index.html -->
<!-- http://localhost/food-waste-management-system/home.html -->

