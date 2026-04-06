<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$memberId = $_POST['id'];

$sql = "SELECT * FROM members WHERE id = $memberId";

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
