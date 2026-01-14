<section class="hero-section d-flex flex-column align-items-center justify-content-center text-center py-5"
  style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
  <span class="badge fw-semibold mb-3 shadow-sm hero-header-badge">
    <img src="<?php echo base_url('assets/v2/images/Mask group.png')?>" alt="maskgroup" style="width: 15px; height: 15px"/> About AIPSCB
  </span>

  <h1 class="text-h1-hero-section " >
    Championing Excellence <span class="d-none d-sm-inline"><br /></span> in Police Sports
  </h1>
  <div class="aboutus-header-img">
    <img src="<?php echo base_url('assets/v2/images/aboutusheader.png');?>" alt="aboutusheader" class="aboutus-header-img" />
  </div>
</section>

<!-- about us section -->
 <section class="about-section padding-all-section">
    <div class="row align-items-center gy-4">
      <!-- Text Section -->
      <div class="col-md-6">
        <h6
          class="medal-title"
          style="
            line-height: 150%;
            color: #d49c49;"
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
            >About Us</span
          >
        </h6>
        <h2 class="about-heading all-section-heading-grey-color " >Who We Are</h2>
        <p class="all-section-header-para-grey-text " id="about-text">
          The All India Police Sports Control Board (AIPSCB) is a registered body registered under Society Registration Act 1957 
          vide Registration No. S2853 of 1965 dated October 20, 1965 under the name, All India Police Sports Control Board. Director, 
          Intelligence Bureau is the ex-officio Chairman of the aforesaid Board and a Joint Director, IB is nominated by the Chairman 
          and Board members to function as Secretary. Activities of the AIPSCB are carried out by the Governing Body, comprising 10 members each, 
          including Chairman and the Secretary. The members of the Board are elected for a period of two years. The last election for the present 
          Board Members was held during the annual DGPs/IGP Conference, November 21, 2021 (Lucknow, UP). At present 53 States/UT Police forces and 
          Central Police Forces (CPOs) and Central Armed Police Forces (CAPFs) are members of AIPSCB. Funding to the AIPSCB comes from annual 
          contribution of Rs.20/- from every Police person of all State/UTs/CAPF.
        </p>
      </div>

      <!-- Image Section -->
      <div class="col-md-6">
        <img src="<?php echo base_url('assets/v2/images/aboutussection.png');?>" alt="About Image" class="about-img shadow-sm w-100" />
      </div>
    </div>
  </section>

  <!-- organisation section -->
  <section class="py-5 text-center">
    <div class="padding-all-section">
            <h6
          class="medal-title"
          style="
            line-height: 150%;
            color: #d49c49;"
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
          <span style="font-weight: 500; font-size: 18px"> Organisations</span></h6>
      <h1 class="all-section-heading-grey-color  mb-5">
        CAPFs/CPOs Organisations <span class="d-none d-sm-inline"><br /></span> Affiliated with AIPSCB
      </h1>

      <div class="row g-3 mt-4" id="orgGrid">
        <!-- JS will insert items here -->
      </div>

      <button class="btn btn-primary mt-4" onclick="toggleSeeAll()" id="seeAllBtn">See All</button>
    </div>
  </section>

  <!-- Events section -->
   <section class="events-section">
  <div class="text-center padding-all-section">
    <h6
          class="medal-title"
          style="
            line-height: 150%;
            color: #d49c49;"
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
          <span style="font-weight: 500; font-size: 18px"> Events</span></h6>
    <h2 class="all-section-heading-grey-color  mb-5" style="color: #FFFFFF;">Events Organized by AIPSCB</h2>
    <div class="tabs">
      <button class="tab-btn active" onclick="switchTab('single')">Single Events</button>
      <button class="tab-btn" onclick="switchTab('cluster')">Cluster</button>
    </div>

    <div id="single-events" class="tab-content active">
      <!-- <div class="row event-grid">
        <div class="col-md-3 col-sm-6 mb-3">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Equestrian and Mounted Police.png')?>" alt="Mounted Police" />
            <p>Equestrian and Mounted Police (Men)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Commando.png');?>" alt="Commando" />
            <p>Commando (Men)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Duty Meet.png');?>" alt="Duty Meet" />
            <p>Duty Meet (Men)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Band.png');?>" alt="Band" />
            <p>Band (Men & Women)</p>
          </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Shooting AIPDM.png');?>" alt="Shooting AIPDM" />
            <p>Shooting AIPDM (Men)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Golf.png');?>" alt="Golf" />
            <p>Golf (GOs)</p>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Shooting.png');?>" alt="Shooting" />
            <p>Shooting (Sports) (Men & Women)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Lawn Tennis.png');?>" alt="Lawn Tennis" />
            <p>Lawn Tennis (GOs)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Archery.png');?>" alt="Archery" />
            <p>Archery (Men & Women)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Hockey.png');?>" alt="Hockey" />
            <p>Hockey (Men & Women)</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="event-card">
            <img src="<?php echo base_url('assets/v2/images/all_events_images/Football.png');?>" alt="Football" />
            <p>Football (Men & Women)</p>
          </div>
        </div>
      </div> -->
      <div class="grid event-grid">
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Equestrian and Mounted Police.png')?>" alt="Mounted Police" />
          <div>Equestrian and Mounted Police (Men)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Commando.png');?>" alt="Commando" />
          <div>Commando (Men)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Duty Meet.png');?>" alt="Duty Meet" />
          <div>Duty Meet (Men)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Band.png');?>" alt="Band" />
          <div>Band (Men & Women)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Shooting AIPDM.png');?>" alt="Shooting AIPDM" />
          <div>Shooting AIPDM (Men)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Golf.png');?>" alt="Golf" />
          <div>Golf (GOs)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Shooting.png');?>" alt="Shooting" />
          <div>Shooting (Sports) (Men & Women)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Lawn Tennis.png');?>" alt="Lawn Tennis" />
          <div>Lawn Tennis (GOs)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Archery.png');?>" alt="Archery" />
          <div>Archery (Men & Women)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Hockey.png');?>" alt="Hockey" />
          <div>Hockey (Men & Women)</div>
        </div>
        <div class="card event-card">
          <img src="<?php echo base_url('assets/v2/images/all_events_images/Football.png');?>" alt="Football" />
          <div>Football (Men & Women)</div>
        </div>
      </div>
    </div>

