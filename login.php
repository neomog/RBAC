<?php
session_start();
require("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user && hash('sha256', $password) === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        header('Location: dashboard.php');
        exit();
    } else {
        echo "Invalid credentials";
    }
}
?>

<form method="POST" action="">
    <input type="text" name="username" placeholder="UUsername" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
