<?php
include_once '../../../config/database.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_donor_id'])) {
    $id = $_POST['edit_donor_id'];
    $edit_title = $_POST['edit_title'];
    $reference_by = $_POST['edit_donor_reference'];
    $name = $_POST['edit_donor_first_name'] . ' ' . $_POST['edit_donor_middle_name'] . ' ' . $_POST['edit_donor_last_name'];
    $address = $_POST['edit_donor_address_line_1'];
    $pin_code = $_POST['edit_donor_pincode'];
    $primary_contact_no = $_POST['edit_donor_primary_contact_no'];
    $alternate_contact_no = $_POST['edit_donor_alternate_contact_no'];
    $email = $_POST['edit_donor_email'];
    $aadhar_no = $_POST['edit_donor_aadhar_no'];
    $pan_no = $_POST['edit_donor_pan_no'];
    $nature_of_involvement = isset($_POST['edit_donor_nature_of_involvement']) ? $_POST['edit_donor_nature_of_involvement'] : '';
    $remark = $_POST['edit_donor_remark'];
    $date_of_birth = $_POST['edit_donor_date_of_birth'];
    $place_of_birth = isset($_POST['edit_donor_place_of_birth']) ? $_POST['edit_donor_place_of_birth'] : '';
    $marital_status = isset($_POST['edit_donor_marital_status']) ?  $_POST['edit_donor_marital_status'] : '';
    $marriage_date = isset($_POST['edit_donor_marriage_date']) ?  $_POST['edit_donor_marriage_date'] : '';
    $name_of_the_spouse = isset($_POST['edit_donor_spouse_name']) ?  $_POST['edit_donor_spouse_name'] : '';
    $no_of_childrens = isset($_POST['edit_donor_number_of_children']) ?  $_POST['edit_donor_number_of_children'] : '';
    $language_spoken = isset($_POST['edit_donor_language']) ? $_POST['edit_donor_language'] : '';
    $education = isset($_POST['edit_donor_education']) ? $_POST['edit_donor_education'] : '';
    $hobbies = isset($_POST['edit_donor_hobbies']) ? $_POST['edit_donor_hobbies'] : '';
    $occupation = $_POST['edit_donor_occupation'];
    $name_of_the_employer = isset($_POST['edit_donor_name_of_employer']) ? $_POST['edit_donor_name_of_employer'] : '';
    $name_of_the_business = isset($_POST['edit_donor_business_name']) ? $_POST['edit_donor_business_name'] : '';
    $business_contact_no = isset($_POST['edit_donor_business_contact']) ? $_POST['edit_donor_business_contact'] : '';
    $business_address = isset($_POST['edit_donor_business_address']) ? $_POST['edit_donor_business_address'] : '';
    $other_ngo_involvement = isset($_POST['edit_donor_other_ngo_involvements']) ? $_POST['edit_donor_other_ngo_involvements'] : '';
    $state_id = $_POST['edit_donor_state'];
    $city_id = $_POST['edit_donor_city'];

    $sql = "UPDATE donors SET 
                reference_by = ?, 
                name = ?, 
                name_title = ?, 
                address = ?, 
                pin_code = ?, 
                primary_contact_no = ?, 
                alternate_contact_no = ?, 
                email = ?, 
                aadhar_no = ?, 
                pan_no = ?, 
                nature_of_involvement = ?, 
                remark = ?, 
                date_of_birth = ?, 
                place_of_birth = ?, 
                marital_status = ?, 
                marriage_date = ?, 
                name_of_the_spouse = ?, 
                no_of_childrens = ?, 
                language_spoken = ?, 
                education = ?, 
                hobbies = ?, 
                occupation = ?, 
                name_of_the_employer = ?, 
                name_of_the_business = ?, 
                business_contact_no = ?, 
                business_address = ?, 
                other_ngo_involvement = ?, 
                state_id = ?, 
                city_id = ?, 
                updated_at = NOW()
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        function bindParams($stmt, $params)
        {
            $types = str_repeat('s', count($params) - 1) . 'i';
            $stmt->bind_param($types, ...$params);
        }

        $params = [
            $reference_by,
            $name,
            $edit_title,
            $address,
            $pin_code,
            $primary_contact_no,
            $alternate_contact_no,
            $email,
            $aadhar_no,
            $pan_no,
            $nature_of_involvement,
            $remark,
            $date_of_birth,
            $place_of_birth,
            $marital_status,
            $marriage_date,
            $name_of_the_spouse,
            $no_of_childrens,
            $language_spoken,
            $education,
            $hobbies,
            $occupation,
            $name_of_the_employer,
            $name_of_the_business,
            $business_contact_no,
            $business_address,
            $other_ngo_involvement,
            $state_id,
            $city_id,
            $id
        ];

        bindParams($stmt, $params);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            $error = $stmt->error ? $stmt->error : 'Unknown error';
            echo json_encode(['success' => false, 'message' => 'Failed to update donor details: ' . $error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare SQL statement']);
        error_log('Failed to prepare SQL statement: ' . $conn->error);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

$conn->close();
?>