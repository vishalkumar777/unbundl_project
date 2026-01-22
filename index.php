<?php include_once('config/db.php');?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        

        .most-search-cars {
            border: 1px solid #ced4da;
            border-radius: 10px;
        }
        .header{
            position: sticky;
            top : 0;
            z-index: 5;
            background-color:white;
        }
        .nav-list li{
            cursor: pointer;
            position: relative;
        }
       .dropdown{
    display: none;  
    position: absolute;
    top: 100%;
    left: 0;
    width: 150px;
    z-index: 10;
    background-color: white;
    padding: 5px;
    border: 1px solid #ddd;
}

        .dropdown li{
            list-style: none;
            padding:2px;;
        }
        .dropdown li:hover{
            text-decoration:underline;
        }
        .nav-list li:hover .dropdown{
            display:block;
        }

@media (max-width: 992px) {
    .search-bar {
        display: none;
    }

    .log-register ul {
        justify-content: center !important;
    }
}


@media (max-width: 768px) {
    .nav-links {
        overflow-x: auto;
    }

    .nav-list {
        flex-wrap: nowrap;
        white-space: nowrap;
    }

    .city {
        display: none;
    }
}


@media (max-width: 992px) {
    .most-search-cars .col-12.d-flex {
        flex-wrap: wrap;
        justify-content: center;
    }

    .most-search-cars .card {
        width: 45%;
    }
}

@media (max-width: 576px) {
    .most-search-cars .card {
        width: 100%;
    }
}


