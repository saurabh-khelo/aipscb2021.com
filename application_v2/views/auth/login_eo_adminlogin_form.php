<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <link rel="shortcut icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
    <title>AIPSCB | Event Organizer Login</title>
    <?php foreach ($stylesheet as $keyS => $valueS) {
        echo '<link rel="stylesheet" href="',base_url($valueS),'">';
    } ?>
    <style>
        html,body{height:100%}
        .site_btn {
            cursor: pointer;
            margin-bottom: 0;
            line-height: 36px;
            background: #2e3192;
            color: #fff;
            border: none;
            letter-spacing: 0.5px;
            padding: 0 15px;
            border-radius: 4px;
            display: inline-block;
            font-size: 14px;
            text-transform: capitalize;
            box-shadow: 0 12px 22px rgba(34, 43, 96,0.2);
            -webkit-box-shadow: 0 12px 22px rgba(34, 43, 96,0.2);
            -moz-box-shadow: 0 12px 22px rgba(34, 43, 96,0.2);
            -o-box-shadow: 0 12px 22px rgba(34, 43, 96,0.2);
            -ms-box-shadow: 0 12px 22px rgba(34, 43, 96,0.2);
            -webkit-transition: all 250ms ease-in-out;
            -moz-transition: all 250ms ease-in-out;
            -o-transition: all 250ms ease-in-out;
            transition: all 250ms ease-in-out;
        }

        .site_btn:hover,
        .site_btn:active {
            color: #fff;
            outline: none;
            background: #c49716;
        }

        .site_btn:focus {
            color: #fff;
            outline: none;
            background: #2e3192;
        }

        .g-recaptcha {
            -webkit-transform:scale(0.90);
            -webkit-transform-origin:0 0;
        }

        @media only screen and (max-width: 500px) {
            .g-recaptcha {
                transform:scale(0.75);
                transform-origin:0 0;
            }
        }

    </style>
</head>
<body>
    <div class="adminFormFluid">
        <div class="admnLgin">
            <div class="adminHead">
                <span style="margin-bottom:30px">
                    <a href="<?php echo base_url(); ?>">
                        <img src="<?php echo base_url('assets/img/admin-logo.png');?>" class="img-responsive" alt="AIPSCB" />
                    </a>
                </span>    
                <!-- <h4 style="padding-bottom:0">Event Organizer Login</h4> -->
            </div>
            <div class="adminFrm">
                <form id="UserLoginAjaxForm" method="post" accept-charset="utf-8">
                    <div class="form-group" style="margin-bottom:0">
                        <label class="bmd-label-floating">Email</label>
                        <input class="form-control" type="text" name="alf_email" />
                    </div>
                    <div class="form-group">
                        <label class="bmd-label-floating">Password</label>
                        <input class="form-control" type="password" name="alf_password" />
                    </div>
                    <div class="form-group">
                        <div class="g-recaptcha top_15" data-sitekey="<?php echo $this->config->item('data_sitekey');?>"></div>
                        <span id="error_g-recaptcha-response" class="form_er_msg" style="color:red;"></span>
                        <script src="https://www.google.com/recaptcha/api.js"></script>
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="alf_er_dlm" value="1" />
                        <button type="submit" class="btn-block site_btn">Login</button>
                    </div>
                    <div id="err_rrr" style="color:red"></div>
                </form>
            </div> 
        </div>
    </div>

    <script>
    window.ALSP={APP:{},f:{},v:{}};
    ALSP.f.path = function(str){return '<?php echo base_url(); ?>'+(str||'');};
    </script>

    <?php foreach ($javascript as $keyJ => $valueJ) {
        echo '<script type="text/javascript" src="',base_url($valueJ),'"></script>';
    } ?>

    <!-- Below jquery is mandatory for initializing material bootstrap -->
    <script>
        $(document).ready(function(){
            $('body').bootstrapMaterialDesign()
            $form = $('form#UserLoginAjaxForm')
            $form.find('.bmd-form-group').each(function(){
                $(this).addClass('is-filled')
            })
            $form.submit(function(e) {
                e.preventDefault();
                var form = $(this)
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
    </script>
</body>
</html>