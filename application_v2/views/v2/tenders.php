<section class="tender-hero hero-section d-flex flex-column align-items-center justify-content-center text-center pt-5"
  style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
  <span class="badge fw-semibold mb-3 shadow-sm hero-header-badge">
    <img src="<?php echo base_url('assets/v2/images/Mask group.png');?>" alt="maskgroup" style="width: 15px; height: 15px"/> Tenders & Notices
  </span>

  <div class="hero-section-block">
  <h1 class="my-4 text-h1-hero-section" 
    style="font-family: 'Helvetica Now Display', sans-serif"; >
    Unified Access: All Tenders and<br> Notices at Your Fingertips
  </h1>
  </div>

  <section class="tender-section py-5">
  <div class="container">
    <div class="row" id="tenderCardsContainer">
      <!-- Dynamic Cards Will Be Inserted Here -->
    </div>
    <div class="text-center mt-4">
      <button class="btn btn-primary rounded-pill px-4" id="viewMoreBtn">View More</button>
    </div>
  </div>
</section>

<!-- Pop-up -->
<div class="popup-modal" id="popup" style="display: none;">
  <div class="popup-content">
    <div class="popup-header">
      <h5>Others</h5>
      <button class="close-btn" onclick="closePopup()">×</button>
    </div>
    <hr />
    <div class="popup-item">
      <span>Marketing Survey -</span>
      <a href="https://aipscb.com/media/notice/market-survey.pdf" class="view-btn" target="_blank">
        View <span class="arrow">↗</span>
      </a>
    </div>
    <div class="popup-item">
      <span>Quotations for Polishing Trophies -</span>
      <a href="https://aipscb.com/media/notice/Quotations-for-polishing-trophies.pdf" class="view-btn" target="_blank">
        View <span class="arrow">↗</span>
      </a>
    </div>
    <div class="popup-item">
      <span>Seeking Quotations for Making New Medals -</span>
      <a href="https://aipscb.com/media/notice/seeking-quotations-for-making-new-medals.pdf" class="view-btn" target="_blank">
        View <span class="arrow" style="color: #402C9F !important;">↗</span>
      </a>
    </div>
  </div>
</div>


<script>
  const tenderData = [
  {
    status: "Closed",
    title: "EOI for preparation of detailed project report for establishment of 1 Centre of Excellence (CoE), 5 Regional Centers (RC), and 14 Satellite Centers (SC) for training of selected Sportspersons and promotion of sports for CAPFs across India.",
    description: "Preparation of DPR for establishment of 1 CoE, 5 RC, and 14 SC for CAPFs across India and its subsequent functioning, HR Management, and related recruitment/management. Policies, legacy planning, technical and administrative functioning, etc. Other details are contained in Request for Expression of Interest (REOI) document reference number REOI/AIPSCB/2024-25/01 available at CPP Portal.<br><br><strong>Mandatory:</strong> EOI`s are to be submitted on the CPP portal only",
    bidStart: "08/09/2024",
    bidClose: "16/09/2024",
    bidPublish: "02/08/2024",
    pdfUrl: "https://aipscb.com/media/notice/EOI.pdf",
    meetingUrl: "https://aipscb.com/media/notice/link-of-web-meeting-of-aug-21-2024.docx",
  },
  {
    status: "Closed",
    title: "Invitation of Quotations and Samples for Kit, Medals and Trophies",
    description: "Quotation and samples for Kit, Medals, and Trophies are being invited for AIPSCB teams. Interested parties may share quotations at our <br><br><strong>Email:</strong> aipscb@gmail.com <br><strong>Contact No:</strong> 01126883046",
    bidStart: "11/08/2024",
    bidClose: "23/08/2024",
    bidPublish: "",
    pdfUrl: "https://aipscb.com/media/notice/market-survey.pdf",
    meetingUrl: "https://aipscb.com/media/notice/link-of-web-meeting-of-aug-21-2024.docx",
  },
  // Add more entries here
];

let itemsOnaPage = 3;
let currentIndex = 0;

function renderTenderCards() {
  const container = document.getElementById("tenderCardsContainer");
  const sliced = tenderData.slice(currentIndex, currentIndex + itemsOnaPage);

  sliced.forEach((data, index) => {
  const card = document.createElement("div");
  card.className = "col-md-12";

  // Check if this card needs a popup (e.g. based on index or data property)
  const isPopupCard = data.title.includes("Kit, Medals and Trophies"); // Only second card

  let buttonsHTML = "";

  if (isPopupCard) {
    buttonsHTML = `
      <button class="popup-trigger" data-index="${index}" 
      style="
    background-color: #402C9F;
    left: 0;
    padding-top: 10px;
    padding-right: 16px;
    padding-bottom: 10px;
    padding-left: 21px;
    gap: 11px;
    border-radius: 25px;
    color: #fff;
    border: none;
    box-shadow: 0px 6px 18px 0px #402C9F33;
    text-decoration: none;">
        View & Download <span>&#8599;</span>
      </button>
    `;
  } else {
    buttonsHTML = `
      <a href="${data.pdfUrl}" class="tender-view-btn" target="_blank" download>
        View & Download <span>&#8599;</span>
      </a>
      <a href="${data.pdfUrl}" class="tender-view-btn-mob" target="_blank" download>
        View & Download 
      </a>
      <a href="${data.meetingUrl}" class="tender-meeting-btn" target="_blank" download>
        View Meeting Details <span>&#8599;</span>
      </a>
      <a href="${data.meetingUrl}" class="tender-meeting-btn-mob" target="_blank" download>
        View Meeting Details 
      </a>
    `;
  }

  card.innerHTML = `
    <div class="tender-card position-relative">
      <span class="status-badge ${data.status === 'Ongoing' ? 'status-open' : 'status-closed'}">
        ${data.status}
      </span>
      <h6 class="tender-title mt-5">${data.title}</h6>
      <p class="tender-decs mt-4">${data.description}</p>

      <div class="tender-btn-section">
        <div class="d-flex flex-wrap gap-2 tender-buttons mb-2">
          ${buttonsHTML}
        </div>
        <div class="tender-meta">
          <span>Bid Start Date:<br><strong> ${data.bidStart}</strong></span>
          <span>Bid Closing Date:<br><strong> ${data.bidClose}</strong></span>
          <span>Bid Publish Date:<br><strong> ${data.bidPublish || '-'}</strong></span>
        </div>
      </div>
    </div>
  `;

  container.appendChild(card);
});

  currentIndex += itemsOnaPage;

  if (currentIndex >= tenderData.length) {
    document.getElementById("viewMoreBtn").style.display = "none";
  }
}

document.getElementById("viewMoreBtn").addEventListener("click", renderTenderCards);

// Initial load
renderTenderCards();

document.addEventListener("click", function (e) {
  if (e.target.classList.contains("popup-trigger")) {
    document.getElementById("popup").style.display = "flex";
  }
});

function closePopup() {
    document.getElementById('popup').style.display = 'none';
  }
</script>
</section>
