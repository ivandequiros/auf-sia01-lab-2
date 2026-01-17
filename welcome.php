<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login-form.php");
    exit();
}

// Fetch logged-in user details
$stmt = $conn->prepare("SELECT full_name, email, username, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch all users
$users_result = $conn->query("SELECT id, full_name, username, email, created_at FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Dashboard</title>
    <style>
        /* General Layout */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            background: linear-gradient(135deg, #135058 0%,  #02204a 100% );
            color: white;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .page-wrapper {
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-top: 40px;
        }

        /* Glassmorphism Card Style */
        .welcome-card, .table-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2, h3 {
            margin-top: 0;
            text-align: center;
        }

        /* User Info Box (Inner darker box from screenshot) */
        .user-info {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            line-height: 1.6;
        }

        .user-info h3 {
            text-align: left;
            color: #b6fbff;
            margin-bottom: 15px;
        }

        /* Logout Button */
        .logout-btn {
            display: inline-block;
            background-color: #ff5e3a;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background-color: #ff451d;
            box-shadow: 0 0 15px rgba(255, 94, 58, 0.4);
        }

        /* Table Styling */
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white; /* Matches the white table background in your image */
            color: #333;
            border-radius: 10px;
            overflow: hidden;
        }

        .users-table thead {
            background-color: #1F1C18;
            color: white;
        }

        .users-table th, .users-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .users-table tr:last-child td {
            border-bottom: none;
        }

        .users-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        /* Success Label for DB Connection (Optional/Hidden) */
        .db-status {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 11px;
            opacity: 0.5;
        }
    </style>
</head>
<body>

    <div class="page-wrapper">

        <div class="welcome-card">
            <h2>Login Successful!</h2>

            <div class="user-info">
                <h3>Welcome, <?php echo htmlspecialchars($user['username']); ?> 👋</h3>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Login Time:</strong> <?php echo date('F j, Y g:i A'); ?></p>
            </div>

            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="table-card">
            <h3>All Registered Users</h3>

            <div style="overflow-x: auto;"> <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>

<?php
// ... after session check and db.php inclusion ...

try {
    // Fetch all users
    $users_result = $conn->query("SELECT id, full_name, username, email, created_at FROM users ORDER BY created_at DESC");
} catch (Exception $e) {
    // Log the failure
    error_log("[QUERY_FAILED] Could not retrieve user list: " . $e->getMessage());
    $table_error = "User list is currently unavailable.";
}
?>

