<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AIPSCB Login</title>
  <base href="<?= base_url() ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-material-design/4.1.3/bootstrap-material-design.min.js"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Helvetica Now Display', sans-serif;
    }

    .login-left {
      background: linear-gradient(270deg, #201651 0%, #402C9F 100%);
      color: white;
      padding: 5rem 0px 0px 0px;
      border-radius: 30px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 90vh;
      text-align: center;
    }

    .login-left h1 {
      font-weight: 700;
      font-size: 68.99px;
      line-height: 100%;
      letter-spacing: 0%;
      text-align: center;

    }

    .login-left img {
      width: 198px;
      height: 198px;
      margin-top: 5%;
      margin-bottom: 5%;
    }

    .gradient-text {
      background: linear-gradient(86.77deg, #A593FB 1.38%, #D49C49 95.23%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;

      /* For Safari and older browsers */
      background-clip: text;
      color: transparent;
    }

    .login-left p {
      margin-top: 20px;
      margin-bottom: 20px;
      font-weight: 400;
      font-size: 24px;
      line-height: 100%;
      letter-spacing: 0%;
      text-align: center;
      color: #FFFFFFB2;

    }

    .admin-info {
      background: rgba(255, 255, 255, 0.1);
      padding: 10%;
      border-radius: 30px;
      text-align: center;
      border: 1px solid #FFFFFF;
      margin-top: auto;    /* pushes it all the way to the bottom edge */
      margin-bottom: 0;    /* ensure no extra gap beneath */
    }

    .admin-info h5 {
      margin-bottom: 0;
      color: #FFFFFF;
      font-weight: 500;
      font-size: 26px;
      line-height: 100%;
      letter-spacing: 0%;
      text-align: center;

    }

    .admin-info p {
      margin-bottom: 0;
      font-weight: 400;
      font-size: 18px;
      line-height: 100%;
      letter-spacing: 0%;
      text-align: center;
      color: #FFFFFF99;
    }

    .login-right {
      padding: 80px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      max-width: 33.125rem;
      width: 100%;
      border: 1px solid red;

    }

    .login-right .form-control {
      border-radius: 10px;
    }

    .login-right button {
      border-radius: 25px;
    }

    .login-btn {
      padding: 12px 24px;
      gap: 6px;
      border-radius: 25px;
      background: #402C9F;

    }

    .top-50 {
      top: 75% !important;
    }

    /* .g-recaptcha {
      display: flex;
      justify-content: center;
    } */


    @media (max-width: 767.98px) {
      .login-left {
        border-radius: 0;
        text-align: center;
      }

      .admin-info {
        margin-top: 20px;
      }

      .login-box {
        border: 1px solid #E4E4E733;
        background: #FFFFFF;
        box-shadow: 0px 2px 11px 0px #0000000D;
        border-radius: 24px;
        padding-top: 9%;
        padding-bottom: 9%;
        width: auto !important;
      }
      .login-left{
        display:none !important
      }
    }
  </style>
</head>

<body>

  <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row w-100 p-md-4 login-box">

      <!-- Left Side -->
      <div class="col-md-4 d-flex flex-column login-left ">
        <div>
          <h1 class="gradient-text">AIPSCB</h1>
          <a href=""><img src="<?php echo base_url('/assets/v2/images/logo 1.png');?>" alt="AIPSCB Logo" class="header-logo" /></a>
          <p >Empowering Athletes,<br> Celebrating Sportsmanship</p>
        </div>
        <div class="admin-info">
          <h5>AIPSCB Event Organizer</h5>
          <p>Access the admin panel to manage and organize sports events and tournaments efficiently</p>
        </div>
      </div>

      <!-- Right Side -->
      <div
        class="col-md-8 col-sm-12 flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
        <div class="d-flex flex-column justify-content-center h-100 align-items-center">
          <div>
            <div class="mb-4">
              <a href=""><img src="<?php echo base_url('/assets/v2/images/logo 1.png');?>" alt="AIPSCB Logo" width="60px" height="60px" /></a>
              <h4 class="mt-3">Welcome Back!</h4>
              <p class="" style="color: #33333399">Access your AIPSCB dashboard for Event Updates,<br> Registrations and
                Results.</p>
            </div>
            <form id="UserLoginAjaxForm" method="post" accept-charset="utf-8">
              <div class="mb-3">
                <label class="form-label" style="color: #4A4A4C">Email Address</label>
                <input type="text" name="alf_email" class="form-control" placeholder="Enter email" required />
              </div>
              <div class="mb-3 position-relative">
                <label class="form-label" style="color: #4A4A4C">Password</label>
                <input type="password" name="alf_password" class="form-control" id="passwordInput" placeholder="Enter password" required />
                <span class="position-absolute top-50 end-0 translate-middle-y pe-3" style="cursor: pointer;"
                  onclick="togglePassword()">
                  <i class="bi bi-eye-slash" id="toggleIcon"></i>
                </span>
              </div>
              <div id="err_rrr" style="color:red"></div>

              <!-- <div class="g-recaptcha mb-3" data-sitekey="6LfsktkqAAAAAH3WA20R9dkPaBzWw9GNxOV1hX6U"></div> -->
              <div class="g-recaptcha mb-3" data-sitekey="<?php echo $this->config->item('data_sitekey');?>"></div>
              <span id="error_g-recaptcha-response" class="form_er_msg" style="color:red;"></span>
              <script src="https://www.google.com/recaptcha/api.js"></script>
              <input type="hidden" name="alf_er_dlm" value="1" />
              <button type="submit" class="btn btn-primary login-btn w-100">Log In</button>

            </form>
          </div>
        </div>

      </div>

    </div>
  </div>

  <script>
    window.ALSP={APP:{},f:{},v:{}};
    ALSP.f.path = function(str){return '<?php echo base_url(); ?>'+(str||'');};
 
    $(document).ready(function(){
        
        $form = $('form#UserLoginAjaxForm')
        $form.find('.bmd-form-group').each(function(){
            $(this).addClass('is-filled')
        })
        $form.submit(function(e) {
            e.preventDefault();
            var form = $(this)

            var response = grecaptcha.getResponse();
            if (response.length === 0) {
              $("#error_g-recaptcha-response").text("Please verify you are not a robot");
              return false; 
            } else {
              $("#error_g-recaptcha-response").text("");
            }
            
            $.ajax({
                url:ALSP.f.path('eo_adminlogin'),
                type:"POST",
                data:$(this).serialize(),
                dataType:'JSON',
                error: function(){alert("Some error occurred\nPlease try again later")},
                beforeSend:function () {
                    form.find('button[type="submit"]').attr('disabled', true).text('Checking...')
                },
                success:function (data) {
                    if (data.status === 'login_success') {
                        window.location.reload()
                    } else if (data.status === 'already_login') {
                        form.find('button[type="submit"]').html('Login')
                        window.location.reload()
                    } else if (data.status === 'login_error') {
                        form.find('button[type="submit"]').attr('disabled', false).text('Login')
                        $('#err_rrr').html(data.msg)
                    }
                }
            })
        })
    })

    function togglePassword() {
      const input = document.getElementById("passwordInput");
      const icon = document.getElementById("toggleIcon");
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      }
    }
  </script>

</body>

</html>