<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "🟡 Starting DB connection...<br>";

// MySQL settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "field_freshmart"; // Make sure this exists in phpMyAdmin

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);

// Check
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected to MySQL database successfully!";
}
?>
