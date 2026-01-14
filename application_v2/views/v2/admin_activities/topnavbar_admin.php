<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
<link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #F3F4F5;
    margin: 0;
  }

  /* Sidebar */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 256px;
    height: 100%;
    background-color: #fff;
    border-right: 1px solid #EAECF0;
    /* padding-top: 1rem; */
    z-index: 1040;
    transition: left 0.3s ease;
  }

  .sidebar .logo {
    display: flex;
    justify-content: center;
    padding: 7% 0%;
    border-bottom: 1px solid #EAECF0;
  }

  .sidebar .nav-link {
    color: #333;
    padding: 1.5rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 500;
    font-size: 14px;
    color: rgba(107, 114, 128, 1);

  }

  .sidebar .nav-link.active,
  .sidebar .nav-link:hover {
    background: rgba(243, 236, 253, 1);
    /* padding: 12px 16px; */
    gap: 8px;
    border-radius: 8px;
  }

  .sidebar .nav-link {
    margin-top: 2%;
    margin-bottom: 2%
  }

  .sidebar .nav-link.active .gradient-text,
  .sidebar .nav-link:hover .gradient-text {
    background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Sidebar overlay for mobile */
  .sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 100vw;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1039;
    display: none;
  }

  .sidebar-overlay.show {
    display: block;
  }


  /* Header */
  header {
    position: fixed;
    top: 0;
    left: 256px;
    right: 0;
    height: 96px;
    background: #fff;
    z-index: 1030;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0% 2%;
    border-bottom: 1px solid #EAECF0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  }

  .toggle-btn-mobileview {
    display: none;
  }

  .search-btn-header {
    width: 600px;
    height: 48px;
    max-width: 600px;
  }

  .search-btn-header input[type="text"] {
    width: 100%;
    padding: 12px 50px;
    border: 1px solid rgba(209, 213, 219, 1);
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
  }

  .search-btn-header input:focus {
    border-color: #7942D1;
    /* Tailwind blue-500 */
  }

  .search-btn-header .fa-search {
    position: absolute;
    left: 50px;
    top: 50%;
    transform: translateY(-50%);
    color: #6B7280;
    pointer-events: none;
    font-size: 16px;
  }

  .header-profile-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 24px;
    background-color: #fff;
  }

  .header-profile-avatar {
    width: 40px;
    height: 40px;
    border-radius: 999px;
    object-fit: cover;
  }

  .header-profile-details {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .header-profile-name {
    font-weight: 500;
    font-size: 14px;
    color: #151F2D;
  }

  .header-profile-role {
    font-weight: 400;
    font-size: 14px;
    color: #6B7280;
  }

  .header-dropdown-icon {
    color: #6B7280;
    font-size: 12px;
    margin-left: 4px;
  }

  .profile-clickable {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
}

.profile-dropdown {
  position: absolute;
  top: 80px;
  right: 20px;
  z-index: 1050;
  display: none;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  border-radius: 12px;
  width: 240px;
  background-color: #fff;
  padding: 16px;
}

.profile-dropdown.show {
  display: block;
}

.profile-card {
  display: flex;
  gap: 12px;
}

.logout-link {
  display: block;
  margin-top: 10px;
  color: #DC2626;
  font-size: 14px;
  text-decoration: none;
}

.logout-link:hover {
  text-decoration: underline;
}


  /* Mobile styles */
  @media (max-width: 768px) {
    .sidebar {
      left: -256px;
      height: 100%;
    }

    .sidebar.show {
      left: 0;
    }

    header {
      left: 0;
    }

    .toggle-btn-mobileview {
      display: block;
      background-color: transparent;
      border: 1px solid darkgrey;
      border-radius: 4px;
      margin-left: 16px;
      padding: 10px 16px;
    }

    .toggle-btn-mobileview .fa-bars {
      font-size: 24px;
    }

    .search-btn-header {
      display: none;
    }

  }

</style>

<!-- Sidebar -->
<div class="sidebar hideOnPrint" id="sidebar">
  <div class="logo">
    <img src="<?php echo base_url('assets/img/admin-logo.png'); ?>" class="img-responsive" alt="AIPSCB"  width="60" height="60" />
  </div>
  <nav class="nav flex-column" style="padding: 12% 5%;">
    <a href="<?php echo base_url('registration-detail') ?>" class="nav-link gradient-text <?php if ($page=='aa_rgs_dtl' || $page=='aa_reg_dtl_indv' || $page=='aa_reg_dtl_plyr_list') { echo"active"; } ?>" onclick="closeSidebar()">
      <i class="fa-solid fa-user gradient-text"></i> <span class="gradient-text">Registration Details</span>
    </a>
    <a href="<?php echo base_url('mis') ?>" class="nav-link <?php if ($page=='aa_mis_event_wise_athletics2019' || $page=='aa_mis_travel_plan_dynamic2019' || $page=='aa_mis_athletics2019' || $page=='aa_mis_shootingaipdm2019' || $page=='aa_mis_voly_c2019' || $page=='aa_mis_shootingc2019' || $page=='aa_mis_badminton2019' || $page=='aa_mis_ws2019' || $page=='aa_mis_commando2019' || $page=='aa_mis' || $page=='aa_mis_fc2019'|| $page=='aa_mis_hc2019'|| $page=='aa_mis_bandc2019' || $page=='aa_mis_wrestlec2019' || $page=='aa_mis_jc2019' || $page=='aa_mis_jc2017' || $page=='aa_mis_ac2018' || $page=='aa_mis_ac2019' ||$page=='aa_mis_golf2019'|| $page=='aa_mis_fc2018' || $page=='aa_mis_bandc2018' || $page=='aa_mis_wrestlec2018' || $page=='aa_mis_shootingc2018' || $page=='aa_mis_aqua_cc_wp_c2018' || $page=='aa_mis_voly_c2018' || $page=='aa_mis_dutymeet_c2018' || $page=='aa_mis_dutymeet_c2018_dog_squad' || $page=='aa_mis_dutymeet_c2019' || $page=='aa_mis_dutymeet_c2019_dog_squad' || (isset($page_module) && $page_module == 'mis_section') ) { echo"active"; } ?>" onclick="closeSidebar()">
      <i class="fa-solid fa-database gradient-text"></i> <span class="gradient-text">Nomination</span>
    </a>
    <a href="<?php echo base_url('communication') ?>" class="nav-link <?php if ($page=='aa_fcm') { echo"active"; } ?>" onclick="closeSidebar()">
      <i class="fa-solid fa-comments gradient-text"></i> <span class="gradient-text">Communication</span>
    </a>
    <a href="<?php echo base_url("international-medal-winners"); ?>" class="nav-link <?php if ($page=='i_medal_w') { echo"active"; } ?>" onclick="closeSidebar()">
      <i class="fa-solid fa-medal gradient-text"></i> <span class="gradient-text">Medal Winner</span>
    </a>

    <?php
      if ($this->tank_auth->get_admin_access_role()=='mas')
        {
    ?>
      <a href="<?php echo base_url("team-representation"); ?>" class="nav-link <?php if ($page=='aa_mng_clst') { echo"active"; } ?>" onclick="closeSidebar()">
        <i class="fa-solid fa-people-group gradient-text"></i> <span class="gradient-text">Team Representation</span>
      </a>
      <a href="<?php echo base_url('feedback-suggestion-dashboard') ?>" class="nav-link <?php if ($page=='fs_index' || $page=='fs_setting' || $page=='fs_timeline' || $page=='fs_acreate_post' || $page=='fs_updt_reply' || $page=='fs_dashb' || $page=='fs_faq') { echo"active"; } ?>" onclick="closeSidebar()">
        <i class="fa-solid fa-comment-dots gradient-text"></i> <span class="gradient-text">Feedback & Suggestion</span>
      </a>
      <a href="<?php echo base_url("tournament-allocation"); ?>" class="nav-link <?php if ($page=='ta_index' || $page=='ta_add' || $page=='ta_edit') { echo"active"; } ?>" onclick="closeSidebar()">
        <i class="fa-solid fa-calendar-days gradient-text"></i> <span class="gradient-text">Event & Tournament Allocation</span>
      </a>
    <?php 
      }
      else
      { 
    ?>
      <a href="<?php echo base_url('feedback-suggestion-dashboard') ?>" class="nav-link <?php if ($page=='fs_index' || $page=='fs_setting' || $page=='fs_timeline' || $page=='fs_acreate_post' || $page=='fs_updt_reply' || $page=='fs_dashb' || $page=='fs_faq') { echo"active"; } ?>" onclick="closeSidebar()">
        <i class="fa-solid fa-comment-dots gradient-text"></i> <span class="gradient-text">Feedback & Suggestion</span>
      </a>
      <a href="<?php echo base_url("tournament-allocation"); ?>" class="nav-link <?php if ($page=='ta_index' || $page=='ta_add' || $page=='ta_edit') { echo"active"; } ?>" onclick="closeSidebar()">
        <i class="fa-solid fa-calendar-days gradient-text"></i> <span class="gradient-text">Event & Tournament Allocation</span>
      </a>
    <?php 
      } 
    ?>
  </nav>
</div>

<!-- Overlay -->
<div id="sidebarOverlay" class="sidebar-overlay hideOnPrint"></div>

<!-- Header -->
<header class="hideOnPrint">
  <div class="d-flex align-items-center gap-3 hideOnPrint">
    <button class="btn toggle-btn-mobileview" onclick="toggleSidebar()">
      <i class="fas fa-bars"></i>
    </button>
    <div class="search-btn-header ">
      <i class="fas fa-search"></i>
      <input type="text" placeholder="Search">
    </div>
  </div>
  <div class="header-profile-wrapper hideOnPrint">
    <div class="profile-clickable" onclick="toggleProfileDropdown()">
      <img src="https://aipscb.com/assets/img/profile_small.jpg" alt="User" class="header-profile-avatar">
      <div class="header-profile-details">
        <div class="header-profile-name"><?= $this->session->userdata['username'] ?><i class="fa-solid fa-chevron-down header-dropdown-icon"></i></div>
        <div class="header-profile-role"><?php echo $this->session->userdata['access_role'] == 'mas' ? 'Admin' : 'Event Host' ?></div>
      </div>
    </div>
    <div id="profileDropdown" class="profile-dropdown">
      <div class="profile-card">
        <img src="https://aipscb.com/assets/img/profile_small.jpg" alt="User" class="header-profile-avatar">
        <div class="profile-details-info">
          <div class="header-profile-name"><?= $this->session->userdata['username'] ?></div>
          <div class="header-profile-role"><?= $this->session->userdata['email'] ?></div>
        </div>
      </div>
        <hr style="margin: 10px 0;">
        <a href="<?php echo base_url('adminlogout'); ?>" class="logout-link">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
  </div>
</header>

<!-- JavaScript -->
<script>
  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");

    sidebar.classList.toggle("show");

    if (sidebar.classList.contains("show")) {
      overlay.classList.add("show");
    } else {
      overlay.classList.remove("show");
    }
  }

  // Close sidebar if clicking outside it
  document.getElementById("sidebarOverlay").addEventListener("click", function () {
    document.getElementById("sidebar").classList.remove("show");
    this.classList.remove("show");
  });

  function toggleProfileDropdown() {
    const dropdown = document.getElementById("profileDropdown");
    dropdown.classList.toggle("show");
  }

  // Optional: Hide dropdown when clicking outside
  document.addEventListener('click', function (e) {
    const profileWrapper = document.querySelector('.header-profile-wrapper');
    const dropdown = document.getElementById("profileDropdown");

    if (!profileWrapper.contains(e.target)) {
      dropdown.classList.remove("show");
    }
  });

</script>
