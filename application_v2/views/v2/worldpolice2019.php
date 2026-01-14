
<!-- hero-section -->
<section class="hero-section d-flex flex-column align-items-center justify-content-center text-center pt-5"
  style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
  <span class="badge fw-semibold mb-3 shadow-sm hero-header-badge">
    <img src="<?php echo base_url('assets/v2/images/Mask group.png');?>" alt="maskgroup" style="width: 15px; height: 15px"/> World Police & Fire Games
  </span>

  <h1 class="text-h1-hero-section" 
     style="font-family: 'Helvetica Now Display', sans-serif;margin: 20px 0 60px 0;" >
    Honoring Bravery<br /> Through Global Sports
  </h1>
  <div class="wp-header-img" style="width:100%">
    <img src="<?php echo base_url('assets/v2/images/WP-Hero.png');?>" alt="wp-header" class="wp-header-img"/>
  </div>
</section>


<!-- medal-section -->
<section>
  <div class="medal-section-filter">
  <select class="filter-btn" id="eventFilter" onchange="navigateToPage(this)">
    <option value="<?php echo base_url('world-police-and-fire-games-2025');?>">2025</option>
    <option value="<?php echo base_url('world-police-and-fire-games');?>">2023</option>
    <option disabled selected>2019</option>
  </select>
  </div>
  <div class="medal-section">
    <div class="medal-header">
      <h6
          class="medal-title"
          style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
          "
        >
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
            >World Police & Fire Games</span
          >
        </h6>
      <h2 class="m-title">286 medals won in World Police and Fire Games - <br>2019, Chengdu, China</h2>
      <!-- <p class="medal-description">
        Indian police athletes won 97 medals at the World Police and Fire Games 2023 held in Winnipeg, Canada,<br> showcasing outstanding talent, dedication, and international sporting excellence.
      </p> -->
    </div>

    <div class="medal-stats">
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/gold.png');?>" alt="Gold Medal" />
        <h3 class="medal-count">139</h3>
        <p class="medal-label">Gold</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/silver.png');?>" alt="Silver Medal" />
        <h3 class="medal-count">81</h3>
        <p class="medal-label">Silver</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/bronze.png');?>" alt="Bronze Medal" />
        <h3 class="medal-count">66</h3>
        <p class="medal-label">Bronze</p>
      </div>
    </div>
  </div>
</section>


<!-- Participation-section -->
<section class="section-event-participation" >
  <div class="event-participation-container">
    <div class="text-center mb-4">
      <h6
          class="medal-title"
          style="
            font-weight: 500;
            font-size: 18px;
            line-height: 150%;
            color: #d49c49;
          "
        >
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
            >Participation</span
          >
        </h6>
      <h3 class="event-participation-heading">Eventwise list of sportspersons participated<br>in 2019 world police and fire games</h3>

      <h3 class="event-participation-heading-mob">Eventwise list of sportspersons participated in 2019 world police and fire games</h3>
    </div>

      <div class="event-box shadow-sm">
      <div class="search-filter-wrapper mb-3">
        <div class="search-box">
          <i class="fa fa-search search-icon"></i>
          <input type="text" class="event-search-input form-control" placeholder="Search" id="participantSearch" />
        </div>
        <select class="filter-btn" id="Filterevent">
          <option value="">Filter by Event</option>
          <option value="Track & Field">Track & Field</option>
          <option value="Swimming">Swimming</option>
          <option value="Wrestling">Wrestling</option>
          <option value="Archery">Archery</option>
          <option value="Boxing">Boxing</option>
          <option value="Judo">Judo</option>
          <option value="Shooting">Shooting</option>
          <option value="Taekwondo">Taekwondo</option>
          <option value="Wrestling">Wrestling</option>
        </select>
      </div>

      <div class="table-responsive">
        <table class="medal-table-header" style="width: 100%; border-radius: 10px;">
            <tr>
              <th>S.No.</th>
              <th>Photo</th>
              <th>Name</th>
              <th>Event</th>
              <th><img src="<?php echo base_url('assets/v2/images/goldmedal.png');?>" alt="Gold" class="medal-icon" /></th>
              <th><img src="<?php echo base_url('assets/v2/images/silvermedal.png');?>" alt="Silver" class="medal-icon" /></th>
              <th><img src="<?php echo base_url('assets/v2/images/bronzemedal.png');?>" alt="Bronze" class="medal-icon" /></th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="eventParticipationBody">
            <!-- Dynamic Rows Here -->
          </tbody>
        </table>
      </div>

      
      <!-- Mobile Cards -->
      <div class="participant-cards" id="participantCards"></div>

      <!-- Pagination -->
      <div class="participants-pagination">
        <div class="participants-left-selector">
          <span>Page</span>
          <select id="participants-pageSelect"></select>
          <span>of <span id="participants-pageTotal">1</span></span>
      </div>

      <div class="participants-pagination-buttons">
        <button class="participants-page-nav" id="participants-prevBtn" disabled>← Previous</button>
        <button class="page-nav-prev" id="prevBtnParticipants" disabled>←</button>
        <div class="participants-page-numbers" id="participants-pageNumbers"></div>
        <button class="participants-page-nav" id="participants-nextBtn" disabled>Next →</button>
        <button class="page-nav-prev" id="nextBtnParticipants" disabled>→</button>
      </div>
      <div>
        <!-- blank-section -->
      </div>
    </div>




      <!-- <div class="pagination-controls d-flex justify-content-between align-items-center mt-3">
        <div>
          Page <span id="currentPage">1</span> of <span id="totalPages">1</span>
        </div>
        <div>
          <button class="btn btn-sm btn-light" onclick="prevPage()">Previous</button>
          <button class="btn btn-sm btn-light" onclick="nextPage()">Next</button>
        </div>
      </div> -->
    </div>
  </div>
