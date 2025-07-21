<?php
session_start();
require_once('../Admin_dashboard_pro/connection/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // First, try to log in as an admin
    $stmt = $conn->prepare('SELECT id, password FROM admins WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) { // In production, use password_verify()
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['user_type'] = 'admin';
            header('Location: ../Admin_dashboard_pro/Admin_screen/dashboard.php');
            exit;
        }
    }
    $stmt->close();

    // If not an admin, try to log in as an employee
    $stmt = $conn->prepare('SELECT id, password, branch_id FROM employees WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $employee = $result->fetch_assoc();
        if ($password === $employee['password']) { // In production, use password_verify()
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['user_type'] = 'employee';
            $_SESSION['branch_id'] = $employee['branch_id']; // <-- This is the required line
            // Create the directory if it doesn't exist
            if (!is_dir('../employee_dashboard')) {
                mkdir('../employee_dashboard');
            }
            header('Location: ../employee_dashboard/dashboard.php');
            exit;
        }
    }
    $stmt->close();
    
    // If login fails for both, redirect back with an error
    header('Location: login.php?error=1');
    exit;
}
?> 