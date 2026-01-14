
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
    <img src="<?php echo base_url('assets/v2/images/2025/2025bidcitygroupphoto.png');?>" alt="wp-header" class="wp-header-img"/>
  </div>
</section>


<!-- medal-section -->
<section>
  <div class="medal-section-filter">
  <select class="filter-btn" id="eventFilter" onchange="navigateToPage(this)">
    <option selected disabled>2025</option>
    <option value="<?php echo base_url('world-police-and-fire-games');?>">2023</option>
    <option value="<?php echo base_url('world-police-and-fire-games-2019');?>">2019</option>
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
      <h2 class="m-title">India Shines with 613 Medals at WPFG 2025</h2>
      <p class="medal-description">
        Indian police athletes achieved an extraordinary milestone by securing a total of 613 medals at the World Police and Fire Games 2025,<br /> demonstrating exceptional talent, relentless dedication, and remarkable excellence on the global sporting stage.
      </p>
    </div>

    <div class="medal-stats">
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/gold.png');?>" alt="Gold Medal" />
        <h3 class="medal-count">314</h3>
        <p class="medal-label">Gold</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/silver.png');?>" alt="Silver Medal" />
        <h3 class="medal-count">180</h3>
        <p class="medal-label">Silver</p>
      </div>
      <div class="wp-medal-item">
        <img src="<?php echo base_url('assets/v2/images/bronze.png');?>" alt="Bronze Medal" />
        <h3 class="medal-count">119</h3>
        <p class="medal-label">Bronze</p>
      </div>
    </div>
  </div>
</section>

<style>
  .medal-header-cell {
    text-align: center !important;
    vertical-align: middle;
  }

  .medal-header-cell .medal-icon {
    display: inline-block;
    margin: 0 auto;
  }
</style>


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
            >Merit List</span
          >
        </h6>
      <h3 class="event-participation-heading">Event-wise list of sportspersons who secured merit positions <br> in the World Police and Fire Games 2025.</h3>

      <h3 class="event-participation-heading-mob">Event-wise list of sportspersons who secured merit positions in the World Police and Fire Games 2025.</h3>
    </div>

      <div class="event-box shadow-sm">
      <div class="search-filter-wrapper mb-3">
        <div class="search-box">
          <i class="fa fa-search search-icon"></i>
          <input type="text" class="event-search-input form-control" placeholder="Search" id="participantSearch" />
        </div>
      </div>

      <div class="table-responsive">
        <table class="medal-table-header" style="width: 100%; border-radius: 10px;">
            <tr>
              <th>S.No.</th>
              <!-- <th>Photo</th> -->
              <th>State CPO's/CAPFs</th>
              <!-- <th>Event</th> -->
               <th class="medal-header-cell"><img src="<?php echo base_url('assets/v2/images/goldmedal.png'); ?>" alt="Gold" class="medal-icon" /></th>
               <th class="medal-header-cell"><img src="<?php echo base_url('assets/v2/images/silvermedal.png'); ?>" alt="Silver" class="medal-icon" /></th>
               <th class="medal-header-cell"><img src="<?php echo base_url('assets/v2/images/bronzemedal.png'); ?>" alt="Bronze" class="medal-icon" /></th>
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

      <!-- Pagination removed: showing all rows on a single page -->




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
                        <img class="book_thumb" src="assets/img/aipscb-2019-events/page-0.jpeg" />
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
  { "name": "BSF", "gold": 38, "silver": 21, "bronze": 15 },
  { "name": "CISF", "gold": 30, "silver": 19, "bronze": 18 },
  { "name": "CRPF", "gold": 13, "silver": 14, "bronze": 4 },
  { "name": "ITBP", "gold": 24, "silver": 5, "bronze": 1 },
  { "name": "Assam Rifles", "gold": 13, "silver": 4, "bronze": 2 },
  { "name": "SSB", "gold": 9, "silver": 3, "bronze": 2 },

  { "name": "UP Police", "gold": 42, "silver": 40, "bronze": 16 },
  { "name": "Punjab Police", "gold": 32, "silver": 17, "bronze": 10 },
  { "name": "Kerala", "gold": 27, "silver": 13, "bronze": 9 },
  { "name": "Rajasthan", "gold": 17, "silver": 5, "bronze": 7 },
  { "name": "Odisha", "gold": 13, "silver": 3, "bronze": 4 },
  { "name": "Assam Police", "gold": 5, "silver": 3, "bronze": 0 },
  { "name": "Uttarakhand Police", "gold": 4, "silver": 9, "bronze": 0 },
  { "name": "Tamil Nadu Police", "gold": 3, "silver": 4, "bronze": 4 },
  { "name": "Meghalaya", "gold": 3, "silver": 0, "bronze": 0 },
  { "name": "Mizoram", "gold": 2, "silver": 3, "bronze": 0 },
  { "name": "Manipur", "gold": 2, "silver": 0, "bronze": 0 },
  { "name": "J&K Police", "gold": 2, "silver": 0, "bronze": 0 },
  { "name": "Karnataka Police", "gold": 2, "silver": 1, "bronze": 1 },
  { "name": "Haryana", "gold": 1, "silver": 0, "bronze": 0 },

  { "name": "Fire Service", "gold": 32, "silver": 16, "bronze": 26 },

  { "name": "State Police", "gold": 155, "silver": 98, "bronze": 51 },
  { "name": "CAPF", "gold": 127, "silver": 66, "bronze": 42 },
  { "name": "Fire Service (Total)", "gold": 32, "silver": 16, "bronze": 26 },
  { "name": "Grand Total", "gold": 314, "silver": 180, "bronze": 119 }
];

  // Pagination removed: show all participants at once

