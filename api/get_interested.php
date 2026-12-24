<?php
session_start();
require "../includes/database_connect.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Please login first!"]);
    exit;
}
$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT p.* FROM interested_users_properties iup
        INNER JOIN properties p ON iup.property_id = p.id
        WHERE iup.user_id = $user_id";
$result = mysqli_query($conn, $sql);
if (!$result) {
    echo json_encode(["success" => false, "message" => "Something went wrong!"]);
    exit;
}

$properties = [];
foreach (mysqli_fetch_all($result, MYSQLI_ASSOC) as $row) {
    $images = glob("../img/properties/" . $row['id'] . "/*");
    $properties[] = [
        "id" => (int) $row['id'],
        "name" => $row['name'],
        "address" => $row['address'],
        "gender" => $row['gender'],
        "rent" => (int) $row['rent'],
        "rating" => round(($row['rating_clean'] + $row['rating_food'] + $row['rating_safety']) / 3, 1),
        "image" => $images ? substr($images[0], 3) : ""
    ];
}
echo json_encode(["success" => true, "properties" => $properties]);
