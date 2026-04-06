<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the donation ID from the POST data
    $donationId = isset($_POST['id']) ? intval($_POST['id']) : 0;

    // Validate donation ID
    if ($donationId <= 0) {
        $response['status'] = 'error';
        $response['message'] = 'Invalid donation ID.';
        echo json_encode($response);
        exit();
    }

    // Prepare the SQL query to delete the donation record
    $stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
    $stmt->bind_param("i", $donationId);

    // Execute the query
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Donation deleted successfully.';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to delete donation.';
    }

    // Close the statement
    $stmt->close();
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
echo json_encode($response);
?>
