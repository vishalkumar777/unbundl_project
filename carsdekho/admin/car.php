<?php
include_once('../config/db.php');
include('api/auth.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    if(isset($_GET['id']) && $_GET['id']!=''){
        $type = mysqli_real_escape_string($con,$_GET['type']);
        $id = mysqli_real_escape_string($con,$_GET['id']);
        if($type==='active'){
            mysqli_query($con,"UPDATE cars SET status=1 WHERE id='$id'");
        } else if($type==='deactive'){
            mysqli_query($con,"UPDATE cars SET status=0 WHERE id='$id'");
        }
    }  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Car</title>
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
        <div class="col-12 col-md-10 body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Car</h4>
                <button id="add-car" class="btn btn-primary">Add Car</button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Car Name</th>
                            <th>Car Image</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_fetch = mysqli_query($con,"SELECT * FROM cars");
                        if(mysqli_num_rows($sql_fetch) > 0){
                            while($row = mysqli_fetch_assoc($sql_fetch)){
                        ?>
                        <tr>
                            <th><?=$row['id']?></th>
                            <td><?=$row['name']?></td>
                            <td><img src="../assets/Caruploads/<?=$row['image']?>" alt="Car"></td>
                            <td><?=$row['description']?></td>
                            <td>
                                <?php
                                if($row['status'] == 0){
                                    echo '<a href="?type=active&id='.$row['id'].'" class="btn btn-warning btn-sm">Deactive</a>';
                                } else {
                                    echo '<a href="?type=deactive&id='.$row['id'].'" class="btn btn-success btn-sm">Active</a>';
                                }
                                ?>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm edit_b" data-id="<?=$row['id']?>">Edit</button>
                                <button class="btn btn-danger btn-sm delete_btn" data-id="<?=$row['id']?>">Delete</button>
                            </td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="CarModal" tabindex="-1" aria-labelledby="CarModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="CarModalLabel">Add Car</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="carForm" enctype="multipart/form-data">
          <input type="hidden" name="car_id" id="car_id">
          <label>Name</label>
          <input type="text" name="car_name" id="car_name" class="form-control mb-2">
          <label>Description</label>
          <textarea name="car_desc" id="car_desc" class="form-control mb-2"></textarea>
          <label>Car Image</label>
          <input type="file" name="car_image" id="car_image" class="form-control mb-2">
          <div class="img mt-2"></div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary save">Save changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
    const addModal = new bootstrap.Modal('#CarModal');
    $('#add-car').click(()=>addModal.show());

    $('.edit_b').click(function(){
        let id = $(this).data('id');
        $.post('api/edit_car.php', {id:id}, function(res){
            let data = JSON.parse(res);
            $('#car_id').val(data.id);
            $('#car_name').val(data.name);
            $('#car_desc').val(data.description);
            $('.img').html(data.image ? `<img src="../assets/Caruploads/${data.image}" class="img-fluid mb-2">` : '');
            $('#CarModalLabel').text('Edit Car');
            addModal.show();
        });
    });

    $('.delete_btn').click(function(){
        let id = $(this).data('id');
        $.post('api/delete_car.php', {id:id}, function(res){
            let data = JSON.parse(res);
            if(data.status === 'success'){ alert("Car Deleted"); location.reload();}
        });
    });

    $('.save').click(function(){
        let formData = new FormData($('#carForm')[0]);
        $.ajax({
            url: 'api/add_car.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                let data = JSON.parse(res);
                alert(data.message);
                addModal.hide();
                location.reload();
            }
        });
    });
});
</script>
</body>
</html>
