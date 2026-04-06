<?php
include_once '../../../config/database.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_donor_id'])) {
    // Get POST data
    $edit_donor_id = $_POST['edit_donor_id'];
    $edit_title = $_POST['edit_title'];
    $edit_first_name = $_POST['edit_donor_first_name'];
    $edit_middle_name = $_POST['edit_donor_middle_name'];
    $edit_last_name = $_POST['edit_donor_last_name'];
    $edit_donor_full_name = $edit_first_name . ' ' . $edit_middle_name . ' ' . $edit_last_name;
    $edit_dob = $_POST['edit_donor_date_of_birth'];
    $edit_donor_reference_by = $_POST['edit_donor_reference'];
    $edit_donor_reference_id = $_POST['edit_donor_reference_id'];
    $edit_donor_primary_contact_no = $_POST['edit_donor_primary_contact_no'];
    $edit_donor_alternate_contact_no = $_POST['edit_donor_alternate_contact_no'];
    $edit_donor_email = $_POST['edit_donor_email'];
    $edit_donor_aadhar_no = $_POST['edit_donor_aadhar_no'];
    $edit_donor_pan_no = $_POST['edit_donor_pan_no'];
    $edit_donor_occupation = $_POST['edit_donor_occupation'];
    $edit_donor_remark = $_POST['edit_donor_remark'];
    $edit_donor_pincode = $_POST['edit_donor_pincode'];
    $donor_state_for_edit = $_POST['donor_state_for_edit'];
    $donor_city_for_edit = $_POST['donor_city_for_edit'];
    $edit_donor_address_line_1 = $_POST['edit_donor_address_line_1'];
    $updated_at = date('Y-m-d H:i:s');
    $created_by = $_SESSION['user_id'];

    // SQL query
    $sql = "UPDATE donor_master SET 
                DFullName = ?, DNL = ?, DFN = ?, DMN = ?, DLN = ?, 
                DOB = ?, RefByID = ?, RefByN = ?, DCN1 = ?, DCN2 = ?, 
                Email1 = ?, AadharNumber = ?, PanNumber = ?, 
                Occupation = ?, Rem = ?, PinCode = ?, 
                State = ?, City = ?, DAddL1 = ?, 
                LUpDate = Now(), LUpBy = ? 
            WHERE DID = ?";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param(
            'ssssssisssssssssssssi',
            $edit_donor_full_name,
            $edit_title,
            $edit_first_name,
            $edit_middle_name,
            $edit_last_name,
            $edit_dob,
            $edit_donor_reference_id,
            $edit_donor_reference_by,
            $edit_donor_primary_contact_no,
            $edit_donor_alternate_contact_no,
            $edit_donor_email,
            $edit_donor_aadhar_no,
            $edit_donor_pan_no,
            $edit_donor_occupation,
            $edit_donor_remark,
            $edit_donor_pincode,
            $donor_state_for_edit,
            $donor_city_for_edit,
            $edit_donor_address_line_1,
            $created_by,
            $edit_donor_id
        );

        // Execute the query
        if ($stmt->execute()) { 
            $donor_id_for_tracking = $edit_donor_id;  // This gets the last inserted ID in the current connection

            // Assume you've added a new donor here and got the donor ID ($donor_id_for_tracking)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Donor Updated';
            $description = 'Donor ' . $edit_donor_full_name . ' was Update in the system.';
            $affected_table = 'Donors';
            $affected_id = $donor_id_for_tracking;

            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);

            $response['status'] = 'success';
            $response['message'] = 'Donor updated successfully';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to update donor: ' . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to prepare SQL statement: ' . $conn->error;
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request';
}

// Return response as JSON
echo json_encode($response);

// Close the connection
$conn->close();
?>