</section>

<!-- Medal-tally-section -->
 <!-- <section class="tally-section">
  <div class="tally-container">
    <div class="row align-items-center">
      
      <!-- Text Content -
      <div class="col-lg-6 mb-4 mb-lg-0">
        <p class="tally-text-warning mb-2">| Medal Tally</p>
        <h2 class="fw-bold">World Police and Fire Games - 2023</h2>
        <p class="text-muted">
          India delivered a stellar performance at the 2023 World Police & Fire Games, showcasing strength and dedication.<br>
          Our police athletes brought home numerous medals across athletics, shooting, wrestling, and more.
        </p>
        <button class="tally-button" style="border:none">View Medal Tally <span>&#8599;</span></button>
      </div>

      <!-- Image Card --
      <div class="col-lg-6 text-center">
        <div class="tally-image-card p-4">
          <img src="assets/images/WPFG-logo.svg" alt="World Police and Fire Games 2023" class=" rounded-4">
        </div>
      </div>

    </div>
  </div>
</section> -->

<!-- <section class="event-gallery-section bg-white">
    <div class="container">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="section-title top_45 text-center">
                <p class="section-tag">| Technical Handbook</p>
                <h2 class="section-title">AIPSCB in WPFG - 2023</h2>
            </div>
            <div class="book_container">
                <div class="features">
                    <div class="book_page">
                        <img class="book_thumb" src="assets/img/aipscb-2019-events/page-0.jpg" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
    


<!-- WPFG-gallery -->
<section class="event-gallery-section">
  <div class="event-container" style="background: #fff !important;">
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
        <span style="font-weight: 500; font-size: 18px">WPFG Gallery</span>
      </h6>
    <h2 class="section-title">Visual Journey of the Event</h2>

    <!-- Dynamic Gallery -->
    <div class="image-grid" id="imageGrid"></div>

    <!-- Pagination Controls -->
    <!-- <div class="img-pagination">
      <div class="left-selector">
        <span>Page</span>
        <select id="pageSelect"></select>
        <span>of <span id="pageTotal">1</span></span>
      </div>

      <div class="pagination-buttons">
        <button class="page-nav" id="prevBtn">← Previous</button>
        <div class="page-numbers" id="pageNumbers"></div>
        <button class="page-nav" id="nextBtn">Next →</button>
      </div>

      <div>
      </div>
    </div> -->


    <div class="img-pagination">
      <div class="left-selector">
        <span>Page</span>
        <select id="pageSelect"></select>
        <span>of <span id="pageTotal">1</span></span>
      </div>

      <div class="pagination-buttons">
        <button class="page-nav" id="prevBtn" disabled>← Previous</button>
        <button class="page-nav-prev" id="prevBtnShort" disabled>←</button>
        <div class="page-numbers" id="pageNumbers"></div>
        <button class="page-nav" id="nextBtn" disabled>Next →</button>
        <button class="page-nav-next" id="nextBtnShort" disabled>→</button>
      </div>

      <div>
      </div>
   </div>
