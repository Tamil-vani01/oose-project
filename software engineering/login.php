<?php
session_start();
include 'db_connect.php'; // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Prepare and execute the query
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();
            
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['email'] = $email;
                header("Location: nqt_test.html"); // Redirect to NQT Test page after login
                exit();
            } else {
                echo "<script>alert('Invalid email or password. Please try again.'); window.location.href='login.html';</script>";
            }
        } else {
            echo "<script>alert('No account found with this email.'); window.location.href='login.html';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields.'); window.location.href='login.html';</script>";
    }
    
    $conn->close();
} else {
    header("Location: login.html");
    exit();
}
?>
