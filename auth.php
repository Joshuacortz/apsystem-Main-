<?php
session_start();
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo "<script>alert('Please enter username and password'); window.location='login.php';</script>";
        exit();
    }

    // Get user
    $stmt = $conn->prepare("SELECT id, username, password, role, barangay_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['barangay_id'] = $user['barangay_id'];

        // Get barangay name if user is Barangay
        if ($user['barangay_id']) {
            $stmt2 = $conn->prepare("SELECT barangay_name FROM barangays WHERE id = ?");
            $stmt2->bind_param("i", $user['barangay_id']);
            $stmt2->execute();
            $res = $stmt2->get_result()->fetch_assoc();
            $_SESSION['barangay_name'] = $res['barangay_name'] ?? null;
            $stmt2->close();
        } else {
            $_SESSION['barangay_name'] = null;
        }

        // Redirect
        if ($user['role'] === "MSWDO") {
            header("Location: dashboard.php");
        } else {
            header("Location: barangay/barangay_households.php");
        }
        exit();

    } else {
        echo "<script>alert('Invalid username or password'); window.location='login.php';</script>";
    }

    $stmt->close();
}