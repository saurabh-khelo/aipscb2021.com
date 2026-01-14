<!-- header -->
<!-- Top Navbar Starts from here -->
<!-- Top Navbar ends here -->
<!-- hero section -->
<section class="hero-section d-flex flex-column align-items-center justify-content-center text-center py-5"
  style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
  <span class="badge mb-3 shadow-sm hero-header-badge">
    <img src="<?php echo base_url('assets/v2/images/Mask group.png');?>" alt="maskgroup" style="width: 15px; height: 15px"/> Unified Police Sports Platform
  </span>

  <h1 class="mb-3 text-h1-hero-section">
    All India Police<br />
    Sports Control Board
  </h1>

  <p class="mb-4" 
    style="max-width: 720px; 
        font-weight: 400;
        font-size: 16px;
        line-height: 170%;
        letter-spacing: 0.56px;
        text-align: center;
        vertical-align: middle;
        color: #33333399;"

    >
    The AIPSCB portal streamlines police sports nationwide with digital features for registrations, updates,
    results, and media-encouraging cohesion and physical well-being across forces.
  </p>

  <a href="#sportsCalendarSection" class="btn" style="padding-top: 10px;
    padding-right: 20px;
    padding-bottom: 10px;
    padding-left: 24px;
    border-radius: 25px;
    background: #402C9F;
    box-shadow: 0px 6px 18px 0px #402C9F33;
    font-weight: 500;
    font-size: 16px;
    color: white;">
    Sports Calendar 2025-26 <i class="bi bi-arrow-up-right"></i>
  </a>


<!-- Auto Scroll Carousel -->
<section class="carousel-section">
  <div class="carousel-container" id="carousel">
    <?php foreach($sport_image as $key => $sportImage) { ?>
      <img src="<?php echo $this->config->item('media_url') . $sportImage->image_name; ?>" alt="Image <?php echo $key; ?>">
    <?php } ?>
  </div>
</section>
</section>


<!-- medal-tally-section -->

<!-- <section class="section-medal-wrap">
  <div class="medal-container">
    <div class="text-center mb-4">
      <h6 class="medal-title" style="
        font-weight: 500;
        font-size: 18px;
        line-height: 150%;
        color: #D49C49;
      ">| Medal Tally</h6>
      <h3 class="medal-text">Live Event Medals and <br />Overall Rankings</h3>
    </div>

    <div class="custom-medal-box shadow-sm">
      <div class="d-flex justify-content-between flex-wrap gap-2 mb-3" style="align-items: end;">
        <h5 class="table-heading" >Medal Tally</h5>
        <div class="d-flex flex-wrap gap-2">

          <select class="form-select w-auto filter-select">
            <option>Cluster</option>
          </select>
          <select class="form-select w-auto filter-select">
            <option>Sports</option>
          </select>
          <select class="form-select w-auto filter-select">
            <option>2025-2026</option>
          </select>
          <button class="table-export" style="
            background-color: #fff">
            Export <i class="fa-solid fa-download"></i>
          </button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-borderless text-center align-middle">
        
          <thead class="medal-table-header">
          <tr>
            <th>Rank</th>
            <th>State CPOs/CPFs</th>
            <th><img src="<?php echo base_url('assets/v2/images/goldmedal.png');?>" alt="Gold" class="medal-icon" /></th>
            <th><img src="<?php echo base_url('assets/v2/images/silvermedal.png');?>" alt="Silver" class="medal-icon" /></th>
            <th><img src="<?php echo base_url('assets/v2/images/bronzemedal.png');?>" alt="Bronze" class="medal-icon" /></th>
          <th>Total</th>
          </tr>
        </thead>
          <tbody id="medalTbody">
           
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="liveTallyToggle">
          <label class="form-check-label" for="liveTallyToggle">Live Medal Tally</label>
        </div>
        <div class="medal-switches">
          <button class="view-more-btn refresh-btn">
            <span>Refresh</span>
            <i class="fa-solid fa-rotate-right"></i>
          </button>
          <button class="view-more-btn">View More</button>
        </div>
      </div>
    </div>
  </div>
</section>
    -->
