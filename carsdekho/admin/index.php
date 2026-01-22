<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
    body, html { height: 100%; margin: 0; }
    .login-panel {
        max-width: 400px;
        width: 90%;
        margin: auto;
        top: 50%;
        transform: translateY(50%);
    }
    .clsbtn { width: 100%; }
    .msg { margin-bottom: 10px; font-weight: 500; }
</style>
</head>
<body class="d-flex align-items-center justify-content-center">

<section class="login-panel">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3 text-center">Admin Login</h3>
            <div class="msg text-center"></div>
            <form id="login-form">
                <div class="mb-3">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" class="form-control user_email" name="user_email" placeholder="Enter email">
                    <span class="u_err text-danger"></span>
                </div>
                <div class="mb-3">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" class="form-control user_password" name="user_password" placeholder="Enter Password">
                    <span class="p_err text-danger"></span>
                </div>
                <input type="button" value="Login" class="btn btn-primary clsbtn" name="login">
            </form>
        </div>
    </div>
</section>

    <script>
        $(document).ready(function(){
           $(document).on('click', 'input[name="login"]', function (e) {
    e.preventDefault();

    $('.u_err').html('');
    $('.p_err').html('');
    $('.msg').html('');

    let user_email = $('.user_email').val();     
    let user_password = $('.user_password').val(); 

    if (!user_email) {
        $('.u_err').html('please enter valid email.');
        return;
    }

    if (!user_password) {
        $('.p_err').html('please enter valid password.');
        return;
    }

    $.ajax({
        url: 'api/admin_authentication.php',
        type: 'POST',
        data: { user_email, user_password },
        success: function (res) {
            let data = JSON.parse(res);

            if (data.status === 'success') {
                $('.msg').removeClass('text-danger').addClass('text-success').html(data.message);
                setTimeout(() => {
                    window.location.href = 'dashboard.php'; 
                }, 2000);
            }else{
                $('.msg').removeClass('text-success').addClass('text-danger').html(data.message);

            }
        }
    });
});

        });
    </script>
</body>
</html>