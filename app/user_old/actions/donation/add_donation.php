<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $action_type = isset($_POST['action_type']) ? $_POST['action_type'] : '';
    $donation_id = isset($_POST['donation_id']) ? intval($_POST['donation_id']) : 0; // If donation_id is present, it's an edit action

    $donor_id = isset($_POST['donor_id']) ? intval($_POST['donor_id']) : 0;
    $donation_purpose_id = isset($_POST['donation_purpose_id']) ? intval($_POST['donation_purpose_id']) : 0;
    $reference_no = isset($_POST['reference_no']) ? trim($_POST['reference_no']) : '';
    $receipt_no = isset($_POST['receipt_no']) ? trim($_POST['receipt_no']) : '';
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';
    $donation_date = isset($_POST['donation_date']) ? $_POST['donation_date'] : date('Y-m-d');
    $created_by = $_SESSION['user_id']; // Set this to the current user's ID

    // Validate the form data
    if ($donation_purpose_id <= 0 || empty($reference_no) || empty($receipt_no) || $amount <= 0 || empty($payment_method) || empty($remark)) {
        $response['status'] = 'error';
        $response['message'] = 'All fields are required.';
        echo json_encode($response);
        exit();
    }

    // Prepare SQL query based on action type
    if ($action_type == 'add') {
        // Insert new donation record
        $stmt = $conn->prepare("INSERT INTO donations (donor_id, donation_purpose_id, reference_no, receipt_no, amount, payment_method, remark, donation_date, created_at, updated_at, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?)");
        $stmt->bind_param("iissssssi", $donor_id, $donation_purpose_id, $reference_no, $receipt_no, $amount, $payment_method, $remark, $donation_date, $created_by);
    } elseif ($action_type == 'edit' && $donation_id > 0) {
        // Update existing donation record
        $stmt = $conn->prepare("UPDATE donations SET donor_id=?, donation_purpose_id=?, reference_no=?, receipt_no=?, amount=?, payment_method=?, remark=?, donation_date=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("iissssssi", $donor_id, $donation_purpose_id, $reference_no, $receipt_no, $amount, $payment_method, $remark, $donation_date, $donation_id);
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Invalid action or donation ID.';
        echo json_encode($response);
        exit();
    }

    // Execute the query
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = ($action_type == 'add') ? 'Donation stored successfully.' : 'Donation updated successfully.';
    } else {
        $response['status'] = 'error';
        $response['message'] = ($action_type == 'add') ? 'Failed to store donation.' : 'Failed to update donation.';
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