</section>

<script>
  // PARTICIPANT DATA

   var fullUrl = window.location.href;
   var baseUrl = fullUrl.substring(0, fullUrl.lastIndexOf('/') + 1);

  const dummyParticipants = [
  {
    "name": "Akashdeep Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/1.png"
  },
  {
    "name": "Jagmeet Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/2.png"
  },
  {
    "name": "Angrej Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "/assets/img/chengdu-players/3.png"
  },
  {
    "name": "Anup Kumar",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/4.png"
  },
  {
    "name": "Pawan Verma",
    "event": "Track & Field",
    "gold": 2,
    "silver": 1,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/5.png"
  },
  {
    "name": "Lovepreet Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/6.png"
  },
  {
    "name": "Mehakpreet Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 0,
    "bronze": 2,
    "photo": "/assets/img/chengdu-players/7.png"
  },
  {
    "name": "Ranjit Singh",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "/assets/img/chengdu-players/8.png"
  },
  {
    "name": "Thanga Vasanth Murugan",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "/assets/img/chengdu-players/9.png"
  },
  {
    "name": "Jasdeep Singh Dhillon",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 3,
    "photo": "/assets/img/chengdu-players/10.png"
  },
  {
    "name": "Prabhjot Singh",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 1,
    "photo": "/assets/img/chengdu-players/11.png"
  },
  {
    "name": "Ankit Rathi",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "/assets/img/chengdu-players/12.png"
  },
  {
    "name": "Navjor Singh",
    "event": "Track & Field",
    "gold": 1,
    "silver": 1,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/13.png"
  },
  {
    "name": "Gurlal Singh Dhaliwal",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/14.png"
  },
  {
    "name": "Amarjeet",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/15.png"
  },
  {
    "name": "Nirvair Singh",
    "event": "Track & Field",
    "gold": 4,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/16.png"
  },
  {
    "name": "Ravindra Singh Rautela",
    "event": "Track & Field",
    "gold": 2,
    "silver": 3,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/17.png"
  },
  {
    "name": "Gova Ram",
    "event": "Track & Field",
    "gold": 2,
    "silver": 1,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/18.png"
  },
  {
    "name": "Gagan Kumar Yadav",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/19.png"
  },
  {
    "name": "Radhey Kumar",
    "event": "Track & Field",
    "gold": 1,
    "silver": 4,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/20.png"
  },
  {
    "name": "Ranga Kunnath",
    "event": "Track & Field",
    "gold": 3,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/21.png"
  },
  {
    "name": "Ayana Thomas",
    "event": "Track & Field",
    "gold": 2,
    "silver": 2,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/22.png"
  },
  {
    "name": "Kochuthrasia Karimbanakuzhiyil Lalu",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/23.png"
  },
  {
    "name": "Khushbu Gupta",
    "event": "Track & Field",
    "gold": 2,
    "silver": 2,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/24.png"
  },
  {
    "name": "Meenu",
    "event": "Track & Field",
    "gold": 2,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/25.png"
  },
  {
    "name": "Veerpal Kaur",
    "event": "Track & Field",
    "gold": 2,
    "silver": 0,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/26.png"
  },
  {
    "name": "Athira Mohanan Chundapoyil Mohanan",
    "event": "Track & Field",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/27.png"
  },
  {
    "name": "Uma Maheswari Muniyandi",
    "event": "Track & Field",
    "gold": 1,
    "silver": 1,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/28.png"
  },
  {
    "name": "Sonam",
    "event": "Track & Field",
    "gold": 1,
    "silver": 2,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/29.png"
  },
  {
    "name": "Tunlai Narzary",
    "event": "Track & Field",
    "gold": 1,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/30.png"
  },
  {
    "name": "Himani",
    "event": "Track & Field",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/31.png"
  },
  {
    "name": "Anita",
    "event": "Track & Field",
    "gold": 1,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/32.png"
  },
  {
    "name": "Rupinder Kaur",
    "event": "Track & Field",
    "gold": 3,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/33.png"
  },
  {
    "name": "Kumari Sangeeta",
    "event": "Track & Field",
    "gold": 1,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/34.png"
  },
  {
    "name": "Arvinda Rathwa",
    "event": "Track & Field",
    "gold": 3,
    "silver": 3,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/35.png"
  },
  {
    "name": "Sajan Prakash",
    "event": "Swimming",
    "gold": 6,
    "silver": 2,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/36.png"
  },
  {
    "name": "Mandar Anandrao Divase",
    "event": "Swimming",
    "gold": 8,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/37.png"
  },
  {
    "name": "Puneet Rana",
    "event": "Swimming",
    "gold": 4,
    "silver": 2,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/38.png"
  },
  {
    "name": "Vinay Krishna Chindiri",
    "event": "Swimming",
    "gold": 4,
    "silver": 5,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/39.png"
  },
  {
    "name": "Richa Mishra",
    "event": "Swimming",
    "gold": 6,
    "silver": 2,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/40.png"
  },
  {
    "name": "Chaman Singh",
    "event": "Archery",
    "gold": 2,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/41.png"
  },
  {
    "name": "Kilenmeren",
    "event": "Archery",
    "gold": 0,
    "silver": 0,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/42.png"
  },
  {
    "name": "Robert Sharma Gurumayum",
    "event": "Archery",
    "gold": 3,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/43.png"
  },
  {
    "name": "Bhagwan Das",
    "event": "Archery",
    "gold": 3,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/44.png"
  },
  {
    "name": "Zhokhoto Demo",
    "event": "Archery",
    "gold": 1,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/45.png"
  },
  {
    "name": "Basanta Singh Sorokhaibam",
    "event": "Archery",
    "gold": 1,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/46.png"
  },
  {
    "name": "Ishita",
    "event": "Archery",
    "gold": 2,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/47.png"
  },
  {
    "name": "Sumandeep Kaur",
    "event": "Archery",
    "gold": 0,
    "silver": 0,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/48.png"
  },
  {
    "name": "Monali Chandraharsh Jadhao",
    "event": "Archery",
    "gold": 2,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/49.png"
  },
  {
    "name": "Supyar",
    "event": "Archery",
    "gold": 1,
    "silver": 2,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/50.png"
  },
  {
    "name": "Shimphrui Lydia",
    "event": "Archery",
    "gold": 1,
    "silver": 2,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/51.png"
  },
  {
    "name": "Pallabi Das",
    "event": "Archery",
    "gold": 2,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/52.png"
  },
  {
    "name": "Ashish",
    "event": "Boxing",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/53.png"
  },
  {
    "name": "Sahdev Hooda",
    "event": "Boxing",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/54.png"
  },
  {
    "name": "Parmod Kumar",
    "event": "Boxing",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/55.png"
  },
  {
    "name": "Rohit",
    "event": "Boxing",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/56.png"
  },
  {
    "name": "Brijesh Yadav",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/57.png"
  },
  {
    "name": "Berinder Singh",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/58.png"
  },
  {
    "name": "Krishan Sharma",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/59.png"
  },
  {
    "name": "Vanlalduati",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/60.png"
  },
  {
    "name": "Meenakumari Devi Maisnam",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/61.png"
  },
  {
    "name": "Sandhyarani Devi Yengkhom",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/62.png"
  },
  {
    "name": "Rekha Tewatia",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/63.png"
  },
  {
    "name": "Lalbuatsaihi",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/64.png"
  },
  {
    "name": "Priyanka Thakur",
    "event": "Boxing",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/65.png"
  },
  {
    "name": "Bunty",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/66.png"
  },
  {
    "name": "Lalfakmawii Ralte",
    "event": "Boxing",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/67.png"
  },
  {
    "name": "Kavita",
    "event": "Boxing",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/68.png"
  },
  {
    "name": "Manohar Singh",
    "event": "Wrestling",
    "gold": 1,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/69.png"
  },
  {
    "name": "Rajender Kumar",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/70.png"
  },
  {
    "name": "Youngdeep Singh",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/71.png"
  },
  {
    "name": "Chhagan Meena",
    "event": "Wrestling",
    "gold": 1,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/72.png"
  },
  {
    "name": "Gurpreet Singh",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/73.png"
  },
  {
    "name": "Harpreet Singh",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/74.png"
  },
  {
    "name": "Sumit",
    "event": "Wrestling",
    "gold": 2,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/75.png"
  },
  {
    "name": "Baljit",
    "event": "Wrestling",
    "gold": 1,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/76.png"
  },
  {
    "name": "Pardeep Kumar",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/77.png"
  },
  {
    "name": "Sombir",
    "event": "Wrestling",
    "gold": 2,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/78.png"
  },
  {
    "name": "Naresh Kumar",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/79.png"
  },
  {
    "name": "Vishal Singh",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/80.png"
  },
  {
    "name": "Manjeet",
    "event": "Wrestling",
    "gold": 2,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/82.png"
  },
  {
    "name": "Dushyant Kumar",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/84.png"
  },
  {
    "name": "Nirmala Devi",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/85.png"
  },
  {
    "name": "Mamta",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/86.png"
  },
  {
    "name": "Neetu",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/87.png"
  },
  {
    "name": "Manisha",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/88.png"
  },
  {
    "name": "Pooja Tomar",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/89.png"
  },
  {
    "name": "Geetika Jakhar",
    "event": "Wrestling",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/90.png"
  },
  {
    "name": "Mohani",
    "event": "Wrestling",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/91.png"
  },
  {
    "name": "Sansuma Narzary",
    "event": "Taekwondo",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/92.png"
  },
  {
    "name": "Sunil Kumar",
    "event": "Taekwondo",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/93.png"
  },
  {
    "name": "Suraj Sanjay Singh",
    "event": "Taekwondo",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/94.png"
  },
  {
    "name": "Ajaypal Singh",
    "event": "Taekwondo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/95.png"
  },
  {
    "name": "Seema Kannaujiya",
    "event": "Taekwondo",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/96.png"
  },
  {
    "name": "Sabita Ramchiary",
    "event": "Taekwondo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/97.png"
  },
  {
    "name": "Aarti Khakal",
    "event": "Taekwondo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/98.png"
  },
  {
    "name": "Vimmie Moirangthem",
    "event": "Taekwondo",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/99.png"
  },
  {
    "name": "Harmeet",
    "event": "Judo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/100.png"
  },
  {
    "name": "Jasleen Singh Saini",
    "event": "Judo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/101.png"
  },
  {
    "name": "Vishal Ruhil",
    "event": "Judo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/102.png"
  },
  {
    "name": "Jobandeep Singh",
    "event": "Judo",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/103.png"
  },
  {
    "name": "Avtar Singh",
    "event": "Judo",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/105.png"
  },
  {
    "name": "Udayvir Singh",
    "event": "Judo",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/106.png"
  },
  {
    "name": "Jina Devi Chongtham",
    "event": "Judo",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/109.png"
  },
  {
    "name": "Priyanka",
    "event": "Judo",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/110.png"
  },
  {
    "name": "Sahil",
    "event": "Shooting",
    "gold": 1,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/111.png"
  },
  {
    "name": "Maneesh Kumar",
    "event": "Shooting",
    "gold": 1,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/112.png"
  },
  {
    "name": "Ram Swaroop",
    "event": "Shooting",
    "gold": 2,
    "silver": 0,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/113.png"
  },
  {
    "name": "Shamsher Singh Bhandari",
    "event": "Shooting",
    "gold": 1,
    "silver": 0,
    "bronze": 3,
    "photo": "assets/img/chengdu-players/114.png"
  },
  {
    "name": "Vimlesh Kumar Rathour",
    "event": "Shooting",
    "gold": 2,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/115.png"
  },
  {
    "name": "Monu Kumar",
    "event": "Shooting",
    "gold": 1,
    "silver": 1,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/116.png"
  },
  {
    "name": "Samaresh Jung",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/117.png"
  },
  {
    "name": "Harpreet Singh",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/118.png"
  },
  {
    "name": "Mahendra Singh",
    "event": "Shooting",
    "gold": 0,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/119.png"
  },
  {
    "name": "Amit Kumar",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/120.png"
  },
  {
    "name": "Pawan Kumar Thami",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/121.png"
  },
  {
    "name": "Suresh Mali",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/122.png"
  },
  {
    "name": "Anjum Moudgil",
    "event": "Shooting",
    "gold": 5,
    "silver": 1,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/123.png"
  },
  {
    "name": "Elizabeth Susan Koshy",
    "event": "Shooting",
    "gold": 2,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/124.png"
  },
  {
    "name": "Kuheli Gangulee",
    "event": "Shooting",
    "gold": 1,
    "silver": 0,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/125.png"
  },
  {
    "name": "Ruby Rani",
    "event": "Shooting",
    "gold": 0,
    "silver": 1,
    "bronze": 2,
    "photo": "assets/img/chengdu-players/126.png"
  },
  {
    "name": "Lajjakumari Tilakpuri Gauswami",
    "event": "Shooting",
    "gold": 2,
    "silver": 1,
    "bronze": 1,
    "photo": "assets/img/chengdu-players/127.png"
  },
  {
    "name": "Pushpanjali Rana",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/128.png"
  },
  {
    "name": "Neeraj Kaur",
    "event": "Shooting",
    "gold": 0,
    "silver": 0,
    "bronze": 0,
    "photo": "assets/img/chengdu-players/129.png"
  }
];

  let participantPage = 1;
