<style>
    .toggle_column label, .toggle_column .cb_srch_colmn_togggle {cursor: pointer;}
</style>
<div id="doc_Ready_Not" class="container text-center m-t30">Loading...</div>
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
     <div class="mis-main-container" style="padding: 30px;">
        <!-- <div class="search-section" style="padding: 30px;">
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
        <div class="mis-eventprint-download-section">
                <h5 class="mb-0"><?php $headTitle = explode("|",$title); echo $headTitle[1];?></h5>

                <!-- <div class="mis-print-dropdown">
                    <button type="button" class="custom-button-print">Print</button>

                    <div class="custom-dropdown">
                        <button class="custom-action-button" id="downloadBtn">
                            Download <span class="dropdown-icon"><img src="assets/v2/images/dropdownwhite.svg" class="action-dropdown"></span>
                        </button>
                        <ul class="dropdown-menu" id="downloadMenu">
                            <li onclick="downloadFile('pdf')">PDF</li>
                            <li onclick="downloadFile('excel')">Excel</li>
                            <li onclick="downloadFile('csv')">CSV</li>
                        </ul>
                    </div>
                </div> -->
        </div>

        <div class="doc_Ready" style="display:none;">
            <div class="page_header m-t30">
                <h4 class="">Horse Championship</h4>
                <span>
                    <a href="<?php echo base_url('mis_section?event='.ce_event_slug()); ?>" class="btn btn-sm btn_text_white plain_red">
                        <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                        <span>Go Back</span>
                    </a>
                </span>
            </div>

            <div class="  m-t30">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                        <h4 class="mis-custom-h4">Select search criteria:</h4>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right mis-reset-goback-button-container mis-margin-bottom-reset-back">
                        <button id="Reset_All" class="btn btn-sm btn_text_white mis-all-section-background-color">
                            <i class="fa fa-undo icon_p_rt5" aria-hidden="true"></i>
                            Reset
                        </button>
                    </div>
                </div>
                <div class="admin_form">
                    <div class="row">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                            <label>Gender</label>
                            <select id="Search_via_Gender" class="form-control Search_via" placeholder="Select Gender">
                                <option value="a" selected>All</option>
                                <option value="m">Male</option>
                                <option value="f">Female</option>
                            </select>
                        </div>
                        <!-- <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                            <label>Event</label>
                            <select id="Search_via_EventSports" class="form-control Search_via" data-placeholder="Select Event" multiple="">
                                <?php
                                //foreach ($evnt_ary as $evnt_key => $evnt_name)
                                //{
                                    //echo '<option value="'.$evnt_key.'">'.$evnt_name.'</option>';
                            // }
                                ?>
                            </select>
                        </div> -->
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                            <label>State/CPO</label>
                            <select id="Search_via_StateCPO" class="form-control Search_via" multiple="" data-placeholder="Select State/CPO">
                                <option value="" selected>All</option>
                                <?php echo $scpo_html; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="  m-t30">
                <h4 class="mis-custom-h4">Search result:</h4>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-info hide" id="Result_Table_loading"></div>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="custom_dtable">
                            <div class="srch_criteria">
                                <span id="srch_criteriaGender" style="display:none;">
                                    <div class="site_filters">
                                        <label>Gender&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                                <!-- <span id="srch_criteriaEventSports" style="display:none;">
                                    <div class="site_filters">
                                        <label>Event&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                                <span id="srch_criteriaEventCategory" style="display:none;">
                                    <div class="site_filters">
                                        <label>Sub Event&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span> -->
                                <span id="srch_criteriaStateCPO" style="display:none;">
                                    <div class="site_filters">
                                        <label>State / CPO &nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                            </div>
                            <div class="toggle_column m-b-t10">
                                <b>Show/Hide Column: </b>
                                <ul class="list-inline">
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="2" checked="" id="optinosCheckbox1">
                                            <label for="optinosCheckbox1">Horse Handler Name & Rank</label>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="3" checked="" id="optinosCheckbox2">
                                            <label for="optinosCheckbox2">Date of Birth</label>
                                        </span>
                                    </li>
                                    <!-- <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="4" checked="" id="optinosCheckbox3">
                                            <label for="optinosCheckbox3">Tournament Participated</label>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="5" checked="" id="optinosCheckbox4">
                                            <label for="optinosCheckbox4">Tournament Qualified</label>
                                        </span>
                                    </li> -->
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="4" checked="" id="optinosCheckbox3">
                                            <label for="optinosCheckbox5">Organization Name</label>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="5" checked="" id="optinosCheckbox6">
                                            <label for="optinosCheckbox6">Gender</label>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="custom_checkbox">
                                            <input type="checkbox" class="toggle_column_cb" data-column="6" checked="" id="optinosCheckbox7">
                                            <label for="optinosCheckbox7">Status</label>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div id="Result_Table_InThis">
                                please select at least one option
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-b-t50">
                <div class="  m-t30" id="Qualify_InThis">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <span class="mis-table-footer-section-text" id="text_Note">
                                <span style="color: #FF3C3C;">NOTE: </span> 
                                <span style="color: #6B7280;">In order to Qualify participant for Event, please select an 
                                <b>Event</b> in 
                                <b>Search Criteria</b></span>
                            </span>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row" style="margin-top: 10px;margin-bottom: 10px;" id="box_QlfyAll">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <span class="custom_checkbox">
                                        <input type="checkbox" class="QlfyAll">
                                        <label>Select All</label>
                                    </span>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;margin-bottom: 10px;" id="box_Qualify_Players">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 custom_dtable">
                                    <button class="btns btn-sm btn-primarys dt-button" id="Qualify_Players" disabled style="margin:5px;">Qualify for Event</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>