<?php
session_start();
include "../DB_connection.php";

// ពិនិត្យមើលការតភ្ជាប់ Database
if (!isset($conn)) {
    die("Database connection not established. Please check DB_connection.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = trim($_POST['user_name']);
    $password = $_POST['password'];

    // ពិនិត្យមើលថាមិនទទេ
    if (empty($user_name) || empty($password)) {
        $em = "User name and password are required";
        header("Location: ../login.php?error=" . urlencode($em));
        exit();
    }

    try {
        // ស្វែងរកអ្នកប្រើប្រាស់តាម username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_name]);

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // ផ្ទៀងផ្ទាត់ពាក្យសម្ងាត់
            if (password_verify($password, $user['password'])) {
                // រក្សាទុកព័ត៌មានក្នុង Session
                $_SESSION['role'] = $user['role'];
                $_SESSION['id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['username'] = $user['username'];
                
                // បញ្ជូនទៅកាន់ Dashboard
                header("Location: ../index.php");
                exit();
            } else {
                $em = "Incorrect password";
                header("Location: ../login.php?error=" . urlencode($em));
                exit();
            }
        } else {
            $em = "User not found";
            header("Location: ../login.php?error=" . urlencode($em));
            exit();
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        $em = "System error. Please try again later.";
        header("Location: ../login.php?error=" . urlencode($em));
        exit();
    }
} else {
    // ប្រសិនបើចូលមកដោយផ្ទាល់ (មិនមែន POST)
    header("Location: ../login.php");
    exit();
}
?>