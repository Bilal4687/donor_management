<?php
// Include your database configuration file
include '../../../config/database.php';

// Initialize response array
$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data

    $action_type = isset($_POST['action_type']) ? $_POST['action_type'] : '';

    $tran_id = isset($_POST['donation_id']) ? intval($_POST['donation_id']) : 0; // If donation_id is present, it's an edit action
    $donor_id = isset($_POST['donor_id_for_donation']) ? intval($_POST['donor_id_for_donation']) : 0;
    $donation_purpose_id = isset($_POST['donation_purpose_id']) ? trim($_POST['donation_purpose_id']) : 0;
    $receipt_no = isset($_POST['receipt_no']) ? trim($_POST['receipt_no']) : '';
    // Get the amount from the POST data, convert it to a float, or set it to 0 if not provided
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

    // Get the total donated amount from the POST data and convert it to a float
    $total_donated_amount = isset($_POST['total_donated_amount']) ? floatval($_POST['total_donated_amount']) : 0;

    // Add the amount to the total donated amount
    $total_amount = $total_donated_amount + $amount;

    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';
    $donation_date = isset($_POST['donation_date']) ? $_POST['donation_date'] : date('Y-m-d');
    $created_at = date('Y-m-d H:i:s');
    $created_by = $_SESSION['user_full_name']; // Set this to the current user's ID

    // Prepare SQL query based on action type
    if ($action_type == 'add') {

        // Insert new donation record
        $stmt = $conn->prepare("INSERT INTO donation_pay 
                                (DID, DonPur, 
                                    ToAmt, 
                                    RecNo, DonDate,
                                    PayMode, Amo, 
                                    Rem,
                                    EntDate, EntBy 
                                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, Now(), ?)");
        $stmt->bind_param(
            "isisssiss",
            $donor_id,
            $donation_purpose_id,
            $total_amount,
            $receipt_no,
            $donation_date,
            $payment_method,
            $amount,
            $remark,
            $created_by
        );
    } elseif ($action_type == 'edit' && $tran_id > 0) {
        // Fetch the current amount from donation_pay for the given TranID
        $select_total_amount_stmt = $conn->prepare("SELECT dp.Amo, dm.DonatedAmt, dp.ToAmt 
                            FROM donor_master dm 
                            JOIN donation_pay dp ON dm.DID = dp.DID
                            WHERE dm.DID = ? ORDER BY dp.DonDate DESC, dp.DID DESC  -- First order by donation date, then by donation ID
                            LIMIT 1");

        $select_total_amount_stmt->bind_param("i", $donor_id);
        $select_total_amount_stmt->execute();
        $select_total_amount_stmt->bind_result($Amo, $DonatedAmt, $ToAmt);
        $select_total_amount_stmt->fetch();
        $select_total_amount_stmt->close();

        // FOR UNDERSTANDING PURPOSE STARTED
        // $Amo = 3000;
        // $DonatedAmt = 5500;
        // $ToAmt = 5500;
        // FOR UNDERSTANDING PURPOSE ENDED

        // Calculate the difference
        

        $amount_DonatedAmt = $DonatedAmt - $Amo; //5500 - 3000 = 1500
        $amount_ToAmt = $ToAmt - $Amo; // 5500 - 3000 = 1500

        $new_amount_DonatedAmt = $amount_DonatedAmt; //1500
        $new_amount_ToAmt = $amount_ToAmt; //1500

        $edit_amount_DonatedAmt = $new_amount_DonatedAmt + $amount; //1500 + new updated amount
        $edit_amount_ToAmt = $new_amount_ToAmt + $amount; //1500 + new updated amount

        // Update existing donation record
        $stmt = $conn->prepare("UPDATE donation_pay SET 
                    DID = ?, DonPur = ?, 
                    ToAmt = ?, 
                    RecNo = ?, DonDate = ?, 
                    PayMode = ?, Amo = ?, 
                    Rem = ?, 
                    LUpDate = Now(), 
                    LUpBy = ? 
                    WHERE TranID = ?");
        $stmt->bind_param(
            "isisssissi",
            $donor_id,
            $donation_purpose_id,
            $edit_amount_ToAmt,
            $receipt_no,
            $donation_date,
            $payment_method,
            $amount,
            $remark,
            $created_by,
            $tran_id
        );
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Invalid action or donation ID.';
        echo json_encode($response);
        exit();
    }

    // Execute the query
    if ($stmt->execute()) {
        if ($action_type == 'add') {
            // Step 2: Fetch the current total_donated_amount from donor_master
            $select_stmt = $conn->prepare("SELECT DonatedAmt FROM donor_master WHERE DID = ?");
            $select_stmt->bind_param("i", $donor_id);
            $select_stmt->execute();
            $select_stmt->bind_result($current_total_donated_amount);
            $select_stmt->fetch();
            $select_stmt->close();

            // Step 3: Add the current donation amount to the fetched total_donated_amount
            $new_total_donated_amount = $current_total_donated_amount + $amount;

            // Step 4: Update the total_donated_amount in donor_master
            $update_stmt = $conn->prepare("UPDATE donor_master SET DonatedAmt = ? WHERE DID = ?");
            $update_stmt->bind_param("ii", $new_total_donated_amount, $donor_id);

            $update_stmt->execute();
            $donation_id_for_tracking = $stmt->insert_id;  // This gets the last inserted ID in the current connection

            // Assume you've added a new donor here and got the donor ID ($donation_id_for_tracking)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Created Donation';
            $description = 'Donation of ' . $amount . ' for ' . $donation_purpose_id . ' was given by donor with id ' . $donor_id . '.';
            $affected_table = 'Donation';
            $affected_id = $donation_id_for_tracking;

            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);


            $update_stmt->close();
        } else {
            // Step 4: Update the total_donated_amount in donor_master
            $update_stmt_for_edit = $conn->prepare("UPDATE donor_master SET DonatedAmt = ? WHERE DID = ?");
            $update_stmt_for_edit->bind_param("ii", $edit_amount_DonatedAmt, $donor_id);
            $update_stmt_for_edit->execute();
            // Assume you've added a new donor here and got the donor ID ($donation_id_for_tracking)
            $user_id = $_SESSION['user_id'];  // Get the current logged-in user's ID
            $user_role = $_SESSION['user_type'];  // Get the user's role
            $action_type = 'Donation Updated';
            $description = 'Donation Detail was updated with id ' . $tran_id . '.';
            $affected_table = 'Donation';
            $affected_id = $tran_id;

            // Log the activity
            log_activity($user_id, $user_role, $action_type, $description, $affected_table, $affected_id);
            $update_stmt_for_edit->close();
        }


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
