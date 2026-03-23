<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../DB_connection.php";

// ពិនិត្យមើលការតភ្ជាប់ Database
if (!isset($conn)) {
    die("Database connection not established. Please check DB_connection.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ទទួលទិន្នន័យពី Form
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // ពិនិត្យមើលថាទិន្នន័យមិនទទេ
    if (empty($full_name) || empty($username) || empty($password) || empty($confirm_password) || empty($role)) {
        $em = "All fields are required";
        header("Location: ../register.php?error=" . urlencode($em));
        exit();
    }

    // ពិនិត្យមើលថាពាក្យសម្ងាត់ត្រូវគ្នា
    if ($password !== $confirm_password) {
        $em = "Passwords do not match";
        header("Location: ../register.php?error=" . urlencode($em));
        exit();
    }

    // ពិនិត្យមើលប្រវែងពាក្យសម្ងាត់
    if (strlen($password) < 6) {
        $em = "Password must be at least 6 characters";
        header("Location: ../register.php?error=" . urlencode($em));
        exit();
    }

    try {
        // ពិនិត្យមើលតារាង users ថាមានឬនៅ
        $check_table_sql = "SHOW TABLES LIKE 'users'";
        $check_table_stmt = $conn->prepare($check_table_sql);
        $check_table_stmt->execute();
        
        if ($check_table_stmt->rowCount() == 0) {
            die("Table 'users' does not exist. Please import the database first.");
        }

        // ពិនិត្យមើលថា Username មានរួចហើយឬនៅ
        $check_sql = "SELECT * FROM users WHERE username = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([$username]);
        
        if ($check_stmt->rowCount() > 0) {
            $em = "Username already exists. Please choose another one.";
            header("Location: ../register.php?error=" . urlencode($em));
            exit();
        }

        // បង្កើត Hash សម្រាប់ពាក្យសម្ងាត់
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // ពិនិត្យមើលរចនាសម្ព័ន្ធតារាង users
        $columns_sql = "DESCRIBE users";
        $columns_stmt = $conn->prepare($columns_sql);
        $columns_stmt->execute();
        $columns = $columns_stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // បើមាន column created_at
        if (in_array('created_at', $columns)) {
            $sql = "INSERT INTO users (full_name, username, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
        } else {
            $sql = "INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)";
        }
        
        $stmt = $conn->prepare($sql);
        
        if (in_array('created_at', $columns)) {
            $result = $stmt->execute([$full_name, $username, $hashed_password, $role]);
        } else {
            $result = $stmt->execute([$full_name, $username, $hashed_password, $role]);
        }

        if ($result) {
            $sm = "Registration successful! You can now login.";
            header("Location: ../login.php?success=" . urlencode($sm));
            exit();
        } else {
            $em = "Registration failed. Please try again.";
            header("Location: ../register.php?error=" . urlencode($em));
            exit();
        }

    } catch (PDOException $e) {
        // បង្ហាញ error ពិតប្រាកដ
        die("Database Error: " . $e->getMessage() . "<br>File: " . $e->getFile() . "<br>Line: " . $e->getLine());
    }
} else {
    header("Location: ../register.php");
    exit();
}
?>