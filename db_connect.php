<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "task1_portfolio";

$connection = mysqli_connect($host, $user, $pass);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

$createDatabase = "CREATE DATABASE IF NOT EXISTS $database";
mysqli_query($connection, $createDatabase);

mysqli_select_db($connection, $database);

$createTable = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    topic VARCHAR(50) NOT NULL,
    contact_method VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($connection, $createTable);
?>