const itemsPerPage = 10;

// Filter helper to avoid repeating logic
function getFilteredParticipants() {
  const search = document.getElementById("participantSearch").value.toLowerCase();
  const event = document.getElementById("Filterevent").value;

  return dummyParticipants.filter(p => {
    return (
      p.name.toLowerCase().includes(search) &&
      (event === "" || p.event === event)
    );
  });
}

function renderTable(data) {
  const tbody = document.getElementById("eventParticipationBody");
  tbody.innerHTML = "";
  const paginated = data.slice((participantPage - 1) * itemsPerPage, participantPage * itemsPerPage);

  paginated.forEach((p, i) => {
    const total = p.gold + p.silver + p.bronze;
    tbody.innerHTML += `
      <tr>
        <td>${(participantPage - 1) * itemsPerPage + i + 1}</td>
        <td><img src="${baseUrl}${p.photo}" alt="" style="width: 40px; height: 40px; object-fit: cover;"></td>
        <td>${p.name}</td>
        <td>${p.event}</td>
        <td>${p.gold || '-'}</td>
        <td>${p.silver || '-'}</td>
        <td>${p.bronze || '-'}</td>
        <td>${total}</td>
      </tr>
    `;
  });
}

function renderCards(data) {
  const container = document.getElementById("participantCards");
  container.innerHTML = "";
  const paginated = data.slice((participantPage - 1) * itemsPerPage, participantPage * itemsPerPage);

  paginated.forEach((p) => {
    const total = p.gold + p.silver + p.bronze;
    container.innerHTML += `
      <div class="participant-card">
        <div class="participant-header">
          <img src="${baseUrl}${p.photo}" alt="${p.name}">
          <div class="participant-details">
            <div class="participant-name">${p.name}</div>
            <div class="participant-event">${p.event}</div>
          </div>
        </div>
        <div class="medals">
          <div><img src="${baseUrl}assets/v2/images/goldmedal.png"/><div>${p.gold || '-'}</div></div>
          <div><img src="${baseUrl}assets/v2/images/silvermedal.png" /><div>${p.silver || '-'}</div></div>
          <div><img src="${baseUrl}assets/v2/images/bronzemedal.png" /><div>${p.bronze || '-'}</div></div>
        </div>
      </div>
    `;
  });
}

