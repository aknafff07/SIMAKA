<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Portal Akademik</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="icon" type="image/png" href="<?=base_url()?>assets/loginpage/images/icons/favicon.ico"/>
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/css-hamburgers/hamburgers.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/select2/select2.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/css/util.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/loginpage/css/main.css">
</head>
<body style="background-color: #666666;">
    
    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                <form class="login100-form validate-form" action="<?=site_url('auth/process')?>" method="post">
                    
                    <span class="login100-form-title p-b-43">
                        <i class="fa fa-graduation-cap" style="font-size: 40px; margin-bottom: 15px;"></i><br>
                        Portal Akademik
                    </span>
                    
                    <div class="wrap-input100 validate-input" data-validate = "Username wajib diisi">
                        <input class="input100" type="text" name="username" autocomplete="off">
                        <span class="focus-input100"></span>
                        <span class="label-input100">Username</span>
                    </div>
                    
                    
                    <div class="wrap-input100 validate-input" data-validate="Password wajib diisi">
                        <input class="input100" type="password" name="password">
                        <span class="focus-input100"></span>
                        <span class="label-input100">Password</span>
                    </div>

                    <div class="container-login100-form-btn" style="margin-top: 25px;">
                        <button type="submit" name="login" class="login100-form-btn">
                            Login
                        </button>
                    </div>
                    
                </form>

                <div class="login100-more" style="background-image: url('<?=base_url()?>assets/loginpage/images/g1.jpg');">
        
                </div>
            </div>
        </div>
    </div>
    
    
    <script src="<?=base_url()?>assets/loginpage/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/animsition/js/animsition.min.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/bootstrap/js/popper.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/select2/select2.min.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/daterangepicker/moment.min.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/daterangepicker/daterangepicker.js"></script>
    <script src="<?=base_url()?>assets/loginpage/vendor/countdowntime/countdowntime.js"></script>
    <script src="<?=base_url()?>assets/loginpage/js/main.js"></script>

</body>
</html>