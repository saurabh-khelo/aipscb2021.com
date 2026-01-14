// PARTICIPANT DATA
  const dummyParticipants = [
    // {
    //   name: "Akashdeep Singh",
    //   event: "Track & Field",
    //   gold: 0,
    //   silver: 1,
    //   bronze: 2,
    //   photo: "assets/img/participants/Akashdeep.png",
    // },
    // {
    //   name: "Jagmeet Singh",
    //   event: "Track & Field",
    //   gold: 2,
    //   silver: 0,
    //   bronze: 2,
    //   photo: "assets/img/participants/Jagmeet.png",
    // },
    // {
    //   name: "Angrej Singh",
    //   event: "Swimming",
    //   gold: 0,
    //   silver: 1,
    //   bronze: 2,
    //   photo: "assets/img/participants/Angrej.png",
    // },
    // {
    //   name: "Pawan Verma",
    //   event: "Wrestling",
    //   gold: 3,
    //   silver: 2,
    //   bronze: 0,
    //   photo: "assets/img/participants/Pawan.png",
    // },
    // {
    //   name: "Akashdeep Singh",
    //   event: "Track & Field",
    //   gold: 0,
    //   silver: 1,
    //   bronze: 2,
    //   photo: "assets/img/participants/Akashdeep.png",
    // },
    // {
    //   name: "Jagmeet Singh",
    //   event: "Track & Field",
    //   gold: 2,
    //   silver: 0,
    //   bronze: 2,
    //   photo: "assets/img/participants/Jagmeet.png",
    // },
    // {
    //   name: "Angrej Singh",
    //   event: "Swimming",
    //   gold: 0,
    //   silver: 1,
    //   bronze: 2,
    //   photo: "assets/img/participants/Angrej.png",
    // },
    // {
    //   name: "Pawan Verma",
    //   event: "Wrestling",
    //   gold: 3,
    //   silver: 2,
    //   bronze: 0,
    //   photo: "assets/img/participants/Pawan.png",
    // },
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
    const totalPages = Math.ceil(data.length / itemsPerPage);
    document.getElementById("totalPages").textContent = totalPages;
    document.getElementById("currentPage").textContent = participantPage;

    // Optional: Disable/enable prev/next buttons
    document.querySelector("button[onclick='prevParticipantPage()']").disabled = participantPage === 1;
    document.querySelector("button[onclick='nextParticipantPage()']").disabled = participantPage === totalPages;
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

    const totalPages = Math.ceil(filtered.length / itemsPerPage);
    if (participantPage < totalPages) {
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

  const allimages = [
    'g1.jpg', 'g2.jpg', 'g3.jpg', 'g4.jpg', 'g5.jpg', 'g6.jpg',
    'g7.jpg', 'g8.jpg', 'g9.jpg', 'g10.jpg', 'g11.jpg', 'g12.jpg',
    'g13.jpg', 'g14.jpg', 'g15.jpg'
  ];

  const imagesPerPages = 6;
  let currentPages = 1;
  const totalPages = Math.ceil(allimages.length / imagesPerPages);

  const imageGrid = document.getElementById('imageGrid');
  const pageSelect = document.getElementById('pageSelect');
  const pageTotal = document.getElementById('pageTotal');
  const pageNumbersContainer = document.getElementById('pageNumbers');

  pageTotal.textContent = totalPages;

  function renderImages() {
    imageGrid.innerHTML = '';
    const start = (currentPages - 1) * imagesPerPages;
    const end = start + imagesPerPages;
    const pageImages = allimages.slice(start, end);

    pageImages.forEach(filename => {
      const item = document.createElement('div');
      item.className = 'image-item';
      item.innerHTML = `
        <img src="assets/img/games-gallery/wpfg-2023/${filename}" alt="Event Image">
        <div class="overlay"><span class="caption">WPFG 2023</span></div>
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
      if (i === currentPages) option.selected = true;
      pageSelect.appendChild(option);
    }

    // Update numbered buttons
    pageNumbersContainer.innerHTML = '';

    for (let i = 1; i <= totalPages; i++) {
      if (i <= 3 || i === totalPages || Math.abs(i - currentPages) <= 1) {
        const btn = document.createElement('button');
        btn.textContent = i;
        if (i === currentPages) btn.classList.add('active');
        btn.addEventListener('click', () => {
          currentPages = i;
          renderImages();
        });
        pageNumbersContainer.appendChild(btn);
      } else if (i === 4 && currentPages > 5) {
        const span = document.createElement('span');
        span.textContent = '...';
        pageNumbersContainer.appendChild(span);
      }
    }

    // Update prev/next
    document.getElementById('prevBtn').disabled = currentPages === 1;
    document.getElementById('nextBtn').disabled = currentPages === totalPages;
  }

  document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentPages > 1) {
      currentPages--;
      renderImages();
    }
  });

  document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentPages < totalPages) {
      currentPages++;
      renderImages();
    }
  });

  pageSelect.addEventListener('change', (e) => {
    currentPages = parseInt(e.target.value);
    renderImages();
  });

  renderImages();

  function navigateToPage(select) {
    const url = select.value;
    if (url) {
      window.location.href = url;
    }
  }