<style>
    .toggle_column label, .toggle_column .cb_srch_colmn_togggle {cursor: pointer;}
</style>
<div id="doc_Ready_Not" class="container text-center m-t30">Loading...</div>

<div class="container doc_Ready" style="display:none;">
    <div class="page_header m-t30">
        <h4 class="">Horse Championship</h4>
        <span>
            <a href="<?php echo base_url('mis_section?event='.ce_event_slug()); ?>" class="btn btn-sm btn_text_white plain_red">
                <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                <span>Go Back</span>
            </a>
        </span>
    </div>

    <div class="page_card m-t30">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                <h4>Select search criteria:</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <button id="Reset_All" class="btn btn-sm btn_text_white plain_red">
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
    <div class="page_card m-t30">
        <h4>Search result:</h4>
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
        <div class="page_card m-t30" id="Qualify_InThis">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <span style="font-weight:normal;" id="text_Note">
                        <b>NOTE: </b> 
                        In order to Qualify participant for Event, please select an 
                        <b>Event</b> in 
                        <b>Search Criteria</b>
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