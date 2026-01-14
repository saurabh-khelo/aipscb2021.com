<section class="hero-section d-flex flex-column align-items-center justify-content-center py-5"
  style="background-image: url(<?php echo base_url('assets/v2/images/Grid.png'); ?>); 
       background-size: contain; 
       background-repeat: no-repeat; 
       background-position: top center; 
       background-attachment: scroll;">
  <span class="badge fw-semibold mb-3 shadow-sm hero-header-badge">
    <img src="<?php echo base_url('assets/v2/images/Mask group.png'); ?>" alt="maskgroup" style="width: 15px; height: 15px" /> Notifications & Announcements
  </span>

  <h1 class="text-h1-hero-section ">
    Latest Notifications & <br /> Announcements from AIPSCB
  </h1>
  <!-- <div class="aboutus-header-img">
    <img src="assets/images/aboutusheader.png" alt="aboutusheader" class="aboutus-header-img" />
  </div> -->
  <!-- notification  section -->
  <div class="notification-container">
    <div class="notification-main-container mb-5 d-none d-md-block">
      <div class="d-flex justify-content-between calender-main-header">
        <h4 style="font-weight: 500;
          font-size: 20px;
          line-height: 100%;
          color: #333333;
          font-family: 'Helvetica Now Display', sans-serif;
          margin-top:15px;">Notifications & Announcements</h4>
        <div class="d-flex justify-content-end gap-2" id="alertListMobile">

          <select class="form-select w-auto filter-select" id="alertsType">
            <option value="all">All</option>
            <option value="notification">Notification</option>
            <option value="announcement">Announcement</option>
          </select>

          <select class="form-select w-auto filter-select" id="sessionFilter">
            <?php foreach ($session_years as $session) { ?>
              <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
            <?php } ?>

          </select>

          <select class="form-select w-auto filter-select " id="filterEventId">
            <option>Events</option>
          </select>
        </div>
      </div>
      <div class="calendar-container" style="border-top: 1px solid #0000001A">
        <div class="event-list" id="notificationList"></div>

        <div class="notification-rightpanel" id="notifyData">

        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="joiningInstructionModal" tabindex="-1" aria-labelledby="joiningInstructionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 p-3" style="border: none;">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="joiningInstructionModalLabel">Download Previous Year’s Joining Instruction</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">

            <div class="mb-4">
              <select class="form-select custom-select">
                <option selected disabled>Select Document</option>
                <option>Joining Instruction</option>
                <option>Liaison Officers</option>
                <option>Others</option>
              </select>
            </div>

            <div class="mb-3">
              <select class="form-select custom-select">
                <option selected disabled>Select Session Year</option>
                <option>2023 - 2024</option>
                <option>2022 - 2023</option>
              </select>
            </div>

            <div class="mb-4">
              <select class="form-select custom-select">
                <option selected disabled>Select Event</option>
                <option>Football</option>
                <option>Badminton</option>
              </select>
            </div>

            <div class="d-flex justify-content-end gap-3">
              <button type="button" class="btn custom-cancel" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn custom-download" data-bs-dismiss="modal">Download</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="notification-container d-block d-md-none mt-4 mb-5">
      <div class="card">
        <div class="dropdown p-3 d-flex justify-content-between" style="border-bottom: 1px solid #0000001A">
          <button class="btn dropdown-toggle btns" type="button" onClick="handlToggleNotificationtListMobile()"
            style="font-family: 'Helvetica Now Display', sans-serif; font-weight: 500; font-size: 18px;">
            Notifications & Announcements
          </button>
          <!-- <span class="past-years-btn-mobileUi" data-bs-toggle="modal" data-bs-target="#joiningInstructionModal" ><image src="assets/images/download.png" width="20px" height="20px" /> </span> -->
        </div>

        <div id="notificationListMobile" class="collapse">
          <div class="d-flex justify-content-between gap-2" style="padding:10px;overflow-x: auto;">
            <select class="form-select w-auto filter-select" id="alertsTypeForMobile">
              <option value="all">All</option>
              <option value="notification">Notification</option>
              <option value="announcement">Announcement</option>
            </select>

            <select class="form-select w-auto filter-select" id="sessionFilterForMobile">
              <?php foreach ($session_years as $session) { ?>
                <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
              <?php } ?>
            </select>

            <select class="form-select w-auto filter-select" id="filterEventIdForMobile">

            </select>
          </div>

          <ul class="list-group mb-3 mobile-sport-calender-collapse" id="notificationListMobileUL"></ul>
        </div>

        <div id="mobileEventDetails">
          
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  $(document).ready(function() {
    // 1. Default session year load
    const defaultYear = '2025-2026';
    const defaultType = 'all';

    $('#sessionFilter').val(defaultYear);
    $('#alertsType').val(defaultType);

    alertsList(defaultYear, defaultType);

    eventListForNotification(defaultYear);

    $('#sessionFilter').change(function() {
      const selectedYear = $(this).val();
      const currentType = $('#alertsType').val();
      eventListForNotification(selectedYear);
      alertsList(selectedYear, currentType);
    });

    function eventListForNotification(sessionYear) {
      $.ajax({
        url: "get-events-by-year",
        method: "POST",
        data: {
          session_year: sessionYear
        },
        success: function(response) {
          const eventList = response.events;
          const eventListEl = $('#filterEventId');
          let html = '<option value="">Select Event</option>';
          if (eventList && eventList.length > 0) {
            eventList.forEach((event, index) => {
              html += `
                    <option value="${event.event_id}">${event.event_name}</option>
                  `;
            });
            eventListEl.html(html);
          } else {
            alert('No events available for this session');
          }
        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }

    $('#alertsType').change(function() {
      const selectedType = $(this).val();
      const currentYear = $('#sessionFilter').val();
      alertsList(currentYear, selectedType);
    });

    function alertsList(sessionYear, alertsType) {
      $.ajax({
        url: "get-notification-and-announcement",
        method: "POST",
        data: {
          session_year: sessionYear,
          alerts_type: alertsType
        },
        success: function(response) {
          const allList = response.data;
          const eventListEl = $('#notificationList');
          let html = '';

          if (allList && allList.length > 0) {
            allList.forEach((data) => {
              let formatted = new Date(data.insert_date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
              });

              html += `
                              <div class="event-item" data-event-id="${data.id}" data-type="${data.type}">
                                <div class="d-flex justify-content-between mb-2">
                                  <span class="sportcalender-badge status-color-badge-upcoming">${data.type.charAt(0).toUpperCase() + data.type.slice(1)}</span>
                                  <span class="notification-list-date">${formatted}</span>
                                </div>
                                <strong class="event-item-calender-list latestnotification-list">${data.title}</strong>
                              </div>
                          `;
            });

            eventListEl.html(html);

            const firstItem = eventListEl.find('.event-item').first();
            const firstNotifyId = firstItem.data('event-id');
            const firstNotifyType = firstItem.data('type');
            if (firstNotifyId) {
              loadNotifyDetail(firstNotifyId, firstNotifyType);
              eventListEl.find('.event-item').removeClass('active');
              eventListEl.find('.event-item').first().addClass('active');
            }
          } else {
            alert('No events available for this session');
            eventListEl.html('');
          }
        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }
    $(document).on('click', '.event-item', function() {
      const id = $(this).data('event-id');
      const type = $(this).data('type');
      loadNotifyDetail(id, type);

      // Active class set karo
      $('.event-item').removeClass('active');
      $(this).addClass('active');
    });

    function loadNotifyDetail(firstNotifyId, firstNotifyType) {
      $.ajax({
        url: "get-notification-and-announcement-data",
        method: "POST",
        data: {
          notifyId: firstNotifyId,
          notifyType: firstNotifyType
        },
        success: function(response) {
          const allData = response.data;
          
          const eventListEl = $('#notifyData');

          let html = '';
          if (allData.type === 'announcement') {

            if (allData.file_type === '.pdf') {

              mediaHtml = `
                            <a href="${allData.path}${allData.name}" target="_blank" style="text-decoration: none; display: inline-block; text-align: center;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size: 60px; color: red;"></i>
                                <p style="margin-top: 5px;">Click to view PDF</p>
                            </a>
                        `;
            } else if (isPdf) {
              mediaHtml = `<img id="notificationImage" src="${allData.path}${allData.name}" class="me-3" alt="event" style="height: 402px; width:100%">`;
            }
            html += `
                          <div class="d-flex justify-content-between align-items-center  mb-3 notification-right-panel-header">
                            <h6 id="notificationTitle" style="width:70%" class="eventTitle-h6">${allData.title}</h6>
                            <a href='${allData.path}${allData.name}' ><button class="btn btn-sm btn-primary sportCalender-view-result-btn">Download</button></a>
                          </div>
                          <div class="notification-right-panel-section">
                         
                            <div class="mb-3 mt-3" style="gap:20%;">

                              ${mediaHtml}
                              
                            </div>
                          </div>
                        `;
          } else {
            let msg_url_clickon=''
            if (allData.msg_url_clickon !== null && allData.msg_url_clickon !== undefined && allData.msg_url_clickon.trim() !== ''){
              msg_url_clickon=`<p class="" style=" margin: 10px 10px 10px 0px;"><b>Reference:</b> <a href="${allData.msg_url_clickon}" target="_blank" style="color: blue;">View Delails</a></p>`;
            }

            html += `
                          <div class="d-flex justify-content-between align-items-center  mb-3 notification-right-panel-header">
                            <h6 id="notificationTitle" style="width:70%" class="eventTitle-h6">${allData.title}</h6>
                          </div>
                          <div class="notification-right-panel-section">
                            
                            <div class="mb-3 mt-3" style="gap:20%;">
                              <p class="">Details: <span id="notificationDetails" class="right-panel-event-value">${allData.msg_text}</span></p>
                              
                              ${msg_url_clickon}
                              ${allData.msg_url_image}
                            </div>
                          </div>
                        `;
          }
          eventListEl.html(html);

        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }

    //for mobile 
    const defaultYearForMobile = '2025-2026';
    const defaultTypeForMobile = 'all';

    const bsCollapseMobile = new bootstrap.Collapse($('#notificationListMobile')[0], {
      toggle: false
    });

    $(document).ready(function(){

      var collapseEl = document.getElementById('notificationListMobileUL');
      var bsCollapseMobile = new bootstrap.Collapse(collapseEl, {
        toggle: false
      });
      $("#notificationListMobileUL").removeClass('show');
    })


    $(document).on('click', '.event-item', function () {
      bsCollapseMobile.toggle();
      handlToggleNotificationtListMobile();

    });

    $('#sessionFilterForMobile').val(defaultYearForMobile);
    $('#alertsTypeForMobile').val(defaultTypeForMobile);

    alertsListForMobile(defaultYear, defaultType);

    eventListForNotificationForMobile(defaultYear);

    $('#sessionFilterForMobile').change(function() {
      const selectedYear = $(this).val();
      const currentType = $('#alertsTypeForMobile').val();
      eventListForNotificationForMobile(selectedYear);
      alertsListForMobile(selectedYear, currentType);
    });

    function eventListForNotificationForMobile(sessionYear) {
      $.ajax({
        url: "get-events-by-year",
        method: "POST",
        data: {
          session_year: sessionYear
        },
        success: function(response) {
          const eventList = response.events;
          const eventListEl = $('#filterEventIdForMobile');
          let html = '<option value="">Select Event</option>';
          if (eventList && eventList.length > 0) {
            eventList.forEach((event, index) => {
              html += `
                    <option value="${event.event_id}">${event.event_name}</option>
                  `;
            });
            eventListEl.html(html);
          } else {
            alert('No events available for this session');
          }
        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }

    function alertsListForMobile(sessionYear, alertsType) {
      $.ajax({
        url: "get-notification-and-announcement",
        method: "POST",
        data: {
          session_year: sessionYear,
          alerts_type: alertsType
        },
        success: function(response) {
          const allList = response.data;
          const eventListEl = $('#notificationListMobileUL');
          let html = '';
          if (allList && allList.length > 0) {
            allList.forEach((data) => {
              let formatted = new Date(data.insert_date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
              });
              html += `
                        <div class="event-item" data-event-id="${data.id}" data-type="${data.type}">
                          <div class="d-flex justify-content-between mb-2">
                            <span class="sportcalender-badge status-color-badge-upcoming">${data.type.charAt(0).toUpperCase() + data.type.slice(1)}</span>
                            <span class="notification-list-date">${formatted}</span>
                          </div>
                          <strong class="event-item-calender-list latestnotification-list">${data.title}</strong>
                        </div>
                    `;
            });
            eventListEl.html(html);
            const firstItem = eventListEl.find('.event-item').first();
            const firstNotifyId = firstItem.data('event-id');
            const firstNotifyType = firstItem.data('type');
          
            if (firstNotifyId) {
              loadNotifyDetailForMobile(firstNotifyId, firstNotifyType);
            }
           
          } else {
            alert('No events available for this session');
          }
        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }

    $(document).on('click', '.event-item', function() {
      const id = $(this).data('event-id');
      const type = $(this).data('type');
      loadNotifyDetailForMobile(id, type);
      // $('.event-item').removeClass('active');
      // $(this).addClass('active');
    });

    function loadNotifyDetailForMobile(firstNotifyId, firstNotifyType) {
      $.ajax({
        url: "get-notification-and-announcement-data",
        method: "POST",
        data: {
          notifyId: firstNotifyId,
          notifyType: firstNotifyType
        },
        success: function(response) {
          const allData = response.data;
          bsCollapseMobile.hide();
          const eventListEl = $('#mobileEventDetails');
          let html = '';
          if (allData.type === 'announcement') {

            if (allData.file_type === '.pdf') {
              mediaHtml = `
                      <a href="${allData.path}${allData.name}" target="_blank" style="text-decoration: none; display: inline-block; text-align: center;">
                          <i class="bi bi-file-earmark-pdf-fill" style="font-size: 60px; color: red;"></i>
                          <p style="margin-top: 5px;">Click to view PDF</p>
                      </a>
                  `;
            } else if (isPdf) {
              mediaHtml = `<img id="notificationImage" src="${allData.path}${allData.name}" class="me-3" alt="event" style="height: 402px; width:100%">`;
            }
            html += `
                  <div class="d-flex justify-content-between align-items-center  mb-3 notification-right-panel-header">
                    <h6 id="notificationTitle" style="width:70%" class="eventTitle-h6">${allData.title}</h6>
                    <a href='${allData.path}${allData.name}' ><button class="btn btn-sm btn-primary sportCalender-view-result-btn">Download</button></a>
                  </div>
                  <div class="notification-right-panel-section">
                 
                    <div class="mb-3 mt-3" style="gap:20%;"
                      ${mediaHtml}
                      
                    </div>
                  </div>
                `;
          } else {
            let msg_url_clickon=''
            if (allData.msg_url_clickon !== null && allData.msg_url_clickon !== undefined && allData.msg_url_clickon.trim() !== ''){
              msg_url_clickon=`<p class="" style=" margin: 10px 10px 10px 0px;"><b>Reference:</b> <a href="${allData.msg_url_clickon}" target="_blank" style="color: blue;">View Delails</a></p>`;
            }
            html += `
                  <div class="d-flex justify-content-between align-items-center  mb-3 notification-right-panel-header">
                    <h6 id="notificationTitle" style="width:70%" class="eventTitle-h6">${allData.title}</h6>
                  </div>
                  <div class="notification-right-panel-section">
                    
                    <div class="mb-3 mt-3" style="gap:20%;">
                      <p class="">Details: <span id="notificationDetails" class="right-panel-event-value">${allData.msg_text}</span></p>
                      
                      ${msg_url_clickon}
                      ${allData.msg_url_image}
                      
                    </div>
                  </div>
                `;
          }
          eventListEl.html(html);

        },
        error: function() {
          alert('Something went wrong. Please try again later');
        }
      });
    }

  });
</script>