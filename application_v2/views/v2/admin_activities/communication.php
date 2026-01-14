<div class="container">
  <div class="commn-header">Communication</div>
  <div class="communication-card-box">
    <div class="tabs-header-container">
      <div class="custom-tab-wrapper">
        <ul class="custom-tabs">
          <li class="active"><a data-toggle="tab" href="#notification">Notification</a></li>
          <li><a data-toggle="tab" href="#announcement">Announcements</a></li>
        </ul>
      </div>

      <div class="create-button">
        <a id="createLink" href="<?php echo base_url('fcm'); ?>">
          <button id="createBtn" class="btn btn-purple">
            <img src="assets/v2/images/add-icon.png" alt="add" />
            <span>Create New Notification</span>
          </button>
        </a>
      </div>
    </div>


    <div class="tab-content">
      <div id="notification" class="tab-pane fade in active">
        <h4 class="section-title">Notification History</h4>
        <!-- serchbox -->

        <div class="row  filter-section" style="margin: 20px 0; display:flex; align-items:center; ">   
        <div class="search-box" style="width:50%">
            <div class=" form-group search-wrapper">
              <span class="glyphicon glyphicon-search search-icon"></span>
              <input type="text" class="form-control custom-search" placeholder="Search" />
            </div>
          </div>

          <!-- Select Status -->
          <div class="col-md-3 col-sm-6 mb-2">
            <div class="form-group">
              <select id="n_filterStatus" class="form-control custom-dropdown">
                <option value="" selected>Select Status</option>
                <option value="sent">Sent</option>
                <option value="scheduled">Scheduled</option>
              </select>
            </div>
          </div>


          <div class="col-md-3 col-sm-6 mb-2  ">
            <div class="form-group">
              <select id="n_filterYear" class="form-control custom-dropdown">
                <option value="" selected>Select Year</option>
                <?php foreach ($session_years as $session) { ?>
                  <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                <?php } ?>
              </select>
            </div>
          </div>


          <div class="col-md-4 col-sm-6 mb-2">
            <div class="form-group">
              <select id="n_eventList" class="form-control custom-dropdown">
                <option value="" selected>Select Event</option>
              </select>
            </div>
          </div>
        </div>


        <div class="table-responsive">
          <table id="tblNotification" class="table">
            <thead class="purple-header">
              <tr>
                <th>S.No</th>
                <th style="width: 50%;">Title</th>
                <th>Publish Date</th>
                <th>Publish Time</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody></tbody> <!-- Will load via AJAX -->
          </table>
        </div>
      </div>

      <div id="announcement" class="tab-pane fade ">
        <h4 class="section-title">Announcement History</h4>
        <!-- serchbox -->
        <div class="row filter-section" style="margin: 20px 0 ;display: flex; align-items: center;">
          <div class="search-box" style="width:50%">
            <div class=" form-group search-wrapper">
              <span class="glyphicon glyphicon-search search-icon"></span>
              <input type="text" class="form-control custom-search" placeholder="Search" />
            </div>
          </div>

          <!-- Select Status -->

          <div class="col-md-3  ">
            <div class="form-group">
              <select id="filterYear_An" class="form-control custom-dropdown">
                <option value="" selected>Select Year</option>
                <?php foreach ($session_years as $session) { ?>
                  <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="col-md-4 ">
            <div class="form-group">
              <select id="filterEvent_An" class="form-control custom-dropdown">
                <option value="">Select Event</option>
              </select>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table id="tblAnnouncement" class="table" style="width:100%">
            <thead class="purple-header">
              <tr>
                <th>S.No</th>
                <th>Title</th>
                <th>Publish Date</th>
                <th>Publish Time</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody></tbody> <!-- Will load via AJAX -->
          </table>
          <!-- </div> -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- modal for notification data  -->
<div class="modal fade" id="notification_modal" tabindex="-1" role="dialog" aria-labelledby="customModalLabel">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content custom-modal">
      <div class="modal-header border-0 pb-0 sent-status ">
        <h5 class="modal-title">View Notification</h5>
        <span class="badge badge-success sent_btn ">Sent</span>
      </div>


      <div class="modal-body" id="modal_body">

      </div>

      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-light purple-btn mdl-btn" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<script>
  $(document).ready(function() {
    const BASE = "<?php echo base_url(); ?>";

    // Load DataTables for both tables
    const notifTable = $('#tblNotification').DataTable({
      ajax: {
        url: BASE + 'notifications-data',
        dataSrc: 'data',
        method: "POST",
        data: function(d) {
          d.session_year = $('#n_filterYear').val();
          d.event_id = $('#n_eventList').val();
          d.status = $('#n_filterStatus').val();
        }
      },
      columns: [{
          data: null,
          render: function(data, type, row, meta) {
            return meta.row + 1;
          },
          title: "S.No",
          orderable: false
        },
        {
          data: 'title'
        },
        {
          data: 'date'
        },
        {
          data: 'time'
        },
        {
          data: 'status',
          render: function(s) {

            if (s === 'sent') {
              return `<span class="label label-success">${s}</span>`;
            } else {
              console.log(s);
              return `<span class="label label-primary">${s}</span>`;
            }
          }
        },
        {
          data: 'id',
          render: id => `
          <button class="btn btn-xs btn-view notification_detail" data-id="${id}"><img src="assets/v2/images/view-icon.png" alt="Download" style="width: 18px; height: 18px; color:#4B5563; display: block;" /></button>
          <button class="btn btn-xs btn-delete notification_delete" data-id="${id}"><img src="assets/v2/images/delete-icon.png" alt="Download" style="width: 18px; height: 18px; color:#4B5563; display: block;" /></button>
        `
        }
      ]

    });

    $('#n_filterYear, #n_eventList,#n_filterStatus').on('change', function() {
      notifTable.ajax.reload();
    });

    $(document).on('click', '.notification_delete', function() {
      const id = $(this).data('id');
      $.ajax({
        url: BASE + 'delete-notification',
        type: 'POST',
        data: {
          id: id
        },
        success: function(res) {
          const json = JSON.parse(res);
          if (json.status === 'success') {
            swal('Deleted successfully');
            notifTable.ajax.reload(null, false);
          } else {
            swal('Delete failed: ' + json.message);
          }
        },
        error: function() {
          swal('Error deleting notification.');
        }
      });
    });

    $(document).on('click', '.notification_detail', function() {
      $('#notification_modal').modal('show');
      const id = $(this).data('id');
      $.ajax({
        url: BASE + 'notification-detail',
        type: 'POST',
        data: {
          id: id
        },
        success: function(response) {
          if (typeof response === 'string') {
            response = JSON.parse(response);
          }

          const data = response.data;
          let insertDate = new Date(data.enter_datetime).toLocaleString('en-GB', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
          }).replace(/\//g, '-');
          console.log(data);
          let html = `
          <div class="mb-3">
            <h6>Title</h6>
            <p>${data.msg_title}</p>
          </div>

          <div class="mb-3">
            <h6>Message</h6>
            <p>${data.msg_text}</p>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <h6>Session Year</h6>
              <p>${data.session}</p>
            </div>
            <div class="col-md-6">
              <h6>Event Name</h6>
              <p>${data.event_name}</p>
            </div>
          </div>

          <div class="mb-3">
            <h6>Image</h6><br>
            <img src="${data.msg_url_image}" alt="Image" class="img-fluid mt-2" style="max-width: 120px;">
          </div>

          <div class="mb-3">
            <h6>Url</h6>
            <p><a href="${data.msg_url_clickon}" target="_blank">${data.msg_url_clickon}</a></p>
          </div>

          <div class="row">
            <div class="col-md-6">
              <h6>Created Date & Time</h6>
              <p>${insertDate}</p>
            </div>
          </div>`;

          $('#modal_body').html(html);
        }
      });

    });

    $('#n_filterYear').on('change', function() {
      const selectedYear = $(this).val();
      loadEventListForNotification(selectedYear);
    });

    function loadEventListForNotification(sessionYear) {
      console.log(sessionYear);
      $.ajax({
        url: BASE + "get-events-by-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.events;
          const $eventDropdown = $('#n_eventList');
          let options = `<option value="" selected>Select Event</option>`;

          if (eventList && eventList.length > 0) {
            eventList.forEach(event => {
              options += `<option value="${event.event_id}">${event.event_name}</option>`;
            });
            $eventDropdown.html(options);
          } else {
            $eventDropdown.html('<option value="">No events available</option>');
            Swal.fire('No events found for this year');
          }
        },
        error: function() {
          Swal.fire('Something went wrong while fetching events.');
        }
      });
    }

    const annTable = $('#tblAnnouncement').DataTable({
      ajax: {
        url: BASE + 'announcements-data',
        dataSrc: 'data',
        method: "POST",
        data: function(d) {
          d.session_year = $('#filterYear_An').val();
          d.event_id = $('#filterEvent_An').val();
        }
      },
      columns: [{
          data: null,
          render: function(data, type, row, meta) {
            return meta.row + 1;
          },
          title: "S.No",
          orderable: false
        },
        {
          data: 'title'
        },
        {
          data: 'date'
        },
        {
          data: 'time'
        },
        {
          data: null,
          render: function(data, type, row, meta) {
            const checked = row.status == 1 ? 'checked' : '';
            return `<label class="switch">
              <input type="checkbox" class="toggle-status" data-id="${row.id}" ${checked}>
              <span class="slider round"></span>
            </label>`;
          }
        },
        {
          data: null,
          render: function(data, type, row, meta) {
            const filePath = data.path ? `${BASE}${data.path}` : '#';
            return `
              <a href="${filePath}" download>
                <button class="btn btn-xs btn-view" data-id="${data.id}">
                  <img src="assets/v2/images/download.png" alt="Download" style="width: 18px; height: 18px; display: block;" />
                </button>
              </a>
              <button class="btn btn-xs btn-delete delete_announcement" data-id="${data.id}">
                <img src="assets/v2/images/delete-icon.png" alt="Delete" style="width: 18px; height: 18px; display: block;" />
              </button>
            `;
          }
        }
      ]
    });

    $(document).on('change', '.toggle-status', function() {
      const checkbox = $(this);
      const msgId = checkbox.data('id');
      const newStatus = checkbox.is(':checked') ? 1 : 0;

      $.ajax({
        url: BASE + 'announcements-status-update',
        method: 'POST',
        data: {
          id: msgId,
          status: newStatus
        },
        success: function(res) {
          Swal('Status updated successfully');
        },
        error: function() {
          Swal('Something went wrong while updating status.');
        }
      });
    });


    $('#filterYear_An, #filterEvent_An').on('change', function() {
      annTable.ajax.reload();
    });

    $(document).on('click', '.delete_announcement', function() {
      const id = $(this).data('id');
      $.ajax({
        url: BASE + 'delete-announcement',
        type: 'POST',
        data: {
          id: id
        },
        success: function(res) {
          const json = JSON.parse(res);
          if (json.status === 'success') {
            swal('Deleted successfully');
            annTable.ajax.reload(null, false);
          } else {
            swal('Delete failed: ' + json.message);
          }
        },
        error: function() {
          swal('Error deleting announcement.');
        }
      });

    });

    $('#filterYear_An').on('change', function() {
      const selectedYear = $(this).val();
      loadEventListForAnnouncement(selectedYear);
    });

    function loadEventListForAnnouncement(sessionYear) {
      $.ajax({
        url: BASE + "get-events-by-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.events;
          const $eventDropdown = $('#filterEvent_An');
          let options = `<option value="" selected>Select Event</option>`;

          if (eventList && eventList.length > 0) {
            eventList.forEach(event => {
              options += `<option value="${event.event_id}">${event.event_name}</option>`;
            });
            $eventDropdown.html(options);
          } else {
            $eventDropdown.html('<option value="">No events available</option>');
            Swal.fire('No events found for this year');
          }
        },
        error: function() {
          Swal.fire('Something went wrong while fetching events.');
        }
      });
    }

    // Tab switching logic for Create New button
    $('.custom-tabs a').on('shown.bs.tab', function(e) {
      const target = $(e.target).attr('href');
      if (target === '#notification') {
        $('#createLink')
          .attr('href', BASE + 'fcm')
          .find('span').text('Create New Notification');
      } else {
        $('#createLink')
          .attr('href', BASE + 'press-release')
          .find('span').text('Create New Announcement');
      }

      // Fix table responsiveness
      $.fn.dataTable.tables({
        visible: true,
        api: true
      }).columns.adjust();
    });

    // filter logic for Notification Table search 
    $('.custom-search').on('keyup', function() {
      notifTable.search(this.value).draw();
    });

    // filter logic for announcement Table  search 
    $('.custom-search').on('keyup', function() {
      annTable.search(this.value).draw();
    });
  });
</script>