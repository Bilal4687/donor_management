<?php


require_once 'config/database.php';


// Fetching user ID from the database
$user = 29;
$p_table_name = 'health_managers';
$primary_key_field_name = 'manager_id';
$pk_value = 29; // Primary key value

$sql = "CALL GetUserByPK(?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "Error preparing statement: " . $conn->error;
    exit;
}

$stmt->bind_param("ssi", $p_table_name, $primary_key_field_name, $pk_value);
$stmt->execute();

$result = $stmt->get_result();

if (!$result) {
    echo "Error executing statement: " . $stmt->error;
    exit;
}

$row = $result->fetch_assoc();

if ($row) {
    $user = $row["user_id"];
    echo "User ID: " . $user . "<br>";
} else {
    echo "No user found";
    exit;
}

$stmt->close();