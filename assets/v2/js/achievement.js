
//     const athletes = [
//       {
//         name: "Adesh Garsa",
//         sport: "Athletics",
//         medals: { gold: 3, silver: 0, bronze: 2 },
//         team: "Haryana",
//         image: "assets/v2/images/athelete1.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Manjeet Singh",
//         sport: "Wrestling",
//         medals: { gold: 3, silver: 0, bronze: 2 },
//         team: "Punjab",
//         image: "assets/v2/images/athelete2.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Priya Sharma",
//         sport: "Badminton",
//         medals: { gold: 3, silver: 0, bronze: 2 },
//         team: "Uttar Pradesh",
//         image: "assets/v2/images/athelete3.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Rajesh Kumar",
//         sport: "Swimming",
//         medals: { gold: 1, silver: 3, bronze: 1 },
//         team: "Maharashtra",
//         image: "assets/v2/images/athelete4.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Rajesh Kumar",
//         sport: "Swimming",
//         medals: { gold: 1, silver: 3, bronze: 1 },
//         team: "Maharashtra",
//         image: "assets/v2/images/athelete4.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//     ];

//     const commonwealthAthletes = [
//       {
//         name: "Neeraj Chopra",
//         sport: "javelin throw",
//         medals: { gold: 2, silver: 1, bronze: 5 },
//         team: "Haryana",
//         image: "assets/v2/images/athelete5.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Rudrankksh",
//         sport: "Rifle Shooting",
//         medals: { gold: 2, silver: 1, bronze: 5 },
//         team: "Rajasthan",
//         image: "assets/v2/images/athelete6.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Sheuli",
//         sport: "Weight Lifting",
//         medals: { gold: 3, silver: 0, bronze: 0 },
//         team: "Maharashtra",
//         image: "assets/v2/images/athelete7.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Dhiraj Bommadevara",
//         sport: "Archery",
//         medals: { gold: 3, silver: 0, bronze: 0 },
//         team: "Jammu & Kashmir",
//         image: "assets/v2/images/athelete8.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//       {
//         name: "Dhiraj Bommadevara",
//         sport: "Archery",
//         medals: { gold: 3, silver: 0, bronze: 0 },
//         team: "Jammu & Kashmir",
//         image: "assets/v2/images/athelete8.png",
//         teamFlag: "assets/v2/images/haryana.svg",
//       },
//     ];

//     const container = document.getElementById("athlete-swiper-wrapper");

//     athletes.forEach((athlete) => {
//       const card = document.createElement("div");
//       card.className = "swiper-slide";

//       card.innerHTML = `
// <!-- Cards Container -->
// <div class="flex flex-wrap gap-5 justify-center">
//   <!-- Single Card -->
//   <div class="athlete-card-item bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 w-[330px]">
//     <div class="p-3 w-full h-[220px] overflow-hidden" >
//       <img src="${athlete.image}" alt="${athlete.name}" class="w-full h-full object-cover rounded-xl" />
//     </div>
//     <div class="p-3 flex flex-col justify-between " style="padding-top:0px !important">
//       <div>
//         <h2 class="text-xl font-semibold text-gray-800 mb-1">${athlete.name}</h2>
//         <p class="text-sm text-gray-600 mb-1">${athlete.sport}</p>
//         <div class="flex items-center space-x-4">
//           <div class="flex items-center">
//             <img src="assets/v2/images/goldbadge.png" alt="Gold Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.gold}</span>
//           </div>
//           <div class="flex items-center">
//             <img src="assets/v2/images/silverbadge.png" alt="Silver Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.silver}</span>
//           </div>
//           <div class="flex items-center">
//             <img src="assets/v2/images/bronzebadge.png" alt="Bronze Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.bronze}</span>
//           </div>
//         </div>
//       </div>
//       <div class="mt-3 pt-3 border-t border-gray-200">
//         <p class="text-sm text-gray-600 fw-semibold">Team</p>
//         <div class="flex items-center rounded-full py-1">
//           <img src="${athlete.teamFlag}" alt="${athlete.team} Flag" class="w-5 h-5 rounded-full" />
//           <span class="text-base font-medium text-gray-800 px-2">${athlete.team}</span>
//         </div>
//       </div>
//     </div>
//   </div>
// </div>


