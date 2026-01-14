<!-- Footer Part Start From Here -->
<script>
  const base_url = "<?= base_url() ?>";
  const event_aipscb_url="<?php echo $this->config->item('event_aipscb_url');?>";
</script>
<?php foreach ($javascript as $path) {
    echo '<script src="'.base_url($path).'"></script>';
}?>

  <div class="footer">
    <div class="container">
      <div class="row text-start">

        <!-- Logo & About -->
        <div class="col-12 col-md-4 col-sm-12">
          <div class="d-flex align-items-center logo-section mb-2">
            <a href=""><img src="assets/v2/images/AIPSCB logo.png" alt="AIPSCB Logo"></a>
            <h5 class="mb-0 aipscb-title ms-1">AIPSCB</h5>
            <a href="assets/v2/images/AIPSCB logo.png" download="AIPSCB_Logo.png" class="btn btn-download ms-3">
              <span class="download-logo">
                <img src="assets/v2/images/download-icon.svg" style="width:16px"/>
              </span>
              Download Logo
            </a>
          </div>

          <p class="footer-text">The All India Police Sports Control Board (AIPSCB) promotes sports and professional excellence among police
            forces through national-level events and competitions.</p>

          <p class="install-app-footer">Install AIPSCB App From <span><i class="fa-solid fa-arrow-right-long"></i></span></p>

          <div class="d-flex">
            <a href="https://play.google.com/store/apps/details?id=com.allsport.aipscb" target="_blank"><img class="store-btn" src="<?php echo base_url('assets/v2/images/googleplay.svg');?>" alt="Google Play"></a>
            <a href="https://apps.apple.com/us/app/aipscb/id1451056079?ls=1" target="_blank"><img class="store-btn" src="<?php echo base_url('assets/v2/images/appstore.svg');?>" alt="App Store"></a>
          </div>
        </div>

        <!-- Pages -->
        <div class="col-12 col-md-2 col-sm-12">
          <h6 class="footer-title">Pages</h6>
          <ul class="list-unstyled footer-text" style="line-height: 35px;">
            <li><a href="<?php echo base_url();?>#sportsCalendarSection">Sports Calendar</a></li>
            <li><a href="<?php echo base_url();?>#eventGallerySection">Gallery & News</a></li>
            <li><a href="world-police-and-fire-games">World Police & Fire Games</a></li>
            <li><a href="tenders-and-notices">Tenders & Notices</a></li>
            <!-- <li><a href="#">Feedback</a></li> -->
          </ul>
        </div>

        <!-- Legal -->
        <div class="col-12 col-md-2 col-sm-12">
          <h6 class="footer-title">Legal</h6>
          <ul class="list-unstyled footer-text" style="line-height: 35px;">
            <li><a href="privacy-policy">Privacy Policy</a></li>
            <!-- <li><a href="#">Cookies Policy</a></li> -->
            <li><a href="terms-and-condition">Terms & Conditions</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-12 col-md-4 col-sm-12">
          <h6 class="footer-title">Contact</h6>
          <ul class="list-unstyled footer-text" style="line-height: 35px;">
            <li><span><i class="fa-solid fa-phone"></i></span> 011-26118830</li>
            <li><span><i class="fa-solid fa-fax"></i></span> 011-26118830</li>
            <li><span><i class="fa-regular fa-envelope"></i></span> <a href="mailto:aipscb-mha@gov.in">aipscb-mha@gov.in</a></li>
            <li><span><i class="fa-regular fa-envelope"></i></span> <a href="mailto:aipscb@gmail.com">aipscb@gmail.com</a></li>
            <li><span><i class="fa-regular fa-building"></i></span> Hall No 02 Ground Floor, IBCTS<br>Building New Delhi-110021</li>
          </ul>
        </div>

      </div>
    </div>
  </div>
<script src="https://translation-plugin.bhashini.co.in/v3/website_translation_utility.js"></script>
<script>
  // Headers
let selectedLoginType = null;

  function selectLogin(element) {
    document.querySelectorAll('.login-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedLoginType = element.getAttribute('data-login-type');
  }

    function handleContinue() {
      if (!selectedLoginType) return;
    
      if (selectedLoginType === 'event') {
        // Close first modal
        const loginModalEl = document.getElementById('loginModal');
        const loginModal = bootstrap.Modal.getInstance(loginModalEl);
        loginModal.hide();
        
        // Wait for the first modal to finish hiding
        loginModalEl.addEventListener('hidden.bs.modal', function showEventModalOnce() {
          // Remove listener to avoid multiple triggers
          loginModalEl.removeEventListener('hidden.bs.modal', showEventModalOnce);
        
          // Show the Event/Host modal
          const eventModal = new bootstrap.Modal(document.getElementById('eventHostModal'));
          eventModal.show();
        });
      
      } else if (selectedLoginType === 'admin') {
        window.location.href = base_url + 'adminlogin';
      } else if (selectedLoginType === 'member') {
        window.location.href = event_aipscb_url+'login?ref=aipscb-member-login';
      } else if (selectedLoginType === 'athlete') {
        window.location.href = event_aipscb_url+'login?ref=aipscb-athlete-login';
      } else if (selectedLoginType === 'qualification_process') {
        window.location.href = base_url + 'eo_adminlogin';
      } else if (selectedLoginType === 'tournament_management') {
        window.location.href = event_aipscb_url+'login?ref=aipscb-tournament-organizer';
      }
    }
    //sidebar close on manu item click 
    document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebarMenu");
    const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(sidebar);

    document.querySelectorAll("#sidebarMenu .nav-link").forEach((link) => {
        link.addEventListener("click", function () {
            // Delay closing to allow navigation to happen smoothly
            setTimeout(() => {
                offcanvasInstance.hide();
            }, 100);
        });
    });
});


function validateImageUrl(url) {
  return new Promise((resolve) => {
    const img = new Image();
    img.onload = () => resolve(url);     // valid image
    img.onerror = () => resolve(null);   // broken image
    img.src = url;
  });
}

</script>
</body>


</html>