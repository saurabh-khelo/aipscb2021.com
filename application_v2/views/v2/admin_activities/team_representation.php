<div class="team_representation_container">
  <!-- Heading -->
  <div class="team_rep_header">Team Representation</div>
  <div class="stat-card-container">
    <div class="stat-pods">
      <div class="stat-card">
        <span>Total Athletes in AIPSCB</span>
        <div class="value">
          <span class="icon-green">
            <img src="assets/v2/images/grouprp.svg" />
          </span>
          <?= $player_count['total_player_count'];?>
        </div>
        <span class="pod-sub-text">Registered athletes across all organization</span>
      </div>
      <div class="stat-card">
        <span>Total Male Athletes</span>
        <div class="value">
          <span class="icon-blue">
            <img src="assets/v2/images/male.svg" />
          </span>
          <?= $player_count['male_player_count'];?>
        </div>
        <span class="pod-sub-text"><?= $player_count['male_percentage'];?>% of total Athletes</span>
      </div>
      <div class="stat-card">
        <span>Total Female Athletes</span>
        <div class="value">
          <span class="icon-pink">
            <img src="assets/v2/images/female.svg" />
          </span>
          <?= $player_count['female_player_count'];?>
        </div>
        <span class="pod-sub-text"><?= $player_count['female_percentage'];?>% of total Athletes</span>
      </div>
    </div>
  </div>

  <!-- Search Section -->
  <div class="search-section1">
    <div class="search-title">State Police and CAPF Organization</div>

    <div class="grid" id="organizationGrid">
      <?php foreach($cop_list as $cop){ ?>
        <div class="card">
          <div class="info">
            <img src="assets/v2/images/all_states_police_logs/<?= $cop->icon_name; ?>" alt="IB">
            <div class="info-text">
              <div class="name"><?= $cop->state_cpo_name; ?></div>
              <div class="subtext"><?= $cop->player_count;?> athletes</div>
            </div>
          </div>
          <a class="view-link" href="<?php echo base_url();?>player-list-by-team?cpo_id=<?=$cop->user_id;?>">View</a>
        </div>
      <?php } ?>
    </div> 

  </div>
</div>