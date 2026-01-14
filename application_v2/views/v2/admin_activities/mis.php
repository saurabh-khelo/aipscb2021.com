<div class="registration-container">
    <!-- Heading -->
    <div class="registration-header">Nomination</div>

    <!-- Stat Cards + Year Dropdown -->
    <div class="stat-card-container" style="padding: 30px;">
        <div class="stat-pods">
            <div class="stat-card" style="padding: 12px;">
            <span>Total Participated</span>
            <div class="value" style="margin-top:8px"><span class="icon-blue" style="padding: 6px 7px"><i class="fa-solid fa-people-group" style="color: #0140B5;"></i></span><?= $player_count['total_participated']?></div>
            </div>
            <div class="stat-card" style="padding: 12px;">
            <span>Total Submitted</span>
            <div class="value" style="margin-top:8px"><span class="icon-green" style="padding: 6px 7px"><i class="fa-solid fa-user-check" style="color: #00D507;"></i></span><?= $player_count['total_submitted']?></div>
            </div>
            <div class="stat-card" style="padding: 12px;">
            <span>Total Pending</span>
            <div class="value" style="margin-top:8px"><span class="icon-red" style="padding: 6px 7px"><i class='fas fa-user-edit' style="color: #FB6330;"></i></span><?= $player_count['total_pending']?></div>
            </div>
        </div>
    </div>

    <!-- Search Event -->
    <div class="search-section" style="padding: 30px;">
        <div class="search-title">Search Event</div>
        <div class="event-select-wrapper">
            <select id="selectYear">
                <option value="" disabled selected>Select Year</option>
                <?php foreach($session_years as $session){?>
                    <option value="<?php echo $session->sessionYear; ?>"><?php echo $session->sessionYear; ?></option>
                <?php } ?>
            </select>
            <select id="selectEvent">
                <option value="" disabled selected>Select Event</option>
            </select>
        </div>
    </div>
</div>

<script>
    // const eventsByYear = {
    //     2024: <?= json_encode(aipscb_events_list_2024()) ?>,
    //     2023: <?= json_encode(aipscb_events_list_2023()) ?>,
    //     2022: <?= json_encode(aipscb_events_list_2022()) ?>,
    //     2021: <?= json_encode(aipscb_events_list_2021()) ?>,
    //     2019: <?= json_encode(aipscb_events_list_2019()) ?>,
    //     2018: <?= json_encode(aipscb_events_list_2018()) ?>
    // };

    // function filterEventsByYear(year) {
    //     const eventSelect = document.getElementById("selectEvent");
    //     eventSelect.innerHTML = `<option value="" disabled selected>Select Event</option>`;
    //     const events = eventsByYear[year];
    //     if (events && events.length > 0) {
    //         events.forEach(event => {
    //             const option = document.createElement("option");
    //             option.value = event.event_slug;
    //             option.textContent = event.event_name;
    //             eventSelect.appendChild(option);
    //         });
    //     }
    // }

    // function goToEvent(slug) {
    //     if (slug) {
    //         window.location.href = `<?= base_url('mis_section?event=') ?>${slug}`;
    //     }
    // }

const BASE_URL = "<?= base_url(); ?>";
$(document).ready(function() {
    $('#selectYear').change(function() {
        const selectedYear = $(this).val();
        loadEventList(selectedYear);
    });

    function loadEventList(sessionYear, selectedMonth) {
        $.ajax({
            url: BASE_URL + "get-events-by-year",
            method: "POST",
            data: { 
                session_year: sessionYear,
                month: selectedMonth
            },
            success: function(response) {
                const eventList = response.events;
                const eventListEl = $('#selectEvent');
                let html = '<option value="" selected>Select Event</option>';

                if (eventList && eventList.length > 0) {
                    eventList.forEach((event) => {
                        html += `<option value="${event.event_slug}">${event.event_name}</option>`;
                    });
                    eventListEl.html(html);

                    //Add redirect on change
                    eventListEl.off('change').on('change', function () {
                        const slug = $(this).val();
                        if (slug) {
                            window.location.href = `${BASE_URL}mis_section?event=${slug}`;
                        }
                    });

                } else {
                    eventListEl.html(`<option value="">No events available for this session</option>`);
                   swal('No events available for this session');
                }
            },
            error: function() {
                 swal('No events available for this session');
            }
        });
    }

     $(window).on('pageshow', function () {
        $('#selectYear').val('');

        // Clear event list dropdown completely
        const $selectEvent = $('#selectEvent');
        $selectEvent.empty(); // remove all options
        $selectEvent.append('<option value="" selected>Select Event</option>')
    });

})
</script>
