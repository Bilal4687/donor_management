<?php
// Include your database connection file
include('../../../config/database.php');

// Check if the required POST data is set
if (isset($_POST['id']) && isset($_POST['is_deleted'])) {
    $id = $_POST['id'];
    $is_deleted = $_POST['is_deleted']; // Should be 0 for restored

    // Update the donor record in the database
    $query = "UPDATE donor_master SET is_deleted = ? WHERE DID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $is_deleted, $id);

    // Execute the query and check the result
    if ($stmt->execute()) {
        // Success response
        echo json_encode(['status' => 'success', 'message' => 'The donor has been restored.']);
    } else {
        // Error response
        echo json_encode(['status' => 'error', 'message' => 'There was an issue restoring the donor.']);
    }

    $stmt->close();
    $conn->close();
} else {
    // Invalid request response
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>

