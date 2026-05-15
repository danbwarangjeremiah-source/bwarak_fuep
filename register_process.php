<?php
session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    $full_name     = trim($_POST['full_name']);
    $phone_number  = trim($_POST['phone_number']);
    $email         = !empty($_POST['email']) ? trim($_POST['email']) : null;
    $password      = $_POST['password'];
    $confirm_pass  = $_POST['confirm_password'];
    $role          = $_POST['role'];

    // Basic Validation
    if (empty($full_name) || empty($phone_number) || empty($password)) {
        header("Location: register.php?error=All fields are required");
        exit();
    }

    if ($password !== $confirm_pass) {
        header("Location: register.php?error=Passwords do not match");
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: register.php?error=Password must be at least 6 characters");
        exit();
    }

    // Check if phone already exists
    $check = $conn->prepare("SELECT id FROM users WHERE phone_number = ?");
    $check->bind_param("s", $phone_number);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        header("Location: register.php?error=Phone number already registered");
        exit();
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (full_name, phone_number, email, password_hash, role) 
                           VALUES (?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssss", $full_name, $phone_number, $email, $password_hash, $role);

    if ($stmt->execute()) {
        header("Location: login.php?success=Account created successfully. Please login.");
    } else {
        header("Location: register.php?error=Failed to create account. Try again.");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: register.php");
    exit();
}
?>