@media (max-width: 576px) {
    .carousel {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}


@media (max-width: 768px) {
    .footer-top .row,
    .footer-bootom .row {
        flex-direction: column;
        text-align: center;
    }

    .footer-top .col-3,
    .footer-bootom .col-3 {
        width: 100%;
    }
}
.list-most-search li a.active {
    color: red;         
    font-weight: bold;  
    text-decoration: underline; 
}

    </style>
</head>

<body>
    <section class="header">
        <div class="container">
            <div class="row align-items-center py-2">
                <div class="col-3 logo">
                    <img src="assets/images/carDekho-newLogo.svg" alt="">
                </div>

                <div class="col-6 search-bar">
                    <form class="d-flex gap-2">
                        <select class="form-control w-25">
                            <option>All</option>
                            <option>New</option>
                            <option>Used</option>
                        </select>
                        <input type="text" class="form-control" placeholder="Search or Ask a Question">
                        <button class="btn btn-outline-secondary">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>

                <div class="col-3 log-register">
                    <ul class="list-unstyled d-flex gap-4 justify-content-end text-secondary mb-0">
                        <li><i class="fa fa-heart"></i></li>
                        <li><a href="admin/" class="text-decoration-none text-secondary">Login/Register</a></li>
                    </ul>
                </div>
            </div>

        </div>
        <div class="nav " style="border: 1px solid #ced4da; border-bottom: 1px solid #ced4da;box">
            <div class="container">
                <div class="row d-flex  aligh-item-center ">
                    <div class="nav-links col-9">
                        <ul class="d-flex gap-2 list-unstyled nav-list" style="margin-bottom:0px;">
                            <li class="p-2">
                                New Cars
                                <ul class=" dropdown">
                                    <li>new cars1</li>
                                    <li>new cars2</li>
                                    <li>new cars3</li>
                                </ul>
                            </li>

                            <li class="p-2">
                                Used Cars
                                <ul class=" dropdown">
                                    <li>used Cars1</li>
                                    <li>used Cars2</li>
                                    <li>used Cars3</li>
                                </ul>
                            </li>
                            <li class="p-2">
                                New & Reviews
                                <ul class=" dropdown">
                                    <li>new cars1</li>
                                    <li>new cars2</li>
                                    <li>new cars3</li>
                                </ul>
                            </li>
                            <li class="p-2">
                                Videos
                                <ul class=" dropdown">
                                    <li>new cars1</li>
                                    <li>new cars2</li>
                                    <li>new cars3</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    
                </div>
            </div>
        </div>

    </section>
    <section>
        <div class="row">
           <div id="carouselExampleIndicators" class="carousel slide px-5" data-bs-ride="carousel">
    
    <div class="carousel-indicators">
        <?php
            $sql=mysqli_query($con,"select * from banners where status=1");
            if(mysqli_num_rows($sql)>0){
                $i=0;
                while($row=mysqli_fetch_assoc($sql)){
                    if($i==0){
                        $class='active';
                    }else{
                        $class='';
                    }
                    ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?=$i?>" class="<?=$class?>"></button>
                    <?php
                    $i++;
                }
            }
        ?>
        
        
    </div>

    <div class="carousel-inner">
        <?php
            $sql=mysqli_query($con,"select * from banners where status=1");
            if(mysqli_num_rows($sql)>0){
                $i=0;
                while($row=mysqli_fetch_assoc($sql)){
                    
                    if($i===0){
                        $class='active';
                    }else{
                        $class='';
                    }
                    ?>
                        <div class="carousel-item <?=$class?>">
                            <img src="assets/uploads/<?=$row['image']?>" class="d-block w-100">
                        </div>
                    <?php
                    $i++;
                }
            }
        ?>
       
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

        </div>
    </section>
    <section>
        <div class="most-search-cars container mt-5">
            <div class="row p-3" style="border-bottom:1px solid #ced4da">
                <div class="col-12 pl-0">
                    <h2>The most searched cars</h2>
                    <ul class="d-flex gap-2 list-most-search"
                        style="list-style:none;padding-left:0px;margin-bottom:0px">
                        <li><a href="#" id='msearched_suv' class="text-decoration-none text-secondary active">Suv</a></li>
                        <li><a href="" id='msearched_hatchback' class="text-decoration-none text-secondary">Hatchback</a></li>
                        <li><a href="" id='msearched_sedan' class="text-decoration-none text-secondary">Sedan</a></li>
                        <li><a href="" id='msearched_muv' class="text-decoration-none text-secondary">Muv</a></li>
                        <li><a href="" id='msearched_luxury' class="text-decoration-none text-secondary">Luxury</a></li>
                    </ul>
                </div>
            </div>
            <div class="row p-3">
                <div class="col-12 d-flex gap-3 flex-wrap">
                    <div class="card">
                        <img src="assets/images/front-left-side-47.jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Tata Punch</h5>
                            <a href="" class="btn btn-primary">View Janurary Offer</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="assets/images/front-left-side-47 (1) (1).jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Tata Sierra</h5>
                            <a href="" class="btn btn-primary">View Janurary Offer</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="assets/images/front-left-side-47 (2).jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Mahindra XUV 7XO</h5>
                            <a href="" class="btn btn-primary">View Janurary Offer</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="assets/images/front-left-side-47 (7).jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Kia Seltos</h5>
                            <a href="" class="btn btn-primary">View Janurary Offer</a>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="most-search-cars container mt-5">
            <div class="row p-3" style="border-bottom:1px solid #ced4da">
                <div class="col-12 pl-0">
                    <h2>Latest cars</h2>
                    <ul class="d-flex gap-2 list-most-search"
                        style="list-style:none;padding-left:0px;margin-bottom:0px">
                        <li><a href="" id="latest_suv" class="text-decoration-none text-secondary">Suv</a></li>
                        <li><a href="" id="latest_hatchback" class="text-decoration-none text-secondary">Hatchback</a></li>
                        <li><a href="" id="latest_sedan" class="text-decoration-none text-secondary">Sedan</a></li>
                        <li><a href="" id="latest_muv" class="text-decoration-none text-secondary">Muv</a></li>
                        <li><a href="" id="latest_luxury"class="text-decoration-none text-secondary">Luxury</a></li>
                    </ul>
                </div>
            </div>
            <div class="row p-3">
                <div class="col-12 d-flex gap-3 flex-wrap latesh">
                    <?php
                        $sql_getcar=mysqli_query($con,"select * from cars where status=1 limit 4");
                        if(mysqli_num_rows($sql_getcar)>0){
                            while($row=mysqli_fetch_assoc($sql_getcar)){
                                    ?>
                                    <div class="card">
                                        <img src="assets/Caruploads/<?=$row['image']?>" class="card-img-top">
                                        <div class="card-body">
                                            <h5 class="card-title"><?=$row['name'];?></h5>
                                            <a href="" class="btn btn-primary">View Janurary Offer</a>
                                        </div>
                                    </div>
                                    <?php
                            }
                        }
                    ?>
                    
                   


                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer mt-4 " >
            <div class="footer-top " style="border-top:1px solid #ced4da;border-bottom:1px solid #ced4da">
                <div class="row mx-5 px-2" >
                    <div class="fist col-3 p-3 d-flex align-items-center">
                        <span> <i class="fa fa-certificate" aria-hidden="true" style="font-size:50px"></i></span>
                        <div class="no1-msg" style="padding-left:10px">
                            <h3>India's #1</h3>
                            <p>Largest Auto Portal</p>
                        </div>
                    </div>
                    <div class="second col-3 p-3 d-flex align-items-center">
                       <span><i class="fa fa-truck" aria-hidden="true" style="font-size:50px"></i></span>
                        <div class="sold-msg" style="padding-left:10px">
                            <h3>Car Sold</h3>
                            <p>Every 4 Minute</p>
                        </div>
                    </div>
                    <div class="third col-3 p-3 d-flex align-items-center">
                        <span><i class="fa fa-tags" aria-hidden="true" style="font-size:50px"></i></span>
                        <div class="payless-msg" style="padding-left:10px">
                            <h3>Offers</h3>
                            <p>Stay Updated Pay Less</p>
                        </div>
                    </div>
                    <div class="fourth col-3 p-3 d-flex align-items-center">
                        <span><i class="fa fa-car" aria-hidden="true" style="font-size:50px"></i></span>
                        <div class="compare-msg" style="padding-left:10px">
                            <h3>Compare</h3>
                            <p>Decode The Right Car</p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="footer-bootom mt-2">
                <div class="row mx-5 p-3">
                    <div class="col-3">
                        <h5>About CarDekho</h5>
                        <ul class="list-unstyled" style="line-height:35px">
                            <li><a href="" class="text-decoration-none text-secondary">About</a></li>
                            <li><a href=""  class="text-decoration-none text-secondary">Careers with us</a></li>
                            <li><a href=""  class="text-decoration-none text-secondary">Term & Condition</a></li>
                            <li><a href=""  class="text-decoration-none text-secondary">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="col-3">
                        <h5>Connect With Us</h5>
                        <ul class="list-unstyled" style="line-height:35px">
                            <li><a href=""  class="text-decoration-none text-secondary">Feedback</a></li>
                            <li><a href=""  class="text-decoration-none text-secondary">contact us</a></li>
                        </ul>
                    </div>
                    <div class="col-3">
                        <h5>Others</h5>
                        <ul class="list-unstyled" style="line-height:35px">
                            <li><a href=""  class="text-decoration-none text-secondary">Truck Dekho</a></li>
                            <li><a href=""  class="text-decoration-none text-secondary">Tyres Dekho</a></li>
                        </ul>
                    </div>
                    <div class="col-3">
                        <h5>Experince CarDekho App</h5>
                        <ul class="list-unstyled">
                            <li><a href=""  class="text-decoration-none text-secondary">android app</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-copyright">
                <div class="row mx-5">
                    <div class="copyrigh">
                        <p>© 2026 Girnar Software Pvt. Ltd.</p>
                    </div>
                    <div class="connecct">

                    </div>
                </div>
            </div>
        </div>
    </footer>
            
<div class="modal fade" id="carModal" tabindex="-1" aria-labelledby="BannerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="BannerModalLabel">Enquiry Form</h5>
       
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="">
          <input type="hidden" name="banner_id" id="banner_id">
            <label for="banner_name">Name</label>
            <input type="text" name="car_name" id="car_name" class="form-control" placeholder="Enter name">
            <label for="banner_name">Phone No</label>
            <input type="text" name="car_phone" id="car_phone" class="form-control" placeholder="Enter phone">
            <label for="banner_name">Email</label>
            <input type="email" name="car_email" id="car_email" class="form-control" placeholder="Enter email">
            
            <label>Choose Car Type</label>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="car[]" value="Hatchback">
            <label class="form-check-label">Hatchback</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="car[]" value="Sedan">
            <label class="form-check-label">Sedan</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="car[]" value="SUV">
            <label class="form-check-label">SUV</label>
          </div>
          <label for="banner_name">Address</label>
            <textarea name="car_address" id="" placeholder="Enter address" class="form-control"></textarea> 
        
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
   

window.onload = function () {
    var carModal = new bootstrap.Modal(document.getElementById('carModal'));
    carModal.show();

 $(document).on('click','.save', function () {

    let name    = $('#car_name').val();
    let phone   = $('#car_phone').val();
    let email   = $('#car_email').val();
    let address = $('textarea[name="car_address"]').val();

    let cars = [];
    $('input[name="car[]"]:checked').each(function () {
        cars.push($(this).val());
    });

    $.ajax({
        url: 'admin/api/enquiry_submit.php',
        type: 'POST',
        data: {
            name: name,
            phone: phone,
            email: email,
            address: address,
            cars: cars   
        },
        success: function (res) {
            let data = JSON.parse(res);
            alert(data.message);
            carModal.hide();
        }
    });
});


};
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</body>

</html>