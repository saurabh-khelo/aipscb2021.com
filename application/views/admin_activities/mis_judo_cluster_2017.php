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
            </div>
        </div>
        <div class="admin_form">
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Sport</label>
                    <select name="" id="Search_via_Sport" class="form-control Search_via" placeholder="Select Sport">
                        <option value=""></option>
                        <option value="14">Gymnastics</option>
                        <option value="27">Taekwondo</option>
                        <option value="38">Judo</option>
                        <option value="41">Wushu</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Gender</label>
                    <select name="" id="Search_via_Gender" class="form-control Search_via" placeholder="Select Gender">
                        <option value="a" selected>All</option>
                        <option value="m">Male</option>
                        <option value="f">Female</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>Event</label>
                    <select name="" id="Search_via_Event" class="form-control Search_via" multiple="" placeholder="Select Event"></select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>State/CPO</label>
                    <select name="" id="Search_via_StateCPO" class="form-control Search_via" multiple="" placeholder="Select State/CPO">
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
                                <label>Event&nbsp;-&nbsp;</label>
                                <i class="SCtext"></i>
                            </div>
                        </span>
                        <span id="srch_criteriaStateCPO" style="display:none;">
                            <div class="site_filters">
                                <label>State / CPO&nbsp;-&nbsp;</label>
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
        <h4>Qualify Players:</h4>
        <div class="row">
            <div class="col-lg-12" id="Qualify_InThis">
                <div style="margin: 5px;">
                    <label style="cursor: pointer;"><input type="checkbox" class="QlfyAll" style="cursor: pointer;"> Select All Players</label>
                </div>
                <div style="margin: 5px;" class="custom_dtable">
                    <button class="btns btn-xs btn-primarys mt15 dt-button" id="Qualify_Players" disabled>Qualify for Event</button>
                </div>
            </div>
        </div>
    </div>
</div>