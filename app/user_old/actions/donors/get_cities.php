<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$state_name = $_POST['state_name'];

$sql = "SELECT DISTINCT City FROM `india_pincode` WHERE State = $state_name";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $response['status'] = 'success';
    $response['data'] = $result->fetch_assoc();
} else {
    $response['status'] = 'error';
    $response['message'] = 'No data found';
}

echo json_encode($response);
$conn->close();
?>
