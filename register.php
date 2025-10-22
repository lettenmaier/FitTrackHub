<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. System hashes the password (Security requirement)
    $password_hash = password_hash($password, PASSWORD_DEFAULT); 
    
    // Simple validation (check if fields are empty)
    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        try {
            // 2. System writes the new user record (CRUD: Create)
            $stmt = $pdo->prepare("INSERT INTO USERS (username, email, password_hash, is_trainer) VALUES (?, ?, ?, 0)");
            $stmt->execute([$username, $email, $password_hash]);
            
            // 3. User is redirected (UX flow)
            $_SESSION['message'] = "Registration successful! Please log in.";
            header("Location: login.php");
            exit();

        } catch (PDOException $e) {
            $error = "Error: Username or email already taken.";
        }
    }
}
?>

<!-- HTML Form for Registration -->
<!DOCTYPE html><html lang="en"><head><title>Register</title></head><body>
    <h1>Register Account</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="register.php">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Email: <input type="email" name="email" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Register</button>
    </form>
</body></html>