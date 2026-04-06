<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

if (isset($_POST['state'])) {
    $state = $_POST['state'];

    $sql = "SELECT City FROM india_pincode WHERE State = ? GROUP BY City";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $state);
    $stmt->execute();
    $result = $stmt->get_result();

    $cities = [];
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row['City'];
    }

    if (!empty($cities)) {
        $response['status'] = 'success';
        $response['cities'] = $cities;
    } else {
        $response['status'] = 'error';
        $response['message'] = 'No cities found';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request';
}

echo json_encode($response);
$conn->close();
?>

