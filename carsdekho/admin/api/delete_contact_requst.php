<?php
include_once('../../config/db.php');
if(!isset($_POST['id']) || $_POST['id']==''){
    echo json_encode(['status'=>'failed','message'=>'Something Went Wrong.']);
    exit();
}

$id = mysqli_real_escape_string($con,$_POST['id']);

$sql_update = mysqli_query($con,"Update contact_us set status=0 where id = '$id'");
if($sql_update){
    echo json_encode(['status'=>'success','message'=>'Contact Successfully Deleted.']);
}else{
    echo json_encode(['status'=>'failed','message'=>mysqli_error($con)]);
}



?>