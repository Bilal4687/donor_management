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
