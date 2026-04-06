<?php 
    require_once "../../../config/database.php";

    $user_id = $_SESSION['user_id'];
    $email = '';
    $oldpassword = '';
    $userType = '';
    $status = '';

    // Fetch user data based on the provided user ID
    if ($user_id) {
        $sql = "SELECT email, password, user_type, status FROM users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($email, $oldpassword, $userType, $status);
        $stmt->fetch();
        $stmt->close();
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $submitted_old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_new_password = $_POST['confirm_new_password'];

        // Check if new password and confirm new password match
        if ($new_password === $confirm_new_password) {
            // Verify old password
            if (password_verify($submitted_old_password, $oldpassword)) {
                // Old password is correct

                // Update the password in the database
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET password = ? WHERE user_id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $hashed_new_password, $user_id);
                if ($update_stmt->execute()) {
                    // Password updated successfully
                    echo "success";
                } else {
                    // Error updating password
                    echo "error";
                }
                $update_stmt->close();
            } else {
                // Old password is incorrect
                echo "incorrect_old_password";
            }
        } else {
            // New password and confirm new password don't match
            echo "password_mismatch";
        }
    }
?>
