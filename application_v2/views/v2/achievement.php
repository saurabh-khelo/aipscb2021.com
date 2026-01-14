   <!-- ///// Hero Section -->

   <section class="hero-section d-flex flex-column align-items-center justify-content-center text-center py-5 px-3"
     style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
     <span class="flex badge fw-semibold mb-3 shadow-sm hero-header-badge">
       <div class="mt-1">
         <img src="<?php echo base_url('assets/v2/images/Mask group.png');?>" alt="maskgroup"
           style="width: 15px; height: 15px" />
       </div>
       <div>Awards & Achievements</div>
     </span>

     <h1 class="mb-3 text-h1-hero-section" style="font-family: 'Helvetica Now Display', sans-serif" ;>
       Celebrating Excellence,<br />
       Honoring Champions
     </h1>

     <p class="mb-4" style="
          max-width: 720px;
          font-family: 'Helvetica Now Display', sans-serif;
          font-weight: 400;
          font-size: 15px;
          line-height: 170%;
          letter-spacing: 0.56px;
          text-align: center;
          vertical-align: middle;
          color: #33333399;
        ">
       From unforgettable victories to outstanding contributions, this is where
       we honor the spirit of sportsmanship and achievement. Explore the
       awards, milestones, and accolades that define our journey and recognize
       the athletes, teams, and partners who make every event a success.
     </p>

     <!-- Auto Scroll Carousel -->
   </section>
   <!-- /////////// -->
   <section class="hero-section d-flex flex-column align-items-center justify-content-center text-center p-4">
     <div class="w-100 d-flex justify-content-end">
       <select class="sports-dropdown" id="session_year">
         <?php foreach($session_years as $index=>$session){ ?>
         <option value="<?php echo $session->sessionYear; ?>" <?= ($index === 0) ? 'selected' : '' ?>>
           <?php echo $session->sessionYear; ?>
         </option>
         <?php } ?>
       </select>
     </div>
   </section>

   <!-- /////// AIPSCB Achievers//// -->
   <div id="card_section">

   </div>

   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
   <!-- Before </body> -->
   <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

   <script>
     $(document).ready(function () {

       let selectedYear = $('#session_year').val();
       listOfPlayerMadelWinner(selectedYear);

       $('#session_year').change(function () {
         const selectedYear = $(this).val();
         listOfPlayerMadelWinner(selectedYear);
       });

       function listOfPlayerMadelWinner(sessionYear) {
         $.ajax({
           url: "get-medal-winner-player-list",
           method: "POST",
           data: {
             session_year: sessionYear
           },
           dataType: "json", // important
           success: function (response) {

             const eventListEl = $("#card_section");
             eventListEl.empty();

             if (Array.isArray(response) && response.length > 0) {
               let hasPlayers = false;
               response.forEach((event, idx) => {
                 if (event.players && event.players.length > 0) {
                   // Section wrapper
                   let section = $(`
                      <section class="achievment-section-padding mb-5">
                        <div class="text-center mb-4">
                          <h6 class="medal-title" style="font-weight:500;font-size:18px;line-height:150%;color:#d49c49;">
                            <span style="font-size:24px;height:10px;font-weight:900;border-radius:25px;">|</span>
                            <span>AIPSCB Achievers</span>
                          </h6>
                          <h3 class="medal-text" style="font-weight:500;font-size:32px;margin-top:10px;">
                            ${event.event_name} (${event.session_year})
                          </h3>
                        </div>

                        <div class="swiper mySwiper-athletes-${idx} p-4" style="background:white;">
                          <div class="swiper-wrapper"></div>
                          <div class="swiper-pagination md:hidden mt-4"></div>
                        </div>

                        <div class="flex justify-end mt-5 mb-10 mr-5 space-x-4 hidden md:flex">
                          <button class="custom-prev-athlete-${idx} px-3 py-2 bg-white text-black rounded-full" 
                                  style="border:1px solid rgba(0,0,0,0.5)">
                            <i class="bi bi-arrow-left mr-1"></i> Previous
                          </button>
                          <button class="custom-next-athlete-${idx} px-3 py-2 bg-white text-black rounded-full" 
                                  style="border:1px solid rgba(0,0,0,0.5)">
                            Next <i class="bi bi-arrow-right"></i>
                          </button>
                        </div>
                      </section>
                    `);

                   const wrapper = section.find(".swiper-wrapper");

                   // Players loop
                   event.players.forEach((player) => {
                     hasPlayers = true;
                     const slide = $(`
                        <div class="swiper-slide">
                          <div class="athlete-card-item bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 w-full max-w-[330px]">
                            <div class="p-3 w-full h-[220px] overflow-hidden">
                              <img src="${player.image_path}${player.image_name}" 
                                  alt="${player.player_name}" 
                                  class="w-full h-full object-cover rounded-xl" />
                            </div>
                            <div class="p-3 flex flex-col justify-between" style="padding-top:0px !important">
                              <div>
                                <h2 class="text-xl font-semibold text-gray-800 mb-1">${player.player_name}</h2>
                                <p class="text-sm text-gray-600 mb-1">${player.sport_name}</p>
                                <div class="flex items-center space-x-4">
                                  <div class="flex items-center">
                                    <img src="assets/v2/images/goldbadge.png" class="w-5 h-5"/>
                                    <span class="text-lg font-medium text-gray-700 px-1">${player.gold}</span>
                                  </div>
                                  <div class="flex items-center">
                                    <img src="assets/v2/images/silverbadge.png" class="w-5 h-5"/>
                                    <span class="text-lg font-medium text-gray-700 px-1">${player.silver}</span>
                                  </div>
                                  <div class="flex items-center">
                                    <img src="assets/v2/images/bronzebadge.png" class="w-5 h-5"/>
                                    <span class="text-lg font-medium text-gray-700 px-1">${player.bronze}</span>
                                  </div>
                                </div>
                              </div>
                              <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-sm text-gray-600 fw-semibold">State / CPO</p>
                                <div class="flex items-center rounded-full py-1">
                                  <img src="assets/v2/images/all_states_police_logs/${player.icon_name}" alt="flag" class="w-5 h-5 rounded-full"/>
                                  <span class="text-base font-medium text-gray-800 px-2">${player.state_cpo_name}</span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      `);
                     wrapper.append(slide);
                   });

                   eventListEl.append(section);

                   // Swiper initialize for this section
                   new Swiper(`.mySwiper-athletes-${idx}`, {
                     slidesPerView: 4,
                     spaceBetween: 30,
                     loop: true,
                     navigation: {
                       nextEl: `.custom-next-athlete-${idx}`,
                       prevEl: `.custom-prev-athlete-${idx}`,
                     },
                     pagination: {
                       el: `.mySwiper-athletes-${idx} .swiper-pagination`,
                       clickable: true,
                     },
                     autoplay: {
                       delay: 3000,
                       disableOnInteraction: false,
                     },
                     breakpoints: {
                       1200: {
                         slidesPerView: 4,
                       },
                       992: {
                         slidesPerView: 3,
                       },
                       768: {
                         slidesPerView: 2,
                       },
                       0: {
                         slidesPerView: 1,
                       },
                     },
                   });
                 }
               });
               if (!hasPlayers) {
                 eventListEl.html(`
                    <div class="alert alert-warning text-center" role="alert" style="border-radius:12px; padding:20px;">
                      <h5 class="mb-2">No Players Found</h5>
                      <p class="mb-0">Events are available but no players are listed for this session year.</p>
                    </div>
                  `);
               }
             } else {
               eventListEl.html(`
                <div class="alert alert-warning text-center" role="alert" style="border-radius:12px; padding:20px;">
                  <h5 class="mb-2">No Events Found</h5>
                  <p class="mb-0">There are no events available for the selected session year.</p>
                </div>
              `);
             }
           },
           error: function (xhr, status, error) {
             $("#saurabh_sec").html("<p class='text-center'>Something went wrong.</p>");
           },
         });
       }
     });
   </script>