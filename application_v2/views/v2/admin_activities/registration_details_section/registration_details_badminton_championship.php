<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<div class="registration-container">

    <!-- Heading -->
    <div class="registration-header hideOnPrint">Registration Details</div>

    <!-- Stat Cards + Year Dropdown -->
    <div class="stat-card-container hideOnPrint">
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
    <div class="search-section1">
        <!-- <div class="search-section">
            <div class="search-title">Search Event</div>
        <div class="event-select-wrapper">
            <select id="selectYear" onchange="filterEventsByYear(this.value)">
                <option value="" disabled selected>Select Year</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
                <option value="2021">2021</option>
                <option value="2019">2019</option>
                <option value="2018">2018</option>
            </select>
            <select id="selectEvent" onchange="goToEvent(this.value)">
                <option value="" disabled selected>Select Event</option>
            </select>
        </div>
        </div> -->

        <div id="doc_Ready_Not" class="container text-center">Loading...</div>
        <div class="container mt15 doc_Ready" style="display:none;">
            <div class="page_card">
                <div class="row">
                    <div>
                        <?php
                        function setstr($class = '', $user_id = 0, $sport_id = 0, $gender_id, $val = '', $gender = NULL, $sport_name)
                        {
                            if ($class != 'class="emptea"') {
                                $s = '<a class="hideOnPrint" href="' . base_url('registration-detail-cpo-section?event=' . ce_event_slug() . '&user=' . $user_id . '&sport=' . $sport_id . '&gender=' . $gender_id . '&sport_name=' . $sport_name) . '">';
                                $e = '</a>';
                                $a = '<span class="showOnPrint">';
                                $b = '</span>';
                            } else {
                                $s = '<span class="hideOnPrint">';
                                $e = '</span>';
                                $a = '<span class="showOnPrint">';
                                $b = '</span>';
                            }

                            if ($gender == NULL) {
                                if ($val < 1) {
                                    return $val;
                                } else {
                                    return $s . $val . $e . $a . $val . $b;
                                }
                            } else {
                                if ($val < 1) {
                                    return $val . ' <span style="font-size:11px">(' . ucwords($gender) . ')</span>';
                                } else {
                                    return $s . $val . $e . $a . $val . $b . ' <span style="font-size:11px">(' . ucwords($gender) . ')</span>';
                                }
                            }
                        }
                        ?>
                        <div class="Prnt-page" id="tableDivInCenter">
                            <div class="back-btn hideOnPrint">
                                <button onclick="document.location='/aipscb2021.com/registration-detail'"
                                    class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Back
                                </button>
                            </div>

                            <div class="boton_imprimir hideOnPrint">
                                <div>
                                    <p class="event-name"><?= get_event_details_info_by_event_id($event_id); ?></p>
                                </div>
                                <!-- <button type="button" class="imprimir">Print</button>
                                <a href="<?php echo base_url('registration-detail-section'); ?>" class="imprimir_gb"> Go Back</a>
                                <a href="<?php echo base_url('registration-detail-report-section?event=' . $_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a> -->
                                <div class="table-btns">
                                    <button type="button" class="imprimir" style="padding: 8px 16px;
                                    background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%);
                                    border-radius: 8px;
                                    font-weight: 500;
                                    font-size: 16px;
                                    line-height: 150%;
                                    letter-spacing: 0%;
                                    text-align: center;
                                    color: #fff;
                                    border: none;">Print</button>
                                    <!-- Download Dropdown Button -->
                                    <!-- <div class="custom-dropdown">
                                        <button class="custom-action-button" id="downloadBtn">
                                        Download <span class="dropdown-icon"><img src="assets/v2/images/dropdownwhite.svg" class="action-dropdown"></span>
                                        </button>
                                        <ul class="dropdown-menu" id="downloadMenu">
                                            <li onclick="downloadFile('pdf')">PDF</li>
                                            <li onclick="downloadFile('excel')">Excel</li>
                                            <li onclick="downloadFile('csv')">CSV</li>
                                        </ul>
                                    </div> -->
                                    <a href="<?php echo base_url('registration-detail-report-section?event=' . $_GET['event']); ?>"
                                        class="btn btn-xs custom_xs plain_red hideOnPrint" style="padding: 8px 16px;
                                        background: #FF3C3C0D;
                                        border-radius: 8px;
                                        border: 1px solid #ED171A1A !important;
                                        font-weight: 500;
                                        font-size: 16px;
                                        line-height: 150%;
                                        letter-spacing: 0%;
                                        text-align: center;
                                        color: #ED171A;
                                        border: none;">Team Manager list</a>
                                </div>
                            </div>
                            <div class="Printheader">
                                <h4>
                                    <?= get_event_details_info_by_event_id($event_id); ?>
                                </h4>
                            </div>



                            <?php
                            function safeEntry($array, $key)
                            {
                                return isset($array[$key]) ? $array[$key] : 0;
                            }

                            function safeNested($array, $keys)
                            {
                                foreach ($keys as $key) {
                                    if (!isset($array[$key])) return 0;
                                    $array = $array[$key];
                                }
                                return $array;
                            }

                            $totals = [
                                'b_go_men' => 0,
                                'b_go_women' => 0,
                                'b_ngo_men' => 0,
                                'b_ngo_women' => 0,
                                'tt_go_men' => 0,
                                'tt_go_women' => 0,
                                'tt_ngo_men' => 0,
                                'tt_ngo_women' => 0,
                                'all_men' => 0,
                                'all_women' => 0,
                                'completed' => 0,
                                'incomplete' => 0,
                                'pending' => 0
                            ];
                            $I = 0;
                            ?>

                            <div style="overflow-x: auto;">
                                <table class="table table-bordered" style="border-collapse: separate; border-spacing: 0; border-radius: 12px;">
                                    <thead style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff; text-align-last: center;">
                                        <tr>
                                            <th rowspan="2" width="5%" style="border-top-left-radius: 12px;">Sr.No</th>
                                            <th rowspan="2" width="20%">State/CPO</th>
                                            <th colspan="4" width="55%" style="text-align:center;">Event Entry</th>
                                            <th rowspan="2" width="5%">Total</th>
                                            <th rowspan="2" width="10%" style="border:1px solid black">Status</th>
                                            <th rowspan="2" width="5%" class="hideOnPrint" style="border-top-right-radius: 12px;">
                                                Action</th>
                                        </tr>
                                        <tr>
                                            <th>GO's (Badminton)</th>
                                            <th>NGO's (Badminton)</th>
                                            <th>GO's (Table Tennis)</th>
                                            <th>NGO's (Table Tennis)</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 12px;">
                                        <?php foreach ($state_cpo as $key => $value) {
                                            $I++;
                                            $class = '';
                                            $statusLabel = '';

                                            $isFinal = isset($value['status']) && $value['status'] === 'final_submit';

                                            if (!isset($value['cpo_id']) || strlen(trim($value['cpo_id'])) === 0) {
                                                $class = 'class="emptea"';
                                                $statusLabel = 'Incomplete';
                                                $totals['incomplete']++;
                                            } elseif ($isFinal) {
                                                $class = 'class="greentea"';
                                                $statusLabel = 'Completed';
                                                $totals['completed']++;

                                                // Extract values
                                                $bgm = safeNested($value, ['entries', 'badminton', 'go_men']);
                                                $bgf = safeNested($value, ['entries', 'badminton', 'go_women']);
                                                $bnm = safeNested($value, ['entries', 'badminton', 'ngo_men']);
                                                $bnf = safeNested($value, ['entries', 'badminton', 'ngo_women']);
                                                $tgm = safeNested($value, ['entries', 'table_tennis', 'go_men']);
                                                $tgf = safeNested($value, ['entries', 'table_tennis', 'go_women']);
                                                $tnm = safeNested($value, ['entries', 'table_tennis', 'ngo_men']);
                                                $tnf = safeNested($value, ['entries', 'table_tennis', 'ngo_women']);

                                                $totals['b_go_men'] += $bgm;
                                                $totals['b_go_women'] += $bgf;
                                                $totals['b_ngo_men'] += $bnm;
                                                $totals['b_ngo_women'] += $bnf;
                                                $totals['tt_go_men'] += $tgm;
                                                $totals['tt_go_women'] += $tgf;
                                                $totals['tt_ngo_men'] += $tnm;
                                                $totals['tt_ngo_women'] += $tnf;

                                                $totals['all_men'] += safeEntry($value['entries'], 'all_men');
                                                $totals['all_women'] += safeEntry($value['entries'], 'all_women');
                                            } else {
                                                $statusLabel = 'Pending';
                                                $totals['pending']++;
                                            }
                                        ?>
                                            <tr <?= $class ?>>
                                                <td><?= $I ?></td>
                                                <td>
                                                    <a href="<?= base_url('registration-detail-players-section?event=' . ce_event_slug() . '&user_id=' . $value['user_id']) ?>"
                                                        class="hideOnPrint"><?= $value['name'] ?></a>
                                                    <span class="showOnPrint"><?= $value['name'] ?></span>
                                                </td>

                                                <?php if ($isFinal) { ?>
                                                    <td><?= setstr($class, $value['user_id'], 'go', '1', $bgm, 'm', 'Badminton') ?>
                                                        <?= setstr($class, $value['user_id'], 'go', '2', $bgf, 'f', 'Badminton') ?>
                                                    </td>
                                                    <td><?= setstr($class, $value['user_id'], 'ngo', '1', $bnm, 'm', 'Badminton') ?>
                                                        <?= setstr($class, $value['user_id'], 'ngo', '2', $bnf, 'f', 'Badminton') ?>
                                                    </td>
                                                    <td><?= setstr($class, $value['user_id'], 'go', '1', $tgm, 'm', 'Table Tennis') ?>
                                                        <?= setstr($class, $value['user_id'], 'go', '2', $tgf, 'f', 'Table Tennis') ?>
                                                    </td>
                                                    <td><?= setstr($class, $value['user_id'], 'ngo', '1', $tnm, 'm', 'Table Tennis') ?>
                                                        <?= setstr($class, $value['user_id'], 'ngo', '2', $tnf, 'f', 'Table Tennis') ?>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <?= safeEntry($value['entries'], 'all_men') + safeEntry($value['entries'], 'all_women') ?>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <div class="status-badge <?= strtolower($statusLabel) ?>"><span
                                                                class="status-dot"></span><?= $statusLabel ?></div>
                                                    </td>
                                                    <td class="hideOnPrint" style="text-align: -webkit-center;">
                                                        <div class="dropdown">
                                                            <button class="custom-action-button dropdown-toggle" type="button"
                                                                data-toggle="dropdown">
                                                                Action <img src="assets/v2/images/dropdownwhite.svg"
                                                                    class="action-dropdown">
                                                            </button>
                                                            <ul class="dropdown-menu pull-right">
                                                                <li><a href="javascript:void(0);" data-key="<?= $key ?>"
                                                                        class="orgdtl">Organization Details</a></li>
                                                                <?php if (isset($value['mail_sent']) && $value['mail_sent'] == 1): ?>
                                                                    <li><a
                                                                            href="<?= base_url('entryformpdf?event=' . ce_event_slug() . '&for=' . base64_encode($value['user_id'])) ?>">Download
                                                                            Entry Form</a></li>
                                                                <?php endif; ?>
                                                                <?php
                                                                $event_id = ce_event_id();
                                                                if (
                                                                    in_array($this->tank_auth->get_admin_access_role(), ['mas', 'eo']) &&
                                                                    $this->_db->get_event_if_tournament_active($event_id) == 1 &&
                                                                    $this->_db->get_qualify_player_count_in_tournament($event_id, $value['user_id']) == 0
                                                                ): ?>
                                                                    <li><a href="javascript:void(0);" data-key="<?= $key ?>"
                                                                            class="removeodtlfinalsubmit">Remove Final Submit</a>
                                                                    </li>
                                                                <?php endif; ?>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                <?php } else { ?>
                                                    <td colspan="4" style="text-align:center;">Registration details not
                                                        completed</td>
                                                    <td style="text-align: center;">0</td>
                                                    <td style="text-align: center;">
                                                        <div class="status-badge <?= strtolower($statusLabel) ?>"><span
                                                                class="status-dot"></span><?= $statusLabel ?></div>
                                                    </td>
                                                    <td style="text-align: center;"></td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tbody>
                                        <tr
                                            style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff;">
                                            <td colspan="2" style="border-bottom-left-radius: 12px;">Total</td>
                                            <td><?= $totals['b_go_men'] ?> (M) <?= $totals['b_go_women'] ?> (F)</td>
                                            <td><?= $totals['b_ngo_men'] ?> (M) <?= $totals['b_ngo_women'] ?> (F)</td>
                                            <td><?= $totals['tt_go_men'] ?> (M) <?= $totals['tt_go_women'] ?> (F)</td>
                                            <td><?= $totals['tt_ngo_men'] ?> (M) <?= $totals['tt_ngo_women'] ?> (F)</td>
                                            <td><?= $totals['all_men'] ?> (M) <?= $totals['all_women'] ?> (F)</td>
                                            <td colspan="1">
                                                <span style="display: inline-flex; gap: 10px;">
                                                    <span
                                                        style="background-color: #6EF7A0; width: 16px; height: 16px; border-radius: 50%;"></span>
                                                    <?= $totals['completed'] ?>
                                                    <span
                                                        style="background-color: #FF8486; width: 16px; height: 16px; border-radius: 50%;"></span>
                                                    <?= $totals['incomplete'] ?>
                                                    <span
                                                        style="background-color: #FFD298; width: 16px; height: 16px; border-radius: 50%;"></span>
                                                    <?= $totals['pending'] ?>
                                                </span>
                                            </td>
                                            <td style="border-bottom-right-radius: 12px;"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- <script>
        const eventsByYear = {
            2024: < ? = json_encode(aipscb_events_list_2024()) ? > ,
            2023: < ? = json_encode(aipscb_events_list_2023()) ? > ,
            2022: < ? = json_encode(aipscb_events_list_2022()) ? > ,
            2021: < ? = json_encode(aipscb_events_list_2021()) ? > ,
            2019: < ? = json_encode(aipscb_events_list_2019()) ? > ,
            2018: < ? = json_encode(aipscb_events_list_2018()) ? >
        };

        function filterEventsByYear(year) {
            const eventSelect = document.getElementById("selectEvent");
            eventSelect.innerHTML = `<option value="" disabled selected>Select Event</option>`;
            const events = eventsByYear[year];
            if (events && events.length > 0) {
                events.forEach(event => {
                    const option = document.createElement("option");
                    option.value = event.event_slug;
                    option.textContent = event.event_name;
                    eventSelect.appendChild(option);
                });
            }
        }

        function goToEvent(slug) {
            if (slug) {
                window.location.href = `<?= base_url('registration-detail-section?event=') ?>${slug}`;
            }
        }

        // Toggle dropdown
        document.getElementById("downloadBtn").addEventListener("click", function() {
            const menu = document.getElementById("downloadMenu");
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        });

        // Close dropdown if clicked outside
        document.addEventListener("click", function(event) {
            const dropdown = document.querySelector(".custom-dropdown");
            if (!dropdown.contains(event.target)) {
                document.getElementById("downloadMenu").style.display = "none";
            }
        });

        // Sample download action
        function downloadFile(type) {
            alert("Downloading " + type.toUpperCase());
            // Replace with actual logic to export/download file
            // Example:
            // window.location.href = `download.php?type=${type}`;
        }
    </script> -->