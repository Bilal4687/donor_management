<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection file
include ('../../../config/database.php');

// Check if connection is successful
if ($conn->connect_error) {
    echo json_encode(array("error" => "Connection failed: " . $conn->connect_error));
    exit;
}

// Check if POST request and state_id is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['state_id'])) {
    $state_id = $_POST['state_id'];

    // Fetch cities based on state_id
    $sql = "SELECT id, city FROM cities WHERE state_id = ? ORDER BY city";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo json_encode(array("error" => "SQL preparation error: " . $conn->error));
        exit;
    }

    $stmt->bind_param('i', $state_id);
    if (!$stmt->execute()) {
        echo json_encode(array("error" => "SQL execution error: " . $stmt->error));
        exit;
    }

    $result = $stmt->get_result();

    $cities = array();
    while ($row = $result->fetch_assoc()) {
        $cities[] = array(
            'id' => $row['id'],
            'name' => $row['city'] // Using 'city' column from your table
        );
    }

    echo json_encode($cities);
    exit;
} else {
    echo json_encode(array("error" => "No state_id parameter provided or invalid request method."));
    exit;
}
?>