<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<div class="registration-container">

    <!-- Heading -->
    <div class="registration-header hideOnPrint ">Registration Details</div>
    <?php
    function setstr($class = '', $user_id = 0, $sport_id = 0, $gender_id, $val = '', $gender = NULL)
    {
        if ($class != 'class="emptea"') {
            $s = '<a class="hideOnPrint" href="' . base_url('registration-detail-cpo-section?event=' . ce_event_slug() . '&user=' . $user_id . '&sport=' . $sport_id . '&gender=' . $gender_id) . '">';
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
                return $val . ' <span style="font-size:11px">(' . ucwords($gender) . ')</span> ';
            } else {
                return $s . $val . $e . $a . $val . $b . ' <span style="font-size:11px">(' . ucwords($gender) . ')</span> ';
            }
        }
    }
    ?>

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

        <div id="doc_Ready_Not" class="container text-center hideOnPrint    ">Loading...</div>
        <div class="container mt15 doc_Ready" style="display:none;">
            <div class="page_card">
                <div class="row">
                    <div>
                        <div class="Prnt-page" id="tableDivInCenter">
                            <div class="back-btn hideOnPrint">
                                <button onclick="document.location='/aipscb2021.com/registration-detail'"
                                    class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Back
                                </button>
                            </div>

                            <div class="boton_imprimir">
                                <div>
                                    <p class="event-name"><?= get_event_details_info_by_event_id($event_id); ?></p>
                                </div>
                                <!-- <button type="button" class="imprimir">Print</button>
                        <a href="<?php echo base_url('registration-detail-section'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report-section?event=' . $_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a> -->
                                <div class="table-btns hideOnPrint">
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
                                        class="btn btn-xs custom_xs plain_red" style="padding: 8px 16px;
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
                            // Initialize total counters
                            $totals = [
                                'one_day_event_m' => 0,
                                'one_day_event_f' => 0,
                                'dressage_m' => 0,
                                'dressage_f' => 0,
                                'show_jumping_m' => 0,
                                'show_jumping_f' => 0,
                                'tent_pegging_m' => 0,
                                'tent_pegging_f' => 0,
                                'mounted_police_duty_meet_m' => 0,
                                'mounted_police_duty_meet_f' => 0,
                                'hacks_m' => 0,
                                'hacks_f' => 0,
                                'horses_m' => 0,
                                'horses_f' => 0,
                                'all_men' => 0,
                                'all_women' => 0,
                                'completed' => 0,
                                'incomplete' => 0,
                                'pending' => 0,
                            ];
                            $I = 0;
                            ?>

                            <div class="table-print-wrapper" style="overflow-x: auto; width: 100%; border-radius: 12px;">

                                <table class="table table-bordered"
                                    style="border-collapse: separate; border-spacing: 0; border-radius: 12px;">
                                    <thead
                                        style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff; font-weight: 500; font-size: 14px; text-align-last: center;">
                                        <tr>
                                            <th rowspan="2" style="border-top-left-radius: 12px;">Sr.No</th>
                                            <th rowspan="2">State/CPO</th>
                                            <th colspan="7" style="text-align:center;">Event Entry</th>
                                            <th rowspan="2">Status</th>
                                            <th rowspan="2" class="hideOnPrint" style="border-top-right-radius: 12px;">
                                                Action</th>
                                        </tr>
                                        <tr>
                                            <th>One Day Event</th>
                                            <th>Dressage</th>
                                            <th>Show Jumping</th>
                                            <th>Tent Pegging</th>
                                            <th>Mounted Police Duty Meet</th>
                                            <th>Hacks</th>
                                            <th>Horse Entry</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 12px; font-weight: 500;">
                                        <?php foreach ($state_cpo as $key => $value) {
                                            $I++;
                                            $class = '';
                                            $statusLabel = '';

                                            if (strlen(trim($value['cpo_id'])) == 0) {
                                                $class = 'class="emptea"';
                                                $statusLabel = 'Incomplete';
                                                $totals['incomplete']++;
                                            } elseif ($value['status'] == 'final_submit') {
                                                $class = 'class="greentea"';
                                                $statusLabel = 'Completed';
                                                $totals['completed']++;

                                                // Accumulate totals
                                                foreach (['one_day_event', 'dressage', 'show_jumping', 'tent_pegging', 'mounted_police_duty_meet', 'hacks', 'horses'] as $event) {
                                                    $totals[$event . '_m'] += (int)$value['entries'][$event]['men'];
                                                    $totals[$event . '_f'] += (int)$value['entries'][$event]['women'];
                                                }
                                                $totals['all_men'] += (int)$value['entries']['all']['men'];
                                                $totals['all_women'] += (int)$value['entries']['all']['women'];
                                            } else {
                                                $statusLabel = 'Pending';
                                                $totals['pending']++;
                                            }
                                        ?>
                                            <tr <?php echo $class; ?>>
                                                <td><?= $I ?></td>
                                                <td>
                                                    <a href="<?= base_url('registration-detail-players-section?event=' . ce_event_slug() . '&user_id=' . $value['user_id']) ?>"
                                                        class="hideOnPrint"><?= $value['name'] ?></a>
                                                    <span class="showOnPrint"><?= $value['name'] ?></span>
                                                </td>

                                                <?php if ($value['status'] == 'final_submit') { ?>
                                                    <?php foreach (['one_day_event', 'dressage', 'show_jumping', 'tent_pegging', 'mounted_police_duty_meet', 'hacks', 'horses'] as $event): ?>
                                                        <td>
                                                            <?= setstr($class, $value['user_id'], $event, '1', $value['entries'][$event]['men'], 'm'); ?>
                                                            <?= setstr($class, $value['user_id'], $event, '2', $value['entries'][$event]['women'], 'f'); ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                    <td style="text-align: center;">
                                                        <div class="status-badge <?= strtolower($statusLabel); ?>">
                                                            <span class="status-dot"></span><?= $statusLabel ?>
                                                        </div>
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
                                                                <?php if ($value['mail_sent'] == 1): ?>
                                                                    <li><a
                                                                            href="<?= base_url('entryformpdf?event=' . ce_event_slug() . '&for=' . base64_encode($value['user_id'])); ?>">Download
                                                                            Entry Form</a></li>
                                                                <?php endif; ?>
                                                                <?php
                                                                $event_id = ce_event_id();
                                                                if (
                                                                    in_array($this->tank_auth->get_admin_access_role(), ['mas', 'eo']) &&
                                                                    $this->_db->get_event_if_tournament_active($event_id) == 1 &&
                                                                    $this->_db->get_qualify_player_count_in_tournament($event_id, $value['user_id']) == 0
                                                                ) {
                                                                ?>
                                                                    <li><a href="javascript:void(0);" data-key="<?= $key ?>"
                                                                            class="removeodtlfinalsubmit">Remove Final Submit</a>
                                                                    </li>
                                                                <?php } ?>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                <?php } else { ?>
                                                    <td colspan="7" style="text-align:center;">Registration details not
                                                        completed</td>
                                                    <td style="text-align: center;">
                                                        <div class="status-badge <?= strtolower($statusLabel); ?>">
                                                            <span class="status-dot"></span><?= $statusLabel ?>
                                                        </div>
                                                    </td>
                                                    <td class="hideOnPrint"></td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tbody>
                                        <tr
                                            style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff; font-weight: 500; font-size: 14px;">
                                            <td colspan="2" style="border-bottom-left-radius: 12px;">Total</td>
                                            <?php foreach (['one_day_event', 'dressage', 'show_jumping', 'tent_pegging', 'mounted_police_duty_meet', 'hacks', 'horses'] as $event): ?>
                                                <td>
                                                    <?= $totals[$event . '_m'] ?> <span style="font-size: 11px;">(M)</span>
                                                    <?= $totals[$event . '_f'] ?> <span style="font-size: 11px;">(F)</span>
                                                </td>
                                            <?php endforeach; ?>
                                            <td>
                                                <span style="display: inline-flex; align-items: center; gap: 10px;">
                                                    <span
                                                        style="background-color: #6EF7A0; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                                    <?= $totals['completed'] ?>
                                                    <span
                                                        style="background-color: #FF8486; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                                    <?= $totals['incomplete'] ?>
                                                    <span
                                                        style="background-color: #FFD298; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                                    <?= $totals['pending'] ?>
                                                </span>
                                            </td>
                                            <td class="hideOnPrint" style="border-bottom-right-radius: 12px;"></td>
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