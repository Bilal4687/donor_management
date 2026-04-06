<?php
include_once '../../../config/database.php';

// Check if the request method is POST and edit_member_id is set
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_member_id'])) {
    // Assign POST data to variables
    $id = isset($_POST['edit_member_id']) ? $_POST['edit_member_id'] : ' ';
    $member_type = isset($_POST['edit_member_type']) ? $_POST['edit_member_type'] : ' ';
    $name = isset($_POST['edit_member_name']) ? $_POST['edit_member_name'] : ' ';
    $address1 = isset($_POST['edit_member_address_line_1']) ? $_POST['edit_member_address_line_1'] : ' ';
    $address2 = isset($_POST['edit_member_address_line_2']) ? $_POST['edit_member_address_line_2'] : ''; // Assuming this contains both lines separated by comma
    $state_id = isset($_POST['edit_member_state']) ? $_POST['edit_member_state'] : ' ';
    $city_id = isset($_POST['edit_member_city']) ? $_POST['edit_member_city'] : ' ';
    $pincode = isset($_POST['edit_member_pincode']) ? $_POST['edit_member_pincode'] : ' ';
    $primary_contact_no = isset($_POST['edit_member_primary_contact_no']) ? $_POST['edit_member_primary_contact_no'] : ' ';
    $alternate_contact_no = isset($_POST['edit_member_alternate_contact_no']) ? $_POST['edit_member_alternate_contact_no'] : ' ';
    $date_of_birth = isset($_POST['edit_member_dob']) ? $_POST['edit_member_dob'] : ' ';
    $marriage_date = isset($_POST['edit_member_marriage_date']) ? $_POST['edit_member_marriage_date'] : ' ';
    $aadhar_no = isset($_POST['edit_member_aadhar_no']) ? $_POST['edit_member_aadhar_no'] : ' ';
    $pan_no = isset($_POST['edit_member_pan_no']) ? $_POST['edit_member_pan_no'] : ' ';
    $remark = isset($_POST['edit_member_remark']) ? $_POST['edit_member_remark'] : ' ';
    
    

    // Combine address lines with a comma if both are provided
    $address = $address1;
    if (!empty($address2)) {
        $address .= ' ' . $address2;
    }

    // Prepare SQL statement for updating member details
    $sql = "UPDATE members SET member_type = ?, name = ?, address = ?, state_id = ?, city_id = ?, pincode = ?, primary_contact_no = ?, alternate_contact_no = ?, date_of_birth = ?, marriage_date = ?, aadhar_no = ?, pan_no = ?, remark = ? WHERE id = ?";

    // Prepare and bind parameters to the SQL statement
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('sssiiisssssssi', $member_type, $name, $address, $state_id, $city_id, $pincode, $primary_contact_no, $alternate_contact_no, $date_of_birth, $marriage_date, $aadhar_no, $pan_no, $remark, $id);

        // Execute the statement and check if it was successful
        if ($stmt->execute()) {
            // If successful, return success JSON response
            echo json_encode(['success' => true]);
        } else {
            // If execution fails, return error JSON response with message
            echo json_encode(['success' => false, 'message' => 'Failed to update member']);
            // Optionally, you can log the error for debugging purposes
            error_log('Failed to execute SQL statement: ' . $stmt->error);
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        // If statement preparation fails, return error JSON response
        echo json_encode(['success' => false, 'message' => 'Failed to prepare SQL statement']);
        // Optionally, log the error
        error_log('Failed to prepare SQL statement: ' . $conn->error);
    }
} else {
    // If the request method is not POST or edit_member_id is not set, return an error response
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

// Close the database connection
$conn->close();
?>