function updateParticipantPagination(data) {
  const totalPages = Math.ceil(data.length / itemsPerPage);
  const pageNumbersContainer = document.getElementById("participants-pageNumbers");
  const pageSelect = document.getElementById("participants-pageSelect");
  const pageTotalSpan = document.getElementById("participants-pageTotal");

  pageNumbersContainer.innerHTML = "";
  pageSelect.innerHTML = "";

  pageTotalSpan.textContent = totalPages;

  const pageList = [];

if (totalPages <= 5) {
  for (let i = 1; i <= totalPages; i++) pageList.push(i);
} else {
  if (participantPage <= 3) {
    // Beginning pages
    pageList.push(1, 2, 3, '...', totalPages);
  } else if (participantPage >= totalPages - 2) {
    // Ending pages
    pageList.push(1, '...', totalPages - 2, totalPages - 1, totalPages);
  } else {
    // Middle pages
    pageList.push(1, '...', participantPage, participantPage + 1, '...', totalPages);

    // Fix: Ensure only one "..."
    const set = new Set();
    for (let i = 0; i < pageList.length; i++) {
      if (pageList[i] === '...') {
        if (set.has('...')) {
          pageList.splice(i, 1);
          i--;
        } else {
          set.add('...');
        }
      }
    }
  }
}

  pageList.forEach(p => {
    const btn = document.createElement("button");
    btn.className = "page-btn";

    if (p === "...") {
      btn.textContent = "...";
      btn.disabled = true;
    } else {
      btn.textContent = p;
      if (p === participantPage) btn.classList.add("active");
      btn.addEventListener("click", () => {
        participantPage = p;
        applyFilters(false); // no reset to page 1
      });
    }

    pageNumbersContainer.appendChild(btn);
  });

  for (let i = 1; i <= totalPages; i++) {
    const opt = document.createElement("option");
    opt.value = i;
    opt.textContent = i;
    if (i === participantPage) opt.selected = true;
    pageSelect.appendChild(opt);
  }

  // Enable/Disable prev/next
  document.getElementById("participants-prevBtn").disabled = participantPage === 1;
  document.getElementById("participants-nextBtn").disabled = participantPage === totalPages;
  document.getElementById("prevBtnParticipants").disabled = participantPage === 1;
  document.getElementById("nextBtnParticipants").disabled = participantPage === totalPages;

}

