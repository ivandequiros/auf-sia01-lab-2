<?php
// Force MySQLi to throw exceptions instead of warnings
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "registration_db"; 

    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    // Log the actual technical error for the developer
    error_log("[DATABASE_ERROR] Connection failed: " . $e->getMessage());
    
    // Display a user-friendly message and stop the script safely
    die("<div style='font-family: Arial; text-align: center; margin-top: 50px; color: #333;'>
            <h2>System Unavailable</h2>
            <p>We're sorry, but we cannot connect to our database right now. Please try again in a few minutes.</p>
         </div>");
}
?>