<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        // Prepare SQL query to fetch donation data
        $sql = "SELECT d.*, dn.name AS donor_name, dn.id AS donor_id, dp.purpose_name, dp.id AS purpose_id
                FROM donations d
                JOIN donors dn ON d.donor_id = dn.id
                JOIN donations__purposes dp ON d.donation_purpose_id = dp.id
                WHERE d.id = ?";
        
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
?>
