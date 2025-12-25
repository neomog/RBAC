<?php
session_start();
require('config.php');
require('helpers.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

echo "Welcome to the Dashboard!<br>";

if (hasPermission('create_post')) {
    echo "<a href='create_post.php'>Create Post</a><br>";
}

if (hasPermission('edit_post')) {
    echo "<a href='edit_post.php'>Edit Post</a><br>";
}

if (hasPermission('delete_post')) {
    echo "<a href='delete_post.php'>Delete Post</a><br>";
}

if (hasPermission('view_post')) {
    echo "<a href='view_post.php'>View Post</a><br>";
}