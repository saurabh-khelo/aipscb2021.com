<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 0px;}
    /*data-table*/
    div.dt-buttons {float: right;}
    td input[type="checkbox"] {cursor: pointer;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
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
        
        <div class="mt15 doc_Ready" style="display:none;">
            <div class=" ">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                        <h4 class="mis-custom-h4">Select search criteria:</h4>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right mis-reset-goback-button-container mis-margin-bottom-reset-back">
                        <button id="Reset_All" class="btn btn-xs custom_xs mis-all-section-background-color">Reset</button>
                        <a href="<?php echo base_url('mis'); ?>" class="btn btn-xs custom_xs mis-all-section-background-color">Go Back</a>
                        <!-- <a href="<?php echo base_url('event-wise-detail-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Event Wise Report</a> -->
                        <!-- <a href="<?php echo base_url('travel-plan-detail-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Download Travel Plan</a> -->
                    </div>
                </div>
                <div class="admin_form">
                    <div class="row">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                            <label>Gender</label>
                            <select name="" id="Search_via_Gender" class="form-control Search_via" placeholder="Select Gender">
                                <option value="a" selected>All</option>
                                <option value="m">Male</option>
                                <option value="f">Female</option>
                            </select>
                        </div>
                        <?php if($sports_search==true){ ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                                <label>Sport</label>
                                <select name="" id="Search_via_EventSports" class="form-control Search_via" data-placeholder="Select Sport">
                                    <option value=""></option>
                                    <?php
                                    foreach ($evnt_ary as $evnt_key => $evnt_name)
                                    {
                                        if($evnt_key=="athletics"){

                                            echo '<option value="track">Track</option>';
                                            echo '<option value="field">Field</option>';

                                        } else {
                                            echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                                <?php if($sport_pattern==2) { ?>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                                    <label>Tournament Category</label>
                                    <select name="" id="Search_via_Event" class="form-control Search_via" multiple="" data-placeholder="Select Tournament Category" disabled=""></select>
                                </div>
                                <?php } ?>
                        <?php } else { ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Tournament</label>
                                <select name="" id="Search_via_Event" class="form-control Search_via" multiple="" data-placeholder="Select Tournament">
                                    <option value="" selected="">All</option>
                                    <?php
                                    foreach ($evnt_ary as $evnt_key => $evnt_name)
                                    {
                                        echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php } ?>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                            <label>State/CPO</label>
                            <select name="" id="Search_via_StateCPO" class="form-control Search_via" multiple="" data-placeholder="Select State/CPO">
                                <option value="" selected>All</option>
                                <?php echo $scpo_html; ?>
                            </select>
                        </div>
                    </div>
                    <?php
                    if ($this->tank_auth->get_admin_access_role() == 'eo')
                    {
                        ?>
                        <div class="row" id="show_hide_leaderboard" style="display:none;">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 m-t15">
                                <div class="switch_panel">
                                    <ul class="list-inline">
                                        <li>
                                            <div class="switch_time">
                                                <span class="switch switch_label" data-chkbox="q_or_p">Show Qualified players to create Leader Board.</span>
                                                <span class="switch-time" data-chkbox="q_or_p"></span>
                                            </div>
                                            <div class="checkbox-group-switch m-t15">
                                                <label class="flpCrcleBox" for="q_or_p">
                                                    <input type="checkbox" id="q_or_p" >
                                                    <span class="switch"></span>
                                                    <span class="toggle"></span>
                                                </label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div> 
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class=" " style="margin-top: 30px;">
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
                                <span id="srch_criteriaEventSports" style="display:none;">
                                    <div class="site_filters">
                                        <label>Sport&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                                <span id="srch_criteriaEvent" style="display:none;">
                                    <div class="site_filters">
                                        <label>Tournament&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                                <span id="srch_criteriaEventCategory" style="display:none;">
                                    <div class="site_filters">
                                        <label>Category&nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                                <span id="srch_criteriaStateCPO" style="display:none;">
                                    <div class="site_filters">
                                        <label>State / CPO &nbsp;-&nbsp;</label>
                                        <i class="SCtext"></i>
                                    </div>
                                </span>
                            </div>
                            <div id="Result_Table_InThis">
                                please select at least one option
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class=" "  style="margin:30px 0px 50px 0px;">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="Qualify_InThis">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                                <h4 class="mis-custom-h4">Select Qualifying criteria:</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                                <select name="" id="Qualify_Players_g" class="form-control input-xs" data-placeholder="Select Gender" style="margin:5px;">
                                    <option value=""></option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>
                            <?php if($sports_search==true){ ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                                <select name="" id="Qualify_Players_tm" class="form-control input-xs" data-placeholder="Select Sport" style="margin:5px;">
                                    <option value=""></option>
                                    <?php
                                    foreach ($evnt_ary as $evnt_key => $evnt_name)
                                    {
                                        if($evnt_key=="athletics"){

                                            echo '<option value="track">Track</option>';
                                            echo '<option value="field">Field</option>';

                                        } else {
                                            echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php if($sport_pattern==2) { ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                                <select name="" id="Qualify_Players_tm_ct" class="form-control input-xs" data-placeholder="Select Tournament Category" style="margin:5px;"></select>
                            </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <select name="" id="Qualify_Players_tm" class="form-control input-xs" data-placeholder="Select Tournament" style="margin:5px;">
                                    <option value=""></option>
                                    <?php
                                    foreach ($evnt_ary as $evnt_key => $evnt_name)
                                    {
                                        echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php } ?>
                
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" id="Qualify_Players_tm_team_box" style="margin-top:3px;margin-bottom:3px;display: none;">
                                <select name="" id="Qualify_Players_tm_team" class="form-control input-xs" data-placeholder="Select Team" style="margin:5px;">
                                    <option value=""></option>
                                    <?php echo $scpo_html; ?>
                                </select>
                            </div>
                        
                        </div>
                        <div class="row" style="margin-top: 10px;margin-bottom: 10px;">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label style="cursor:pointer;margin:5px;font-size:13px;font-weight:normal;">
                                    <input type="checkbox" class="QlfyAll"> Select All Players
                                </label>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px;margin-bottom: 10px;">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 custom_dtable">
                                <button class="btns btn-sm btn-primarys dt-button" id="Qualify_Players" disabled style="margin:5px;">Qualify for Event</button>
                            </div>
                        </div>
                        <span style="margin:5px;" class="mis-table-footer-section-text">
                            <span style="color: #FF3C3C;">NOTE: </span>
                            <span style="color: #6B7280;">
                                In order to Qualify Players, 
                                please select.
                                <b>Gender</b> and 
                                <b>Tournament</b> <?php if($sports_search==true){ ?> and their <b>Category</b><?php } ?> 
                            </span>
                        </span>
                    </div>
                <!--  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:20px;">
                    
                    </div> -->
                </div>
                    <?php 
                    if ($this->tank_auth->get_admin_access_role() == 'eo') { ?>        
                    <div id="lb_forge" style="display: none;">
                        <h4 class="mis-custom-h4">Create Leader Board:</h4>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <span class="mis-table-footer-section-text">
                                    <b>NOTE: </b> Players with status Qualified/Participated in Event can be added in Leader Board
                                </span>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 m-t15">
                                <span class="custom_checkbox">
                                    <input type="checkbox" id="q_or_p_sall" disabled="">
                                    <label>Select All Players</label>
                                </span>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 custom_dtable m-t15">
                                <button class="btns btn-sm btn-primarys dt-button" id="create_lb" disabled>Create Leader Board</button>
                            </div>
                        
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>

</div>