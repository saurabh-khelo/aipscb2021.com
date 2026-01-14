<style>
  /* #Start aipscb events book css Written by Kumar on 19-August-2019 */

  .section-title span {
    font-family: 'glacial_indifferencebold';
    color: #d49c49;
    font-size: 22px;
    letter-spacing: 1px;
    margin-bottom: 15px;
    display: block;
  }

  .section-title .title {
      font-size: 30px;
      text-transform: capitalize;
      font-family: 'glacial_indifferencebold';
      line-height: 38px;
  }


  /* Support for IE 9 and above */
  @media screen and (min-width:0\0) and (min-resolution: +72dpi) {
      html,body,.section-title .title,.section-title span,.location_block .text h6,.home .home-inner h1 {
          font-family: Arial !important;
          font-size: 14px;
      }

      .venue_table .table {
          margin-bottom: 15px !important;
      }
  }


  .book_container {
      width: 100%;
      /* padding-top: 50px; */
      display: flex;
    justify-content: center;
  }

  .wowbook-toolbar {
      position: fixed;
      width: 100%;
      bottom: 0;
      right: 0;
      left: 0;
  }
  /* #End aipscb events book css */

  html {
      font-family: 'Lato', sans-serif;
      -ms-text-size-adjust: 100%;
      -webkit-text-size-adjust: 100%;
      box-sizing: border-box;
      -ms-overflow-style: scrollbar;
      -webkit-tap-highlight-color: transparent;
  }

  body {
      font-family: 'Lato', sans-serif;
      color: #212529;
      background-color: #fff;
      font-weight: 400;
      font-size: 14px;
      line-height: 1.42857143;
      overflow-x: hidden !important;
  }
</style>

<!--- End handbook css -->
  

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
  <option disabled selected>2023</option>
  <option value="<?php echo $og_url;?>">2019</option>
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
      <h2 class="m-title">India Shines with 97 Medals at WPFG 2023</h2>
      <p class="medal-description">
        Indian police athletes won 97 medals at the World Police and Fire Games 2023 held in Winnipeg, Canada,<br> showcasing outstanding talent, dedication, and international sporting excellence.
      </p>
    </div>

    <div class="medal-stats">
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/gold.png');?>" alt="Gold Medal" />
        <h3 class="medal-count">75</h3>
        <p class="medal-label">Gold</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/silver.png');?>" alt="Silver Medal" />
        <h3 class="medal-count">16</h3>
        <p class="medal-label">Silver</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/bronze.png');?>" alt="Bronze Medal" />
        <h3 class="medal-count">6</h3>
        <p class="medal-label">Bronze</p>
      </div>
    </div>
  </div>
</section>


<!-- Participation-section -->
<section class="section-event-participation">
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
      <h3 class="event-participation-heading">2023 WPFG: Event-Wise Participation</h3>
      <h3 class="event-participation-heading-mob">2023 WPFG: Event-Wise Participation</h3>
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
          <thead>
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

      <div class="pagination-controls d-flex justify-content-between align-items-center mt-3" style="display:none !important">
        <div>
          Page <span id="currentPage">1</span> of <span id="totalPages">1</span>
        </div>
        <div>
          <button class="btn btn-sm btn-light" onclick="prevParticipantPage()">Previous</button>
          <button class="btn btn-sm btn-light" onclick="nextParticipantPage()">Next</button>
        </div>
      </div>
      
    </div>
  </div>
</section>

<!-- Medal-tally-section -->
 <section class="tally-section">
  <div class="tally-container">
    <div class="row align-items-center">
      
      <!-- Text Content -->
      <div class="col-lg-6 mb-4 mb-lg-0">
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
            >Medal Tally</span
          >
        </h6>
        <h2 class="fw-bold" style="
    margin: 20px 0;">World Police and Fire Games - 2023</h2>
        <p class="text-muted">
          India delivered a stellar performance at the 2023 World Police & Fire Games, showcasing strength and dedication.<br>
          Our police athletes brought home numerous medals across athletics, shooting, wrestling, and more.
        </p>
        <a href="<?php echo $this->config->item('event_aipscb_url').'event_manager/wpfg#leader_sec'?>"><button class="tally-button" style="border:none">View Medal Tally <span>&#8599;</span></button></a>
      </div>

      <!-- Image Card -->
      <div class="col-lg-6 text-center">
        <div class="tally-image-card p-4">
          <img src="<?php echo base_url('assets/v2/images/WPFG-logo.svg');?>" alt="World Police and Fire Games 2023" class=" rounded-4">
        </div>
      </div>

    </div>
  </div>
