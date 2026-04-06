<?php
// Include database connection file
include('../../../config/database.php');

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Example of retrieving and sanitizing POST data
    $donor_id = isset($_POST['donor_id']) ? htmlspecialchars($_POST['donor_id']) : '';
    $name_title = isset($_POST['name_title']) ? htmlspecialchars($_POST['name_title']) : '';
    $donor_first_name = isset($_POST['donor_first_name']) ? htmlspecialchars($_POST['donor_first_name']) : '';
    $donor_middle_name = isset($_POST['donor_middle_name']) ? htmlspecialchars($_POST['donor_middle_name']) : '';
    $donor_last_name = isset($_POST['donor_last_name']) ? htmlspecialchars($_POST['donor_last_name']) : '';
    $donor_name = $donor_first_name . ' ' . $donor_middle_name . ' ' . $donor_last_name;
    $donor_reference = isset($_POST['reference_by']) ? $_POST['reference_by'] : '';
    $donor_reference_id = isset($_POST['reference_by_id']) ? $_POST['reference_by_id'] : '';
    $donor_remark = isset($_POST['donor_remark']) ? htmlspecialchars($_POST['donor_remark']) : '';
    $donor_address_line_1 = isset($_POST['donor_address_line_1']) ? htmlspecialchars($_POST['donor_address_line_1']) : '';
    $donor_state = isset($_POST['donor_state']) ? $_POST['donor_state'] : '';
    $donor_city = isset($_POST['donor_city']) ? $_POST['donor_city'] : '';
    $donor_aadhar_no = isset($_POST['donor_aadhar_no']) ? $_POST['donor_aadhar_no'] : '';
    $donor_pan_no = isset($_POST['donor_pan_no']) ? $_POST['donor_pan_no'] : '';
    $donor_pincode = isset($_POST['donor_pincode']) ? htmlspecialchars($_POST['donor_pincode']) : '';
    $donor_email = isset($_POST['donor_email']) ? htmlspecialchars($_POST['donor_email']) : '';
    $donor_primary_contact_no = isset($_POST['donor_primary_contact_no']) ? htmlspecialchars($_POST['donor_primary_contact_no']) : '';
    $donor_alternate_contact_no = isset($_POST['donor_alternate_contact_no']) ? htmlspecialchars($_POST['donor_alternate_contact_no']) : '';
    $donor_nature_of_involvement = isset($_POST['donor_nature_of_involvement']) ? htmlspecialchars($_POST['donor_nature_of_involvement']) : '';
    $donor_occupation = isset($_POST['donor_occupation']) ? htmlspecialchars($_POST['donor_occupation']) : '';
    $donor_date_of_birth = isset($_POST['donor_date_of_birth']) ? $_POST['donor_date_of_birth'] : '';
    $donor_place_of_birth = isset($_POST['donor_place_of_birth']) ? htmlspecialchars($_POST['donor_place_of_birth']) : '';
    $donor_marital_status = isset($_POST['donor_marital_status']) ? htmlspecialchars($_POST['donor_marital_status']) : '';
    $donor_marriage_date = isset($_POST['donor_marriage_date']) ? $_POST['donor_marriage_date'] : '';
    $donor_spouse_name = isset($_POST['donor_spouse_name']) ? htmlspecialchars($_POST['donor_spouse_name']) : '';
    $donor_number_of_children = isset($_POST['donor_number_of_children']) ? htmlspecialchars($_POST['donor_number_of_children']) : '';
    $donor_language = isset($_POST['donor_language']) ? htmlspecialchars($_POST['donor_language']) : '';
    $donor_education = isset($_POST['donor_education']) ? htmlspecialchars($_POST['donor_education']) : '';
    $donor_hobbies = isset($_POST['donor_hobbies']) ? htmlspecialchars($_POST['donor_hobbies']) : '';
    $donor_name_of_employer = isset($_POST['donor_name_of_employer']) ? htmlspecialchars($_POST['donor_name_of_employer']) : '';
    $donor_business_name = isset($_POST['donor_business_name']) ? htmlspecialchars($_POST['donor_business_name']) : '';
    $donor_business_contact = isset($_POST['donor_business_contact']) ? htmlspecialchars($_POST['donor_business_contact']) : '';
    $donor_business_address = isset($_POST['donor_business_address']) ? htmlspecialchars($_POST['donor_business_address']) : '';
    $donor_other_ngo_involvements = isset($_POST['donor_other_ngo_involvements']) ? htmlspecialchars($_POST['donor_other_ngo_involvements']) : '';

    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');
    $created_by = $_SESSION['user_id'];

    $sql = "INSERT INTO donor_master 
                            (   DFullName, DNL, DFN, DMN, DLN,
                                DOB, RefByID, RefByN, DCN1, DCN2,
                                Email1, AadharNumber, PanNumber,
                                Occupation, Rem, PinCode,
                                State, City,  
                                DAddL1, AddBy, AddDate  
                            ) 
                    VALUES  (
                                ?, ?, ?, ?, ?, 
                                ?, ?, ?, ?, ?,
                                ?, ?, ?, ?, ?, 
                                ?, ?, ?, ?, ?, 
                                Now()
                            )";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $response['status'] = 'error';
        $response['message'] = $conn->error;
    } else {
        $stmt->bind_param(
            'ssssssissssssssissss',
            $donor_name, $name_title, $donor_first_name, $donor_middle_name, $donor_last_name,
            $donor_date_of_birth, $donor_reference_id, $donor_reference, $donor_primary_contact_no, $donor_alternate_contact_no,
            $donor_email, $donor_aadhar_no, $donor_pan_no,
            $donor_occupation, $donor_remark, $donor_pincode,
            $donor_state, $donor_city, $donor_address_line_1,
            $created_by
        );

        if ($stmt->execute()) {
             $donor_id_for_tracking = $stmt->insert_id;  // This gets the last inserted ID in the current connection

            // Assume you've added a new donor here and got the donor ID ($donor_id_for_tracking)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Created Donor';
            $description = 'Donor ' . $donor_name . ' was added to the system';
            $affected_table = 'Donors';
            $affected_id = $donor_id_for_tracking;

            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);

            $response['status'] = 'success';
            $response['message'] = 'Donor added successfully';
        } else {
            $response['status'] = 'error';
            $response['message'] = $stmt->error;
        }

        $stmt->close();
    }


    // Close database connection
    $conn->close();

    // Output JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
}

function get_state_id($donor_state, $conn)
{
    // Trim whitespace from the state name
    $state_name = trim($donor_state);
    $state_id = '';
    $stmt = $conn->prepare("SELECT id FROM states WHERE id = ?");
    $stmt->bind_param('s', $state_name);
    $stmt->execute();
    $stmt->bind_result($state_id);
    $stmt->fetch();
    $stmt->close();
    return $state_id;
}

function get_city_id($donor_city, $conn)
{
    // Trim whitespace from the city name
    $city_name = trim($donor_city);
    $city_id = '';
    $stmt = $conn->prepare("SELECT id FROM cities WHERE id = ?");
    $stmt->bind_param('s', $city_name);
    $stmt->execute();
    $stmt->bind_result($city_id);
    $stmt->fetch();
    $stmt->close();
    return $city_id;
}
