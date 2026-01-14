<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <ul class="medal_tabs nav nav-pills">
        <li class="active"><a data-toggle="pill" href="#pill_imw_0">Sports Certifications</a></li>
        <li><a data-toggle="pill" href="#pill_imw_1">Awards</a></li>
    </ul>
    <div class="tab-content">
        <div id="pill_imw_0" class="tab-pane fade in active">
            <div class="page_card" style="margin-top:30px;">
                <div class="upload_instructions">
                    <ul class="list-unstyled">
                        <li style="padding-bottom:0">To <b>Add a Certificate</b>, go to <b>MIS</b> menu option then select <b>Add Sport Certificate</b> option from <b>Update Profile</b> column of list of players</li>
                    </ul>
                </div>
            </div>
            <div class="page_card" style="margin-top:30px;">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt15 text-left">
                        <h4>Select search criteria:</h4>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt15 text-right">
                        <button id="Reset_All" class="btn btn-xs custom_xs plain_red">Reset</button>
                    </div>
                </div>
                <div class="admin_form">
                    <form id="filters_listDT_form"></form>
                    <div class="row filters_listDT certificate">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">Player Name</div>
                            <input type="text" class="form-control" form="filters_listDT_form" placeholder="Player Name" />
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">Certification Year</div>
                            <select class="form-control" form="filters_listDT_form">
                                <?php
                                $f_year = '<option value="">Select Year</option>';
                                for ($i=date('Y'); $i >= 1950; $i--) { 
                                    $f_year .= '<option value="'.$i.'">'.$i.'</option>';
                                }
                                echo $f_year;
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">&nbsp;</div>
                            <button type="submit" class="btn site_btn" form="filters_listDT_form">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page_card" style="margin-top:30px;">
                <h4>Search result:</h4>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="custom_dtable">
                            <div id="Result_Table_InThis_certificate">
                                please select at least one option
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="pill_imw_1" class="tab-pane fade">
            <div class="page_card" style="margin-top:30px;">
                <div class="upload_instructions">
                    <ul class="list-unstyled">
                        <li style="padding-bottom:0">To <b>Add an Award</b>, go to <b>MIS</b> menu option then select <b>Add Award</b> option from <b>Update Profile</b> column of list of players</li>
                    </ul>
                </div>
            </div>
            <div class="page_card" style="margin-top:30px;">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt15 text-left">
                        <h4>Select search criteria:</h4>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt15 text-right">
                        <button id="Reset_All_2" class="btn btn-xs custom_xs plain_red">Reset</button>
                    </div>
                </div>
                <div class="admin_form">
                    <form id="filters_listDT_form_2"></form>
                    <div class="row filters_listDT award">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">Player Name</div>
                            <input type="text" class="form-control" form="filters_listDT_form_2" placeholder="Player Name" />
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">Award Year</div>
                            <select class="form-control" form="filters_listDT_form_2">
                                <?php echo $f_year; ?>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div style="margin-bottom:5px">&nbsp;</div>
                            <button type="submit" class="btn site_btn" form="filters_listDT_form_2">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page_card" style="margin-top:30px;">
                <h4>Search result:</h4>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="custom_dtable">
                            <div id="Result_Table_InThis_award">
                                please select at least one option
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt15">&nbsp;</div>