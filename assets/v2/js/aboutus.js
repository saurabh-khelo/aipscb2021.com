function toggleSeeAll() {
  const hiddenItems = document.querySelectorAll('.extra-org');
  const btn = document.getElementById('seeAllBtn');
  const isHidden = hiddenItems[0].classList.contains('d-none');

  hiddenItems.forEach(item => {
    item.classList.toggle('d-none');
  });

  btn.textContent = isHidden ? "Show Less" : "See All";
}

const orgGrid = document.getElementById("orgGrid");
const maxVisible = 12;
const imagePath = "assets/v2/images/all_states_police_logs/";
const orgData = [
  { name: "Assam Rifle", image: "Assam Rifles.png" },
  { name: "BSF", image: "BSF.png" },
  { name: "CRPF", image: "CRPF.png" },
  { name: "BPR&D", image: "BPRD.png" },
  { name: "NCRB", image: "NCRB.png" },
  { name: "NDRF", image: "NDRF.png" },
  { name: "ITBP", image: "Itbp.png" },
  { name: "NSG", image: "NSG.png" },
  { name: "SSB", image: "SSB.png" },
  { name: "Andhra Pradesh", image: "Andhra pradesh.png" },
  { name: "RPF", image: "RPF.png" },
  { name: "Bihar", image: "Bihar Police.png" },
  { name: "CISF", image: "CISF.png" },
  { name: "Arunachal Pradesh", image: "Arunachal Pradesh.png" },
  { name: "Assam", image: "Assam Police.png" },
  { name: "Chattisgarh", image: "Chattisgarh Police.png" },
  { name: "Goa", image: "Goa Police.png" },
  { name: "Gujarat", image: "Gujarat.png" },
  { name: "Haryana", image: "Haryana Police.png" },
  { name: "Himachal Pradesh", image: "Himchal Pradesh Police.png" },
  { name: "Karnataka", image: "Karnataka Police.png" },
  { name: "Kerala", image: "Kerala.png" },
  { name: "Jharkhand", image: "Jharkhand Police.png" },
  { name: "Madhya Pradesh", image: "Madhya Pradesh Police.png" },
  { name: "Maharashtra", image: "Maharashtra Police.png" },
  { name: "Manipur", image: "Manipur Police.png" },
  { name: "Meghalaya", image: "Meghalya Police.png" },
  { name: "Mizoram", image: "mizoram Police.png" },
  { name: "Nagaland", image: "Nagaland Police.png" },
  { name: "Odisha", image: "Odisha Police.png" },
  { name: "Punjab", image: "Punjab Police.png" },
  { name: "Rajasthan", image: "Rajasthan Police.png" },
  { name: "Sikkim", image: "Sikkim.png" },
  { name: "Tamil Nadu", image: "Tamilnadu.png" },
  { name: "Telengana", image: "Telangana State Police.png" },
  { name: "Tripura", image: "Tripura.png" },
  { name: "Uttarakhand", image: "Uttarakhand Police.png" },
  { name: "Uttar Pradesh", image: "Uttarpradesh.png" },
  { name: "West Bengal", image: "West Bengal.png" },
  { name: "Jammu & Kashmir", image: "J&K.png" },
  { name: "A&N Islands", image: "Andaman and Nicobar.png" },
  { name: "Delhi", image: "Delhi Police.png" },
  { name: "Chandigarh", image: "Chandigarh.png" },
  { name: "Puducherry", image: "Puducherry Police.png" },
  { name: "Lakshwadeep", image: "Lakshwadeep police.png" },
  { name: "Ladakh", image: "Ladakh Police.png" },
  { name: "Diu & Daman & Dadar Hawelli", image: "Dadra and Nagar Haveli and Daman and Diu Police.png" },
  { name: "Civil Defence & FS", image: "ISAI.png" },
  { name: "CBI", image: "CBI.png" },
  { name: "SPG", image: "SPG.png" },
  { name: "SVP, NPA, Hyderabad", image: "hyderabad Logo.png" },
  { name: "NEPA", image: "NEPA.png" },
  { name: "IB Sports Club", image: "IB.png" }

  // Add more up to 53
];

