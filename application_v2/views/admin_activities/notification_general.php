<style>
    .page_content {padding-top: 0;}
    .custom_dtable .table tr td {border-top: 1px solid #dee2e6 !important;}
    .custom_dtable .page_card {display: inline-block;}
    #section_Table_Result {margin-top: 30px;}
    @media all and (max-width: 767px) {
        .prsrls_container {padding-bottom: 0;padding-top: 10px;}
    }
</style>
<div class="page_container">
    <div class="prsrls_container">
        <div class="page_card" style="display: inline-block; width: 100%;">
            <h4>Send Messages</h4>
            <div class="admin_form">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <label style="margin:5px 0px;">Send Message to</label>
                    <select id="Primary" class="form-control">
                        <option value="">Select User</option>
                        <option value="PrimaryPLAYER">Player</option>
                        <option value="PrimaryTOURNAMENT">Players in Tournament</option>
                        <option value="PrimarySTATE_CPO">State / CPO & Event Organizer</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 hide secondary secondaryPrimaryPLAYER">
                    <label style="margin:5px 0px;">Sport</label>
                    <select id="PrimaryPLAYER" class="form-control" data-placeholder="Select Sport and Search" data-fbox="2">
                        <option value="">All</option>
                        <?php foreach ($ref_sports as $key => $value) echo '<option value="'.$key.'">'.$value.'</option>'; ?>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 hide secondary secondaryPrimaryPLAYER">
                    <label style="margin:5px 0px;">Gender</label>
                    <select id="PrimaryPLAYERsport" class="form-control" data-placeholder="Select Gender and Search" data-fbox="1">
                        <option value="">All</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 hide secondary secondaryPrimaryPLAYER">
                    <label style="margin:5px 0px;">Player Name</label>
                    <input type="text" id="PLayer_Name" class="form-control" placeholder="Name of Player" />
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 hide tertiary secondaryPrimaryTOURNAMENT">
                    <label style="margin:5px 0px;">Game Type</label>
                    <select id="PrimaryTOURNAMENTgt" class="form-control" data-placeholder="Select Game Type">
                        <option value="">Select Game Type</option>
                        <option value="team">Team</option>
                        <option value="individual">Individual</option>
                    </select>
                </div>
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 hide secondary secondaryPrimaryTOURNAMENT">
                    <label style="margin:5px 0px;">Tournaments</label>
                    <select id="PrimaryTOURNAMENT" class="form-control" data-placeholder="Tournaments are not available." multiple="" disabled=""></select>
                    <?php /*if ($options_tournament=='') {
                    echo '<select id="PrimaryTOURNAMENT" class="form-control" data-placeholder="Tournaments are not available." multiple="" disabled=""></select>';
                    } else {
                    echo '<select id="PrimaryTOURNAMENT" class="form-control" data-placeholder="Select Tournaments" multiple=""  data-fbox="3">'.$options_tournament.'</select>';
                    }*/ ?>
                </div>
            </div>
        </div>

        <div class="custom_dtable">
            <div class="page_card hide" id="section_Table_Result">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="tableFiltersText">
                        <div id="tableFiltersText_1" class="hide">
                            <div class="site_filters">
                                <label>Gender&nbsp;-&nbsp;</label>
                                <span></span>
                            </div>
                        </div>
                        <div id="tableFiltersText_2" class="hide">
                            <div class="site_filters">
                                <label>Sport&nbsp;-&nbsp;</label>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="tableHolder"></div>
            </div>
        </div>
    </div>
    <div class="page_content" style="margin-top: 30px;">
        <div class="page_card">
            <div class="admin_form">
                <div class="form-group">
                    <label>Enter Message Title:</label>
                    <input type="text" class="sendC form-control Controls" placeholder="Enter Message Title" disabled=""/>
                    <br><span id="er_param4" style="color:red"></span>
                </div>
                <div class="form-group">
                    <label>Enter Short Description for message:</label>
                    <textarea id="" cols="30" rows="7" class="sendC form-control Controls" placeholder="Enter Short Description for message" disabled=""></textarea>
                    <br><span id="er_param5" style="color:red"></span>
                </div>
                <div class="snd_notf_btn" style="margin-bottom: 10px;">
                    <button id="" class="sendC btn site_btn Controls" disabled="">Send Message</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="holderHidden" style="display:none;"></div>