<?php
include_once('../../config/db.php');

$name    = mysqli_real_escape_string($con, $_POST['name'] ?? '');
$phone   = mysqli_real_escape_string($con, $_POST['phone'] ?? '');
$email   = mysqli_real_escape_string($con, $_POST['email'] ?? '');
$address = mysqli_real_escape_string($con, $_POST['address'] ?? '');

$cars = $_POST['cars'] ?? [];   

$clean_cars = [];
foreach ($cars as $car) {
    $clean_cars[] = mysqli_real_escape_string($con, $car);
}

$car_types = implode(',', $clean_cars);

$sql_insert = mysqli_query(
    $con,
    "INSERT INTO contact_us(name, phone_no, email, address, enqury_for, status)
     VALUES ('$name', '$phone', '$email', '$address', '$car_types', 1)"
);

if ($sql_insert) {
    echo json_encode([
        'status' => true,
        'message' => 'Enquiry submitted successfully'
    ]);
} else {
    echo json_encode([
        'status' => false,
        'message' => mysqli_error($con)
    ]);
}
