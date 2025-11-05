<?php
session_start();
include 'db.php'; // Include your DB connection file

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form values safely
    $usernameOrEmail = trim($_POST['tb1'] ?? '');
    $password = $_POST['tb2'] ?? '';

    // Validate input
    if (empty($usernameOrEmail) || empty($password)) {
        echo "❌ Both fields are required. <a href='login.html'>Try again</a>";
        exit();
    }

    // Fetch user by username or email
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Store session variables
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'user';

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "❌ Incorrect password. <a href='login.html'>Try again</a>";
        }
    } else {
        echo "❌ User not found. <a href='login.html'>Try again</a>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request. <a href='login.html'>Go back</a>";
}
?>
