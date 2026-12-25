<?php
require("../includes/database_connect.php");

function reply($success, $message)
{
    echo json_encode(array("success" => $success, "message" => $message));
    exit;
}

$data = array();
foreach (['full_name', 'phone', 'email', 'password', 'college_name', 'gender'] as $field) {
    $data[$field] = isset($_POST[$field]) ? $_POST[$field] : '';
    if ($field != 'password') {
        $data[$field] = trim(strip_tags($data[$field]));
    }
    if ($data[$field] === '') {
        reply(false, "Please fill all the fields!");
    }
}
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// prepared statements: user ka input kabhi SQL query ka hissa nahi banta
try {
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $data['email']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) != 0) {
        reply(false, "This email id is already registered with us!");
    }
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "INSERT INTO users (email, password, full_name, phone, gender, college_name) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $data['email'], $password, $data['full_name'], $data['phone'], $data['gender'], $data['college_name']);
    if (!mysqli_stmt_execute($stmt)) {
        reply(false, "Something went wrong!");
    }
} catch (mysqli_sql_exception $e) {
    reply(false, "Something went wrong!");
}

mysqli_close($conn);
reply(true, "Your account has been created successfully!");
