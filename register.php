<?php
require_once 'db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $username = trim($_POST['username']);
        $password_raw = $_POST['password']; // Keep raw for validation
        $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

        // 1. Validation Logic
        $errors = [];
        if (empty($full_name) || empty($email) || empty($username) || empty($password_raw)) {
            $errors[] = 'All fields are required.';
        } elseif (strlen($password_raw) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        if (!empty($errors)) {
            $error_msg = urlencode(implode(', ', $errors));
            header("Location: registration-form.php?error=" . $error_msg);
            exit();
        }

        // 2. Check if email or username exists
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        if ($check_email->get_result()->num_rows > 0) {
            header("Location: registration-form.php?error=The email already exists");
            exit();
        }
        $check_email->close();

        $check_username = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        if ($check_username->get_result()->num_rows > 0) {
            header("Location: registration-form.php?error=The username already exist");
            exit();
        }
        $check_username->close();

        // 3. Insert user into Database
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $username, $password_hashed);
        
        if ($stmt->execute()) {
            // SUCCESS LOGGING: Requirement Part 7
            $log_message = "[REGISTRATION_SUCCESS] User: " . $username . " | Email: " . $email . " | IP: " . $_SERVER['REMOTE_ADDR']; 
            error_log($log_message);

            header("Location: registration-form.php?success=1");
            exit();
        } else {
            throw new Exception("Registration failed during execution.");
        }

    } catch (Exception $e) {
        // FAILED LOGGING: Logs exact error to XAMPP error.log
        $log_message = "[REGISTRATION_FAILED] Error: " . $e->getMessage() . " | User: " . ($username ?? 'unknown');
        error_log($log_message);

        // User-friendly message (Application does not terminate abruptly)
        header("Location: registration-form.php?error=A system error occurred. Please try again later.");
        exit();
    }
}
?>