function applyFilters(reset = true) {
  const filtered = getFilteredParticipants();

  if (reset) {
    participantPage = 1;
  } else {
    const totalPages = Math.ceil(filtered.length / itemsPerPage);
    participantPage = Math.min(participantPage, totalPages);
  }

  renderTable(filtered);
  renderCards(filtered);
  updateParticipantPagination(filtered);
}

function nextParticipantPage() {
  const filtered = getFilteredParticipants();
  const totalPages = Math.ceil(filtered.length / itemsPerPage);
  if (participantPage < totalPages) {
    participantPage++;
    applyFilters(false);
  }
}

function prevParticipantPage() {
  if (participantPage > 1) {
    participantPage--;
    applyFilters(false);
  }
}

// Event Listeners
document.getElementById("participantSearch").addEventListener("input", () => applyFilters());
document.getElementById("Filterevent").addEventListener("change", () => applyFilters());
document.getElementById("participants-prevBtn").addEventListener("click", prevParticipantPage);
document.getElementById("participants-nextBtn").addEventListener("click", nextParticipantPage);
document.getElementById("prevBtnParticipants").addEventListener("click", prevParticipantPage);
document.getElementById("nextBtnParticipants").addEventListener("click", nextParticipantPage);
document.getElementById("participants-pageSelect").addEventListener("change", (e) => {
  participantPage = parseInt(e.target.value);
  applyFilters(false);
});

