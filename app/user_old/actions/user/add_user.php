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
    $contact_no_2 = isset($_POST['contact_no_2']) ? trim($_POST['contact_no_2']) : '';
    $contact_no_3 = isset($_POST['contact_no_3']) ? trim($_POST['contact_no_3']) : '';
    $nature_of_work = isset($_POST['nature_of_work']) ? trim($_POST['nature_of_work']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $default_password = password_hash('123456', PASSWORD_DEFAULT); // Hash the default password

    // Validate the form data
    if (empty($user_full_name) || empty($contact_no_1) || empty($email) || empty($user_type) || empty($status)) {
        $response['status'] = 'error';
        $response['message'] = 'All required fields must be filled.';
        echo json_encode($response);
        exit();
    }

    if ($action_type == 'add') {
        // Prepare the SQL query to insert data into the database
        $stmt = $conn->prepare("INSERT INTO users (user_full_name, contact_no_1, contact_no_2, contact_no_3, nature_of_work, email, password, user_type, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        
        // Bind parameters
        $stmt->bind_param("sssssssss", $user_full_name, $contact_no_1, $contact_no_2, $contact_no_3, $nature_of_work, $email, $default_password, $user_type, $status);
    } else {
        // Prepare the SQL query to update data in the database
        $stmt = $conn->prepare("UPDATE users SET user_full_name = ?, contact_no_1 = ?, contact_no_2 = ?, contact_no_3 = ?, nature_of_work = ?, email = ?, user_type = ?, status = ?, updated_at = NOW() WHERE user_id = ?");
        
        // Bind parameters
        $stmt->bind_param("ssssssssi", $user_full_name, $contact_no_1, $contact_no_2, $contact_no_3, $nature_of_work, $email, $user_type, $status, $user_id);
    }

    // Execute the query
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = ($action_type == 'add') ? 'User record saved successfully.' : 'User record updated successfully.';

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
