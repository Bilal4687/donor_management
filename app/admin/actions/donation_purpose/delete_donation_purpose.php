<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        // Prepare the SQL query to delete the record
        $stmt = $conn->prepare("DELETE FROM donation_purpose WHERE PurID = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            
                // Assume you've added a new donor here and got the donor ID ($donor_id_for_tracking)
                $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
                $user_role = $_SESSION['user_type'];  // Get the user's role
                $action_type = 'Donation Purpose Deleted';
                $description = 'Donation Purpose was deleted from the system with the id ' .$id;
                $affected_table = 'Donation Purposes';
                $affected_id = $id;
    
                // Log the activity
                log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
    


            $response['status'] = 'success';
            $response['message'] = 'Donation Purpose deleted successfully.';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to delete Donation Purpose.';
        }

        $stmt->close();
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
?>