function renderGrid() {
  orgData.forEach((org, index) => {
    const col = document.createElement("div");
    col.className = `col-6 col-md-3 ${index >= maxVisible ? 'extra-org d-none' : ''}`;
    col.innerHTML = `
        <div class="org-card">
          <div class="org-image-card"><img src="${imagePath + org.image}" alt="${org.name}" /></div>
          <h2 class="org-name">${org.name}</h2>
        </div>
      `;
    orgGrid.appendChild(col);
  });
}

function toggleSeeAll() {
  const extras = document.querySelectorAll(".extra-org");
  const btn = document.getElementById("seeAllBtn");
  const isHidden = extras[0].classList.contains("d-none");

  extras.forEach(el => el.classList.toggle("d-none"));
  btn.innerText = isHidden ? "See Less" : "See All";

}

renderGrid(); // Run on load


// code of cluster page 

function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

  document.querySelector(`[onclick="switchTab('${tab}')"]`).classList.add('active');
  document.getElementById(`${tab}-events`).classList.add('active');
}
const clusters = {
  wrestling: [
    { title: "Wrestling", image: "wrestling.jpg" },
    { title: "Boxing", image: "boxing.jpg" },
    { title: "Body Building", image: "bodybuilding.jpg" },
    { title: "Arm Wrestling", image: "arm_wrestling.jpg" },

  ],
  judo: [
    { title: "Judo", image: "judo.jpg" },
    { title: "Wushu incl Taolu", image: "wushu.jpg" },
    { title: "Taekwondo", image: "taekwondo.jpg" },
    { title: "Karate", image: "karate.jpg" },
    { title: "Pencak Silat", image: "pencak_silat.jpg" },

  ],
  volleyball: [
    { title: "Volleyball", image: "volleyball.jpg" },
    { title: "Sepak-Takraw", image: "sepak_takraw.jpg" }
  ],
  watersports: [
    { title: "Canoeing", image: "canoeing.jpg" },
    { title: "Kayaking", image: "kayaking.jpg" },
    { title: "Rowing", image: "rowing.jpg" },
  ],
  athletics: [
    { title: "Athletics", image: "athletics.jpg" },
    { title: "Cycling", image: "cycling.jpg" }
  ],
  aquatics: [
    { title: "Aquatics", image: "swimming.jpg" },
    { title: "Cross Country", image: "cross_country.jpg" }
  ],
  badminton: [
    { title: "Badminton", image: "Badminton.jpg" },
    { title: "Table tennis", image: "tennis.jpg" }
  ],
  handball: [
    { title: "Handball", image: "handball.jpg" },
    { title: "Basketball", image: "basketball.jpg" }
  ],
  weightlifting: [
    { title: "Weightlifting", image: "weight_lifting.jpg" },
    { title: "Yoga", image: "yoga.jpg" },
    { title: "PowerLifting", image: "power_lifting.jpg" },
  ],
  kabaddi: [
    { title: "Kho-kho", image: "kho_kho.jpg" },
    { title: "Gymnastics", image: "gymnasium.jpg" },
    { title: "Fencing", image: "fencing.jpg" },
    { title: "Kabaddi", image: "kabaddi.jpg" },
  ]
};

const clusterimagepath = "assets/v2/images/all_events_images/";

function showCluster(name, button) {
  const container = document.getElementById("clusterContent");
  container.innerHTML = "";
  clusters[name].forEach(event => {
    const card = document.createElement("div");
    card.className = "card cluster-card";
    card.innerHTML = `
      <img src="${clusterimagepath + event.image}" alt="${event.title}">
      <p>${event.title}</p>
    `;
    container.appendChild(card);
  });

  // Activate the clicked button
  document.querySelectorAll(".cluster-section-sidebar button").forEach(btn => btn.classList.remove("active"));
  button.classList.add("active");
}

// Load default
window.onload = function () {
  const defaultBtn = document.querySelector('.cluster-section-sidebar button');
  showCluster("wrestling", defaultBtn);
};

