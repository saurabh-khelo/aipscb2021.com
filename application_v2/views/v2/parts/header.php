<!DOCTYPE html>
<html lang="en">
<head>
  <base href="<?=base_url()?>">
  <meta charset="UTF-8" />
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


  <title>AIPSCB Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>

  <script src="https://cdn.tailwindcss.com"></script>
 
  <?php 
    foreach ($stylesheet as $path) {
        echo '<link rel="stylesheet" href="'.base_url($path),'">';
    } 
  ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
<!-- Header/Navbar -->

    <?php 
      $userAgent = $_SERVER['HTTP_USER_AGENT'];
      $isMobile = preg_match('/mobile/i', $userAgent);
    ?>

  <?php if ($isMobile) { ?>
      <!-- Mobile Header -->
      <nav class="navbar navbar-light custom-navbar px-3 py-2 d-lg-none position-sticky top-0" style="z-index: 1030;">
          <div class="container-fluid d-flex justify-content-between align-items-center">
              <a href="">
                  <img src="assets/v2/images/logo 1.png" alt="AIPSCB Logo" class="header-logo" />
              </a>
              <div class="d-flex align-items-center gap-3">
              <div class="bhashini-plugin-container"></div>
              <button class="btn p-0 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                  <i class="fa-solid fa-bars fa-2x text-dark"></i>
              </button>
            </div>
          </div>
      </nav>

  <?php } else { ?>
    <div>
      <!-- Desktop Header -->
      <nav class="bhashini-skip-translation navbar navbar-expand-lg navbar-light bg-white shadow-sm px-5 d-none d-lg-flex justify-content-between position-sticky top-0" style="z-index: 1030;">
          
          <div class="d-flex align-items-center justify-content-center gap-2">
          <button class="btn d-flex align-items-center gap-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
              <span class="navbar-toggler-icon"></span> Menu    
          </button>

          <div class="bhashini-plugin-container"></div>
          </div>
          
          <a href="">
              <img src="assets/v2/images/logo 1.png" alt="AIPSCB Logo" class="header-logo" />
          </a>

          <div class="d-flex align-items-center gap-2">
              <a class="btn btn-primary login-btn d-none d-md-block" data-bs-toggle="modal" data-bs-target="#loginModal" style="width: 86px; height: 40px; padding: 8px 24px !important">
                  Login
              </a>
          </div>
      </nav>
    </div>
  <?php } ?>

<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    
  
    <button type="button" class="btn-close btn-close-white sidebar-close-btn" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <nav class="nav flex-column bhashini-skip-translation">
      <a class="nav-link" href="">Home</a>
      <a class="nav-link" href="#sportsCalendarSection">Sports Calendar</a>
      <a class="nav-link" href="#eventGallerySection">Gallery & News</a>
      <a class="nav-link" href="about-us">About Us</a>
      <a class="nav-link" href="world-police-and-fire-games">World Police & Fire Games</a>
      <a class="nav-link" href="tenders-and-notices">Tenders & Notices</a>
      <a class="nav-link" href="achievement">Awards & Achievements</a>
      <!-- <a class="nav-link" href="#">Feedback & Suggestion</a> -->
      <a class="nav-link" href="notification">Notifications & Announcements</a>
      <a class="mobile-view-login-button d-block cursor-pointer" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
    </nav>
    <div class="mt-5 text-center d-flex sidebar-footer" style="
    gap: 15px;
    align-items: center;">
      <a href=""><img src="assets/v2/images/AIPSCB logo.png" class="logo mb-2" /></a>
      <p class="mb-0 text-white" >All India Police Sports Control Board</p>
    </div>
  </div>
</div>

  <!-- Modal -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
      <div class="modal-content text-center bhashini-skip-translation">
        <div class="modal-body">
          <div class="d-flex justify-content-center">
            <a href=""><img src="assets/v2/images/logo 1.png" alt="AIPSCB Logo" width="60px" height="60px" class="mb-1" /></a>
          </div>
          <h6 class="login-title mt-2">Login As</h6>
          <p class="login-desc ">Select your login type to access the platform with the right set of tools and features:</p>

          <div class="row g-3 mb-4">
            <div class="col-6 col-md-6">
              <div class="login-option" data-login-type="admin" onclick="selectLogin(this)">
                <div class="icon-box mb-2"><i class="bi bi-person"></i></div>
                <h6 class="">Admin Login</h6>
              </div>
            </div>
            <div class="col-6 col-md-6">
              <div class="login-option" data-login-type="member" onclick="selectLogin(this)">
                <div class="icon-box mb-2"><i class="bi bi-people"></i></div>
                <h6 class="">Member Login</h6>
              </div>
            </div>
            <div class="col-6 col-md-6">
              <div class="login-option" data-login-type="event" onclick="selectLogin(this)">
                <div class="icon-box mb-2"><i class="bi bi-diagram-3"></i></div>
                 <h6 class="">Event/Host Login</h6>
              </div>
            </div>
            <div class="col-6 col-md-6">
              <div class="login-option" data-login-type="athlete" onclick="selectLogin(this)">
                <div class="icon-box mb-2"><i class='fas fa-running' ></i></div>
                <h6 class="">Athlete Login</h6>
              </div>
            </div>
          </div>

          <a class="btn btn-primary continue-btn" onclick="handleContinue()" style="width:100%">Continue</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Event Host Modal -->
    <div class="modal fade" id="eventHostModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content text-center">
          <div class="modal-body">
            <div class="d-flex justify-content-center">
              <a href=""><img src="assets/v2/images/logo 1.png" alt="AIPSCB Logo" width="60px" height="60px" class="mb-1" /></a>
            </div>
              <h6 class="login-title mt-2">Login As</h6>
              <p class="login-desc ">Select your login type to access the platform with the right set of tools and features:</p>

              <div class="row g-3 mb-4">
                <div class="col-6 col-md-6">
                  <div class="login-option" data-login-type="qualification_process" onclick="selectLogin(this)">
                    <div class="icon-box mb-2"><i class="bi bi-list-check"></i></div>
                    <h6 class="">Qualification Process</h6>
                  </div>
                </div>
                <div class="col-6 col-md-6">
                  <div class="login-option" data-login-type="tournament_management" onclick="selectLogin(this)">
                    <div class="icon-box mb-2"><i class="bi bi-trophy"></i></div>
                    <h6 class="">Tournament Management</h6>
                  </div>
                </div>
              </div>
              <div class="d-flex ">
                <button class="btn btn-outline-secondary rounded-pill px-4 me-3 login-back-btn" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                  <i class="bi bi-arrow-left"></i> Back
                </button>
                <button class="btn btn-primary continue-btn" onclick="handleContinue()" style="width:70%">Continue</button>
              </div>
            </div>
        </div>
      </div>
  </div>
