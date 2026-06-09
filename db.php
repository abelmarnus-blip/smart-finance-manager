
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "account_db";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset (important for clean data)
$conn->set_charset("utf8");

?>