<!-- sport calender section -->
<div class="sport-calender-container py-5" id="sportsCalendarSection">
  <div class="container">
    <div class="text-center mt-5">
      <h6
        class="medal-title mb-2"
        style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
          ">
        <span
          style="
              font-size: 24px;
              height: 10px;
              font-weight: 900;
              border-radius: 25px;
            "
            >|</span
          >
          <span style="font-weight: 500; font-size: 18px"
            >Sports Calendar</span
          >
        </h6>
      <h2 class="fw-bold text-white">Sports Calendar of AIPSCB<br>for the Year 2025–26</h2>
      
    </div>

    <div class="calendar-main-container mt-4 mb-5 d-none d-md-block">
      <div class="d-flex justify-content-between mt-3 calender-main-header">
        <h4 style="font-weight: 500;
          font-size: 20px;
          line-height: 100%;
          color: #333333;
          margin-top:15px;"
        >List of Events</h4>
        <div class="d-flex justify-content-end gap-2">
        <select class="form-select w-auto filter-select" id="monthFilter">
          <option value="">Select month</option>
          <option value="01">January</option>
          <option value="02">February</option>
          <option value="03">March</option>
          <option value="04">April</option>
          <option value="05">May</option>
          <option value="06">June</option>
          <option value="07">July</option>
          <option value="08">August</option>
          <option value="09">September</option>
          <option value="10">October</option>
          <option value="11">November</option>
          <option value="12">December</option>
        </select>
          <select class="form-select w-auto filter-select" id="sessionFilter">
            <?php foreach($session_years as $session){?>
              <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
            <?php } ?>
          </select>
        
          <button class="past-years-btn" data-bs-toggle="modal" data-bs-target="#joiningInstructionModal">
            Past Years
            <image src="<?php echo base_url('assets/v2/images/download.png');?>" width="20px" height="20px" />
          </button>
        </div>
      </div>
      <div class="calendar-container" style="border-top: 1px solid #0000001A">
        <div class="event-list" id="eventList">
          
        </div>

        <div class="right-panel" id="rightpanel">
       
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="joiningInstructionModal" tabindex="-1" aria-labelledby="joiningInstructionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 p-3" style="border: none;">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="joiningInstructionModalLabel">Download Previous Year’s Joining Instruction</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <select class="form-select custom-select" id="fileSessionYear">
                <option selected disabled>Select Session Year</option>
                  <?php foreach($session_years as $session){?>
                    <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
                  <?php } ?>
              </select>
            </div>

            <div class="mb-4">
              <select class="form-select custom-select" id="fileEventId">
                <option selected disabled>Select Event</option>
              </select>
            </div>
           
            <div class="mb-4">
              <select class="form-select custom-select" id="fileType">
                <option selected disabled>Select Document</option>
                <option value="joiningInstruction">Joining Instruction</option>
                <option value ="fianlResult">Final Result</option>
                <option value ="other">Others</option>
              </select>
            </div>
            <div id="session_rrr" style="color:red"></div>
            <div id="err_rrr" style="color:red"></div>
            <div class="d-flex justify-content-end gap-3">
              <button type="button" class="btn custom-cancel" data-bs-dismiss="modal">Cancel</button>
              <button type="button" id="downloadFileBtn" class="btn custom-download" data-bs-dismiss="modal">Download</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container d-block d-md-none mt-4 mb-5">
      <div class="card">
        <div class="dropdown p-3 d-flex justify-content-between" style="border-bottom: 1px solid #0000001A">
        <button class="form-select w-50" type="button" onClick="handlToggleeventListMobile()"
          style="font-weight: 500; font-size: 18px; border: none">
          List of Events
       </button>
       <span class="past-years-btn-mobileUi" data-bs-toggle="modal" data-bs-target="#joiningInstructionModal" ><image src="assets/v2/images/download.png" width="20px" height="20px" /> </span>
        </div>

        <div id="eventListMobile" class="collapse">
          <div class="d-flex justify-content-end gap-2" style="padding:10px">
            <select class="form-select w-auto filter-select" id="monthFilterMobile">
              <option value="">Select month</option>
              <option value="01">January</option>
              <option value="02">February</option>
              <option value="03">March</option>
              <option value="04">April</option>
              <option value="05">May</option>
              <option value="06">June</option>
              <option value="07">July</option>
              <option value="08">August</option>
              <option value="09">September</option>
              <option value="10">October</option>
              <option value="11">November</option>
              <option value="12">December</option>
            </select>
            <select class="form-select w-auto filter-select" id="sessionFilterMobile">
              <?php foreach($session_years as $session){?>
                <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
              <?php } ?>
            </select>
          </div>

          <ul class="list-group mb-3 mobile-sport-calender-collapse" id="eventListMobileUL">

          </ul>
        </div>

        <div id="mobileEventDetails" style="background: #F3F1FA80;" class="p-3">
          
        </div>
      </div>
    </div>

  </div>