<div id="cluster-events" class="tab-content">
  <div class="cluster-container">
    <div class="cluster-section-sidebar">
      <button class="active" onclick="showCluster('wrestling', this)">Wrestling Cluster</button>
      <button onclick="showCluster('judo', this)">Judo Cluster</button>
      <button onclick="showCluster('volleyball', this)">Volleyball Cluster</button>
      <button onclick="showCluster('watersports', this)">Water Sports Cluster</button>
      <button onclick="showCluster('athletics', this)">Athletics Cluster</button>
      <button onclick="showCluster('aquatics', this)">Aquatics & Cross Country</button>
      <button onclick="showCluster('badminton', this)">Badminton Cluster</button>
      <button onclick="showCluster('handball', this)">Handball Cluster</button>
      <button onclick="showCluster('weightlifting', this)">Weightlifting Cluster</button>
      <button onclick="showCluster('kabaddi', this)">Kabaddi Cluster</button>

    </div>
    <div class="content" id="clusterContent">
      <!-- Images will appear here -->
    </div>
  </div>
</div>
</section>



<!-- Aim and Objective section -->
 <div class="py-5 padding-all-section">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h6
          class="medal-title"
          style="
            line-height: 150%;
            color: #d49c49;"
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
          <span style="font-weight: 500; font-size: 18px"> Aim & Objectives</span></h6>
        <h2 class="all-section-heading-grey-color mb-3 ">Our Commitment to Sports & <span class="d-none d-sm-inline"><br /></span>Professionalism</h2>
        <p class="all-section-header-para-grey-text ">
          The aim of the Board is to organise and conduct the All India Police Games and the All India Police Duty Meets, once in a year, on rotation basis and any other event connected with Athletics, Sports, Games or professional Policing with a view to achieve the following objectives :
        </p>

        <div class="accordion mt-4" id="objectivesAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Foster Competition & Unity
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#objectivesAccordion">
              <div class="accordion-body all-section-para-grey-text ">
                Encourage the growth of healthy competition in the 
                field of Sports, Games and Athletics among the Police forces and to foster and develop esprit- de-corps amongst the Members.              
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Set & Review Sports Policies
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#objectivesAccordion">
              <div class="accordion-body all-section-para-grey-text ">
                Develop and periodically update rules and policies to ensure fair, organized, and inclusive sports activities across all Indian Police forces.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                Share Sports Knowledge
              </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#objectivesAccordion">
              <div class="accordion-body all-section-para-grey-text ">
                Dissemination of useful knowledge regarding all types of Sports among Police forces of India.
              </div>
            </div>
          </div>
        </div>
      </div>
       <div class="col-md-6">
        <img src="<?php echo base_url('assets/v2/images/aboutusaimandobjective.png')?>" alt="aboutusaimandobjective.png" class="about-img shadow-sm w-100" />
      </div>
    </div>
  </div>

  <!-- Committees section -->
  <div class="committess-main-section padding-all-section">
    <div class="container">
      <div class="text-center mb-5">
       <h6
          class="medal-title"
          style="
            line-height: 150%;
            color: #d49c49;"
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
          <span style="font-weight: 500; font-size: 18px"> Committees: AIPSCB </span></h6>
        <h2 class="all-section-heading-grey-color ">AIPSCB Governance and Policy <span class="d-none d-sm-inline"><br /></span> Committees</h2>
      </div>

      <div class="row">
        <!-- Left Card -->
        <div class="col-md-6">
          <div class="card card-committees-custom">
            <div class="card-header-custom ">
              All India Police Sports Control Board
            </div>
            <div class="card-body card-committees-body">
              <div class="d-flex justify-content-between">
                <div><small class="all-section-para-grey-text ">Chairperson</small>
                <p class="" style=
                "font-weight: 400;
                font-size: 14px;
                line-height: 150%;
                color: #333333;
              ">Director Intelligence Bureau (DIB)</p></div>

                <div><small class="all-section-para-grey-text ">Members</small>
                <p class="" style=
                "font-weight: 400;
                font-size: 14px;
                line-height: 150%;
                color: #333333;
              ">Nine senior officers (DGPs/DGs/Joint Directors)</p></div>
              </div>
              <strong class="" style="color: #333333;">Key Functions:</strong>
              <ul class="key-functions">
                <li class="all-section-para-grey-text ">Encourage competitive sports and adventure activities in Police Forces</li>
                <li class="all-section-para-grey-text ">Foster esprit-de-corps among personnel</li>
                <li class="all-section-para-grey-text ">Ensure compliance with Board's bye-laws</li>
                <li class="all-section-para-grey-text ">Decide host and venue for All India Police Games and Duty Meet</li>
                <li class="all-section-para-grey-text ">Amend rules and regulations in coordination with Central Committee</li>
                <li class="all-section-para-grey-text ">Oversee participation in national/international police sporting events</li>
                <li class="all-section-para-grey-text ">Handle disciplinary matters including doping</li>
                <li class="all-section-para-grey-text ">Sanction and control Board expenditures</li>
                <li class="all-section-para-grey-text ">Decide financial assistance for host organizations</li>
                <li class="all-section-para-grey-text ">Appoint auditors and approve their remuneration</li>
                <li class="all-section-para-grey-text ">Address any other issues related to event conduct</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Right Card -->
        <div class="col-md-6">
          <div class="card card-committees-custom">
            <div class="card-header-custom ">
              All India Police Sports Control Board
            </div>
            <div class="card-body card-committees-body">
              <div class="d-flex justify-content-between">
              <div><small class="all-section-para-grey-text ">Chairperson</small><br />
              <p class="" style=
                "font-weight: 400;
                font-size: 14px;
                line-height: 150%;
                color: #333333;
              ">Director Intelligence Bureau (DIB)</p>
              </div>

              <div><small class="all-section-para-grey-text ">Members</small><br />
              <p class="" style=
                "font-weight: 400;
                font-size: 14px;
                line-height: 150%;
                color: #333333;
              ">Nine senior officers (DGPs/DGs/Joint Directors)</p></div>
              </div>

              <strong class="" style="color: #333333;">Key Functions:</strong>
              <ul class="key-functions">
                <li class="all-section-para-grey-text ">Formulate rules for duty-related competitions</li>
                <li class="all-section-para-grey-text ">Approve panel of technical experts for training & evaluation</li>
                <li class="all-section-para-grey-text ">Issue detailed event guidelines via expert panels</li>
                <li class="all-section-para-grey-text ">Handle other operational matters related to the five event types</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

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
