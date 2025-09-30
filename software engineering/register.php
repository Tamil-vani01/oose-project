<?php
session_start();
include 'db_connect.php'; // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);

    if (!empty($name) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match. Please try again.'); window.location.href='register.html';</script>";
            exit();
        }
        
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Check if the email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            echo "<script>alert('Email already registered. Please log in.'); window.location.href='login.html';</script>";
        } else {
            // Insert the new user into the database
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);
            
            if ($stmt->execute()) {
                echo "<script>alert('Registration successful! Redirecting to acknowledgment page.'); window.location.href='acknowledgement.html';</script>";
            } else {
                echo "<script>alert('Registration failed. Please try again later.'); window.location.href='register.html';</script>";
            }
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields.'); window.location.href='register.html';</script>";
    }
    
    $conn->close();
} else {
    header("Location: register.html");
    exit();
}
?>
