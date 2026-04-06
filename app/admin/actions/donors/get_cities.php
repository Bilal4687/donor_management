<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$state_name = $_POST['state_name'];

// Prevent SQL injection by using prepared statements
$stmt = $conn->prepare("SELECT DISTINCT City FROM `india_pincode` WHERE State = ?");
$stmt->bind_param("s", $state_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $cities = [];
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row['City'];
    }
    $response['status'] = 'success';
    $response['data'] = $cities;
} else {
    $response['status'] = 'error';
    $response['message'] = 'No cities found for the selected state.';
}

echo json_encode($response);
$stmt->close();
$conn->close();
?>
