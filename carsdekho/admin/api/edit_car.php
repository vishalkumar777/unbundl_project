<?php
include_once('../../config/db.php');
if(!isset($_POST['id']) || empty($_POST['id'])){
    echo json_encode(['status'=>'failed', 'message'=>'ID is missing']);
    exit;
}

$id = mysqli_real_escape_string($con, $_POST['id']);
$sql_fetch = mysqli_query($con, "SELECT * FROM cars WHERE id = '$id'");

if(mysqli_num_rows($sql_fetch) > 0){
    $row = mysqli_fetch_assoc($sql_fetch);
    echo json_encode([
        'status' => 'success',
        'id'=> $row['id'],
        'name'   => $row['name'],
        'image'  => $row['image'],
        'description'=>$row['description']
    ]);
} else {
    echo json_encode(['status'=>'failed', 'message'=>'Car not found']);
}
?>