</div>

  <!-- sports-profile -->
  <div class="sports-container">
    <!-- Section Title -->
    <div class="section-header">
      <h6
        class="medal-title"
        style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
          ">
        <span
          style="
              font-size: 24px;
              height: 10px;
              font-weight: 900;
              border-radius: 25px;
            ">|</span>
        <span style="font-weight: 500; font-size: 18px">Sports Profile</span>
      </h6>
      <!-- <p class="section-subtitle">| Sports Profile</p> -->
      <h2 class="title-des">Showcasing AIPSCB’s Sports Legacy<br/>on a Unified Platform</h2>
      <h2 class="title-mob">Showcasing AIPSCB’s Sports Legacy on a Unified Platform</h2>
    </div>

    <!-- Filters and Dropdown -->
    <div class="sports-controls">
      <div class="sports-filters-wrapper">

        <div class="sports-filters">
          <button class="sports-filter-btn active" data-filter="all">All</button>
          <button class="sports-filter-btn" data-filter="live">
            <img src="<?php echo base_url('assets/v2/images/live.svg');?>" alt="Live" class="filter-icon" />Live
          </button>

          <button class="sports-filter-btn" data-filter="upcoming">
            <img src="<?php echo base_url('assets/v2/images/upcoming.svg');?>" alt="Upcoming" class="filter-icon" />Upcoming
          </button>

          <button class="sports-filter-btn" data-filter="completed">
            <img src="<?php echo base_url('assets/v2/images/calendar.svg');?>" alt="Completed" class="filter-icon" />Completed
          </button>
        </div>

      </div>


      <select class="sports-dropdown">
        <option>Session 2025-2026</option>
      </select>
    </div>

    <!-- Cards Grid -->
    <div class="card-grid" id="cardGrid">
      <?php foreach($sport_lagacy as $sportLagacy){ 
        $myData=get_remarks_for_listing($sportLagacy->ta_start_dt,$sportLagacy->ta_end_dt,$sportLagacy->dt_active_reg_from,$sportLagacy->dt_active_reg_to,$sportLagacy->backend_satus,$sportLagacy->isCancel,$sportLagacy->event_slug, $sportLagacy->event_asgn_org);
        $status_and_url = $myData['remarks'];
        $status = '';
        $url = '-';

        if (!empty($status_and_url) && $status_and_url !== '-') {
            preg_match('/^(.*?)<br/', $status_and_url, $s);
            preg_match('/href="([^"]+)"/', $status_and_url, $u);
        
            $status = !empty($s[1]) && $s[1] !== '-' ? $s[1] : '';
            $url    = !empty($u[1]) && $u[1] !== '-' ? $u[1] : '-';
        }

        $image_url='';
        if (isValidImageUrl(allsport_profile_image($sportLagacy->event_asgn_org))) {
            $image_url = "<img src='" . allsport_profile_image($sportLagacy->event_asgn_org) . "' alt='" . $sportLagacy->event_name . "'>";
        }

        $btn = '';
        if($url != '-') {
          $btn ='<button class="sports-button"><a href="'.$url.'" target="_blank" class="sports-button">View Sports Profile<span>&#8599;</span></a></button>';
        }else{
          $btn = '<button class="sports-button">View Sports Profile <span>&#8599;</span></button>';
        }
     
      ?>

        <div class="sports-card" data-status="<?php echo strtolower($status); ?>">
          <div class="sports-card-header">
             <?php echo $image_url; ?>
            <div class="sports-card-content">
              <span class="tag <?php echo strtolower($status);?>"><?php echo strtoupper($status);?></span>
              <h3><?php echo $sportLagacy->event_name?></h3>
              <p>Event Date <?php echo date('M j', strtotime($sportLagacy->ta_start_dt)) . ' to ' . date('j, Y', strtotime($sportLagacy->ta_end_dt)) ;?></p>
              <p class="sports-tags"> <?php echo $sportLagacy->sport_names; ?></p>
            </div>
          </div>

          <div class="sport-profile-block">
           <?= $btn; ?>
          </div>
        </div>
        <?php }?>
    </div>

    <!-- Mobile Slider Wrapper -->
    <div class="sports-slider-mobile d-md-none">
      <div class="sports-slider-track" id="carouselSlider">
        <!-- Cards will be injected here by JS -->

          <?php foreach($sport_lagacy as $sportLagacy){ 
            $myData=get_remarks_for_listing($sportLagacy->ta_start_dt,$sportLagacy->ta_end_dt,$sportLagacy->dt_active_reg_from,$sportLagacy->dt_active_reg_to,$sportLagacy->backend_satus,$sportLagacy->isCancel,$sportLagacy->event_slug, $sportLagacy->event_asgn_org);
            $status_and_url = $myData['remarks'];
            $status = '';
            $url = '-';

            if (!empty($status_and_url) && $status_and_url !== '-') {
                preg_match('/^(.*?)<br/', $status_and_url, $s);
                preg_match('/href="([^"]+)"/', $status_and_url, $u);
            
                $status = !empty($s[1]) && $s[1] !== '-' ? $s[1] : '';
                $url    = !empty($u[1]) && $u[1] !== '-' ? $u[1] : '-';
            }

            $btn = '';
            if($url != '-') {
              $btn ='<button class="sports-button"><a href="'.$url.'" target="_blank" class="sports-button">View Sports Profile<span>&#8599;</span></a></button>';
            }else{
              $btn = '<button class="sports-button">View Sports Profile <span>&#8599;</span></button>';
            }
        
          ?>
          <div class="sports-card" data-status="<?php echo strtolower($status); ?>">
            <div class="sports-card-header">
              <img src="<?php echo !empty($sportLagacy->event_asgn_org) ? allsport_profile_image($sportLagacy->event_asgn_org) : ''; ?>" alt="<?php echo $sportLagacy->event_name?>">
              <div class="sports-card-content">
                <span class="tag <?php echo strtolower($status);?>"><?php echo strtoupper($status);?></span>
                <h3><?php echo $sportLagacy->event_name?></h3>
                <p>Event Date <?php echo date('M j', strtotime($sportLagacy->ta_start_dt)) . ' to ' . date('j, Y', strtotime($sportLagacy->ta_end_dt)) ;?></p>
                <p class="sports-tags"><?php echo $sportLagacy->sport_names; ?></p>
              </div>
            </div>
            <?= $btn;?>
          </div>
          <?php }?>

      </div>
      <div class="pagination-dots" id="mobileDots"></div>
    </div>

    <!-- Slider Container -->
    <div class="sports-slider-wrapper">
      <div class="sports-slider" id="slider"></div>
      <div class="pagination-dots" id="dots"></div>
    </div>

    <!-- Pagination -->
    <div class="sports-pagination">
      <button id="sports-prevPage" disabled>← Previous</button>
      <button id="sports-nextPage">Next →</button>
    </div>
  </div>

<!-- download-app-section -->
<section class="download-app-section text-white py-5">
  <img src="<?php echo base_url('assets/v2/images/spriralgraphics.png');?>" alt="waves" class="bg-waves">
  <div class="app-container">
    <div class="row download-app-row align-items-left">
      <!-- Left Content -->
      <div class="app-download-left">
        <h2 class="app-title mb-3">Download the Official AIPSCB App</h2>
        <p class="app-description mb-4">        
          Stay updated with events, results, and exclusive content from the All India Police Sports Control Board. Everything you need — all in one app.
        </p>

        <p class="install">Install AIPSCB App From <span><i class="fa-solid fa-arrow-right-long"></i></span></p>

        <div class="d-flex"  style="gap: 8px;">
          <a href="https://play.google.com/store/apps/details?id=com.allsport.aipscb" target="_blank"><img class="store-btn" src="<?php echo base_url('assets/v2/images/googleplay.svg');?>" alt="Google Play"></a>
          <a href="https://apps.apple.com/us/app/aipscb/id1451056079?ls=1" target="_blank"><img class="store-btn" src="<?php echo base_url('assets/v2/images/appstore.svg');?>" alt="App Store"></a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="app-download-right">
        <img src="<?php echo base_url('assets/v2/images/app-Image.svg');?>" alt="App Preview" class="img-fluid app-preview-img" />
      </div>
    </div>
  </div>
</section>

