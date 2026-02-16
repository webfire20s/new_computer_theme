<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Abhinabh Skill Vocational Institution</title>
    
    <!-- <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico"> -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/theme.min.css">
    
    <style>
        .captcha-img { border-radius: 5px; height: 45px; width: 100%; object-fit: cover; }
    </style>
</head>

<body>
    <main class="auth-minimal-wrapper">
        <div class="auth-minimal-inner">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-5 col-xl-4">
                        <div class="card mb-0">
                            <div class="card-body p-sm-5">
                                <div class="auth-header mb-4 text-center">
                                    <h4 class="fw-bold text-dark">Admin Login</h4>
                                    <p class="text-muted">Sign in to start your session</p>
                                </div>
                                
                                <div id="Alert"></div>

                                <form action="" method="post" class="Login">
                                    <input type="hidden" name="status" value="Check_Login">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <div class="col-7">
                                            <img src="../captcha.php" class="captcha-img shadow-sm display-cover">
                                        </div>
                                        <div class="col-5">
                                            <input type="number" name="digit" class="form-control" placeholder="Digits" required>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="rememberMe">
                                            <label class="form-check-label" for="rememberMe">Remember Me</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <button id="btn" type="submit" class="btn btn-primary w-100 shadow-sm">Sign In</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/vendors/js/vendors.min.js"></script>
    <script src="assets/js/common-init.min.js"></script>
    <script src="assets/js/theme-customizer-init.min.js"></script>

<!-- /.login-box -->

<!-- jQuery 3 -->
<script src="theme/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="theme/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="theme/plugins/iCheck/icheck.min.js"></script>  
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    });
  });
</script>
</body>
</html>
<script type="text/javascript">
  $('.Login').submit(function(e){
    e.preventDefault();
    // alert($(this).serialize());
    $.ajax({
            url:"Ajax.php",
            type:"POST",
            data:$(this).serialize(),
            dataType:"json",
            beforeSend:function()
            {
                $('#btn').html('<i class="fa fa-spinner fa-spin"></i> Wait...').prop('disabled',true);
                $('#Alert').html('<div class="alert alert-info"><b><i class="fa fa-spinner fa-spin"></i></b> Authenticating.</div>');
            },
            success:function(res)
            {
                if(res == 2){
                    $('#Alert').html('<div class="alert alert-warning"><b><i class="fa fa-danger"></i></b> Captcha Failed.</div>');
                    return false;
                }
                if(res)
                {
                    $('#Alert').html('<div class="alert alert-success"><b><i class="fa fa-check"></i></b> Login Success.</div>');
                    location.href="../admin/";
                }
                else
                {
                    $('#Alert').html('<div class="alert alert-danger"><b><i class="fa fa-times"></i></b> Login Failed.</div>');
                }
            },
            complete:function()
            {
              $('#btn').html('Sign In').prop('disabled',false);
            },
            error:function(q,e,r)
            {
              alert(r);
            }
    });
  })
</script>