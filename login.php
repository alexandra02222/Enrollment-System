<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$username = filter_var($username, FILTER_SANITIZE_SPECIAL_CHARS);

if (!preg_match("/^[A-Za-z]+$/", $username)) {
    die("Invalid username format.");
}

if ($username === "admin" && $password === "1234") {

    $_SESSION["user"] = $username;

    // IMPORTANT: make sure no output before this
    header("Location: dashboard.php");
    exit();

} else {
    echo "Invalid login credentials.";
}