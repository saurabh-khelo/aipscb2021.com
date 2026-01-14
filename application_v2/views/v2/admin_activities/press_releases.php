<div class="page_container">
  <div class="layout-row">
    <div class="form-section">
      <h4 class="txt-header">Create New Announcements</h4>
      <!-- Form Card -->
      <div class="form-card">
        <a href="<?php echo base_url('communication') ?>">
          <button class="back-btn">
            <img src="assets/v2/images/arrow.svg" alt="Back" class="icon" width="16" />
            <span class="btn-text">Back</span>
          </button>
        </a>

        <form role="form" name="notf_form" id="pressReleaseForm" enctype="multipart/form-data" >
          <div class="form-group">
            <label>Title <span class="required-star">*</span></label>
            <input type="text" class="ntf-title" id="notf_title" name="title" placeholder="Enter Notification Title">
          </div>

          <div class="form-group">
            <label>Upload PDF <span class="required-star">*</span></label>
            <div style="display: flex; align-items: center; gap: 20px;">
              <div style="width: 80px; height: 80px;">
                 <img src="assets/v2/images/pdf_Image.svg" alt="PDF" width="80" height="80">
              </div>
              <div style="flex: 1;">
                <div class="upload-wrapper">
                  <label for="image" class="upload-label ">Choose File</label>
                  <span id="file-name" class="file-info">No File Chosen</span>
                </div>
                <input type="file" id="image" name="file" accept="application/pdf" style="margin-top: 4px;" />
                <p class="upload-text" style="font-size: 13px;">Please upload square image, size less than 2MB.</p>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Session Year <span class="required-star">*</span></label>
            <select class="form-select" name="session_year" aria-label="Default select example" id="session_year">
              <option value="" selected>Select Year</option>
              <?php foreach ($session_years as $session) { ?>
                <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label>Event Name</label>
            <select class="form-select" name="event_id" aria-label="Default select example" id="eventList">
              <option value="" selected>Select Event</option>
            </select>
          </div>

          <div class="form-group">
            <div class="snd_notf_btn">
              <button class="btn btn-custom-close ">Close</button>
              <button class="btn  btn-custom-save">Save</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <!-- Guidelines Card -->
    <div class="guidelines-card">
      <h4 style="color: #6f42c1; font-size: 18px;line-height:120%; font-weight: 500;">Guidelines To Upload Announcements Documents</h4>
      <div class="upload_instructions">
        <ul class="list-unstyled">
          <li>Enter Title.</li>
          <li>Select a PDF File.</li>
          <li>Uploaded basic announcements will be displayed after enabling toggle. You can also hide it any time by disabling toggle.</li>
        </ul>
      </div>
    </div>

  </div>
</div>


<script>
  $(document).ready(function() {

    $('#image').on('change', function() {
      var fileName = this.files[0]?.name || 'No File Chosen';
      $('#file-name').text(fileName);
    });

    const BASE_URL = "<?php echo base_url(); ?>";
    $('#session_year').on('change', function() {
      const selectedYear = $(this).val();
      loadEventList(selectedYear);
    });

    function loadEventList(sessionYear) {
      $.ajax({
        url: BASE_URL + "get-events-by-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.events;
          const $eventDropdown = $('#eventList');
          let options = `<option value="" disabled selected>Select Event</option>`;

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

    $('#pressReleaseForm').on('submit', function(e) {
      e.preventDefault();

      var form = $('#pressReleaseForm')[0];
      var formData = new FormData(form);

      $.ajax({
        url: BASE_URL +'press-release?upload=true',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          try {
            var res = JSON.parse(response);
            if (res.status === 'success') {
             Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Data added successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = BASE_URL + 'communication';
                });
            } else if (res.status === 'error') {
            Swal(res.msg);
            } else if (res.status === 'logout') {
             Swal(res.msg);
            }
          } catch (err) {
            Swal('Unexpected error occurred</span>');
          }
        },
        error: function(xhr, status, error) {
         Swal('Error: ' + error + '</span>');
        }
      });
    });
    // On page back/refresh, reset dropdowns
    $(window).on('pageshow', function() {
      $('#selectYear').val('');
      const $selectEvent = $('#selectEvent');
      $selectEvent.empty().append('<option value="" disabled selected>Select Event</option>');
    });


  });
</script>