// Initial render
applyFilters();

</script>
<script>
  function navigateToPage(select) {
    const url = select.value;
    if (url) {
      window.location.href = url;
    }
  }
  const allImages = [
    'wpfg-2019-1.jpg', 'wpfg-2019-2.jpg', 'wpfg-2019-3.jpg', 'wpfg-2019-4.jpg', 'wpfg-2019-5.jpg', 'wpfg-2019-6.jpg',
    'wpfg-2019-7.jpg', 'wpfg-2019-8.jpg', 'wpfg-2019-9.jpg', 'wpfg-2019-10.jpg', 'wpfg-2019-11.jpg', 'wpfg-2019-12.jpg',
    'wpfg-2019-13.jpg', 'wpfg-2019-14.jpg', 'wpfg-2019-15.jpg', 'wpfg-2019-16.jpg', 'wpfg-2019-17.jpg', 'wpfg-2019-18.jpg',
    'wpfg-2019-19.jpg', 'wpfg-2019-20.jpg', 'wpfg-2019-21.jpg', 'wpfg-2019-22.jpg', 'wpfg-2019-24.jpg',
    'wpfg-2019-25.jpg', 'wpfg-2019-26.jpg', 'wpfg-2019-27.jpg', 'wpfg-2019-28.jpg', 'wpfg-2019-29.jpg', 'wpfg-2019-30.jpg',
    'wpfg-2019-31.jpg', 'wpfg-2019-32.jpg', 'wpfg-2019-33.jpg', 'wpfg-2019-34.jpg', 'wpfg-2019-35.jpg', 'wpfg-2019-36.jpg',
    'wpfg-2019-37.jpg', 'wpfg-2019-37.jpg', 'wpfg-2019-38.jpg', 'wpfg-2019-39.jpg', 'wpfg-2019-40.jpg', 'wpfg-2019-41.jpg',
    'wpfg-2019-42.jpg', 'wpfg-2019-43.jpg', 'wpfg-2019-44.jpg', 'wpfg-2019-45.jpg', 'wpfg-2019-46.jpg', 'wpfg-2019-47.jpg',
    'wpfg-2019-48.jpg', 'wpfg-2019-50.jpg', 'wpfg-2019-51.jpg', 'wpfg-2019-52.jpg', 'wpfg-2019-53.jpg', 'wpfg-2019-54.jpg', 
    'wpfg-2019-55.jpg', 'wpfg-2019-56.jpg', 'wpfg-2019-57.jpg', 'wpfg-2019-58.jpg', 'wpfg-2019-59.jpg', 'wpfg-2019-60.jpg',
  ];

  const imagesPerPage = 6;
  let currentpages = 1;
  const totalPages = Math.ceil(allImages.length / imagesPerPage);

  const imageGrid = document.getElementById('imageGrid');
  const pageSelect = document.getElementById('pageSelect');
  const pageTotal = document.getElementById('pageTotal');
  const pageNumbersContainer = document.getElementById('pageNumbers');

  pageTotal.textContent = totalPages;

  function renderImages() {
    imageGrid.innerHTML = '';
    const start = (currentpages - 1) * imagesPerPage;
    const end = start + imagesPerPage;
    const pageImages = allImages.slice(start, end);

    pageImages.forEach(filename => {
      const item = document.createElement('div');
      item.className = 'image-item';
      item.innerHTML = `
        <img src="${baseUrl}assets/v2/images/2019/${filename}" alt="Event Image">
        <div class="overlay"><span class="caption">WPFG 2019</span></div>
      `;
      imageGrid.appendChild(item);
    });

    updatePagination();
  }

  function updatePagination() {
    // Update select
    pageSelect.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
      const option = document.createElement('option');
      option.value = i;
      option.textContent = i;
      if (i === currentpages) option.selected = true;
      pageSelect.appendChild(option);
    }

    // Update numbered buttons
    pageNumbersContainer.innerHTML = '';

