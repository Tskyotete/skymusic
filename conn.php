<?php
/**
 * Create a database if it does not exist for sky_music
 * and select the database using MySQLi
 */

$host     = 'localhost';
$username = 'root';
$password = ''; // Add your DB password if applicable
$dbname   = 'sky_music';

// 1. Connect to MySQL server (without selecting a DB initially)
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Create the database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname` 
        CHARACTER SET utf8mb4 
        COLLATE utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    // 3. Select the database
    $conn->select_db($dbname);
    // echo "Database '$dbname' created (or already exists) and selected successfully.";
} else {
    echo "Error creating database: " . $conn->error;
}

// Don't forget to close the connection when done
// $conn->close();