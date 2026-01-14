<div class="registration-container">
    <!-- Heading -->
    <div class="registration-header">Registration Details</div>

    <!-- Stat Cards + Year Dropdown -->
    <div class="stat-card-container">
        <div class="filter-block">
            <div class="year-dropdown">
                <select id="sessionYearDropdown">
                    <?php foreach($session_years as $index=>$session) { ?>
                        <option value="<?= $session->sessionYear ?>" <?= ($index === 0) ? 'selected' : '' ?>><?= $session->sessionYear ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="stat-pods">
            <div class="stat-card">
                <span>Total Events</span>
                <div class="value" id="total"><span class="icon-blue"><img src="assets/v2/images/calendarreg.svg"></span></div>
            </div>
            <div class="stat-card">
                <span>Completed Registration</span>
                <div class="value" id="complete"><span class="icon-green"><img src="assets/v2/images/usercheck.svg"></span></div>
            </div>
            <div class="stat-card">
                <span>Incomplete Registration</span>
                <div class="value" id="other"><span class="icon-red"><img src="assets/v2/images/userblock.svg"></span></div>
            </div>
        </div>
    </div>

    <!-- Search Event -->
    <div class="search-section">
        <div class="search-title">Search Event</div>
        <div class="event-select-wrapper">
            <select id="selectYear">
                <option value="" disabled selected>Select Year</option>
                <?php foreach($session_years as $session) { ?>
                    <option value="<?= $session->sessionYear ?>"><?= $session->sessionYear ?></option>
                <?php } ?>
            </select>

            <select id="selectEvent">
                <option value="" disabled selected>Select Event</option>
            </select>
        </div>
    </div>
</div>

<script>
const BASE_URL = "<?= base_url(); ?>";
const CSRF_NAME = "<?= $this->security->get_csrf_token_name(); ?>";
const CSRF_HASH = "<?= $this->security->get_csrf_hash(); ?>";

$(document).ready(function () {
    /* -------- Unified year selection (if you want to keep both in sync) ------- */
    $('#yearDropdown, #selectYear').on('change', function () {
        const selectedYear = $(this).val();
        $('#yearDropdown, #selectYear').val(selectedYear); // sync both dropdowns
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
                [CSRF_NAME]: CSRF_HASH
            },
            success: function (response) {
                const eventList = response.events;
                const $eventDropdown = $('#selectEvent');
                let options = `<option value="" disabled selected>Select Event</option>`;

                if (eventList && eventList.length > 0) {
                    eventList.forEach(event => {
                        options += `<option value="${event.event_slug}">${event.event_name}</option>`;
                    });
                    $eventDropdown.html(options);
                } else {
                    $eventDropdown.html('<option value="">No events available</option>');
                    Swal.fire('No events found for this year');
                }

                // Redirect on event select
                $eventDropdown.off('change').on('change', function () {
                    const slug = $(this).val();
                    if (slug) {
                        window.location.href = `${BASE_URL}registration-detail-section?event=${slug}`;
                    }
                });
            },
            error: function () {
                Swal.fire('Something went wrong while fetching events.');
            }
        });
    }
});
</script>