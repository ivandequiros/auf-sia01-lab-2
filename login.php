<?php
session_start();
require_once 'db.php'; // Your MySQLi connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Basic validation
        if (empty($username) || empty($password)) {
            header("Location: login-form.php?error=1");
            exit();
        }

        // Fetch user by username
        $stmt = $conn->prepare("SELECT id, full_name, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // SUCCESS: Set session variables
                $_SESSION['is_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];

                // Part 7: Log Success
                $log_message = "[LOGIN_SUCCESS] User: " . $username . " | Time: " . date('Y-m-d H:i:s');
                error_log($log_message);

                header("Location: welcome.php");
                exit();
            } else {
                // Part 7: Log Failed (Invalid Password)
                $log_message = "[LOGIN_FAILED] Incorrect password for user: " . $username . " | IP: " . $_SERVER['REMOTE_ADDR'];
                error_log($log_message);

                header("Location: login-form.php?error=1");
                exit();
            }
        } else {
            // Part 7: Log Failed (Username not found)
            $log_message = "[LOGIN_FAILED] Non-existent username: " . $username . " | IP: " . $_SERVER['REMOTE_ADDR'];
            error_log($log_message);

            header("Location: login-form.php?error=1");
            exit();
        }
        
        $stmt->close();

    } catch (Exception $e) {
        // Log the technical error for the developer
        error_log("[CRITICAL_ERROR] Login System Failure: " . $e->getMessage());

        // Display user-friendly message / Redirect
        header("Location: login-form.php?error=system_error");
        exit();
    }
} else {
    header("Location: login-form.php");
    exit();
}
?>