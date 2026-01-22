<?php
include_once('../../config/db.php');
if(!isset($_POST['id']) || empty($_POST['id'])){
    echo json_encode(['status'=>'failed', 'message'=>'ID is missing']);
    exit;
}

$id = mysqli_real_escape_string($con, $_POST['id']);
$sql_fetch = mysqli_query($con, "DELETE  FROM banners WHERE id = '$id'");

if($sql_fetch){
    echo json_encode([
        'status' => 'success',
        'message'   => 'Banner Deleted Successfully',
    ]);
} else {
    echo json_encode(['status'=>'failed', 'message'=>'Banner not found']);
}
?>
