<?php
session_start();
require("../includes/database_connect.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array("success" => false, "message" => "Please login first!"));
    return;
}

$user_id = (int) $_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? (int) $_POST['property_id'] : 0;
if ($property_id <= 0) {
    echo json_encode(array("success" => false, "message" => "Invalid property!"));
    return;
}

$where = "user_id = $user_id AND property_id = $property_id";
$result = mysqli_query($conn, "SELECT id FROM interested_users_properties WHERE $where");

if (mysqli_num_rows($result) > 0) {
    mysqli_query($conn, "DELETE FROM interested_users_properties WHERE $where");
    $interested = false;
} else {
    mysqli_query($conn, "INSERT INTO interested_users_properties (user_id, property_id) VALUES ($user_id, $property_id)");
    $interested = true;
}

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM interested_users_properties WHERE property_id = $property_id");
$row = mysqli_fetch_assoc($result);

echo json_encode(array("success" => true, "interested" => $interested, "count" => (int) $row['total']));
mysqli_close($conn);
