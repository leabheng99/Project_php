
<?php
// បង្ហាញ error ដើម្បីងាយស្រួលរកបញ្ហា
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "127.0.0.1:3307";
$dbname = "task_management_db"; // ឬឈ្មោះ Database របស់អ្នក
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected successfully!"; // សាកល្បងមើល
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>