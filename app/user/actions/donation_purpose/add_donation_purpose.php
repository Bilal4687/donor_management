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
    $created_at = date('d, M, Y');
    $created_by = $_SESSION['user_full_name'];
    // Validate the form data
    if (empty($purpose_name)) {
        $response['status'] = 'error';
        $response['message'] = 'Donation Purpose Name is required.';
        echo json_encode($response);
        exit();
    }

    if ($purpose_id > 0) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE donation_purpose SET PurName = ?, Rem = ?, LUpDate = Now(), LastUpBy = ? WHERE PurID = ?");
        $stmt->bind_param("sssi", $purpose_name, $remark, $created_by, $purpose_id);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO donation_purpose (PurName, Rem, status, AddDate, AddBy) VALUES (?, ?, ?, Now(), ?)");
        // Set the status and created_by fields
        $status = 'Active'; // Or set this value based on your logic
        // Bind parameters
        $stmt->bind_param("ssss", $purpose_name, $remark, $status, $created_by);
    }

    // Execute the query
    if ($stmt->execute()) {

        if ($purpose_id > 0) { 
             // Assume you've added a new donor here and got the donor ID ($purpose_id)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Updated Donation Purpose';
            $description = 'Donation Purpose was updated in the system with the Id ' . $purpose_id;
            $affected_table = 'Donation Purpose';
            $affected_id = $purpose_id;

            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
        }else{
            $donation_purpose_id_for_tracking = $stmt->insert_id;  // This gets the last inserted ID in the current connection

            // Assume you've added a new donor here and got the donor ID ($donation_purpose_id_for_tracking)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Created Donation Purpose';
            $description = 'Donation Purpose was added to the system with the Id ' . $donation_purpose_id_for_tracking;
            $affected_table = 'Donation Purpose';
            $affected_id = $donation_purpose_id_for_tracking;
    
            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
    
        }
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