<!-- medals-section -->
<section>
  <div class="medal-section">
    <div class="medal-header">
      <h6
        class="medal-title"
        style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
          ">
        <span
          style="
              font-size: 24px;
              height: 10px;
              font-weight: 900;
              border-radius: 25px;
            ">|</span>
        <span style="font-weight: 500; font-size: 18px">World Police & Fire Games</span>
      </h6>
      <h2 class="m-title">India Shines with 97 Medals at WPFG 2023</h2>
      <p class="medal-description">
        Indian police athletes won 97 medals at the World Police and Fire Games 2023 held in Winnipeg, Canada,<br> showcasing outstanding talent, dedication, and international sporting excellence.
      </p>
    </div>

    <div class="medal-stats">
      <div class="medal-item">
        <img src="<?php echo base_url('assets/v2/images/gold.png');?>" alt="Gold Medal" />
        <h3 class="medal-count">75</h3>
        <p class="medal-label">Gold</p>
      </div>
      <div class="medal-item">
        <img src="<?php echo base_url('assets/v2/images/silver.png');?>" alt="Silver Medal" />
        <h3 class="medal-count">16</h3>
        <p class="medal-label">Silver</p>
      </div>
      <div class="medal-item">
        <img src="<?php echo base_url('assets/v2/images/bronze.png');?>" alt="Bronze Medal" />
        <h3 class="medal-count">6</h3>
        <p class="medal-label">Bronze</p>
      </div>
    </div>

    <div class="medal-footer">
      <a href="world-police-and-fire-games"><button class="view-more-btn">View More</button></a>
    </div>
  </div>
</section>


<!-- visual-journey -->
<section class="event-gallery-section" id="eventGallerySection">
  <div class="event-container">
    <h6
      class="medal-title"
      style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
            text-align: center;
          ">
      <span
        style="
              font-size: 24px;
              height: 10px;
              font-weight: 900;
              border-radius: 25px;
            ">|</span>
      <span style="font-weight: 500; font-size: 18px">Event Gallery</span>
    </h6>
    <h2 class="section-title">Visual Journey of the Event</h2>

    <div class="filter-buttons">
      <select class="filter-btn dropdown-toggle no-focus-border" id="sessionGallery">
        <?php foreach($session_years as $session) { ?>
          <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
        <?php } ?>
      </select>

      <select class="filter-btn dropdown-toggle no-focus-border" id="eventGallery">
        <!-- Events will be loaded via AJAX -->
      </select>
    </div>

    <div class="image-grid" id="event_image">
      <!-- Event images will be dynamically inserted here -->
    </div>

    <div class="carousel-dots"></div>


    <!-- <div class="img-pagination">
      <span>Page</span>
      <select id="galleryPageSelect">
        <!-- This will be dynamically populated -
      </select>
      <span>of <span id="totalPages">0</span></span>

      <button class="page-nav" id="prevPage" disabled>← Previous</button>

      <div class="page-numbers" id="pageNumbers">
        <!-- Dynamic page buttons go here -
      </div>

      <button class="page-nav" id="nextPage" disabled>Next →</button>
    </div>
  </div> -->

  <div class="img-pagination">
      <div class="left-selector">
        <span>Page</span>
        <select id="galleryPageSelect"></select>
        <span>of <span id="totalPages">0</span></span>
      </div>

      <div class="pagination-buttons">
        <button class="page-nav" id="prevPage" disabled>← Previous</button>
        <button class="page-nav-prev" id="prevPageShort" disabled>←</button>
        <div class="page-numbers" id="pageNumbers"></div>
        <button class="page-nav" id="nextPage" disabled>Next →</button>
        <button class="page-nav-next" id="nextPageShort" disabled>→</button>
      </div>

      <div>
      </div>
   </div>

</section>


<!-- Sports Enquiry  -->
<section class="enquiry-section md-5">
  <div class="container">
    <div class="row align-items-center justify-content-between">
      <div class="col-md-8">
        <h2 class="enquiry-heading mb-3">AIPSCB Sports Enquiry</h2>
        <p class="enquiry-text mb-0">
          For queries about upcoming or ongoing events and registrations, we're here to help.
          Feel free to reach out to us anytime.
        </p>
      </div>
      <div class="col-md-auto mt-4 mt-md-0">
        <button class="btn btn-light enquiry-btn" style="
          gap: 8px;
          padding: 10px 24px;
          border-radius: 25px;
          color: #402C9F;
          font-weight: 500;
          font-size: 18px;
          line-height: 100%;
          letter-spacing: 0%;
          transition: all 0.3s ease;
      "><a href="<?php echo $this->config->item('event_aipscb_url').'feedback-suggestion'?>" class="footer-btn-text">Get In Touch</a></button>
      </div>
    </div>
  </div>
</section>

<!-- footer -->

