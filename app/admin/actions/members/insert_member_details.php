<?php
// Include database connection file
include ('../../../config/database.php');

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Example of retrieving and sanitizing POST data
    $member_name = isset($_POST['member_name']) ? htmlspecialchars($_POST['member_name']) : '';
    $member_type = isset($_POST['member_type']) ? htmlspecialchars($_POST['member_type']) : '';
    $member_address_line_1 = isset($_POST['member_address_line_1']) ? htmlspecialchars($_POST['member_address_line_1']) : '';
    $member_address_line_2 = isset($_POST['member_address_line_2']) ? htmlspecialchars($_POST['member_address_line_2']) : '';
    $member_state = isset($_POST['member_state']) ? $_POST['member_state'] : '';
    $member_city = isset($_POST['member_city']) ? $_POST['member_city'] : '';
    $member_pincode = isset($_POST['member_pincode']) ? $_POST['member_pincode'] : '';
    $member_primary_contact_no = isset($_POST['member_primary_contact_no']) ? $_POST['member_primary_contact_no'] : '';
    $member_alternate_contact_no = isset($_POST['member_alternate_contact_no']) ? $_POST['member_alternate_contact_no'] : '';
    $member_dob = isset($_POST['member_dob']) ? $_POST['member_dob'] : '';
    $member_marriage_date = isset($_POST['member_marriage_date']) ? $_POST['member_marriage_date'] : '';
    $member_aadhar_no = isset($_POST['member_aadhar_no']) ? $_POST['member_aadhar_no'] : '';
    $member_pan_no = isset($_POST['member_pan_no']) ? $_POST['member_pan_no'] : '';
    $member_remark = isset($_POST['member_remark']) ? $_POST['member_remark'] : '';
    $member_status = isset($_POST['member_status']) ? $_POST['member_status'] : '';

    // Validate required fields
    if (empty($member_name) || empty($member_state) || empty($member_city)) {
        $response['status'] = 'error';
        $response['message'] = 'Required fields are empty.';
    } else {
        // Get state_id and city_id (assuming you have tables for states and cities)
        $state_id = get_state_id($member_state, $conn);
        $city_id = get_city_id($member_city, $conn);

        // Check if state_id and city_id are valid
        if (!$state_id || !$city_id) {
            $response['status'] = 'error';
            $response['message'] = 'Invalid state or city.';
        } else {
            // Concatenate address lines with a comma
            $address = $member_address_line_1 . ' ' . $member_address_line_2;

            $created_at = date('Y-m-d H:i:s');
            $updated_at = date('Y-m-d H:i:s');
            $created_by = 1; // Replace with the actual user ID of the creator

            $sql = "INSERT INTO members (member_type, name, primary_contact_no, alternate_contact_no, date_of_birth, marriage_date, address, pincode, aadhar_no, pan_no, remark, status, state_id, city_id, created_at, updated_at, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $response['status'] = 'error';
                $response['message'] = $conn->error;
            } else {
                $stmt->bind_param('sssssssssssssisss', $member_type, $member_name, $member_primary_contact_no, $member_alternate_contact_no, $member_dob, $member_marriage_date, $address, $member_pincode, $member_aadhar_no, $member_pan_no, $member_remark, $member_status, $state_id, $city_id, $created_at, $updated_at, $created_by);

                if ($stmt->execute()) {
                    $response['status'] = 'success';
                    $response['message'] = 'Member added successfully';
                } else {
                    $response['status'] = 'error';
                    $response['message'] = $stmt->error;
                }

                $stmt->close();
            }
        }
    }

    // Close database connection
    $conn->close();

    // Output JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
}

function get_state_id($member_state, $conn)
{
    $state_id = '';
    // Trim whitespace from the state name
    $state_name = trim($member_state);

    $stmt = $conn->prepare("SELECT id FROM states WHERE id = ?");
    $stmt->bind_param('s', $state_name);
    $stmt->execute();
    $stmt->bind_result($state_id);
    $stmt->fetch();
    $stmt->close();
    return $state_id;
}

function get_city_id($member_city, $conn)
{
    // Trim whitespace from the city name
    $city_name = trim($member_city);
    $city_id = '';
    $stmt = $conn->prepare("SELECT id FROM cities WHERE id = ?");
    $stmt->bind_param('s', $city_name);
    $stmt->execute();
    $stmt->bind_result($city_id);
    $stmt->fetch();
    $stmt->close();
    return $city_id;
}
?>