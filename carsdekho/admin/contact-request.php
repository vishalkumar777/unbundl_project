<?php
include('api/auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Request</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
body {margin:0;padding:0;box-sizing:border-box;}
.list-unstyled a {text-decoration:none;color:black;}
.unstyled {background:#eee;min-height:100vh;}
.list-unstyled li {padding:10px;border-bottom:1px solid white;cursor:pointer;}
.table img {max-width:100%;height:auto;}
.body {overflow-x:auto;}
@media (max-width:768px){
    .col-2 {flex:0 0 100%;max-width:100%;}
    .col-10 {flex:0 0 100%;max-width:100%;}
    table {font-size:14px;}
}
</style>
</head>
<body>
<div class="container-fluid">
    <div class="row py-2 align-items-center">
        <div class="col-6 col-md-3">
            <img src="../assets/images/carDekho-newLogo.svg" class="img-fluid" alt="Logo">
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-2 unstyled">
            <ul class="list-unstyled">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="banner.php">Banner</a></li>
                <li><a href="car.php">Car</a></li>
                <li><a href="contact-request.php">Contact Request</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="col-12 col-md-10 p-3 body">
            <div class="body-content">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Contact Request</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Enquiry For</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_fetchContact = mysqli_query($con,"SELECT * FROM contact_us WHERE status=1 ORDER BY id DESC");
                            if($sql_fetchContact){
                                while($row = mysqli_fetch_assoc($sql_fetchContact)){
                            ?>
                            <tr>
                                <th><?=$row['id']?></th>
                                <td><?=$row['name']?></td>
                                <td><?=$row['enqury_for']?></td>
                                <td><?=$row['phone_no']?></td>
                                <td><?=$row['email']?></td>
                                <td><?=$row['address']?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm delete-btn" data-id="<?=$row['id']?>">Delete</button>
                                </td>
                            </tr>
                            <?php } } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('.delete-btn').on('click',function(){
        let id = $(this).data('id');
        if(!id){
            alert('Something went wrong.');
            return;
        }
        if(confirm('Are you sure you want to delete this request?')){
            $.post('api/delete_contact_requst.php', {id:id}, function(res){
                let data = JSON.parse(res);
                if(data.status==='success'){
                    alert(data.message);
                    location.reload();
                }
            });
        }
    });
});
</script>
</body>
</html>