<script>
 const BASE_URL = "<?= base_url(); ?>";
 const nodepath = "<?php echo $this->config->item('media_url')?>";

  ///event list
  $(document).ready(function() {
      // 1. Default session year load
      const defaultYear = '2025-2026'; 
      const selectedMonth='' ;
      $('#sessionFilter').val(defaultYear);
      loadEventList(defaultYear);

      $('#sessionFilter').change(function() {
          const selectedYear = $(this).val();
          $('#monthFilter').val('');
          loadEventList(selectedYear);
      });

     $('#monthFilter').change(function() {
          // const selectedMonth = $(this).val();
          const selectedSession = $('#sessionFilter').val();
          const selectedMonth = $('#monthFilter').val();
          loadEventList(selectedSession, selectedMonth);
      });

      // 3. Load event list function
      function loadEventList(sessionYear, selectedMonth) {
        $.ajax({
            url: BASE_URL + "get-events-by-year",
            method: "POST",
            data: { 
              session_year: sessionYear,
              month :selectedMonth
             },
            success: function(response) {
                const eventList = response.events;
                const eventListEl = $('#eventList');
                const statusClassMap = {
                    'LIVE': 'status-color-badge-live',
                    'REGISTRATION OPEN': 'status-color-badge-upcoming',
                    'COMPLETED': 'status-color-badge-completed',
                    'CANCELLED': 'status-color-badge-cancelled'
                };

                let html = '';

                if (eventList && eventList.length > 0) {
                    eventList.forEach((event, index) => {
                      let rawStatus = event.status.remarks || "";
                      // Safely parse with jQuery (this will only take the first text node)
                      let statusLabel = $("<div>").html(rawStatus).contents().first().text().trim().toUpperCase();
                      
                      const statusClass = statusClassMap[statusLabel] || '';
                        // const statusLabel = event.status.remarks.toUpperCase();
                        // const statusClass = statusClassMap[statusLabel] ; 
                       
                        html += `
                            <div class="event-item" data-event-id="${event.event_id}">
                                <div class="d-flex justify-content-between">
                                    <strong class="event-item-calender-list">${index + 1}. ${event.event_name}</strong>
                                    <span class="sportcalender-badge ${statusClass}">${statusLabel}</span>
                                </div>
                            </div>
                        `;
                    });

                    eventListEl.html(html);

                    const firstEventId = eventListEl.find('.event-item').first().data('event-id');
                    if (firstEventId) {
                        loadEventDetail(firstEventId);
                        eventListEl.find('.event-item').removeClass('active');
                        eventListEl.find('.event-item').first().addClass('active');
                    }
                } else {
                    eventListEl.html(`<p class="text-muted">No events available for this session.</p>`);
                     $('#rightpanel').html(`<p class="text-muted">No events available for this session.</p>`);
                }
            },
            error: function() {
                $('#eventList').html(`<p class="text-danger">Something went wrong. Please try again later.</p>`);
            }
        });
      }

      // 4. On clicking event
      $(document).on('click', '.event-item', function() {
          const eventId = $(this).data('event-id');
          $('#eventList .event-item').removeClass('active');
          $(this).addClass('active');
          loadEventDetail(eventId);
      });

      // 5. Load event detail
      function loadEventDetail(eventId) {
        $.ajax({
          url: BASE_URL + "get-event-details",
          method: "POST",
          data: { event_id: eventId },
          success: function (response) {
              const event = response.events;
              const viewResult = event.status.remarks;
              let cleanRemark = '';
              let resultLinkHtml = '';

              if (viewResult.includes('<br>')) {
                const parts = viewResult.split('<br>');
                cleanRemark = parts[0].trim();  
                resultLinkHtml = parts[1].trim();
              } else {
                cleanRemark = viewResult.trim();
              }

              // If there's a link, wrap it in button
              let btn_tag = '';
              if (resultLinkHtml && resultLinkHtml !== '-') {
                btn_tag = `<button class="btn btn-sm btn-primary sportCalender-view-result-btn" style="height: 45px;width: 120px;">${resultLinkHtml}</button>`;
              }
              if(event.evnet_profile){
                img_tag = `<img id="eventImage" src="${event.evnet_profile}" class="rounded-circle me-3" alt="event"
                          style="width: 56px; height: 56px; border: 1.5px solid #402C9F;" />`;
              }
              // if (cleanedHtml && cleanedHtml !== '-' && cleanedHtml.trim() !== '') {
              //   btn_tag=`<button class="btn btn-sm btn-primary sportCalender-view-result-btn" style="height: 45px;width: 120px;">${cleanedHtml}</button>`;
              // }

              // Base HTML first
              let html = `
                  <div class="d-flex justify-content-between align-items-center mb-3">
                        ${img_tag}
                        <h6 id="eventTitle" style="width:70%" class="eventTitle-h6">${event.event_name}</h6>
                        ${btn_tag}
                  </div>
                  <div class="d-flex mb-3" style="gap:20%;">
                      <span class="right-panel-event-date">Event Date <br /><span id="eventDate" class="right-panel-event-value">${event.event_date}</span></span>
                      <span class="right-panel-event-date">Registration Date  <br /><span id="regDate" class="right-panel-event-value">${event.registration_date}</span></span>
                  </div>
                  <div class="d-flex mb-3" style="gap:20%;">
                      <span class="right-panel-event-date">Venue <br /> <span id="venue" class="right-panel-event-value">${event.location}</span></span>
                      <span class="right-panel-event-date">Host <br /> <span id="host" class="right-panel-event-value">${event.state_cpo_name}</span></span>
                  </div> 
                  <span class="right-panel-event-date">Remark <br /> <span id="remark" class="right-panel-event-value">${cleanRemark}</span></span>

                  <h6 class="eventTitle-h6 mt-4 mb-2">Sports in This Cluster:</h6>
                  <div class="d-flex gap-3 mb-3" id="sportsContainer" style="overflow-x:auto; width: max-content; margin-top: 20px;"></div>

                  <h6 class="eventTitle-h6 mb-2">Download:</h6>
                  <div id="downloadLinks" class="d-flex gap-2 flex-wrap"></div>
              `;

              $('#rightpanel').html(html);

              // Inject Sports dynamically
              const sportDetails = event.sport_details ? JSON.parse(`[${event.sport_details}]`) : [];

              const sportsContainer = document.getElementById('sportsContainer');
              sportDetails.forEach(sport => {
                  const div = document.createElement('div');
                  div.className = 'sport-card';
                  div.innerHTML = `
                      <img src= "${BASE_URL}assets/v2/images/ref_sport_images/${sport.sport_image}" class="sport-card-image" alt="${sport.sport_name}" />
                      <div class="sport-card-label">${sport.sport_name}</div>
                  `;
                  sportsContainer.appendChild(div);
              });

              // ========== DOWNLOAD LINKS ========== //
              const downloadLinksEl = document.getElementById('downloadLinks');
              downloadLinksEl.innerHTML = '';
              let hasFile = false;

            if (event.join_file_path && event.join_file_name) {
                const btn = document.createElement('button');
                btn.className = 'download-btn btn btn-outline-primary';
                btn.textContent = 'Joining Instruction';
                btn.onclick = () => window.open(`${BASE_URL}${event.join_file_path}/${event.join_file_name}`, '_blank');
                downloadLinksEl.appendChild(btn);
                hasFile = true;
            }
            if (event.result_file_path && event.result_file_name) {
                const btn = document.createElement('button');
                btn.className = 'download-btn btn btn-outline-primary';
                btn.textContent = 'Final Result';
                btn.onclick = () => window.open(`${BASE_URL}${event.result_file_path}/${event.result_file_name}`, '_blank');
                downloadLinksEl.appendChild(btn);
                hasFile = true;
            }
            if (event.lo_path && event.lo_name) {
                const btn = document.createElement('button');
                btn.className = 'download-btn btn btn-outline-primary';
                btn.textContent = 'Others';
                btn.onclick = () => window.open(`${BASE_URL}${event.lo_path}/${event.lo_name}`, '_blank');
                downloadLinksEl.appendChild(btn);
                hasFile = true;
            }
            if (!hasFile) {
                const msg = document.createElement('div');
                msg.className = 'text-muted';
                msg.textContent = 'File not uploaded';
                downloadLinksEl.appendChild(msg);
            }
          }
        });
      }

    //for mobile view sport calander
    const bsCollapseMobile = new bootstrap.Collapse($('#eventListMobile')[0], {
      toggle: false
    });

    $('#eventListMobileUL').on('click', function () {
      bsCollapseMobile.toggle();
    });

    const defaultYearMobile = '2025-2026'; 
    const selectedMonthMobile='' ;
    $('#sessionFilterMobile').val(defaultYear);
    loadEventListForMobile(defaultYearMobile);

    $('#sessionFilterMobile').change(function() {
        const selectedYear = $(this).val();
        $('#monthFilterMobile').val('');
        loadEventListForMobile(selectedYear);
    });

    $('#monthFilterMobile').change(function() {
        // const selectedMonth = $(this).val();
        const selectedSession = $('#sessionFilterMObile').val();
        const selectedMonth = $('#monthFilterMobile').val();
        loadEventListForMobile(selectedSession, selectedMonth);
    }); 

    // 3. Load event list function
    function loadEventListForMobile(sessionYear, selectedMonth) {
      $.ajax({
        url: BASE_URL + "get-events-by-year",
        method: "POST",
        data: { 
          session_year: sessionYear,
          month :selectedMonth
        },
          success: function(response) {
            const eventList = response.events;
            const eventListEl = $('#eventListMobileUL');
            const statusClassMap = {
                'LIVE': 'status-color-badge-live',
                'REGISTRATION OPEN': 'status-color-badge-upcoming',
                'COMPLETED': 'status-color-badge-completed',
                'CANCELLED': 'status-color-badge-cancelled'
            };
            let html = '';
            if (eventList && eventList.length > 0) {
              eventList.forEach((event, index) => {
                  let rawStatus = event.status.remarks || "";
                  // Safely parse with jQuery (this will only take the first text node)
                  let statusLabel = $("<div>").html(rawStatus).contents().first().text().trim().toUpperCase();
                  
                  const statusClass = statusClassMap[statusLabel] || '';
                html += `
                  <li class="list-group-item" data-event-id="${event.event_id}">
                    <span class="badge ${statusClass} mb-3 mt-1">${statusLabel}</span>
                    <h6 strong class="event-item-calender-list">${index + 1}. ${event.event_name}</h6>
                  </li>
                `;
              });
              eventListEl.append(html);
              const firstEventId = eventListEl.find('.list-group-item').first().data('event-id');
              if (firstEventId) {
                  loadEventDetailForMobile(firstEventId);
              }
            } else {
                 $('#mobileEventDetails').html(`<p class="text-muted">No events available for this session.</p>`);
                 bsCollapseMobile.toggle();
            }
          },
          error: function() {
              $('#eventListMobileUL').html(`<p class="text-danger">Something went wrong. Please try again later.</p>`);
          }
      });
    }

    // 4. On clicking event
    $(document).on('click', '.list-group-item', function() {
        const eventId = $(this).data('event-id');
        // $('#eventListMobileUL .list-group-item').removeClass('active');
        // $(this).addClass('active');
        loadEventDetailForMobile(eventId);
    });

    function loadEventDetailForMobile(eventId) {
      $.ajax({
        url: BASE_URL + "get-event-details",
        method: "POST",
        data: { event_id: eventId },
        success: function (response) {
          const event = response.events;
              const viewResult = event.status.remarks;
              let cleanRemark = '';
              let resultLinkHtml = '';

              if (viewResult.includes('<br>')) {
                const parts = viewResult.split('<br>');
                cleanRemark = parts[0].trim();  
                resultLinkHtml = parts[1].trim();
              } else {
                cleanRemark = viewResult.trim();
              }

              // If there's a link, wrap it in button
              let btn_tag = '';
              if (resultLinkHtml && resultLinkHtml !== '-') {
                btn_tag = `<button class="btn btn-sm btn-primary sportCalender-view-result-btn" style="height: 45px;width: 120px;">${resultLinkHtml}</button>`;
              }
              if(event.evnet_profile){
                img_tag = `<img id="eventImage" src="${event.evnet_profile}" class="rounded-circle me-3" alt="event"
                          style="width: 56px; height: 56px; border: 1.5px solid #402C9F;" />`;
              }
              // if (cleanedHtml && cleanedHtml !== '-' && cleanedHtml.trim() !== '') {
              //   btn_tag=`<button class="btn btn-sm btn-primary sportCalender-view-result-btn" style="height: 45px;width: 120px;">${cleanedHtml}</button>`;
              // }

          // Base HTML first
          let html = `
            <div class="d-flex align-items-center">
              ${img_tag}
              <h6 id="mobileEventTitle" class="eventTitle-h6">${event.event_name}</h6>
            </div>
            <div class="d-flex justify-content-center" style="border-bottom: 1px solid #0000001A; padding-bottom: 20px;">
              ${btn_tag}
            </div>
            <p class="right-panel-event-date mb-2 mt-4"> Event Date<br /> <span id="mobileEventDate" class="right-panel-event-value">${event.event_date}</span></p>
            <p class="right-panel-event-date mb-2">Registration Date<br /> <span id="mobileRegDate" class="right-panel-event-value">${event.registration_date}</span></p>
            <p class="right-panel-event-date mb-2">Venue<br /> <span id="mobileVenue" class="right-panel-event-value">${event.location}</span></p>
            <p class="right-panel-event-date mb-2">Host<br /> <span id="mobileHost" class="right-panel-event-value">${event.state_cpo_name}</span></p>
            <p class="right-panel-event-date mb-2">Remark<br /> <span id="mobileRemark" class="right-panel-event-value">${event.remarks}</span></p>
            <h6 class="eventTitle-h6 mt-4 mb-2">Sports in This Cluster:</h6>
            <div class="mobile-sports-scroll-wrapper">
                <div class="d-flex gap-2" id="mobileSportsContainer"></div>
            </div>
            <h6 class="eventTitle-h6 mb-2">Download:</h6>
            <div class="d-flex flex-wrap gap-2" id="mobileDownloadLinks"></div>
          `;
          $('#mobileEventDetails').html(html);
          // Inject Sports dynamically
          const sportDetails = event.sport_details ? JSON.parse(`[${event.sport_details}]`) : [];
          const sportsContainer = document.getElementById('mobileSportsContainer');
          sportDetails.forEach(sport => {
            const div = document.createElement('div');
            div.className = 'sport-card';
            div.innerHTML = `
                <img src= "${BASE_URL}assets/v2/images/ref_sport_images/${sport.sport_image}" class="sport-card-image" alt="${sport.sport_name}" />
                <div class="sport-card-label">${sport.sport_name}</div>
            `;
            sportsContainer.appendChild(div);
          });
          // ========== DOWNLOAD LINKS ========== //
          const downloadLinksEl = document.getElementById('mobileDownloadLinks');
          downloadLinksEl.innerHTML = '';
          let hasFile = false;
          if (event.join_file_path && event.join_file_name) {
              const btn = document.createElement('button');
              btn.className = 'download-btn btn btn-outline-primary';
              btn.textContent = 'Joining Instruction';
              btn.onclick = () => window.open(`${BASE_URL}${event.join_file_path}/${event.join_file_name}`, '_blank');
              downloadLinksEl.appendChild(btn);
              hasFile = true;
          }
          if (event.result_file_path && event.result_file_name) {
              const btn = document.createElement('button');
              btn.className = 'download-btn btn btn-outline-primary';
              btn.textContent = 'Final Result';
              btn.onclick = () => window.open(`${BASE_URL}${event.result_file_path}/${event.result_file_name}`, '_blank');
              downloadLinksEl.appendChild(btn);
              hasFile = true;
          }
          if (event.lo_path && event.lo_name) {
              const btn = document.createElement('button');
              btn.className = 'download-btn btn btn-outline-primary';
              btn.textContent = 'Others';
              btn.onclick = () => window.open(`${BASE_URL}${event.lo_path}/${event.lo_name}`, '_blank');
              downloadLinksEl.appendChild(btn);
              hasFile = true;
          }
          if (!hasFile) {
              const msg = document.createElement('div');
              msg.className = 'text-muted';
              msg.textContent = 'File not uploaded';
              downloadLinksEl.appendChild(msg);
          }
        }
      });
    }

    // file download for mobile (session yaer -> event ->file type)
    $('#fileSessionYear').change(function() {
      const selectedSessionYear = $(this).val();
      eventList(selectedSessionYear);
    });

    function eventList(sessionYear) {
      $.ajax({
          url: BASE_URL + "get-events-by-year",
          method: "POST",
          data: { 
            session_year: sessionYear
           },
          success: function(response) {
            const eventList = response.events;
            const eventListEl = $('#fileEventId');
            let html = '<option value="">Select Event</option>';
            if (eventList && eventList.length > 0) {
                eventList.forEach((event, index) => {
                    html += `
                      <option value="${event.event_id}">${event.event_name}</option>
                    `;
                });
                eventListEl.html(html);
                $('#session_rrr').html('');
            } else {
              $('#session_rrr').html('No events available for this session');
            }
          },
          error: function() {
             $('#session_rrr').html('Something went wrong. Please try again later');
          }
      });
    }

    $('#fileSessionYear').change(function() {
      const selectedSessionYear = $(this).val();
      eventList(selectedSessionYear);
    });

    $('#fileType').change(function () {
        const selectedEvent = $('#fileEventId').val();
        const selectedFileType = $(this).val();

        if (!selectedEvent) {
            alert("Please select an event first.");
            $(this).prop('selectedIndex', 0); // Reset fileType dropdown
            return;
        }

        // Proceed with AJAX call
        $.ajax({
            url: BASE_URL + "get-file-based-event",
            method: 'POST',
            data: {
                event_id: selectedEvent,
                file_type: selectedFileType
            },
            success: function (response) {
               if (response.filePath) {
                $('#downloadFileBtn').prop('disabled', false);
                $('#err_rrr').html('');
                $('#session_rrr').html('');
                downloadFileUrl = response.filePath;
              } else {
                $('#err_rrr').html("Data not found");
                $('#downloadFileBtn').prop('disabled', true);
                downloadFileUrl = '';
              }
            },
            error: function () {
                $('#err_rrr').html("Data not found");
                $('#downloadFileBtn').prop('disabled', true);
            }
        });
    });

    $('#downloadFileBtn').click(function() {
        if (downloadFileUrl) {
            window.open(downloadFileUrl, '_blank');
        } else {
            $('#err_rrr').html("Data not found");
        }
    });

    $('#joiningInstructionModal').on('hidden.bs.modal', function () {
        $(this).find('select').val('').prop('selectedIndex', 0);
        $('#fileEventId').html('<option selected disabled>Select event list</option>');
        $('#err_rrr').html('');
        $('#session_rrr').html('');
        $('#downloadFileBtn').prop('disabled', true);
    });

    //gallery section 
    const defaultGalleryYear = '2025-2026'; 
    $('#sessionGallery').val(defaultYear);
    loadEventListForGallery(defaultYear);
    $('#sessionGallery').change(function() {
        const selectedYear = $(this).val();
        loadEventListForGallery(selectedYear);
    });

    function loadEventListForGallery(sessionYear) {
      $.ajax({
        url: BASE_URL + "get-events-by-year",
        method: "POST",
        data: { session_year: sessionYear },
        success: function(response) {
          const eventList = response.events;
          const eventGallery = $('#eventGallery'); // This should be your <select> element
          let html = '';
          if (eventList && eventList.length > 0) {
            eventList.forEach((event) => {
                html += `<option value="${event.event_id}">${event.event_name}</option>`;
            });
            eventGallery.html(html);
            // Get first event ID from the list and call loadGallery
            const firstEventId = eventList[0].event_id;
            loadGallery(sessionYear, firstEventId, 1);
          } else {
              // No events found for the session
              eventGallery.html('<option value="">No events available</option>');
              $('#galleryContainer').html('<p class="text-muted">No data available for this session.</p>');
          }
        },
        error: function() {
            $('#eventGallery').html('<option value="">Error loading events</option>');
            $('#galleryContainer').html('<p class="text-danger">Something went wrong. Please try again later.</p>');
        }
      });
    }

    $('#eventGallery').change(function () {
      const sessionYear = $('#sessionGallery').val();
      const eventId = $(this).val();
      if (eventId) {
          loadGallery(sessionYear, eventId, 1);
      }
    });

    function loadGallery(sessionYear, eventId, page = 1) {
      $.ajax({
        url: BASE_URL + "fetch-gallery-data",
        method: "POST",
        data: { session_year: sessionYear, event_id: eventId, page: page },
        success: function (response) {
          const res = JSON.parse(response);
          const galleryContainer = $('#event_image');
          galleryContainer.empty();
          let html ='';
          if (res.data.length > 0) {
            res.data.forEach(item => {
                html +=`
                  <div class="image-item">
                    <img src="${nodepath + item.media_image_name}" alt="Event 1" />
                    <div class="overlay">
                      <span class="caption">${item.event_name}</span>
                    </div>
                  </div>
               `;
            })
            galleryContainer.html(html);
             // Show pagination section
            $('.img-pagination').show();
            renderPagination(res.total_pages, res.current_page, sessionYear, eventId);
          } else {
            galleryContainer.html(`
              <div class="no-gallery-message">
                <p>No gallery items found.</p>
              </div>
            `);
            $('.img-pagination').hide();
          }
        }
      });
    }

    function renderPagination(totalPages, currentPage, sessionYear, eventId) {
      $('#totalPages').text(totalPages);
    
      // Dropdown Select
      let dropdownOptions = '';
      for (let i = 1; i <= totalPages; i++) {
          dropdownOptions += `<option value="${i}" ${i === currentPage ? 'selected' : ''}>${i}</option>`;
      }
      $('#galleryPageSelect').html(dropdownOptions);

      // Page number buttons
      let pageButtons = '';
      const maxVisible = 3;
      let start = Math.max(1, currentPage - 2);
      let end = Math.min(totalPages, start + maxVisible - 1);

      if (start > 1) pageButtons += `<button class="page-btn" data-page="1">1</button><span>...</span>`;

      for (let i = start; i <= end; i++) {
          pageButtons += `<button class="page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
      }

      if (end < totalPages) pageButtons += `<span>...</span><button class="page-btn" data-page="${totalPages}">${totalPages}</button>`;

        $('#pageNumbers').html(pageButtons);

        // Prev/Next Button Handling
        $('#prevPage').prop('disabled', currentPage <= 1);
        $('#nextPage').prop('disabled', currentPage >= totalPages);
        $('#prevPageShort').prop('disabled', currentPage <= 1);
        $('#nextPageShort').prop('disabled', currentPage >= totalPages);

        // Store for reuse
        $('#prevPage').data('page', currentPage - 1);
        $('#nextPage').data('page', currentPage + 1);
        $('#prevPageShort').data('page', currentPage - 1);
        $('#nextPageShort').data('page', currentPage + 1);
        $('#galleryPageSelect').data({ sessionYear, eventId });
        $('#pageNumbers').data({ sessionYear, eventId });
    }
  // Next Page
  $('#nextPage').click(function () {
      const page = $(this).data('page');
      const { sessionYear, eventId } = $('#pageNumbers').data();
      loadGallery(sessionYear, eventId, page);
  });

  // Previous Page
  $('#prevPage').click(function () {
      const page = $(this).data('page');
      const { sessionYear, eventId } = $('#pageNumbers').data();
      loadGallery(sessionYear, eventId, page);
  });

  // Next Page Mobile
  $('#nextPageShort').click(function () {
      const page = $(this).data('page');
      const { sessionYear, eventId } = $('#pageNumbers').data();
      loadGallery(sessionYear, eventId, page);
  });

  // Previous Page Mobile
  $('#prevPageShort').click(function () {
      const page = $(this).data('page');
      const { sessionYear, eventId } = $('#pageNumbers').data();
      loadGallery(sessionYear, eventId, page);
  });

  // Page number buttons
  $(document).on('click', '.page-btn', function () {
      const page = $(this).data('page');
      const { sessionYear, eventId } = $('#pageNumbers').data();
      loadGallery(sessionYear, eventId, page);
  });

  // Page dropdown
  $('#galleryPageSelect').change(function () {
      const page = parseInt($(this).val());
      const sessionYear = $(this).data('sessionYear');
      const eventId = $(this).data('eventId');
      loadGallery(sessionYear, eventId, page);
  });


});

</script>


