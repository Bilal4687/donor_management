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

    // Fetch the amount and donor ID of the donation to be deleted
    $select_stmt = $conn->prepare("SELECT DID, Amo FROM donation_pay WHERE TranID = ?");
    $select_stmt->bind_param("i", $donationId);
    $select_stmt->execute();
    $select_stmt->bind_result($donor_id, $amount);
    $select_stmt->fetch();
    $select_stmt->close();

    if ($donor_id && $amount) {
        // Prepare the SQL query to delete the donation record
        $stmt = $conn->prepare("DELETE FROM donation_pay WHERE TranID = ?");
        $stmt->bind_param("i", $donationId);

        // Execute the query
        if ($stmt->execute()) {
            // Update the DonatedAmt in donor_master by subtracting the deleted amount
            $update_stmt = $conn->prepare("UPDATE donor_master SET DonatedAmt = DonatedAmt - ? WHERE DID = ?");
            $update_stmt->bind_param("ii", $amount, $donor_id);
            $update_stmt->execute();
            
             // Assume you've added a new donor here and got the donor ID ($donation_id_for_tracking)
             $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
             $user_role = $_SESSION['user_type'];  // Get the user's role
             $action_type = 'Donation Deleted';
             $description = 'Donation Detail was Deleted with id ' . $donationId . '.';
             $affected_table = 'Donation';
             $affected_id = $donationId;
 
             // Log the activity
             log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
          
            $update_stmt->close();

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
        $response['message'] = 'Donation record not found.';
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
