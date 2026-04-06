<?php
include '../../../config/database.php'; // Include your database connection file

if (isset($_POST['pincode'])) {
    $pincode = $_POST['pincode'];

    $query = "SELECT State, City FROM india_pincode WHERE PinCode = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $pincode);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'state' => $row['State'], 'city' => $row['City']]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>
