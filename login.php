<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // 1. Retrieve hash
    $stmt = $pdo->prepare("SELECT user_id, password_hash FROM USERS WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // 2. Verify password
    if ($user && password_verify($password, $user['password_hash'])) {
        // Successful Login (Establish session)
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!-- HTML Form for Login -->
<!DOCTYPE html><html lang="en"><head><title>Login</title></head><body>
    <h1>Login</h1>
    <?php 
    if (isset($_SESSION['message'])) { echo "<p style='color:green;'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); }
    if (isset($error)) echo "<p style='color:red;'>$error</p>"; 
    ?>
    <form method="POST" action="login.php">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body></html>