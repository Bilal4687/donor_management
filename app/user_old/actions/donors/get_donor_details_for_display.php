<?php
require_once '../../../config/database.php'; // Adjust the path as necessary

$response = array();

$donorId = $_POST['id'];

// Query to get donor details along with the total donated amount
$sqlDonor = "SELECT d.*,
        --  c.city, s.name AS state, 
             COALESCE(SUM(dn.amount), 0) AS total_donated
             FROM donors d 
            --  JOIN cities c ON d.city_id = c.id
            --  JOIN states s ON d.state_id = s.id
             LEFT JOIN donations dn ON d.id = dn.donor_id
             WHERE d.id = $donorId
             GROUP BY d.id";

$resultDonor = $conn->query($sqlDonor);

if ($resultDonor->num_rows > 0) {
    $donorData = $resultDonor->fetch_assoc();

    $response['status'] = 'success';
    $response['data'] = $donorData;
} else {
    $response['status'] = 'error';
    $response['message'] = 'No data found';
}

echo json_encode($response);
$conn->close();
?>
