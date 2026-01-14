<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
    /*data-table*/
    div.dt-buttons {float: right;}
    td input[type="checkbox"] {cursor: pointer;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                <h4>Select search criteria:</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <button id="Reset_All" class="btn btn-xs custom_xs plain_red">Reset</button>
                <a href="<?php echo base_url('mis'); ?>" class="btn btn-xs custom_xs plain_red">Go Back</a>
                <!-- <a href="<?php echo base_url('travel-plan-detail-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Download Travel Plan</a> -->
                
                <!-- <a href="<?php //echo base_url('mis-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a> -->
                
            </div>
        </div>
        <div class="admin_form">
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Gender</label>
                    <select name="" id="Search_via_Gender" class="form-control Search_via" placeholder="Select Gender">
                        <option value="a" selected>All</option>
                        <option value="m">Male</option>
                        <option value="f">Female</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top:3px;margin-bottom:3px;">
                    <label>Sport</label>
                    <select name="" id="Search_via_Sports" class="form-control Search_via"
                        data-placeholder="Select Sport">
                        <option value=""></option>
                        <?php
                            foreach ($evnt_ary as $evnt_key => $evnt_name)
                            {
                                echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                            }
                            ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Designation</label>
                    <select name="" id="Search_via_EventSports" class="form-control Search_via"  data-placeholder="Select Designation">
                        <option value="" selected="">All</option>
                        <option value="go">GO</option>
                        <option value="ngo">NGO</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Tournament Category</label>
                    <select name="" id="Search_via_Event" class="form-control Search_via" multiple="" data-placeholder="Select Tournament Category" disabled=""></select>
                </div>
                <?php if (false){ ?>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Player Name</label>
                    <input type="text" name="" id="Search_via_Name" class="form-control" placeholder="Name of Player" />
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>State/CPO</label>
                    <input id="Search_via_StateCPO" style="display:none;" />
                </div>
                <?php } ?>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>State/CPO</label>
                    <select name="" id="Search_via_StateCPO" class="form-control Search_via" multiple="" data-placeholder="Select State/CPO">
                        <option value="" selected>All</option>
                        <?php echo $scpo_html; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="page_card" style="margin-top: 30px;">
        <h4>Search result:</h4>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-info hide" id="Result_Table_loading"></div>
        </div>
        
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="custom_dtable">
                    <div class="srch_criteria">
                        <span id="srch_criteriaSports" style="display:none;">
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
                        <span id="srch_criteriaStateCPO" style="display:none;">
                            <div class="site_filters">
                                <label>State / CPO &nbsp;-&nbsp;</label>
                                <i class="SCtext"></i>
                            </div>
                        </span>
                        <span id="srch_criteriaGender" style="display:none;">
                            <div class="site_filters">
                                <label>Gender&nbsp;-&nbsp;</label>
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
    <div class="page_card" style="margin: 30px 0px 50px 0px;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="Qualify_InThis">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                        <h4>Select Qualifying criteria:</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                        <select name="" id="Qualify_Players_g" class="form-control input-xs" data-placeholder="Select Gender" style="margin:5px;">
                            <option value=""></option>
                            <option value="1">Male</option>
                            <option value="2">Female</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" >
                        <!-- <label>Sport</label> -->
                        <select name="" id="Qualify_Players_s" class="form-control Search_via"
                            data-placeholder="Select Sport">
                            <option value=""></option>
                            <?php
                                foreach ($evnt_ary as $evnt_key => $evnt_name)
                                {
                                    echo '<option value="'.$evnt_key.'">'.ucfirst($evnt_name).'</option>';
                                }
                                ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                        <select name="" id="Qualify_Players_tm" class="form-control input-xs" data-placeholder="Select Designation" style="margin:5px;">
                            <option value=""></option>
                            <option value="go">GO</option>
                            <option value="ngo">NGO</option>
                            <option value="all">All</option>
                        </select>
                    </div>
                   <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6" style="margin-top:3px;margin-bottom:3px;">
                       <select name="" id="Qualify_Players_tm_ct" class="form-control input-xs" data-placeholder="Select Tournament Category" style="margin:5px;"></select>
                   </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6 text-center">
                        <label style="cursor:pointer;margin:5px;font-size:15px;font-weight:normal;">
                            <input type="checkbox" class="QlfyAll"> Select All Players
                        </label>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6 custom_dtable">
                        <button class="btns btn-sm btn-primarys dt-button" id="Qualify_Players" disabled style="margin:5px;">Qualify for Event</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:20px;">
                <span style="margin:5px;">
                    <span>NOTE: </span>
                    <span style="font-weight:normal;">
                        In order to Qualify Players, <b>Gender</b> and <b>Tournament</b> are mandatory to select.
                    </span>
                </span>
            </div>
        </div>
    </div>
</div>