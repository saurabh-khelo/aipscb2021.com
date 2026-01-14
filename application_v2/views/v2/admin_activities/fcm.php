<div class="page_container-fcm">
  <div class="container">
    <div class="prsrls_container" style="max-width: 100%;margin-bottom: 30px;display:inline-block;">
      <h4 class="text">Create New Notification</h4>
      <div class="row">
        <div class="col-lg-5 col-md-5  col-sm-6 col-xs-12 mb-4 pull-right">
          <div class="page_card">
            <h4 style="color: #6f42c1;font-size:18px;font-weight:500; line-height:120%;">Guidelines for Sending Push Notifications</h4>
            <div class="upload_instructions">
              <p class="send-text">To send notifications on the android app to the all AIPSCB sport users who have installed the app, please follow given below steps:</p>
              <ul class="list-unstyled">
                <li>
                  Enter a Notification Title that Represents heading of the Notification. <br />
                  <span style="color:#000; font-weight:bold">An ideal Notification Title should not exceed 30 characters.</span>
                </li>
                <li>
                  Enter Notification Message. <br />
                  <span style="color:#000;font-weight:bold">An ideal Notification Message should not exceed 100 characters.</span>
                </li>
                <li>Enter a complete URL of an Image if you want to show Image along with Notification to the users.</li>
                <li>Enter a Complete URL of a page which you want to be open when a user clicks on the Notification.</li>
              </ul>
            </div>
          </div>
        </div>
        <!-- form section -->
        <div class="col-lg-7 col-md-7  col-sm-6 col-sm-6 col-xs-12 pull-left">
          <div class="page_card">
            <a href="<?php echo base_url('communication') ?>">
              <button class="back-btn">
                <img src="assets\v2\images\arrow.svg" alt="Back" class="icon" />
                <span class="btn-text">Back</span>
              </button>
            </a>
            <div class="admin_form">
              <form role="form" name="notf_form" id="notf_form">
                <div class="form-group">
                  <label>Title <span class="required-star">*</span></label>
                  <input type="text" class="form-control clr" id="notf_title" name="param1" placeholder="Enter Notification Title">
                  <span id="error_param1" class="form_er_msg"></span>
                </div>

                <div class="form-group">
                  <label>Message <span class="required-star">*</span></label>
                  <textarea class="form-control clr resize_non" id="notf_msg" name="param2" placeholder="Enter Notification Message" rows="5"></textarea>
                  <span id="error_param2" class="form_er_msg"></span>
                </div>

                <div class="form-group">
                  <label>Session Year <span class="required-star">*</span></label>
                  <select class="form-select" aria-label="Default select example" id="session_year">
                    <option selected>Select Year</option>
                    <?php foreach ($session_years as $session) { ?>
                      <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                    <?php } ?>
                  </select>
                   <span id="error_session_year" class="form_er_msg"></span>
                </div>

                <div class="form-group">
                  <label>Event List<span class="required-star">*</span> </label>
                  <select class="form-select" name="event_id" aria-label="Default select example" id="eventList">
                    <option selected>Select Event</option>
                  </select>
                  <span id="error_event_id" class="form_er_msg"></span>
                </div>

                <div class="form-group">
                  <label> Upload Image URL</label>
                  <input type="url" class="form-control clr" id="notf_img" name="param3" />
                  <span id="error_param3" class="form_er_msg d-block mt-1"></span>
                </div>

                <input type="hidden" name="param4" value="param4_1" />
                <div class="form-group">
                  <label>Upload URL</label>
                  <input type="url" class="form-control clr" id="url" name="param5" />
                  <span id="error_param5" class="form_er_msg d-block mt-1"></span>
                </div>

                <div class="form-group custom-group">
                  <div class="middle">
                    <label>Schedule for Later</label>
                    <label><input type="radio" name="param7" value="yes" onclick="toggleSchedule(true)" />
                      <span>Yes</span></label>
                    <label> <input type="radio" name="param7" value="no" onclick="toggleSchedule(false)" checked />
                      <span>No</span></label>
                  </div>
                </div>

                <div class="schedule-box" id="scheduleBox">
                  <label>Select Date & Time</label>
                  <div class="schedule-fields">
                    <input type="date" placeholder="DD/MM/YYYY" />
                    <input type="time" placeholder="--:-- --" />
                  </div>
                </div>

                <div class="snd_notf_btn">
                  <button class="btn btn-custom-close ">Close</button>
                  <button class="btn  btn-custom-save">Save</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // JavaScript to update file name
  // document.getElementById('image').addEventListener('change', function() {
  //   const fileName = this.files[0] ? this.files[0].name : 'No File Chosen';
  //   document.getElementById('file-name').textContent = fileName;
  // });

  // function toggleSchedule(show) {
  //   const box = document.getElementById("scheduleBox");
  //   box.style.display = show ? "block" : "none";
  // }

  $(document).ready(function() {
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

    // On page back/refresh, reset dropdowns
    $(window).on('pageshow', function() {
      $('#selectYear').val('');
      const $selectEvent = $('#selectEvent');
      $selectEvent.empty().append('<option value="" disabled selected>Select Event</option>');
    });
  });
</script>