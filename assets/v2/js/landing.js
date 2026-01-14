
// event section
const mediaQuery = window.matchMedia('(max-width: 768px)');

const events = [
  {
    name: "73rd All India Police Athletics ",
    image: "assets/images/Vector.png",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO", "JUDO", "JUDO", "JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "72rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "LIVE",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "71rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "UPCOMING",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics ",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster ",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO", "JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO",],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  },
  {
    name: "73rd All India Police Athletics Cluster 2024-25 (Mens & Women)",
    image: "assets/images/girl.jpg",
    status: "COMPLETED",
    date: "24 June, 2025 - 30 June, 2025",
    regDate: "01 May, 2025 - 31 May, 2025",
    venue: "Central Stadium, Main Street",
    host: "Assam",
    remark: "Limited Sports available. All team must register before deadline.",
    sports: ["JUDO", "JUDO"],
    downloads: ["Joining Instruction", "Liaison Officers", "Others"]
  }

];

const statusColors = {
  LIVE: 'status-color-badge-live',
  COMPLETED: 'status-color-badge-completed',
  UPCOMING: 'status-color-badge-upcoming'
};

if (mediaQuery.matches) {
  const mobileEventList = document.getElementById('eventListMobileUL');
  const mobileTitle = document.getElementById('mobileEventTitle');
  const mobileDate = document.getElementById('mobileEventDate');
  const mobileReg = document.getElementById('mobileRegDate');
  const mobileVenue = document.getElementById('mobileVenue');
  const mobileHost = document.getElementById('mobileHost');
  const mobileRemark = document.getElementById('mobileRemark');
  const mobileImage = document.getElementById('mobileEventImage');
  const mobileSports = document.getElementById('mobileSportsContainer');
  const mobileDownloads = document.getElementById('mobileDownloadLinks');

  const collapseElement = document.getElementById('eventListMobile');
  const bsCollapse = new bootstrap.Collapse(collapseElement, { toggle: false });

  function renderMobileList() {
    // events.forEach((event, index) => {
    //   const li = document.createElement('li');
    //   li.className = 'list-group-item';
    //   li.innerHTML = `
    //     <span class="badge ${statusColors[event.status]} mb-3 mt-1">${event.status}</span>
    //     <h6 strong class="event-item-calender-list">${index + 1}. ${event.name}</h6>
    //     `;
    //   li.onclick = () => selectMobileEvent(event);
    //   mobileEventList.appendChild(li);
    // });
    selectMobileEvent()
  }

  function selectMobileEvent(event='') {

  //   mobileTitle.textContent = event.name;
  //   mobileDate.textContent = event.date;
  //   mobileReg.textContent = event.regDate;
  //   mobileVenue.textContent = event.venue;
  //   mobileHost.textContent = event.host;
  //   mobileRemark.textContent = event.remark;
  //   mobileImage.src = event.image;

    mobileSports.innerHTML = '';
    event.sports.forEach(sport => {
      const div = document.createElement('div');
      div.className = 'text-center right-panel-sport-details';
      div.innerHTML = `
            <img src="assets/images/Vector.png" alt="${sport}" class="sport-icon mb-1" />
            <div style="color: #402C9F;">${sport}</div>
          `;
      mobileSports.appendChild(div);
    });

    mobileDownloads.innerHTML = '';
    event.downloads.forEach(text => {
      const btn = document.createElement('button');
      btn.className = 'download-btn';
      btn.textContent = text;
      mobileDownloads.appendChild(btn);
    });

    bsCollapse.hide(); // just call this
  }

  // renderMobileList();
  // selectMobileEvent(events[0]);

} else {
  const eventListEl = document.getElementById('eventList');
  const eventTitleEl = document.getElementById('eventTitle');
  const eventDateEl = document.getElementById('eventDate');
  const regDateEl = document.getElementById('regDate');
  const venueEl = document.getElementById('venue');
  const hostEl = document.getElementById('host');
  const remarkEl = document.getElementById('remark');
  const sportsContainerEl = document.getElementById('sportsContainer');
  const downloadLinksEl = document.getElementById('downloadLinks');

  function renderEventList() {
    events.forEach((event, index) => {
      const item = document.createElement('div');
      item.className = 'event-item';
      item.innerHTML = `
              <div class="d-flex justify-content-between">
                <strong class="event-item-calender-list">${index + 1}. ${event.name}</strong>
                <span class="sportcalender-badge ${statusColors[event.status]}">${event.status}</span>
              </div>
            `;
      item.onclick = () => selectEvent(event, item);
      eventListEl.appendChild(item);
    });
  }

  // function selectEvent(event, element) {
  //     [...eventListEl.children].forEach(el => el.classList.remove('active'));
  //     element.classList.add('active');

  //     const eventImageEl = document.getElementById('eventImage');
  // eventImageEl.src = event.image; // ✅ dynamically updates the image
  // eventTitleEl.textContent = event.name;
  // eventDateEl.textContent = event.date;
  // regDateEl.textContent = event.regDate;
  // venueEl.textContent = event.venue;
  // hostEl.textContent = event.host;
  // remarkEl.textContent = event.remark;

  // sportsContainerEl.innerHTML = '';
  // event.sports.forEach(sport => {
  // const div = document.createElement('div');
  //     div.className = 'text-center right-panel-sport-details';
  //     div.innerHTML = `
  //     <img src="assets/images/Vector.png" class="sport-icon" alt="${sport}" />
  //     <div style="color: #402C9F;">${sport}</div>
  //     `;
  //     sportsContainerEl.appendChild(div);
  // });

  // downloadLinksEl.innerHTML = '';
  // event.downloads.forEach(text => {
  // const btn = document.createElement('button');
  // btn.className = 'download-btn';
  // btn.textContent = text;
  // downloadLinksEl.appendChild(btn);
  // });
}

//         renderEventList();
//         selectEvent(events[0], eventListEl.children[0]);
// }


//sport enquery

//Previous code for carousel
// document.addEventListener("DOMContentLoaded", function () {
//     const carousel = document.getElementById('carousel');
//     if (!carousel) return;

//     function applyZoomEffect() {
//       const images = carousel.querySelectorAll('img');
//       const center = window.innerWidth / 2;

//       images.forEach(img => {
//         const box = img.getBoundingClientRect();
//         const imgCenter = box.left + box.width / 2;
//         const distance = Math.abs(center - imgCenter);
//         const scale = Math.max(0.85, 1 - distance / 1000);
//         img.style.transform = `scale(${scale})`;
//       });
//     }

//     applyZoomEffect();
//     setInterval(applyZoomEffect, 100);
//     window.addEventListener('resize', applyZoomEffect);
// });


// corousel logic
document.addEventListener("DOMContentLoaded", function () {
  const carousel = document.getElementById('carousel');
  if (!carousel) return;

  const originalImages = Array.from(carousel.children);

  // Clone once
  originalImages.forEach(img => {
    carousel.appendChild(img.cloneNode(true));
  });

  // Wait a frame to ensure DOM updates before measuring width
  requestAnimationFrame(() => {
    const containerWidth = carousel.scrollWidth;
    const screenWidth = window.innerWidth;

    // If still too small, clone once more
    if (containerWidth < screenWidth * 2) {
      originalImages.forEach(img => {
        carousel.appendChild(img.cloneNode(true));
      });
    }

    // Now start animation
    startCarouselAnimation();
  });

  function startCarouselAnimation() {
    let pos = 0;
    const speed = 0.5;

    function animate() {
      pos -= speed;

      const resetAt = -carousel.scrollWidth / 2;
      if (pos <= resetAt) {
        pos = 0;
      }

      carousel.style.transform = `translateX(${pos}px)`;
      applyZoomEffect();
      requestAnimationFrame(animate);
    }

    function applyZoomEffect() {
      const screenCenter = window.innerWidth / 2;
      const imgs = carousel.querySelectorAll('img');

      imgs.forEach(img => {
        const box = img.getBoundingClientRect();
        const imgCenter = box.left + box.width / 2;
        const distance = Math.abs(screenCenter - imgCenter);
        const maxDistance = screenCenter;

        const edgeBoost = distance / maxDistance;
        const scale = Math.min(1.2, 0.85 + edgeBoost * 0.35);
        img.style.transform = `scaleY(${scale})`;
      });
    }

    window.addEventListener('resize', applyZoomEffect);
    animate();
  }
});




// document.addEventListener("DOMContentLoaded", function () {
//     const carousel = document.getElementById('carousel');
//     if (!carousel) return;

//     //  Clone all images once
//     const originalImages = Array.from(carousel.querySelectorAll('img'));
//     originalImages.forEach(img => {
//         const clone = img.cloneNode(true); // deep clone
//         carousel.appendChild(clone);       // add to the container
//     });

//     // Zoom effect for all images
//     function applyZoomEffect() {
//         const images = carousel.querySelectorAll('img');
//         const screenCenter = window.innerWidth / 2;

//         images.forEach(img => {
//             const box = img.getBoundingClientRect();
//             const imgCenter = box.left + box.width / 2;
//             const distance = Math.abs(screenCenter - imgCenter);

//             // INVERTED SCALING: Bigger at edges
//             const maxDistance = screenCenter;
//             const edgeBoost = distance / maxDistance;

//             const scale = Math.min(1.2, 0.85 + edgeBoost * 0.35);
//             img.style.transform = `scaleY(${scale})`;
//         });
//     }

//     applyZoomEffect();
//     setInterval(applyZoomEffect, 100);
//     window.addEventListener('resize', applyZoomEffect);
// });


//event gallery

const track = document.querySelector('.image-grid');
const slides = document.querySelectorAll('.image-grid > div');
const dotsContainer = document.querySelector('.carousel-dots');

let currentSlide = 0;

// Only activate on mobile
if (window.innerWidth <= 768) {
  slides.forEach((_, index) => {
    const dot = document.createElement('span');
    if (index === 0) dot.classList.add('active');
    dot.addEventListener('click', () => {
      currentSlide = index;
      track.scrollTo({
        left: index * track.clientWidth,
        behavior: 'smooth'
      });
      updateDots();
    });
    dotsContainer.appendChild(dot);
  });

  const updateDots = () => {
    const dots = document.querySelectorAll('.carousel-dots span');
    dots.forEach(dot => dot.classList.remove('active'));
    dots[currentSlide].classList.add('active');
  };

  // Optional: Auto-update on scroll
  track.addEventListener('scroll', () => {
    const index = Math.round(track.scrollLeft / track.clientWidth);
    if (index !== currentSlide) {
      currentSlide = index;
      updateDots();
    }
  });
}

//medal telly
const medalTbody = document.getElementById('medalTbody');

async function fetchMedalTallyData() {
  return [
    { rank: 1, name: 'ITBP', gold: 82, silver: 68, bronze: 80 },
    { rank: 2, name: 'RPF', gold: 65, silver: 27, bronze: 32 },
    { rank: 3, name: 'CISF', gold: 61, silver: 56, bronze: 75 },
    { rank: 4, name: 'Madhya Pradesh', gold: 38, silver: 36, bronze: 38 },
    { rank: 5, name: 'Kerala', gold: 36, silver: 23, bronze: 28 }
  ];
}

async function renderMedalTable() {
  const medalTally = await fetchMedalTallyData();
  let totalGold = 0, totalSilver = 0, totalBronze = 0;

  const rows = medalTally.map(team => {
    totalGold += team.gold;
    totalSilver += team.silver;
    totalBronze += team.bronze;
    const total = team.gold + team.silver + team.bronze;

    return `
        <tr>
          <td>${team.rank}</td>
          <td>${team.name}</td>
          <td>${team.gold}</td>
          <td>${team.silver}</td>
          <td>${team.bronze}</td>
          <td>${total}</td>
        </tr>
      `;
  }).join('');

  const totalRow = `
    <tr class="total-row">
    <td colspan="2">Grand Total</td>
    <td>${totalGold}</td>
    <td>${totalSilver}</td>
    <td>${totalBronze}</td>
    <td>${totalGold + totalSilver + totalBronze}</td>
  </tr>
`;

  // medalTbody.innerHTML = totalRow + rows;
}

renderMedalTable();

///Sports Profile

const cardsData = [
  {
    id: 1,
    title: "9th All India Police Judo Cluster",
    date: "Jun 24 to 30, 2024",
    tags: ["Judo, Karate, Taekwondo, etc."],
    status: "live",
    image: "assets/images/elephant.png"
  },
  {
    id: 2,
    title: "73rd All India Police Wrestling Cluster",
    date: "Sep 09 to 13, 2024",
    tags: ["Judo, Karate, Wrestling, etc."],
    status: "live",
    image: "assets/images/wrestling.png"
  },
  {
    id: 3,
    title: "1st All India Police Weightlifting",
    date: "Sep 23 to 27, 2024",
    tags: ["Weightlifting"],
    status: "completed",
    image: "assets/images/weightlifting.png"
  },
  {
    id: 4,
    title: "73rd All India Police Athletics Cluster",
    date: "Nov 10 to 16, 2024",
    tags: ["Judo, Karate, Athletics, etc."],
    status: "live",
    image: "assets/images/wrestling.png"
  },
  {
    id: 5,
    title: "25th All India Police Band Competition",
    date: "Nov 19 to 22, 2024",
    tags: ["Music, Parade, etc."],
    status: "upcoming",
    image: "assets/images/wrestling.png"
  },
  {
    id: 6,
    title: "25th All India Police Lawn Tennis Championship",
    date: "Nov 28 to 30, 2024",
    tags: ["Lawn Tennis"],
    status: "completed",
    image: "assets/images/wrestling.png"
  },
  // Add more cards for pagination
];

// document.addEventListener("DOMContentLoaded", function () {
//   const allCards = Array.from(document.querySelectorAll(".sports-card"));
//   console.log('allCards', allCards);
//   const cardsPerPage = 6;
//   let currentPage = 1;
//   let currentFilter = "all";

//   const prevBtn = document.getElementById("sports-prevPage");
//   const nextBtn = document.getElementById("sports-nextPage");
//   const filterButtons = document.querySelectorAll(".sports-filter-btn");

//   function applyTagClasses(cards) {
//     cards.forEach(card => {
//       const status = card.dataset.status?.toLowerCase();
//       const tag = card.querySelector(".tag");
//       if (tag) {
//         tag.className = `tag ${status}`;  // Ensures correct class like: tag live
//       }
//     });
//   }

//   function getFilteredCards() {
//     return currentFilter === "all"
//       ? allCards
//       : allCards.filter(card => card.dataset.status === currentFilter);
//   }

//   function renderCards() {
//     const filteredCards = getFilteredCards();
//     const totalPages = Math.ceil(filteredCards.length / cardsPerPage);

//     // Hide all cards
//     allCards.forEach(card => card.style.display = "none");

//     // Show cards for current page
//     const start = (currentPage - 1) * cardsPerPage;
//     const end = start + cardsPerPage;
//     filteredCards.slice(start, end).forEach(card => card.style.display = "");

//     applyTagClasses(filteredCards);

//     if (currentPage <= 1) {
//       prevBtn.disabled = true;
//       prevBtn.classList.add("disabled");
//     } else {
//       prevBtn.disabled = false;
//       prevBtn.classList.remove("disabled");
//     }

//     if (currentPage >= totalPages) {
//       nextBtn.disabled = true;
//       nextBtn.classList.add("disabled");
//     } else {
//       nextBtn.disabled = false;
//       nextBtn.classList.remove("disabled");
//     }
//   }

//   // Filter logic
//   filterButtons.forEach(button => {
//     button.addEventListener("click", () => {
//       filterButtons.forEach(btn => btn.classList.remove("active"));
//       button.classList.add("active");

//       currentFilter = button.dataset.filter;
//       currentPage = 1;
//       renderCards();
//     });
//   });

//   // Pagination logic
//   prevBtn?.addEventListener("click", () => {
//     if (currentPage > 1) {
//       currentPage--;
//       renderCards();
//     }
//   });

//   nextBtn?.addEventListener("click", () => {
//     const filteredCards = getFilteredCards();
//     if (currentPage * cardsPerPage < filteredCards.length) {
//       currentPage++;
//       renderCards();
//     }
//   });
//   // Initial render
//   renderCards();
// });

document.addEventListener("DOMContentLoaded", function () {
  // ====== SHARED VARIABLES ======
  const allCards = Array.from(document.querySelectorAll(".card-grid .sports-card"));
  const cardsPerPage = 6;
  let currentPage = 1;
  let currentFilter = "all";

  const prevBtn = document.getElementById("sports-prevPage");
  const nextBtn = document.getElementById("sports-nextPage");
  const filterButtons = document.querySelectorAll(".sports-filter-btn");

  const mobileSlider = document.getElementById("carouselSlider");
  const mobileDots = document.getElementById("mobileDots");

  // ====== WEB VIEW RENDER ======
  function getFilteredCards() {
    return currentFilter === "all"
      ? allCards
      : allCards.filter(card => (card.dataset.status || "").toLowerCase() === currentFilter);
  }

  function renderWebCards() {
    const filteredCards = getFilteredCards();
    const totalPages = Math.ceil(filteredCards.length / cardsPerPage);

    allCards.forEach(card => card.style.display = "none");

    const start = (currentPage - 1) * cardsPerPage;
    const end = start + cardsPerPage;

    filteredCards.slice(start, end).forEach(card => {
      card.style.display = "";
    });

    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage >= totalPages;

    prevBtn.classList.toggle("disabled", prevBtn.disabled);
    nextBtn.classList.toggle("disabled", nextBtn.disabled);
  }

  // ====== MOBILE VIEW RENDER ======
  function renderMobileCards() {
    const mobileCards = Array.from(mobileSlider.querySelectorAll(".sports-card"));
    const filtered = currentFilter === "all"
      ? mobileCards
      : mobileCards.filter(card => (card.dataset.status || "").toLowerCase() === currentFilter);

    mobileCards.forEach(card => {
      card.style.display = "none";
    });

    filtered.forEach(card => {
      card.style.display = "flex";
    });

    const cardWidth = filtered[0]?.offsetWidth || 300;
    mobileSlider.style.width = `${filtered.length * cardWidth}px`;
    mobileSlider.scrollLeft = 0;

    // Dots
    mobileDots.innerHTML = "";
    filtered.forEach((_, index) => {
      const dot = document.createElement("span");
      dot.classList.add("dot");
      if (index === 0) dot.classList.add("active");
      dot.dataset.index = index;
      mobileDots.appendChild(dot);
    });

    mobileSlider.onscroll = () => {
      const scrollIndex = Math.round(mobileSlider.scrollLeft / cardWidth);
      mobileDots.querySelectorAll(".dot").forEach(dot => dot.classList.remove("active"));
      if (mobileDots.children[scrollIndex]) {
        mobileDots.children[scrollIndex].classList.add("active");
      }
    };

    mobileDots.querySelectorAll(".dot").forEach(dot => {
      dot.addEventListener("click", () => {
        const index = +dot.dataset.index;
        mobileSlider.scrollTo({ left: index * cardWidth, behavior: "smooth" });
      });
    });
  }

  // ====== FILTER BUTTONS ======
  filterButtons.forEach(button => {
    button.addEventListener("click", () => {
      filterButtons.forEach(btn => btn.classList.remove("active"));
      button.classList.add("active");

      currentFilter = button.dataset.filter.toLowerCase();
      currentPage = 1;

      renderWebCards();
      renderMobileCards();
    });
  });

  // ====== PAGINATION ======
  prevBtn?.addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      renderWebCards();
    }
  });

  nextBtn?.addEventListener("click", () => {
    const filteredCards = getFilteredCards();
    if (currentPage * cardsPerPage < filteredCards.length) {
      currentPage++;
      renderWebCards();
    }
  });

  // ====== INITIAL RENDER ======
  renderWebCards();
  renderMobileCards();
});

