<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        // Prepare SQL query to fetch donation data
        $sql = "SELECT dp.* , dm.DFullName, dm.DCN1, dm.DCN2, dm.Email1, dm.DAddL1
                FROM donation_pay dp 
                JOIN donor_master dm ON dp.DID = dm.DID
                WHERE dp.TranID = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $response['status'] = 'success';
                $response['data'] = $result->fetch_assoc();
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Donation not found.';
            }

            $stmt->close();
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to prepare SQL statement.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Invalid donation ID.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
echo json_encode($response);
