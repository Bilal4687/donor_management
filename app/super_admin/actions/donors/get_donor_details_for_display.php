<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$donorId = $_POST['id'];

$sql = "SELECT * FROM donor_master WHERE DID = $donorId";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    
    $row = $result->fetch_assoc();

    // Format the date of birth
    if (!empty($row['DOB'])) {
        $date = new DateTime($row['DOB']); // Create a DateTime object
        $formattedDOB = $date->format('d - M - Y'); // Format as '28 - Jan - 2025'
        $row['DOB'] = $formattedDOB;
    }

    $response['status'] = 'success';
    $response['data'] = $row;

} else {
    $response['status'] = 'error';
    $response['message'] = 'No data found';
}

echo json_encode($response);
$conn->close();

?>
