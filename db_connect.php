
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "test";

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection Error" . $conn->connect_error);
}
?>