</section>

<section class="event-gallery-section-handbook" style="
    background: linear-gradient(57.47deg, rgba(63, 44, 156, 0) 28.7%, rgba(63, 43, 157, 0.2) 122.11%);">
    <div class="container">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="section-title top_45 text-center">
                <p class="section-tag">| Technical Handbook</p>
                <h2 class="section-title">AIPSCB in WPFG - 2023</h2>
            </div>
            <div class="book_container">
                <div class="features">
                    <div class="book_page">
                        <img class="book_thumb" src="<?php echo base_url('assets/v2/img/aipscb-2019-events/page-0.jpg');?>" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    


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
            text-align: center;"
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
            >WPFG Gallery</span
          >
        </h6>
    <h2 class="section-title">Visual Journey of the Event</h2>

    <!-- Dynamic Gallery -->
    <div class="image-grid" id="imageGrid"></div>

    <!-- Pagination Controls -->
    <div class="img-pagination">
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
</div>

</section>

 <!-- <script>
  const allImages = [
    'g1.jpg', 'g2.jpg', 'g3.jpg', 'g4.jpg', 'g5.jpg', 'g6.jpg',
    'g7.jpg', 'g8.jpg', 'g9.jpg', 'g10.jpg', 'g11.jpg', 'g12.jpg',
    'g13.jpg', 'g14.jpg', 'g15.jpg'
  ];

  const imagesPerPage = 6;
  let currentPage = 1;
  const totalpages = Math.ceil(allImages.length / imagesPerPage);

  const imageGrid = document.getElementById('imageGrid');
  const pageSelect = document.getElementById('pageSelect');
  const pageTotal = document.getElementById('pageTotal');
  const pageNumbersContainer = document.getElementById('pageNumbers');

  pageTotal.textContent = totalpages;

  function renderImages() {
    imageGrid.innerHTML = '';
    const start = (currentPage - 1) * imagesPerPage;
    const end = start + imagesPerPage;
    const pageImages = allImages.slice(start, end);

    pageImages.forEach(filename => {
      const item = document.createElement('div');
      item.className = 'image-item';
      item.innerHTML = `
        <img src="assets/images/2023/${filename}" alt="Event Image">
        <div class="overlay"><span class="caption">Event Name</span></div>
      `;
      imageGrid.appendChild(item);
    });

    updatePagination();
  }

  function updatePagination() {
    // Update select
    pageSelect.innerHTML = '';
    for (let i = 1; i <= totalpages; i++) {
      const option = document.createElement('option');
      option.value = i;
      option.textContent = i;
      if (i === currentPage) option.selected = true;
      pageSelect.appendChild(option);
    }

    // Update numbered buttons
    pageNumbersContainer.innerHTML = '';

    for (let i = 1; i <= totalpages; i++) {
      if (i <= 3 || i === totalpages || Math.abs(i - currentPage) <= 1) {
        const btn = document.createElement('button');
        btn.textContent = i;
        if (i === currentPage) btn.classList.add('active');
        btn.addEventListener('click', () => {
          currentPage = i;
          renderImages();
        });
        pageNumbersContainer.appendChild(btn);
      } else if (i === 4 && currentPage > 5) {
        const span = document.createElement('span');
        span.textContent = '...';
        pageNumbersContainer.appendChild(span);
      }
    }

    // Update prev/next
    document.getElementById('prevBtn').disabled = currentPage === 1;
    document.getElementById('nextBtn').disabled = currentPage === totalpages;
  }

  document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      renderImages();
    }
  });

  document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentPage < totalpages) {
      currentPage++;
      renderImages();
    }
  });

  pageSelect.addEventListener('change', (e) => {
    currentPage = parseInt(e.target.value);
    renderImages();
  });

  renderImages();

  function navigateToPage(select) {
    const url = select.value;
    if (url) {
      window.location.href = url;
    }
  }
</script>  -->

