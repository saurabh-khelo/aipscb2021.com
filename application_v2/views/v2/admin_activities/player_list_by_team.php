<div class="team_representation_container">
    <!-- Heading -->
    <div class="team_rep_header"><?= $player_count['state_cpo_name'];?></div>

    <!-- Stat Cards -->
    <div class="stat-card-container">
        <div class="stat-pods">
            <div class="stat-card">
                <span>Total Athletes</span>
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
        <div class="search-title">Athletes for <?= $player_count['state_cpo_name'];?></div>

        <div class="filter-row">
            <select id="filterGender">
                <option value="">Select Gender</option>
                <option value="1">Male</option>
                <option value="2">Female</option>
            </select>

            <select id="filterSport">
                <option value="">Select Sport</option>
                <?php foreach($ref_sports as $sport){?>
                    <option value="<?= $sport->sport_id;?>"><?= $sport->sport_view_name;?></option>
                <?php } ?>
            </select>

            <select id="filterSession">
                <option value="">Select Session</option>
                <?php foreach($session_years as $key=>$session){?>
                    <option value="<?= $session->sessionYearDb;?>" <?= $key==0? 'selected': '';?>><?= $session->sessionYear;?></option>
                <?php } ?>
            </select>

            <select id="filterEvent">
                <option value="">Select Event</option>
            </select>
            
        </div>

        <div style="overflow-x: auto; width: 100%; border-radius: 12px;">
            <table id="cpotable" class="athlete-table"
                style="border-collapse: separate; border-spacing: 0; border-radius: 12px; width: 100%; table-layout: fixed;">
                <thead
                    style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff; text-align-last: center;">
                    <tr>
                        <th style="width: 20px;">Sr.no</th>
                        <th>Name</th>
                        <th>Sport</th>
                        <th>Event</th>
                        <th>Gender</th>
                        <th>Rank</th>
                    </tr>
                </thead>
                <tbody ></tbody>
            </table>
        </div>
        <div class="pagination-container">
            <div style="width: 140px; display: flex; justify-content: space-between; align-items: center;">
                Page
                <select id="pageSelect"
                    style="padding: 8px 12px; border-radius: 32px; border: 1px solid #D1D5DB"></select>
                of <span id="totalPages">1</span>
            </div>
            <div class="pagination" id="paginationButtons"></div>
            <div></div>
        </div>
    </div>
</div>
<input type="hidden" id="cpo_id" value="<?= $cpo_id;?>">

<script>
    $(document).ready(function () {
        const BASE = "<?php echo base_url(); ?>";

        const selectedYear=$('#filterSport').val()
        loadEventList(selectedYear);

        $('#filterSession').change(function() {
            const selectedYear = $(this).val();
            $('#filterEvent').val('');
            loadEventList(selectedYear);
        });

        const cpoTabel = $('#cpotable').DataTable({

            ajax: {
                url: BASE + 'cpo-player-list',
                dataSrc: 'data',
                method: "POST",
                data: function (d) {
                    d.cpo_id = $('#cpo_id').val();
                    d.gender = $('#filterGender').val();
                    d.session = $('#filterSession').val();
                    d.sport_id = $('#filterSport').val();
                    d.event_id =$('#filterEvent').val();
                }
            },
            columns: [{
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    },
                    title: "S.No",
                    orderable: false
                },
                {
                    data: 'player_name'
                },
                {
                    data: 'sport_details'
                },
                {
                    data: 'player_event'
                },
                {
                    data: 'player_gender',
                },
                {
                    data: 'player_rank',
                }
            ],
            searching: false,
            lengthChange: false
            
        });

        // notifTable.ajax.reload();
        $('#filterGender, #filterSession,#filterSport,#filterEvent').on('change', function() {
            cpoTabel.ajax.reload();
        });

        function loadEventList(sessionYear, selectedMonth) {
            $.ajax({
                url: BASE + "get-events-by-year",
                method: "POST",
                data: { 
                    session_year: sessionYear,
                    month: selectedMonth
                },
                success: function(response) {
                    const eventList = response.events;
                    const eventListEl = $('#filterEvent');
                    let html = '<option value="" selected>Select Event</option>';

                    if (eventList && eventList.length > 0) {
                        eventList.forEach((event) => {
                            html += `<option value="${event.event_id}">${event.event_name}</option>`;
                        });
                        eventListEl.html(html);

                    } else {
                        eventListEl.html(`<p class="text-muted">No events available for this session.</p>`);
                        swal('No events available for this session');
                    }
                },
                error: function() {
                    swal('No events available for this session');
                }
            });
        }
    });
</script>