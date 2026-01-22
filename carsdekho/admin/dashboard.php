<?php
include('api/auth.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Banner</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
body {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

.list-unstyled a {
    text-decoration: none;
    color: black;
}

.unstyled {
    background: #eee;
    min-height: 100vh;
    padding-top: 20px;
}

.list-unstyled li {
    padding: 10px 15px;
    border-bottom: 1px solid #ccc;
    cursor: pointer;
}

.list-unstyled li a {
    display: block;
}

.header-img {
    max-width: 100%;
    height: auto;
}


@media (max-width: 992px) {
    .col-2.unstyled {
        position: fixed;
        left: -250px;
        top: 0;
        width: 200px;
        height: 100%;
        transition: 0.3s;
        z-index: 1000;
        overflow-y: auto;
    }

    .col-2.unstyled.show-sidebar {
        left: 0;
    }

    .menu-toggle {
        display: block;
        cursor: pointer;
        font-size: 24px;
        margin: 10px;
    }

    .col-10 {
        margin-left: 0;
        transition: margin-left 0.3s;
    }

    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
    }

    .overlay.show {
        display: block;
    }
}

@media (min-width: 993px) {
    .menu-toggle {
        display: none;
    }
}
</style>

</head>
<body>
<div class="row bg-light py-2 align-items-center">
    <div class="col-6 col-md-3">
        <img src="../assets/images/carDekho-newLogo.svg" alt="" class="header-img">
    </div>
    <div class="col-6 text-end d-md-none">
        <span class="menu-toggle">&#9776;</span>
    </div>
</div>

<div class="row">
  
    <div class="col-12 col-md-2 unstyled" id="sidebar">
        <ul class="list-unstyled">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="banner.php">Banner</a></li>
            <li><a href="car.php">Car</a></li>
            <li><a href="contact-request.php">Contact Request</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

 
    <div class="col-12 col-md-10">
        <div class="p-3">
            <h3>Welcome to Banner Management</h3>
            
        </div>
    </div>
</div>

<div class="overlay" id="overlay"></div>

<script>
$(document).ready(function(){
    $('.menu-toggle').on('click', function(){
        $('#sidebar').toggleClass('show-sidebar');
        $('#overlay').toggleClass('show');
    });

    $('#overlay').on('click', function(){
        $(this).removeClass('show');
        $('#sidebar').removeClass('show-sidebar');
    });
});
</script>

</body>
</html>
