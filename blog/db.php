<?php
/**
 * <summary>
 * Database connection for the Blog System.
 * </summary>
 * <remarks>
 * This file establishes a connection to the MySQL database for the blog CRUD app.
 * Update the credentials as needed for your environment.
 * </remarks>
 */
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'php_practice';

// Connect to MySQL server (no DB yet)
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$conn->select_db($db);