//   `;

//       container.appendChild(card);
//     });

//     const swiperAthletes = new Swiper(".mySwiper-athletes", {
//       slidesPerView: 4,
//       spaceBetween: 30,
//       loop: true,
//       navigation: {
//         nextEl: ".custom-next-athlete",
//         prevEl: ".custom-prev-athlete",
//       },
//       pagination: {
//         el: ".swiper-pagination",
//         clickable: true,
//       },
//       autoplay: {
//         delay: 3000,
//         disableOnInteraction: false,
//       },
//       breakpoints: {
//         1200: {
//           slidesPerView: 4,
//         },
//         992: {
//           slidesPerView: 3,
//         },
//         768: {
//           slidesPerView: 2,
//         },
//         0: {
//           slidesPerView: 1,
//         },
//       },
//     });

//     document.addEventListener("DOMContentLoaded", () => {
//   const commonwealthContainer = document.getElementById("athlete-cards-commonwealth");

//   commonwealthAthletes.forEach((athlete) => {
//     const card = document.createElement("div");
//     card.className = "swiper-slide";

//     card.innerHTML = `
//   <div class="flex flex-wrap gap-5 justify-center">
//   <!-- Repeat this block for each athlete -->
//   <div class="athlete-card-item bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 w-[300px]">
//     <div class="p-3 w-full h-[220px] overflow-hidden">
//       <img src="${athlete.image}" alt="${athlete.name}" class="rounded-xl w-full h-full object-cover" />
//     </div>
//     <div class="p-3 flex flex-col justify-between" style="padding-top:0px !important">
//       <div>
//         <h2 class="text-xl font-semibold text-gray-800 mb-1">${athlete.name}</h2>
//         <p class="text-sm text-gray-600 mb-1">${athlete.sport}</p>
//         <div class="flex items-center space-x-4">
//           <div class="flex items-center">
//             <img src="assets/v2/images/goldbadge.png" alt="Gold Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.gold}</span>
//           </div>
//           <div class="flex items-center">
//             <img src="assets/v2/images/silverbadge.png" alt="Silver Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.silver}</span>
//           </div>
//           <div class="flex items-center">
//             <img src="assets/v2/images/bronzebadge.png" alt="Bronze Medal" class="w-5 h-5" />
//             <span class="text-lg font-medium text-gray-700 px-1">${athlete.medals.bronze}</span>
//           </div>
//         </div>
//       </div>
//       <div class="mt-3 pt-3 border-t border-gray-200">
//         <p class="text-sm text-gray-600 fw-semibold">Team</p>
//         <div class="flex items-center rounded-full py-1">
//           <img src="${athlete.teamFlag}" alt="${athlete.team} Flag" class="w-5 h-5 rounded-full" />
//           <span class="text-base font-medium text-gray-800 px-2">${athlete.team}</span>
//         </div>
//       </div>
//     </div>
//   </div>
// </div>

//     `;

//     commonwealthContainer.appendChild(card);
//   });

//   // ✅ Initialize Swiper
//   new Swiper(".mySwiper", {
//     slidesPerView: 4,
//     spaceBetween: 30,
//     loop: true,
//     navigation: {
//       nextEl: ".custom-next-commonwealth",
//       prevEl: ".custom-prev-commonwealth",
//     },
//     pagination: {
//       el: ".swiper-pagination",
//       clickable: true,
//     },
//     autoplay: {
//       delay: 3000,
//       disableOnInteraction: false,
//     },
//     breakpoints: {
//       1200: {
//         slidesPerView: 4,
//       },
//       992: {
//         slidesPerView: 3,
//       },
//       768: {
//         slidesPerView: 2,
//       },
//       0: {
//         slidesPerView: 1,
//       },
//     },
//   });
// });
