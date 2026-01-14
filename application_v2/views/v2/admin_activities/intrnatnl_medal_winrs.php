<div class="medal-container">
  <div class="medal-header">Medal Winner </div>
  <div class="page_card">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="row">
          <ul class="tab-btn">
            <li class="active"><a data-toggle="tab" href="#events">Events</a></li>
            <li><a data-toggle="tab" href="#player"> Players</a></li>
          </ul>
          <div class="tab-content">
            <div id="events" class="tab-pane fade in active">
              <div class="event_text">
                <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12" style="padding-top:5px">
                  <div class="event">Events</div>
                  <p class="info">To add events, click on Add Event button</p>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 ">
                  <button type="submit" class="btn addEvent_btn pull-right" data-toggle="modal"
                    data-target="#myModal">Add Event</button>
                </div>
              </div>
              <!-- search box -->
              <div class="search-container">
                <div class="search-box">
                  <div class="row">
                    <div class="col-lg-9 col-xs-6">
                      <img src="assets/v2/images/search.png" class="search-icon" alt="search"
                        style="width: 15px; height: 15px; color:#4B5563; ">
                      <input type="text" class="form-control search" id="event_search" placeholder="Search" />
                    </div>
                    <div class="col-lg-3 col-xs-6">
                      <select class="form-control drop pull-right" id="el_filterYear">
                        <option value="" selected>Select Session</option>
                        <?php foreach ($session_years as $session) { ?>
                          <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- - table event list -->
              <div class="table-responsive">
                <table id="tblEventList" class="table table-striped">
                  <thead class="table-header">
                    <tr>
                      <th>Sr. No.</th>
                      <th>Event Name</th>
                      <th>Session Year</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
              <!-- table end event list -->

              <!-- Modal for add event -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content addModal">
                    <form id="eventForm" method="post" action="your_backend_url">
                      <div class="modal-header">
                        <div class="modal-title" id="myModalLabel">Add Event</div>
                      </div>
                      <div class="modal-body">
                        <div class="form-group">
                          <label>Session Year <span class="required-star">*</span></label>
                          <select class="form-control" name="session_year" required>
                            <option value="" selected>Select Session</option>
                            <?php foreach ($session_years as $session) { ?>
                              <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                            <?php } ?>
                          </select>
                        </div>

                        <div class="form-group">
                          <label>Event Name <span class="required-star">*</span></label>
                          <input type="text" class="form-control" name="event_name" placeholder="Enter event name"
                            required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn mdl-close-btn" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-light btn-save">Save</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <!--edit Modal -->
              <div class="modal fade" id="editEventModal" tabindex="-1" role="dialog"
                aria-labelledby="editEvenModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content addModal">
                    <form id="editEventForm" method="post" action="your_backend_url">
                      <div class="modal-header">
                        <div class="modal-title" id="editEventModalLabel">Edit Event</div>
                      </div>
                      <div class="modal-body">
                        <div class="form-group">
                          <label>Session Year <span class="required-star">*</span></label>
                          <select class="form-control" name="session_year" id="session_year" required>
                            <option value="" selected>Select Session</option>
                            <?php foreach ($session_years as $session) { ?>
                              <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div>
                          <label>Event Name<span class="required-star">*</span></label>
                          <input type="text" class="form-control" name="event_name" id="event_name"
                            placeholder="Enter event name" required>
                        </div>
                      </div>
                      <input type="hidden" name="id" id="event_id">
                      <div class="modal-footer">
                        <button type="button" class="btn mdl-close-btn" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-light btn-save">Update</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            </div> <!-- end Events Page -->

            <!--Start players page  -->
            <div id="player" class="tab-pane fade">
              <div class="event_text">
                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12" style="padding-top:5px">
                  <div class="event">Players</div>
                  <p class="info">To add medal winners, click on Add Player button</p>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                  <button type="submit" class="btn addEvent_btn pull-right" data-toggle="modal"
                    data-target="#addplayerModal">Add Player</button>
                </div>
              </div>
              <!-- SEARCH BOX -->
              <div class="search-container">
                <div class="search-box">
                  <div class="row">
                    <div class="col-lg-4  col-xs-12">
                      <img src="assets/v2/images/search.png" class="search-icon" alt="search"
                        style="width: 15px; height: 15px; color:#4B5563; ">
                      <input type="text" class="form-control search" id="player_search" placeholder="Search" />
                    </div>
                    <div class=" col-lg-2 col-xs-6">
                      <select class="form-control player_drop" name="fmw_session_year" id="fmw_session_year">
                        <option value="" selected>Select Session</option>
                        <?php foreach ($session_years as $session) { ?>
                          <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-lg-2 col-xs-6">
                      <select class="form-control player_drop" name="fmw_event" id="fmw_event">
                        <option value="">Select Event</option>
                      </select>
                    </div>

                    <div class="col-lg-2 col-xs-6">
                      <select class="form-control player_drop" name="fmw_sport" id="fmw_sport">
                        <option selected value="">Select Sport</option>
                        <?php foreach ($ref_sports as $sport) { ?>
                          <option value="<?= $sport->sport_id; ?>"><?= $sport->sport_view_name; ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-lg-2 col-xs-6">
                     <select class="form-control player_drop" id="download_option">
                      <option value="">Download</option>
                      <option value="0">Copy</option>
                      <option value="1">CSV</option>
                      <option value="2">Excel</option>
                      <option value="3">PDF</option>
                      <option value="4">Print</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- -players table -->
              <div class="table-responsive">
                <table id="medalWinnerTable" class="table table-striped">
                  <thead class="table-header">
                    <tr>
                      <th>Sr. No.</th>
                      <th>Image</th>
                      <th>Name</th>
                      <th>Sport</th>
                      <th>Medals</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>

              <!-- player modal -->
              <div class="modal fade" id="addplayerModal" tabindex="-1" role="dialog"
                aria-labelledby="addplayerModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content addModal">
                    <form id="medalWinnerForm" method="post" action="your_backend_url" enctype="multipart/form-data">
                      <div class="modal-header">
                        <div class="modal-title" id="addplayerModal">Add Player</div>
                      </div>
                      <div class="modal-body">
                        <div style="margin-bottom:13px">
                          <label>Player Name<span class="required-star">*</span></label>
                          <input type="text" name="player_name" class="form-control" id="player_name" placeholder="Enter player name"
                            required>
                        </div>
                        <div class="form-group">
                          <label>Upload Image <span class="required-star">*</span></label>
                          <div style="display: flex; align-items: center; gap: 20px;">
                            <div style="width: 60px; height: 60px;">
                              <img src="assets/v2/images/placeholder_img.png" alt="Img" width="60" height="60">
                            </div>
                            <div style="flex: 1;">
                              <div class="upload-wrapper">
                                <label for="image" class="upload-label ">Browse</label>
                                <span id="file-name" class="file-info">No File Chosen</span>
                              </div>
                              <input type="file" id="image" name="player_image" accept="image/*"
                                style="margin-top: 4px;" />
                              <p class="upload-text">File Supported: PNG, JPG & JPEG max 2MB</p>
                            </div>
                          </div>
                        </div>
                        <div class="row" style="margin-bottom:13px">
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Session Year <span class="required-star">*</span></label>
                              <select class="form-control drop" name="mw_session_year" id="mw_session_year" required>
                                <option value="" selected>Select Session</option>
                                <?php foreach ($session_years as $session) { ?>
                                  <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Event<span class="required-star">*</span></label>
                              <select class="form-control" id="mw_event_id" name="mw_event_id" required>
                                <option selected value="">Select Event</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Sport<span class="required-star">*</span></label>
                              <select class="form-control" name="sport_id" required>
                                <option selected value="">Select Sport</option>
                                <?php foreach ($ref_sports as $sport) { ?>
                                  <option value="<?= $sport->sport_id; ?>"><?= $sport->sport_view_name; ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>State/cpo <span class="required-star">*</span></label>
                              <select class="form-control" name="state_cpo_id" required>
                                <option selected value="">Select state/cpo</option>
                                <?php foreach ($cpo_list as $statecpo) { ?>
                                  <option value="<?php echo $statecpo->user_id; ?>"><?php echo $statecpo->state_cpo_name; ?>
                                  </option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="numDropdown">
                          <h5>Medals</h5>
                          <div class="row">
                            <div class="col-xs-4">
                              <label>Gold <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/gold_medal.png" width="18" height="18" alt="Gold Medal">
                                </span>
                                <input type="number" name="gold" class="form-control medl" aria-label="Gold Medal"
                                  min="0" max="99" maxlength="2" value="0" required>
                              </div>
                            </div>
                            <div class="col-xs-4">
                              <label>Silver <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/silver_medal.png" width="18" height="18"
                                    alt="Silver Medal">
                                </span>
                                <input type="number" name="silver" class="form-control medl" aria-label="silver Medal"
                                  min="0" max="99" maxlength="2"  value="0" required>
                              </div>
                            </div>
                            <div class="col-xs-4">
                              <label>Bronze <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/brown_medal.png" width="18" height="18" alt="Brown Medal">
                                </span>
                                <input type="number" name="bronze" class="form-control medl" aria-label="Brown Medal"
                                  min="0" max="99" maxlength="2"  value="0" required>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn  mdl-close-btn" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-light btn-save">Save</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <!-- edit player modal -->
              <div class="modal fade" id="editplayerModal" tabindex="-1" role="dialog"
                aria-labelledby="editplayerModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content addModal">
                    <form id="editMedalWinnerForm" method="post" action="your_backend_url" enctype="multipart/form-data">
                      <div class="modal-header">
                        <div class="modal-title" id="editplayerModal">Edit Player</div>
                      </div>
                      <div class="modal-body">
                        <div style="margin-bottom:13px">
                          <label>Player Name<span class="required-star">*</span></label>
                          <input type="text" class="form-control" id="edit_payer_name" name="player_name" placeholder="Enter player name">
                        </div>
                        <div class="form-group">
                          <label>Upload Image <span class="required-star">*</span></label>
                          <div style="display: flex; align-items: center; gap: 20px;">
                            <div style="width: 60px; height: 60px;">
                              <img src="assets/v2/images/placeholder_img.png" alt="Img" width="60" height="60">
                            </div>
                            <div style="flex: 1;">
                              <div class="upload-wrapper">
                                <label for="edit_image" class="upload-label ">Browse</label>
                                <span id="edit-file-name" class="file-info">No File Chosen</span>
                              </div>
                              <input type="file" id="edit_image" name="player_image" accept="image/*" style="margin-top: 4px;" />
                              <p class="upload-text">File Supported: PNG, JPG & JPEG max 2MB</p>
                            </div>
                          </div>
                        </div>
                        <div class="row" style="margin-bottom:13px">
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Session Year <span class="required-star">*</span></label>
                              <select class="form-control" id="edit_session_year" name="session_year">
                                <option value="" selected>Select Session</option>
                                <?php foreach ($session_years as $session) { ?>
                                  <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Event<span class="required-star">*</span></label>
                              <select class="form-control" id="edit_event_id" name="event_id">
                                <option selected>Select Event</option>

                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Sport<span class="required-star">*</span></label>
                              <select class="form-control" id="edit_sport_id" name="sport_id">
                                <option selected value="">Select Sport</option>
                                <?php foreach ($ref_sports as $sport) { ?>
                                  <option value="<?= $sport->sport_id; ?>"><?= $sport->sport_view_name; ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>State/CPO<span class="required-star">*</span></label>
                              <select class="form-control" id="edit_cpo_id" name="cpo_id">
                                <?php foreach ($cpo_list as $statecpo) { ?>
                                  <option value="<?php echo $statecpo->user_id; ?>"><?php echo $statecpo->state_cpo_name; ?>
                                  </option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="numDropdown">
                          <h5>Medals</h5>
                          <div class="row">
                            <div class="col-xs-4">
                              <label>Gold <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/gold_medal.png" width="18" height="18" alt="Gold Medal">
                                </span>
                                <input type="number" class="form-control medl" id="gold" aria-label="Gold Medal" name="gold" min="0" max="99" maxlength="2"  value="0">
                              </div>
                            </div>
                            <div class="col-xs-4">
                              <label>Silver <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/silver_medal.png" width="18" height="18" alt="Silver Medal">
                                </span>
                                <input type="number" class="form-control medl" id="silver" name="silver" aria-label="silver Medal" min="0" max="99" maxlength="2" value="0">
                              </div>
                            </div>
                            <div class="col-xs-4">
                              <label>Bronze <span class="required-star">*</span></label>
                              <div class="input-group">
                                <span class="input-group-addon">
                                  <img src="assets/v2/images/brown_medal.png" width="18" height="18" alt="Brown Medal">
                                </span>
                                <input type="number" class="form-control medl" id="bronze" name="bronze" aria-label="Brown Medal" min="0" max="99" maxlength="2"  value="0">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <input type="hidden" name="id" id="edit_id">
                      <div class="modal-footer">
                        <button type="button" class="btn  mdl-close-btn" id="player_madel_edit" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-light btn-save">Update</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div> <!-- for tab content -->

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function() {

    const BASE = "<?php echo base_url(); ?>";

    const eventListTable = $('#tblEventList').DataTable({
      ajax: {
        url: BASE + 'event-list-data',
        dataSrc: 'data',
        method: "POST",
        data: function(d) {
          d.session_year = $('#el_filterYear').val();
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
          data: 'event_name',
          orderable: false
        },
        {
          data: 'session_year',
          orderable: false
        },
        {
          data: 'id',
          orderable: false,
          render: id => `
          <button class="btn btn-xs"  data-toggle="modal" id="editBtn"  data-target="#editEventModal" data-id="${id}"><img src="assets/v2/images/pencil_edit.png" alt="edit" style="width: 18px; height: 18px; color:#4B5563; display: block;"></button>
          <button class="btn btn-xs btn-delete event_delete" data-id="${id}"><img src="assets/v2/images/delete_icon.png" alt="delete" style="width:18px; height:18px;"></button>`
        }
      ],
      searching: true,
      dom: 'lrtip',
      lengthChange: false

    });

    $('#el_filterYear').on('change', function() {
      eventListTable.ajax.reload();
    });

    $("#eventForm").on("submit", function(e) {
      e.preventDefault();
      $.ajax({
        type: "POST",
        url: BASE + 'add-event',
        data: $(this).serialize(),
        dataType: "json",
        success: function(response) {
          
          if (response.status === "success") {
            Swal("Event added successfully!");
            eventListTable.ajax.reload();
            $("#myModal").modal("hide");
            $("#eventForm")[0].reset();

          } else {
            Swal(response.msg || "Something went wrong!");
          }
        },
        error: function() {
          Swal("Server error. Please try again.");
        }
      });
    });

    $(document).on("click", "#editBtn", function() {
      var id = $(this).data("id");

      $.ajax({
        url: BASE + "get-single-event",
        type: "POST",
        data: {
          id: id
        },
        dataType: "json",
        success: function(response) {
          if (response) {
            $("#event_id").val(response.id);
            $("#session_year").val(response.session_year);
            $("#event_name").val(response.event_name);

            $("#editModal").modal("show");
          } else {
            Swal("Event not found!");
          }
        },
        error: function() {
          Swal("Error fetching event data.");
        }
      });
    });

    $("#editEventForm").on("submit", function(e) {
      e.preventDefault();

      $.ajax({
        url: BASE + "update-event",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function(response) {
          if (response.status === "success") {
            Swal("Event updated successfully!");
            $("#editEventModal").modal("hide");
            eventListTable.ajax.reload();
          } else {
            Swal(response.message || "Update failed!");
          }
        },
        error: function() {
          Swal("Server error, please try again.");
        }
      });
    });

    $(document).on("click", ".event_delete", function() {
      var id = $(this).data("id");

      Swal.fire({
        title: "Are you sure?",
        text: "This event will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
      }).then((result) => {
        
        if (result.value) {
          alert('ebfeawf')
          $.ajax({
            url: BASE + "delete-event",
            type: "POST",
            data: { id: id },
            dataType: "json",
            success: function(response) {
              if (response) {
                eventListTable.ajax.reload();
                Swal.fire("Deleted!", "Event deleted successfully!", "success");
              } else {
                Swal.fire("Not Found", "Event not found!", "error");
              }
            },
            error: function() {
              Swal.fire("Error", "Something went wrong!", "error");
            }
          });
        }
      });
    });

    $(".mdl-close-btn").on("click", function () {
      $("#eventForm")[0].reset();
    });

    // Modal hide hone par bhi form reset ho jaye (extra safety)
    $('#myModal').on('hidden.bs.modal', function () {
      $("#eventForm")[0].reset();
    });

    /* ---------------------------- medal winner data --------------------------- */
    $('#player_name,#edit_payer_name').on('keypress', function (e) {
        let char = String.fromCharCode(e.which);
        // sirf A-Z, a-z aur space allow karega
        if (!/^[A-Za-z\s]$/.test(char)) {
            e.preventDefault();
        }
    });
    
    $('#image').on('change', function() {
      var fileName = this.files[0]?.name || 'No File Chosen';
      $('#file-name').text(fileName);
    });

    const medalWinnerTable = $('#medalWinnerTable').DataTable({  
      ajax: {
        url: BASE + 'medal-winner-data',
        dataSrc: 'data',
        method: "POST",
        data: function(d) {
          d.session_year = $('#fmw_session_year').val();
          d.event_id = $('#fmw_event').val();
          d.sport_id = $('#fmw_sport').val();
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
          data: null,
          render: function(data, type, row) {
            let imgPath = "media/medal_winner/" + row.image_name;

            return `<img src="${imgPath}" alt="player" width="50" height="50" class="img-circle">`;
          },
          title: "Player Image",
          orderable: false
        },
        {
          data: 'player_name',
          orderable: false
        },
        {
          data: 'sport_name',
          orderable: false
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return `<span class="golds">
                      <img src="assets/v2/images/gold_medal.png" width="18px" height="18px" class=""><span class="digit">${row.gold}</span>
                    </span>

                    <span class="golds">
                      <img src="assets/v2/images/silver_medal.png" width="18px" height="18px" class=""><span class="digit">${row.silver}</span>
                    </span>

                    <span class="golds">
                      <img src="assets/v2/images/brown_medal.png" width="18px" height="18px" class=""><span class="digit">${row.bronze}</span>
                    </span>`
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            let isChecked = row.status == 1 ? "checked" : "";
            return `
              <label class="switch">
                <input type="checkbox" class="toggle-status" id="update_status"  data-id="${row.id}" ${isChecked}>
                <span class="slider round"></span>
              </label>
            `;
          }
        },
        {
          data: 'id',
          orderable: false,
          render: id => `
          <button class="btn btn-xs"  data-toggle="modal" id="medal_winner_edit"  data-target="#editEventModal" data-id="${id}"><img src="assets/v2/images/pencil_edit.png" alt="edit" style="width: 18px; height: 18px; color:#4B5563; display: block;"></button>
          <button class="btn btn-xs btn-delete medal_winner_delete" id="medal_winner_delete" data-id="${id}"><img src="assets/v2/images/delete_icon.png" alt="Download" style="width: 18px; height: 18px; color:#4B5563; display: block;" /></button>
        `
        }
      ],
      buttons: [
        {
          extend: 'copy',
          exportOptions: { columns: [0,1,2,3,4] }
        },
        {
          extend: 'csv',
          exportOptions: { columns: [0,1,2,3,4] }
        },
        {
          extend: 'excel',
          exportOptions: { columns: [0,1,2,3,4] }
        },
        {
          extend: 'pdf',
          exportOptions: { columns: [0,1,2,3,4] }
        },
        {
          extend: 'print',
          exportOptions: { columns: [0,1,2,3,4] }
        }
      ],  
      searching: true,
      dom: 'lrtip',
      lengthChange: false,
      autoWidth: false
    });

    //hide datatable button
    medalWinnerTable.buttons().container().hide();

    $('#download_option').on('change', function () {
      let val = $(this).val();
      if (val !== "") {
        medalWinnerTable.button(val).trigger(); 
        $(this).val(""); // reset to default "Download"
      }
    });

    $('#fmw_session_year, #fmw_event,#fmw_sport').on('change', function() {
      medalWinnerTable.ajax.reload();
    });

    $('#mw_session_year').on('change', function() {
      const selectedYear = $(this).val();
      loadEventList(selectedYear);
    });

    $('#fmw_session_year').on('change', function() {
      const selectedYear = $(this).val();
      loadEventListForFilter(selectedYear);
    });

    function loadEventList(sessionYear) {
      $.ajax({
        url: BASE + "get-events-by-sesion-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.data;
          const $eventDropdown = $('#mw_event_id');
          let options = `<option value="" selected>Select Event</option>`;

          if (eventList && eventList.length > 0) {
            eventList.forEach(event => {
              options += `<option value="${event.id}">${event.event_name}</option>`;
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

    function loadEventListForFilter(sessionYear) {
      $.ajax({
        url: BASE + "get-events-by-sesion-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.data;
          const $eventDropdown = $('#fmw_event');
          let options = `<option value="" selected>Select Event</option>`;

          if (eventList && eventList.length > 0) {
            eventList.forEach(event => {
              options += `<option value="${event.id}">${event.event_name}</option>`;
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

    $("#medalWinnerForm").on("submit", function(e) {
      e.preventDefault();
      let valid = true;
      let msg = "";

      // Player name check
      let playerName = $("input[name='player_name']").val().trim();
      if (playerName === "") {
        valid = false;
        msg += "Player Name is required.\n";
      } else if (!/^[A-Za-z\s]+$/.test(playerName)) {
        valid = false;
        msg += "Player Name should contain only letters and spaces.\n";
      }

      // File check
      let fileInput = $("#image")[0];
      if (!fileInput || fileInput.files.length === 0) {
        valid = false;
        msg += "Player image is required.\n";
      } else {
        let file = fileInput.files[0];
        let fileSize = file.size / 1024 / 1024; // in MB
        let fileType = file.type; // 👈 yaha define kiya

        // Size validation
        if (fileSize > 2) {
          valid = false;
          msg += "Player image must be less than 2MB.\n";
        }

        // Type validation
        let allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/svg+xml"];
        if ($.inArray(fileType, allowedTypes) === -1) {
          valid = false;
          msg += "Only JPG, JPEG, PNG, and SVG images are allowed.\n";
        }
      }

      // Session Year
      if ($("#mw_session_year").val() === "") {
        valid = false;
        msg += "Session Year is required.\n";
      }

      // Event
      if ($("#mw_event_id").val() === "") {
        valid = false;
        msg += "Event selection is required.\n";
      }

      // Sport
      if ($("select[name='sport_id']").val() === "") {
        valid = false;
        msg += "Sport selection is required.\n";
      }

      // CPO
      if ($("select[name='state_cpo_id']").val() === "") {
        valid = false;
        msg += "State/CPO selection is required.\n";
      }

      // Medals check (Gold, Silver, Bronze must be >= 0)
      ["gold", "silver", "bronze"].forEach(function(field) {
        let val = parseInt($("input[name='" + field + "']").val());
        if (isNaN(val) || val < 0) {
          valid = false;
          msg += field.charAt(0).toUpperCase() + field.slice(1) + " must be 0 or greater.\n";
        }
      });

      if (!valid) {
        Swal.fire("Validation Error", msg, "warning");
        return;
      }

      let $form = $(this);
      let $submitBtn = $form.find(".btn-save");

      if ($submitBtn.prop("disabled")) {
        return;
      }

      $submitBtn.prop("disabled", true).text("Saving...");

      let formData = new FormData(this);
      $.ajax({
        url: BASE + "add-medal-winner",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(response) {
          if (response.status === "success") {
            medalWinnerTable.ajax.reload();
            Swal("Player added successfully!");
            $("#addplayerModal").modal("hide");
            $("#medalWinnerForm")[0].reset();

            //remove file dedails
            $("#image").val(""); 
            $("#file-name").text("No File Chosen"); 
            $(".form-group img").attr("src", "assets/v2/images/placeholder_img.png"); 
          } else {
            Swal(response.msg || "Save failed!");
          }
          $submitBtn.prop("disabled", false).text("Save");
        },
        error: function() {
          Swal("Server error, please try again.");
          $submitBtn.prop("disabled", false).text("Save");
        }
      });
    });

    $(document).on("click", ".medal_winner_delete", function() {
        var id = $(this).data("id");

      Swal.fire({
        title: "Are you sure?",
        text: "This event will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
      }).then((result) => {
        if (result.value) {

          $.ajax({
            url: BASE + "delete-medal-winner",
            type: "POST",
            data: {
              id: id
            },
            dataType: "json",
            success: function(response) {
              if (response) {
                medalWinnerTable.ajax.reload();
                Swal("Player delete successfully!");
              } else {
                Swal("Event not found!");
              }
            },
            error: function() {
              Swal("Error fetching event data.");
            }
          });
        }
      });
    });

    $(document).on('change', '#update_status', function() {
      const checkbox = $(this);
      const msgId = checkbox.data('id');
      const newStatus = checkbox.is(':checked') ? 1 : 0;

      $.ajax({
        url: BASE + 'medal-winner-status-update',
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

    $(document).on('click','#medal_winner_edit', function(){
      var id = $(this).data("id");

      $.ajax({
        url: BASE + "get-single-medal-winner-data",
        type: "POST",
        data: {
          id: id
        },
        dataType: "json",
        success: function(response) {
          if (response) {
            eventListForEdit(response.session_year);

            $("#edit_id").val(response.id);
            $('#edit-file-name').text(response.image_original_name);
            $("#edit_payer_name").val(response.player_name);
            $("#edit_session_year").val(response.session_year);
            $("#edit_sport_id").val(response.sport_id);
            $("#edit_cpo_id").val(response.state_cpo_id);
            $("#gold").val(response.gold);
            $("#silver").val(response.silver);
            $("#bronze").val(response.bronze);

            setTimeout(() => {
               $("#edit_event_id").val(response.event_id);
            }, 2000);
            

            $("#editplayerModal").modal("show");
          } else {
            Swal("Event not found!");
          }
        },
        error: function() {
          Swal("Error fetching event data.");
        }
      });
    })

    $('#edit_session_year').on('change', function() {
      const selectedYear = $(this).val();
      eventListForEdit(selectedYear);
    });

    function eventListForEdit(sessionYear) {
      $.ajax({
        url: BASE + "get-events-by-sesion-year",
        method: "POST",
        dataType: "json",
        data: {
          session_year: sessionYear,
          month: '',
        },
        success: function(response) {
          const eventList = response.data;
          const $eventDropdown = $('#edit_event_id');
          let options = `<option value="" selected>Select Event</option>`;

          if (eventList && eventList.length > 0) {
            eventList.forEach(event => {
              options += `<option value="${event.id}">${event.event_name}</option>`;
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

    $(document).on("change", "#edit_image", function () {
      if (this.files && this.files.length > 0) {
        $('#edit-file-name').text('');
          $("#edit-file-name").text(this.files[0].name);
      } else {
          $("#edit-file-name").text("No File Chosen");
      }
    });

    $("#editMedalWinnerForm").on("submit", function(e) {
      e.preventDefault();
       let valid = true;
      let msg = "";

      // Player name check
      let editPlayerName = $("#edit_payer_name").val().trim();
      if (editPlayerName === "") {
        valid = false;
        msg += "Player Name is required.\n";
      } else if (!/^[A-Za-z\s]+$/.test(editPlayerName)) {
        valid = false;
        msg += "Player Name should contain only letters and spaces.\n";
      }

      // Session Year
      if ($("#edit_session_year").val() === "") {
        valid = false;
        msg += "Session Year is required.\n";
      }

      // File size & type check (optional field)
      let fileInput = $("#edit_image")[0];
      if (fileInput && fileInput.files.length > 0) {
        let file = fileInput.files[0];
        let fileSize = file.size / 1024 / 1024;
        let fileType = file.type;

        if (fileSize > 2) {
          valid = false;
          msg += "Player image must be less than 2MB.\n";
        }

        // Allowed types
        let allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/svg+xml"];
        if ($.inArray(fileType, allowedTypes) === -1) {
          valid = false;
          msg += "Only JPG, JPEG, PNG, and SVG images are allowed.\n";
        }
      }
      
      // Event
      if ($("#edit_event_id").val() === "") {
        valid = false;
        msg += "Event selection is required.\n";
      }

      // Sport
      if ($("#edit_sport_id").val() === "") {
        valid = false;
        msg += "Sport selection is required.\n";
      }

      // CPO
      if ($("#edit_cpo_id").val() === "") {
        valid = false;
        msg += "State/CPO selection is required.\n";
      }

      // Medals check (Gold, Silver, Bronze must be >= 0)
      ["gold", "silver", "bronze"].forEach(function(field) {
        let val = parseInt($("input[name='" + field + "']").val());
        if (isNaN(val) || val < 0) {
          valid = false;
          msg += field.charAt(0).toUpperCase() + field.slice(1) + " must be 0 or greater.\n";
        }
      });

      if (!valid) {
        Swal.fire("Validation Error", msg, "warning");
        return;
      }

      let $form = $(this);
      let $submitBtn = $form.find(".btn-save");

      if ($submitBtn.prop("disabled")) {
        return;
      }

      $submitBtn.prop("disabled", true).text("Updating...");
     
      let formData = new FormData(this);
      $.ajax({
        url: BASE + "update-medal-winner",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(response) {
          if (response.status === "success") {
            medalWinnerTable.ajax.reload();
            Swal("Player updated successfully!");
            $("#editplayerModal").modal("hide");

            $(".modal-backdrop").remove();
            $("body").removeClass("modal-open");
            $("body").css("padding-right", ""); 
            $submitBtn.prop("disabled", false).text("Update");
          } else {
            Swal(response.message || "Save failed!");
            $submitBtn.prop("disabled", false).text("Update");
          }
        },
        error: function() {
          Swal("Server error, please try again.");
          $submitBtn.prop("disabled", false).text("Update");
        }
      });
    });

    $('#player_madel_edit').click(function () {
      closeEditModalFix();
    });

    $(window).on('click', function (e) {
      if ($(e.target).hasClass('modal-backdrop')) {
        closeEditModalFix();
        $("#editplayerModal").modal("hide");
      }
    });

    // Common function backdrop remove 
    function closeEditModalFix() {
      $(".modal-backdrop").remove();
      $("body").removeClass("modal-open");
      $("body").css("padding-right", "");
    }

    // filter logic for Notification Table search 
    $('#event_search').on('keyup', function() {
      eventListTable.search(this.value).draw();
    });

    // filter logic for announcement Table  search 
    $('#player_search').on('keyup', function() {
      medalWinnerTable.search(this.value).draw();
    });

    $('#editplayerModal').on('hidden.bs.modal', function () {
      $(".modal-backdrop").remove();
      $("body").removeClass("modal-open");
      $("body").css("padding-right", "");
    });

    // Close/Cancel button click pe form reset + file reset
    $(".mdl-close-btn").on("click", function () {
      let form = $("#medalWinnerForm")[0];
      form.reset();

      // File input reset
      $("#image").val(""); 
      $("#file-name").text("No File Chosen"); 
      $(".form-group img").attr("src", "assets/v2/images/placeholder_img.png");
    });
  });
</script>