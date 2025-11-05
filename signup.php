<?php
session_start();
include 'db.php'; // your database connection file

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['tb1'] ?? '');
    $fullname = trim($_POST['tb2'] ?? '');
    $mobile   = trim($_POST['tb3'] ?? '');
    $email    = trim($_POST['tb4'] ?? '');
    $password = $_POST['tb5'] ?? '';
    $confirm  = $_POST['tb6'] ?? '';

    // Validate fields
    if (empty($username) || empty($fullname) || empty($mobile) || empty($email) || empty($password) || empty($confirm)) {
        echo "All fields are required. <a href='signup.html'>Try again</a>";
        exit();
    }

    if ($password !== $confirm) {
        echo "Passwords do not match. <a href='signup.html'>Try again</a>";
        exit();
    }

    // Check if username or email exists
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "Username or Email already exists. <a href='signup.html'>Try again</a>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $insert = $conn->prepare("INSERT INTO user (username, fullname, mobile, email, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
    $insert->bind_param("sssss", $username, $fullname, $mobile, $email, $hashedPassword);

    if ($insert->execute()) {
        header("Location: login.html");
        exit();
    } else {
        echo "Registration failed. Please try again.";
    }

    $insert->close();
    $conn->close();
}
?>
