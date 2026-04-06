<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $action_type = isset($_POST['action_type']) ? $_POST['action_type'] : 'add';
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $user_full_name = isset($_POST['user_full_name']) ? trim($_POST['user_full_name']) : '';
    $contact_no_1 = isset($_POST['contact_no_1']) ? trim($_POST['contact_no_1']) : '';
    $email = isset($_POST['user_email_address']) ? trim($_POST['user_email_address']) : '';
    $user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';
    $status = 'Active';
    $password = isset($_POST['password']) ? trim($_POST['password']) : ''; // Hash the default password

    if ($user_id > 0) {
        // Prepare the SQL query to update data in the database
        $stmt = $conn->prepare("UPDATE users SET user_full_name = ?, contact_no_1 = ?, email = ?, password = ?, user_type = ?, status = ?, updated_at = NOW() WHERE user_id = ?");
        
        // Bind parameters
        $stmt->bind_param("ssssssi", $user_full_name, $contact_no_1, $email, $password, $user_type, $status, $user_id);
    } else {
        // Prepare the SQL query to insert data into the database
        $stmt = $conn->prepare("INSERT INTO users (user_full_name, contact_no_1, email, password, user_type, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        
        // Bind parameters
        $stmt->bind_param("ssssss", $user_full_name, $contact_no_1, $email, $password, $user_type, $status);
    }

    // Execute the query
    if ($stmt->execute()) {
        if ($user_id > 0) { 
            // Assume you've added a new donor here and got the donor ID ($user_id)
           $affected_id_NEW = $_SESSION['user_id'];  // Get the current logged-in user's ID
           $user_role = $_SESSION['user_type'];  // Get the user's role
           $action_type = 'Updated User';
           $description = 'User Detail was updated in the system with the Id ' . $user_id;
           $affected_table = 'User';
           $affected_id = $user_id;

           // Log the activity
           log_activity($affected_id_NEW, $user_role, $action_type, $description, $affected_table, $affected_id);
       }else{
           $user_id_for_tracking = $stmt->insert_id;  // This gets the last inserted ID in the current connection

           // Assume you've added a new donor here and got the donor ID ($user_id_for_tracking)
           $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
           $user_role = $_SESSION['user_type'];  // Get the user's role
           $action_type = 'Created User';
           $description = 'User was added to the system with the Id ' . $user_id_for_tracking;
           $affected_table = 'User';
           $affected_id = $user_id_for_tracking;
   
           // Log the activity
           log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
   
       }
        $response['status'] = 'success';
        $response['message'] = ($user_id > 0) ? 'User record updated successfully.' : 'User record saved successfully.';

    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to save user record.';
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