<!-- <script>
  // PARTICIPANT DATA
  const dummyParticipants = [
    {
      name: "Akashdeep Singh",
      event: "Track & Field",
      gold: 0,
      silver: 1,
      bronze: 2,
      photo: "assets/images/participants/Akashdeep.png",
    },
    {
      name: "Jagmeet Singh",
      event: "Track & Field",
      gold: 2,
      silver: 0,
      bronze: 2,
      photo: "assets/images/participants/Jagmeet.png",
    },
    {
      name: "Angrej Singh",
      event: "Swimming",
      gold: 0,
      silver: 1,
      bronze: 2,
      photo: "assets/images/participants/Angrej.png",
    },
    {
      name: "Pawan Verma",
      event: "Wrestling",
      gold: 3,
      silver: 2,
      bronze: 0,
      photo: "assets/images/participants/Pawan.png",
    },
    {
      name: "Akashdeep Singh",
      event: "Track & Field",
      gold: 0,
      silver: 1,
      bronze: 2,
      photo: "assets/images/participants/Akashdeep.png",
    },
    {
      name: "Jagmeet Singh",
      event: "Track & Field",
      gold: 2,
      silver: 0,
      bronze: 2,
      photo: "assets/images/participants/Jagmeet.png",
    },
    {
      name: "Angrej Singh",
      event: "Swimming",
      gold: 0,
      silver: 1,
      bronze: 2,
      photo: "assets/images/participants/Angrej.png",
    },
    {
      name: "Pawan Verma",
      event: "Wrestling",
      gold: 3,
      silver: 2,
      bronze: 0,
      photo: "assets/images/participants/Pawan.png",
    },
    // Add more participants as needed...
  ];

  let participantPage = 1;
  const itemsPerPage = 10;

  function renderTable(data) {
    const tbody = document.getElementById("eventParticipationBody");
    tbody.innerHTML = "";
    const paginated = data.slice((participantPage - 1) * itemsPerPage, participantPage * itemsPerPage);

    paginated.forEach((p, i) => {
      const total = p.gold + p.silver + p.bronze;
      tbody.innerHTML += `
        <tr>
          <td>${(participantPage - 1) * itemsPerPage + i + 1}</td>
          <td><img src="${p.photo}" alt="" style="width: 40px; height: 40px; object-fit: cover;"></td>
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
            <img src="${p.photo}" alt="${p.name}">
            <div class="participant-details">
              <div class="participant-name">${p.name}</div>
              <div class="participant-event">${p.event}</div>
            </div>
          </div>
          <div class="medals">
            <div><img src="assets/images/goldmedal.png" /><div>${p.gold || '-'}</div></div>
            <div><img src="assets/images/silvermedal.png" /><div>${p.silver || '-'}</div></div>
            <div><img src="assets/images/bronzemedal.png" /><div>${p.bronze || '-'}</div></div>
          </div>
        </div>
      `;
    });
  }

  function updateParticipantPagination(data) {
    const totalpages = Math.ceil(data.length / itemsPerPage);
    document.getElementById("totalpages").textContent = totalpages;
    document.getElementById("currentPage").textContent = participantPage;

    // Optional: Disable/enable prev/next buttons
    document.querySelector("button[onclick='prevParticipantPage()']").disabled = participantPage === 1;
    document.querySelector("button[onclick='nextParticipantPage()']").disabled = participantPage === totalpages;
  }

  function applyFilters() {
    const search = document.getElementById("participantSearch").value.toLowerCase();
    const event = document.getElementById("Filterevent").value;

    const filtered = dummyParticipants.filter(p => {
      return (
        p.name.toLowerCase().includes(search) &&
        (event === "" || p.event === event)
      );
    });

    // Reset to first page on filter change
    participantPage = 1;

    renderTable(filtered);
    renderCards(filtered);
    updateParticipantPagination(filtered);
  }

  function nextParticipantPage() {
    const search = document.getElementById("participantSearch").value.toLowerCase();
    const event = document.getElementById("Filterevent").value;

    const filtered = dummyParticipants.filter(p => {
      return (
        p.name.toLowerCase().includes(search) &&
        (event === "" || p.event === event)
      );
    });

    const totalpages = Math.ceil(filtered.length / itemsPerPage);
    if (participantPage < totalpages) {
      participantPage++;
      renderTable(filtered);
      renderCards(filtered);
      updateParticipantPagination(filtered);
    }
  }

  function prevParticipantPage() {
    if (participantPage > 1) {
      participantPage--;
      applyFilters();
    }
  }

  // Event Listeners
  document.getElementById("participantSearch").addEventListener("input", applyFilters);
  document.getElementById("Filterevent").addEventListener("change", applyFilters);

  // Initial Render
  applyFilters();

  const allImages = [
    'g1.jpg', 'g2.jpg', 'g3.jpg', 'g4.jpg', 'g5.jpg', 'g6.jpg',
    'g7.jpg', 'g8.jpg', 'g9.jpg', 'g10.jpg', 'g11.jpg', 'g12.jpg',
    'g13.jpg', 'g14.jpg', 'g15.jpg'
  ];

  const imagesPerPage = 6;
  let currentPage = 1;
  const totalpages = Math.ceil(allImages.length / imagesPerPage);

  const imageGrid = document.getElementById('imageGrid');
  const pageSelect = document.getElementById('pageSelect');
  const pageTotal = document.getElementById('pageTotal');
  const pageNumbersContainer = document.getElementById('pageNumbers');

  pageTotal.textContent = totalpages;

  function renderImages() {
    imageGrid.innerHTML = '';
    const start = (currentPage - 1) * imagesPerPage;
    const end = start + imagesPerPage;
    const pageImages = allImages.slice(start, end);

    pageImages.forEach(filename => {
      const item = document.createElement('div');
      item.className = 'image-item';
      item.innerHTML = `
        <img src="assets/images/2023/${filename}" alt="Event Image">
        <div class="overlay"><span class="caption">Event Name</span></div>
      `;
      imageGrid.appendChild(item);
    });

    updatePagination();
  }

  function updatePagination() {
    // Update select
    pageSelect.innerHTML = '';
    for (let i = 1; i <= totalpages; i++) {
      const option = document.createElement('option');
      option.value = i;
      option.textContent = i;
      if (i === currentPage) option.selected = true;
      pageSelect.appendChild(option);
    }

    // Update numbered buttons
    pageNumbersContainer.innerHTML = '';

    for (let i = 1; i <= totalpages; i++) {
      if (i <= 3 || i === totalpages || Math.abs(i - currentPage) <= 1) {
        const btn = document.createElement('button');
        btn.textContent = i;
        if (i === currentPage) btn.classList.add('active');
        btn.addEventListener('click', () => {
          currentPage = i;
          renderImages();
        });
        pageNumbersContainer.appendChild(btn);
      } else if (i === 4 && currentPage > 5) {
        const span = document.createElement('span');
        span.textContent = '...';
        pageNumbersContainer.appendChild(span);
      }
    }

    // Update prev/next
    document.getElementById('prevBtn').disabled = currentPage === 1;
    document.getElementById('nextBtn').disabled = currentPage === totalpages;
  }

  document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      renderImages();
    }
  });

  document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentPage < totalpages) {
      currentPage++;
      renderImages();
    }
  });

  pageSelect.addEventListener('change', (e) => {
    currentPage = parseInt(e.target.value);
    renderImages();
  });

  renderImages();

  function navigateToPage(select) {
    const url = select.value;
    if (url) {
      window.location.href = url;
    }
  }
</script> -->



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

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- <script src="assets/js/wow_book.min.js"></script> -->
  <!-- <script src="assets/js/Worldpolice.js"></script>    -->

 <script>

   var fullUrl = window.location.href;
   var baseUrl = fullUrl.substring(0, fullUrl.lastIndexOf('/') + 1);

    $path = baseUrl; 
    imageBookPath = baseUrl+"assets/v2/images/aipscb-2019-events";
    $(".book_thumb").attr("src", imageBookPath+"/page-0.jpg")

    $(function() {
        $('.features').wowBook({
            width: 595 * 2,
            height: 622,
            pageCount: 24,
            firstPageNumber: 3,
            flipSound: false,
            images: imageBookPath + "/page-{{x}}.jpg",
            centeredWhenClosed: true,
            hardcovers: true,
            style: "wowbook-cs-white",
            toolbar: "lastLeft, left, currentPage, right, lastRight, zoomin, zoomout, slideshow, fullscreen",
            perspective: 4000,
            responsiveHandleWidth: 50,
            updateBrowserURL: false,
            scaleToFit: ".book_container"
        });
    });
  </script>