// Filter helper to avoid repeating logic
function getFilteredParticipants() {
  const search = document.getElementById("participantSearch").value.toLowerCase();

  return dummyParticipants.filter(p => {
    return (
      p.name.toLowerCase().includes(search)
    );
  });
}

function renderTable(data) {
  const tbody = document.getElementById("eventParticipationBody");
  tbody.innerHTML = "";
  const totalRows = data.length;
  data.forEach((p, i) => {
    const total = p.gold + p.silver + p.bronze;
    const isBottomFive = i >= totalRows - 5;
    if (!isBottomFive) {
      const serial = i + 1;
      tbody.innerHTML += `
        <tr>
          <td>${serial}</td>
          <td>${p.name}</td>
          <td>${p.gold || '-'}</td>
          <td>${p.silver || '-'}</td>
          <td>${p.bronze || '-'}</td>
          <td>${total}</td>
        </tr>
      `;
    } else {
      tbody.innerHTML += `
        <tr>
          <td></td>
          <td><strong>${p.name}</strong></td>
          <td><strong>${p.gold || '-'}</strong></td>
          <td><strong>${p.silver || '-'}</strong></td>
          <td><strong>${p.bronze || '-'}</strong></td>
          <td><strong>${total}</strong></td>
        </tr>
      `;
    }
  });
}

function renderCards(data) {
  const container = document.getElementById("participantCards");
  container.innerHTML = "";
  data.forEach((p) => {
    const total = p.gold + p.silver + p.bronze;
    container.innerHTML += `
      <div class="participant-card">
        <div class="participant-header-only-name">${p.name}</div>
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
  //participants pagination removed
}

function applyFilters(reset = true) {
  const filtered = getFilteredParticipants();

  renderTable(filtered);
  renderCards(filtered);
  // updateParticipantPagination(filtered);
}

function nextParticipantPage() {
  // No-op: participants pagination removed
}

function prevParticipantPage() {
  // No-op: participants pagination removed
}

// Event Listeners
document.getElementById("participantSearch").addEventListener("input", () => applyFilters());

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
    'wpfg-2025-1.jpeg', 'wpfg-2025-2.jpeg', 'wpfg-2025-3.jpeg', 'wpfg-2025-4.jpeg', 'wpfg-2025-5.jpeg', 'wpfg-2025-6.jpeg',
    'wpfg-2025-7.jpeg', 'wpfg-2025-8.jpeg', 'wpfg-2025-9.jpeg', 'wpfg-2025-10.jpeg', 'wpfg-2025-11.jpeg', 'wpfg-2025-12.jpeg',
    'wpfg-2025-13.jpeg', 'wpfg-2025-14.jpeg', 'wpfg-2025-15.jpeg', 'wpfg-2025-16.jpeg', 'wpfg-2025-17.jpeg', 'wpfg-2025-18.jpeg',
    'wpfg-2025-19.jpeg', 'wpfg-2025-20.jpeg', 'wpfg-2025-21.jpeg', 'wpfg-2025-22.jpeg', 'wpfg-2025-24.jpeg'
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
        <img src="${baseUrl}assets/v2/images/2025/${filename}" alt="Event Image">
        <div class="overlay"><span class="caption">WPFG 2025</span></div>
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