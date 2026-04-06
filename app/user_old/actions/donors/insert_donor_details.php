<?php
// Include database connection file
include('../../../config/database.php');

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Example of retrieving and sanitizing POST data
    $donor_id = isset($_POST['donor_id']) ? htmlspecialchars($_POST['donor_id']) : '';
    $donor_first_name = isset($_POST['donor_first_name']) ? htmlspecialchars($_POST['donor_first_name']) : '';
    $donor_middle_name = isset($_POST['donor_middle_name']) ? htmlspecialchars($_POST['donor_middle_name']) : '';
    $donor_last_name = isset($_POST['donor_last_name']) ? htmlspecialchars($_POST['donor_last_name']) : '';
    $donor_name = $donor_first_name . ' ' . $donor_middle_name . ' ' . $donor_last_name; 
    $donor_reference = isset($_POST['reference_by']) ? $_POST['reference_by'] : '';
    $donor_remark = isset($_POST['donor_remark']) ? htmlspecialchars($_POST['donor_remark']) : '';
    $address = isset($_POST['donor_address_line_1']) ? htmlspecialchars($_POST['donor_address_line_1']) : '';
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
    $name_title = isset($_POST['name_title']) ? htmlspecialchars($_POST['name_title']) : '';

    // Validate required fields
    if (empty($donor_first_name) || empty($donor_state) || empty($donor_city)) {
        $response['status'] = 'error';
        $response['message'] = 'Required fields are empty.';
    } else {
        // // Get state_id and city_id (assuming you have tables for states and cities)
        // $state_id = get_state_id($donor_state, $conn);
        // $city_id = get_city_id($donor_city, $conn);

        // // Check if state_id and city_id are valid
        // if (!$state_id || !$city_id) {
        //     $response['status'] = 'error';
        //     $response['message'] = 'Invalid state or city.';
        // } else {


            $created_at = date('Y-m-d H:i:s');
            $updated_at = date('Y-m-d H:i:s');
            $created_by = $_SESSION['user_id'];

            $sql = "INSERT INTO donors (name_title, reference_by, name, address, pin_code, primary_contact_no, alternate_contact_no, email, aadhar_no, pan_no, nature_of_involvement, remark, date_of_birth, place_of_birth, marital_status, marriage_date, name_of_the_spouse, no_of_childrens, language_spoken, education, hobbies, occupation, name_of_the_employer, name_of_the_business, business_contact_no, business_address, other_ngo_involvement, state_id, city_id, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $response['status'] = 'error';
                $response['message'] = $conn->error;
            } else {
                $stmt->bind_param(
                    'ssssssssssssssssssssssssssssss',
                    $name_title,
                    $donor_reference,
                    $donor_name,
                    $address,
                    $donor_pincode,
                    $donor_primary_contact_no,
                    $donor_alternate_contact_no,
                    $donor_email,
                    $donor_aadhar_no,
                    $donor_pan_no,
                    $donor_nature_of_involvement,
                    $donor_remark,
                    $donor_date_of_birth,
                    $donor_place_of_birth,
                    $donor_marital_status,
                    $donor_marriage_date,
                    $donor_spouse_name,
                    $donor_number_of_children,
                    $donor_language,
                    $donor_education,
                    $donor_hobbies,
                    $donor_occupation,
                    $donor_name_of_employer,
                    $donor_business_name,
                    $donor_business_contact,
                    $donor_business_address,
                    $donor_other_ngo_involvements,
                    $state_id,
                    $city_id,
                    $created_by
                );

                if ($stmt->execute()) {
                    $response['status'] = 'success';
                    $response['message'] = 'Donor added successfully';
                } else {
                    $response['status'] = 'error';
                    $response['message'] = $stmt->error;
                }

                $stmt->close();
            }
        // }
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
