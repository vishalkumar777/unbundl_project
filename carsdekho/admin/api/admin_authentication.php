<?php
include_once('../../config/db.php');
$email = mysqli_real_escape_string($con,$_POST['user_email']);
$password = mysqli_real_escape_string($con,$_POST['user_password']);

$sql_check = mysqli_query($con,"select * from admin where email='$email' and status='1'");
if($sql_check){
    $row=mysqli_fetch_assoc($sql_check);
    if($row['password']==$password){
        $_SESSION['LOGIN']='yes';
        $_SESSION['EMAIL']=$row['email'];
        $_SESSION['ID']=$row['email'];
        echo json_encode(['status'=>'success','message'=>'Admin Login Successfully...']);
    }else{
        echo json_encode(['status'=>'failed','message'=>'Something Went rong...']);
    }
}else{
    echo json_encode(['status'=>'failed','message'=>'Something Went rong...']);
}

?>