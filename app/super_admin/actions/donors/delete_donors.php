<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $is_deleted = 1; // Should be 0 for restored

    

    if ($id > 0) {
        // Prepare SQL query to check if there are donations related to the donor
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM donation_pay WHERE DID = ?");
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $checkStmt->bind_result($donationCount);
        $checkStmt->fetch();
        $checkStmt->close();

        if ($donationCount > 0) {

            // Donor has related donations
            $response['status'] = 'error';
            $response['message'] = 'Cannot delete this donor as they have associated donations.';
        } else {
            // Prepare the SQL query to delete the record
            $query = "UPDATE donor_master SET is_deleted = ? WHERE DID = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $is_deleted, $id);

            if ($stmt->execute()) {

                  // Assume you've added a new donor here and got the donor ID ($donor_id_for_tracking)
                     $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
                     $user_role = $_SESSION['user_type'];  // Get the user's role
                     $action_type = 'Donor Deleted';
                     $description = 'Donor was moved to recycle bin with the id ' .$id;
                     $affected_table = 'Donors';
                     $affected_id = $id;
         
                     // Log the activity
                     log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
         

                $response['status'] = 'success';
                $response['message'] = 'Donor deleted successfully.';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Failed to delete donor.';
            }

            $stmt->close();
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Invalid ID.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
echo json_encode($response);