const showDots = (lastItem) => {
  const span = document.createElement('span');
  span.textContent = '...';
  span.classList.add('pagination-dots');
  pageNumbersContainer.appendChild(span);
};

let dotsAdded = false;

for (let i = 1; i <= totalPages; i++) {
  if (
    i <= 3 || // Always show first 3 pages
    i === totalPages || // Always show last page
    Math.abs(i - currentpages) <= 1 // Show current, and one before/after
  ) {
    const btn = document.createElement('button');
    btn.textContent = i;
    if (i === currentpages) btn.classList.add('active');
    btn.addEventListener('click', () => {
      currentpages = i;
      renderImages();
    });
    pageNumbersContainer.appendChild(btn);
    dotsAdded = false; // Reset dots flag after real number
  } else if (!dotsAdded) {
    showDots();
    dotsAdded = true; // Add dots only once until a real number appears
  }
}


    // Update prev/next
    document.getElementById('prevBtn').disabled = currentpages === 1;
    document.getElementById('nextBtn').disabled = currentpages === totalPages;
    document.getElementById("prevBtnShort").disabled = currentpages === 1;
    document.getElementById("nextBtnShort").disabled = currentpages === totalPages;
  }

  // Prev web
  document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentpages > 1) {
      currentpages--;
      renderImages();
    }
  });

  // Next web
  document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentpages < totalPages) {
      currentpages++;
      renderImages();
    }
  });

  // Prev mob
  document.getElementById('prevBtnShort').addEventListener('click', () => {
    if (currentpages > 1) {
      currentpages--;
      renderImages();
    }

  });

  // Next mob
  document.getElementById('nextBtnShort').addEventListener('click', () => {
    if (currentpages < totalPages) {
      currentpages++;
      renderImages();
    }
  });

  pageSelect.addEventListener('change', (e) => {
    currentpages = parseInt(e.target.value);
    renderImages();
  });

  renderImages();
</script>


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