<?php
include_once('../../config/db.php'); 


$i_name = mysqli_real_escape_string($con, $_POST['i_name'] ?? '');

if(empty($i_name)){
    echo json_encode(['status'=>'failed', 'message'=>'Banner name is required']);
    exit;
}


if (isset($_FILES['i_image']) && $_FILES['i_image']['error'] === 0) {

    $file_tmp = $_FILES['i_image']['tmp_name'];
    $file_name = $_FILES['i_image']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($file_ext, $allowed)) {
        echo json_encode(['status'=>'failed', 'message'=>'Invalid file type. Only JPG, JPEG, PNG, GIF allowed']);
        exit;
    }

   
    $new_name = uniqid('banner_', true) . '.' . $file_ext;
    $upload_dir = '../../assets/uploads/'; 
    $upload_path = $upload_dir . $new_name;

    if(move_uploaded_file($file_tmp, $upload_path)){
        $sql = "INSERT INTO banners (name, image, status) VALUES ('$i_name', '$new_name', '1')";
        if(mysqli_query($con, $sql)){
            echo json_encode(['status'=>'success', 'message'=>'Banner uploaded successfully']);
        } else {
            echo json_encode(['status'=>'failed', 'message'=>'Database error: '.mysqli_error($con)]);
        }
    } else {
        echo json_encode(['status'=>'failed', 'message'=>'Failed to move uploaded file']);
    }

} else {
    echo json_encode(['status'=>'failed', 'message'=>'No file uploaded or upload error']);
}
?>
