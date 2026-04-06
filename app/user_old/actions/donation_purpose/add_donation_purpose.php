<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $purpose_name = isset($_POST['purpose_name']) ? trim($_POST['purpose_name']) : '';
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';
    $purpose_id = isset($_POST['purpose_id']) ? intval($_POST['purpose_id']) : 0; // Default to 0 if not set

    // Validate the form data
    if (empty($purpose_name)) {
        $response['status'] = 'error';
        $response['message'] = 'Donation Purpose Name is required.';
        echo json_encode($response);
        exit();
    }

    if (empty($remark)) {
        $response['status'] = 'error';
        $response['message'] = 'Remark is required.';
        echo json_encode($response);
        exit();
    }

    if ($purpose_id > 0) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE donations__purposes SET purpose_name = ?, remark = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssi", $purpose_name, $remark, $purpose_id);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO donations__purposes (purpose_name, remark, status, created_at, updated_at, created_by) VALUES (?, ?, ?, NOW(), NOW(), ?)");
        
        // Set the status and created_by fields
        $status = 'Active'; // Or set this value based on your logic
        $created_by = $_SESSION['user_id']; // Set this to the current user's ID (for example, from the session)

        // Bind parameters
        $stmt->bind_param("sssi", $purpose_name, $remark, $status, $created_by);
    }

    // Execute the query
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = $purpose_id > 0 ? 'Donation Purpose Updated Successfully..!' : 'Donation Purpose Saved Successfully..!';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to save Donation Purpose.';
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
