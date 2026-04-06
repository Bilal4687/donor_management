<?php
session_start();

// $host = "localhost";
// $db_name = "sks_healthcare_project";
// $username = "sks_root";
// $password = "Healthcare_project@123";
// define('BASE_URL', 'http://sehatkasaathi.com/');
// define("DIR_URL", $_SERVER['DOCUMENT_ROOT'] . '/');


$host = "localhost";
$db_name = "aastha_foundation";
$username = "root";
$password = "";
define('BASE_URL', '/aastha_foundation/app/');
define("DIR_URL", $_SERVER['DOCUMENT_ROOT'] . '/');
$conn = mysqli_connect($host, $username, $password, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
} else {
    // echo "We Are Connected!";
}
function log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id)
{
    global $conn;  // Assuming $conn is your database connection
    $query = "INSERT INTO activity_logs (user_id, user_role, action_type, description, affected_table, affected_id) 
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issssi", $user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
    $stmt->execute();
}

// function log_user_activity($user_id, $action, $action_details, $role) {
//     // Database connection (use your existing connection)
//     include('../../../config/database.php');

//     // Prepare SQL query
//     $query = "INSERT INTO action_logs (user_id, action, action_details, role) VALUES (?, ?, ?, ?)";
//     $stmt = $conn->prepare($query);
    
//     // Bind parameters and execute
//     $stmt->bind_param("isss", $user_id, $action, $action_details, $role);
    
//     if ($stmt->execute()) {
//         // Activity logged successfully
//         return true;
//     } else {
//         // Error logging activity
//         return false;
//     }

    
// }
