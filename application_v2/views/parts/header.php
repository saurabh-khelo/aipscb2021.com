<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title><?php if(isset($title)) { echo $title; }else { echo "7th All India Police Archery Championship-2018"; }?></title>
    <meta name="description" content="<?php if(isset($description)) { echo $description;} else{} ?>">
    <meta name="keywords" content="<?php if(isset($keywords)) { echo $keywords;} else{} ?>">
    <!-- Seo Content starts -->
    <meta property="og:title" content="<?php if(isset($og_title)) { echo $og_title;} else{} ?>" />
    <meta property="og:type" content="<?php if(isset($og_type)) { echo $og_type;} else{} ?>" />
    <meta property="og:url" content="<?php if(isset($og_url)) { echo $og_url;} else{} ?>" />
    <meta property="og:description" content = "<?php if(isset($og_desc)) { echo $og_desc;} else{} ?>" />
    <meta property="og:site_name" content="<?php if(isset($og_site_name)) { echo $og_site_name;} else{} ?>" />
    <meta property="og:image" content="<?php if(isset($og_image)) { echo $og_image;} else{} ?>" />
    <meta property="og:image:type" content="<?php if(isset($og_image_type)) { echo $og_image_type;} else{} ?>" />
    <meta property="og:image:width" content="<?php if(isset($og_img_width)) { echo $og_img_width;} else{} ?>" />
    <meta property="og:image:height" content="<?php if(isset($og_img_height)) { echo $og_img_height;} else{} ?>" />
    
    <link rel="canonical" href="<?php if(isset($canonical_url)) { echo $canonical_url;} else{} ?>">

    <?php
    if (isset($page) && $page=='archery_cluster')
    {
        ?>
        <meta name="twitter:card" content="<?php if(isset($twitter_card)) { echo $twitter_card;} else{} ?>"/>
        <meta name="twitter:title" content="<?php if(isset($twitter_title)) { echo $twitter_title;} else{} ?>"/>
        <meta name="twitter:site" content="<?php if(isset($twitter_site)) { echo $twitter_site;} else{} ?>"/>
        <meta name="twitter:creator" content="<?php if(isset($twitter_creator)) { echo $twitter_creator;} else{} ?>"/>
        <meta name="twitter:description" content="<?php if(isset($twitter_desc)) { echo $twitter_desc;} else{} ?>" />
        <meta name="twitter:url" content="<?php if(isset($twitter_url)) { echo $twitter_url;} else{} ?>" /> 
        <meta name="twitter:image" content="<?php if(isset($twitter_img)) { echo $twitter_img;} else{} ?>" /> 
        <?php
    }
    ?>
    <!-- Seo Content ends -->
    <link rel="shortcut icon" href="<?php echo base_url('assets/img/favicon.ico');?>">
    <!-- #Start Site font -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
    <!-- #End Site font -->
    <?php foreach ($stylesheet as $path) {
        echo '<link rel="stylesheet" href="'.base_url($path),'">';
    } ?>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
        script(src='https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js')
        script(src='https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js')
    <![endif]--> 
    <?php foreach ($javascript as $path) {
        echo '<script src="'.base_url($path).'"></script>';
    }?>
    <script> $path = '<?php echo base_url(); ?>'; </script>
    <?php
    if(isset($page))
    {
        if($page=='sports_app' || $page=='privacy-policy' || $page=='terms-conditions')
        {
            ?>
            <style>
                #contact {
                    display: none;
                }
            </style>
            <?php
        }
        else if ($page=='fire-games-2019')
        {
            ?>
            <style>
                .site_navbar {
                    position: static;
                }
                .wrapper {
                    background: #f4f5f9;
                }
                .bg-light,
                .social_bar {
                    background-image: -webkit-linear-gradient(45deg, #261375 0%, #b30e24 100%);
                    background-image: linear-gradient(45deg, #261375 0%, #b30e24 100%);
                }
                @media all and (min-width: 1200px) {
                    .location_area {
                        flex-wrap: nowrap;
                    }
                }
            </style>
            <?php
        }
        else if ($page=='aipscb-2018-brief' || $page=='previous-calendar' || $page=='band-tune' || $page=='latest_sports_calender' || $page=='aip_games' || $page=='band_competition' || $page=='commando_competition' || $page=='duty_meet' || $page=='duty_meet_shooting' || $page=='equistrian_meet' || $page=='pm_medal_for_life_saving')
        {
            ?>
            <style>
                .site_navbar {
                    position: static;
                }
                .wrapper {
                    background: #f4f5f9;
                }
                .bg-light,
                .social_bar {
                    background-image: -webkit-linear-gradient(45deg, #261375 0%, #b30e24 100%);
                    background-image: linear-gradient(45deg, #261375 0%, #b30e24 100%);
                }
            </style>
            <?php
        }
        else if ($page=='gallery-2018' || $page=='gallery-2019' || $page=='gallery-2021' || $page=='gallery-2022' || $page=='gallery-2023')
        {
            ?>
            <style>
                .site_navbar {
                    position: static;
                }
                .bg-light,
                .social_bar {
                    background-image: -webkit-linear-gradient(45deg, #261375 0%, #b30e24 100%);
                    background-image: linear-gradient(45deg, #261375 0%, #b30e24 100%);
                }
            </style>
            <?php
        }
        else if ($page=='lagames')
        {
            ?>
            <div id="fb-root"></div>
            <script>
                (function(d, s, id) {
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) return;
                    js = d.createElement(s); js.id = id;
                    js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.6&appId=991118190955760";
                    fjs.parentNode.insertBefore(js, fjs);
                }
                (document, 'script', 'facebook-jssdk'));
            </script>
            <?php
        }
        else {

        }
    }
    ?>   

</head>
<body>
    <div class="wrapper">