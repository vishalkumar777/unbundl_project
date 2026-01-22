<?php
include_once('../../config/db.php');

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['status' => 'failed', 'message' => 'ID is missing']);
    exit;
}

if (!isset($_POST['name']) || empty($_POST['name'])) {
    echo json_encode(['status' => 'failed', 'message' => 'Name is missing']);
    exit;
}

if (!isset($_POST['description']) || empty($_POST['description'])) {
    echo json_encode(['status' => 'failed', 'message' => 'Description is missing']);
    exit;
}

$id   = mysqli_real_escape_string($con, $_POST['id']);
$name = mysqli_real_escape_string($con, $_POST['name']);
$description = mysqli_real_escape_string($con, $_POST['description']);

if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {

$file_tmp  = $_FILES['image']['tmp_name'];
$file_name = $_FILES['image']['name'];
$file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

$allowed = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($file_ext, $allowed)) {
    echo json_encode(['status' => 'failed', 'message' => 'Invalid file type']);
    exit;
}

$new_name   = uniqid('banner_', true) . '.' . $file_ext;
$upload_dir = '../../assets/Caruploads/';
$upload_path = $upload_dir . $new_name;

if (!move_uploaded_file($file_tmp, $upload_path)) {
    echo json_encode(['status' => 'failed', 'message' => 'Failed to move uploaded file']);
    exit;
}

$sql = "UPDATE cars SET name='$name', image='$new_name', description='$description' WHERE id='$id'";

if (mysqli_query($con, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Car updated successfully']);
} else {
    echo json_encode(['status' => 'failed', 'message' => mysqli_error($con)]);
}

}else{
    $sql = "UPDATE cars SET name='$name',description='$description' WHERE id='$id'";
    if(mysqli_query($con,$sql)){
        echo json_encode(['status' => 'success', 'message' => 'Name updated successfully']);
    }else{
         echo json_encode(['status' => 'failed', 'message' => mysqli_error($con)]);
    }
}

?>