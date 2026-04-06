<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$purposeId = $_POST['id'];

$sql = "SELECT * FROM donation_purpose WHERE PurID = $purposeId";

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
