<div class="tournament_page_container">
    <div class="tournament_page_header">Event / Tournament  List</div>
    <div class="page_card" style="padding: 30px;">
        <div class="" style="padding:0px; margin-bottom:20px; display:flex;justify-content:space-between">
                <h5 class="mb-0 tournament_page_header-h5">Event List</h5>
                
                    <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                        <a href="<?php echo base_url('tournament-allocation-add'); ?>" class="tournament_add_event_btn">
                            <i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>
                            <span>Add Event</span>
                        </a>
                    <?php } ?>
                                 
        </div>

        <div class="row filter-row" style="margin-bottom:3rem">
            <div class="col-md-3 mb-2 tournament-dropdown-margin-bottom">
            <select name="sport_id" id="sport_id" class="form-control filter-input">
                <option value="" selected>Select Sport</option>
                <option value="all" <?php if(isset($_GET['sport_id'])){ if($_GET['sport_id']=='all'){ ?>selected <?php } } ?>>All</option>
                <?php foreach($ref_sports as $sport){?>
                    <option value="<?php echo $sport->sport_id;?>" <?php if(isset($_GET['sport_id'])){if($_GET['sport_id']==$sport->sport_id){ ?>selected <?php } } ?>><?php echo $sport->sport_view_name;?></option>
                <?php }?>
            </select>
            </div>
            <div class="col-md-3 mb-2 tournament-dropdown-margin-bottom">
            <select name="state_cpo" id="state_cpo" class="form-control filter-input">
                <option value="" selected>State/CPO</option>
                <option value="all" <?php if(isset($_GET['state_cpo'])){ if($_GET['state_cpo']=='all'){ ?>selected <?php } } ?>>All</option>
                   <?php foreach (get_state_cpo_list() as $statecpo){?>
                        <option value="<?php echo $statecpo['state_cpo_name'];?>" <?php if(isset($_GET['state_cpo'])){if($_GET['state_cpo']==$statecpo['state_cpo_name']){ ?>selected <?php } } ?>><?php echo $statecpo['state_cpo_name'];?></option>
                    <?php } ?>
            </select>
            </div>
            <div class="col-md-3 mb-2 tournament-dropdown-margin-bottom">
            <select class="form-control filter-input">
                <option selected disabled>Select Status</option>
                <option>Upcoming</option>
                <option>Completed</option>
            </select>
            </div>
            <div class="col-md-3 mb-2 tournament-dropdown-margin-bottom">
                <select name="cal_session" id="cal_session" class="form-control m-rt_15">
                    <option value="">Select Session Year</option>
                    <option value="all" <?php if(isset($_GET['session'])){ if($_GET['session']=='all'){ ?>selected <?php } } ?>>All</option>

                    <?php foreach($session_years as $session){?>
                    <option value="<?php echo $session->sessionYear;?>" <?php if(isset($_GET['session'])){ if($_GET['session']== $session->sessionYear){ ?>selected <?php } } ?>><?php echo $session->sessionYear?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="feedback_custom_table">
                <table class="table no-footer table-striped" id="tm_listing_dtable" style="margin-bottom:3rem">
                    <thead>
                        <tr class="tornament-table-header">
                            <th width="5%" data-orderable="false">SL No.</th>
                            <th width="20%">Event Name</th>
                            <th width="20%">Sports</th>
                            <th width="10%">Reg Date</th>
                            <th width="10%">Event Date</th>
                            <th width="15%">Status</th>
                            <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                            <th width="10%">State/CPO</th>
                            <th width="10%" data-orderable="false">Show on Portal</th>
                            <?php } else { ?>
                            <th width="15%" data-orderable="false">Show on Portal</th>
                            <?php } ?>
                            

                            <th width="5%" data-orderable="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $slno=1;
                        if(!empty($allocated_tournament_list)){
                        foreach ($allocated_tournament_list as $talist)
                        {
                            $i=1;
                            $myData = get_remarks_for_listing($talist->ta_start_dt,$talist->ta_end_dt,$talist->dt_active_reg_from,$talist->dt_active_reg_to,$talist->backend_satus,$talist->isCancel,$talist->event_slug, $talist->event_asgn_org);
                            $status_and_url = $myData['remarks'];
                            $status = '';
    
                            if (!empty($status_and_url) && $status_and_url !== '-') {
                                preg_match('/^(.*?)<br/', $status_and_url, $s);
                                preg_match('/href="([^"]+)"/', $status_and_url, $u);

                                $status = !empty($s[1]) && $s[1] !== '-' ? $s[1] : '';
                                
                            }

                            ?>
                            <tr class="<?php if($talist->isCancel=='yes'){ echo 'table_deleted_entry';} ?> ">
                                <td><?php echo $slno; ?></td>
                                <td>
                                    <span class="table_white_space" data-width="300"><?php echo $talist->event_name; ?></span>
                                </td>
                                <?php
                              //  print_r($talist->event_sports);
                                  $sportname = '';
                                  $sport_id_ary = explode('|', $talist->event_sports);
                               
                                if(empty($talist->event_sports)){
                                    $sportname= $talist->other_sport;?>
                                    <td>
                                        <span class="table_white_space" data-width="500">
                                            <?php echo $sportname; ?>
                                        </span>
                                    </td>
                               <?php }else{
                                 ?>
                                <td>
                                    <span class="table_white_space" data-width="500">
                                        <?php
                                       
                                        foreach ($ref_sports as $sports)
                                        {
                                            if (in_array($sports->sport_id, $sport_id_ary))
                                            {
                                                if($sportname == '')
                                                {
                                                    $sportname =  $sports->sport_view_name;
                                                }
                                                
                                                else
                                                {
                                                    $sportname = $sportname. ", ". $sports->sport_view_name;
                                                }
                                            }
                                        }
                                        echo $sportname;
                                    
                                        ?>
                                    </span>
                                </td>
                                <?php  } ?>
                                <td>
                                    <?php echo get_date_str_for_listing($talist->dt_active_reg_from,$talist->dt_active_reg_to, 'registration'); ?>
                                </td>
                                <td>
                                    <?php echo get_date_str_for_listing($talist->ta_start_dt,$talist->ta_end_dt, 'tour'); ?>
                                </td>
                                 <td>
                                    <!-- <span class="status-badge ongoing">
                                        <span class="dot"></span>Ongoing
                                    </span> -->
                                    <!-- <span class="status-badge upcoming">
                                        <span class="dot"></span>Upcoming
                                    </span> -->   
                                    <span class="status-badge <?php echo strtolower(str_replace(" ", "_",$status));?>">
                                        <span class="dot"></span><?php echo $status;?>
                                    </span>
                                    <!-- <span class="status-badge completed">
                                        <span class="dot"></span>Completed
                                    </span> -->
                                </td>

                                <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                                <td><?php if(!$talist->state_cpo_name){ echo 'Yet to be decided';}else{ echo $talist->state_cpo_name;} ?></td>
                                <td><?php echo $a=$talist->show_on_web==1?'Yes':'No'; ?></td>
                                <?php } else { ?>
                                <td><?php if(!$talist->state_cpo_name){ echo 'Yet to be decided';}else{ echo $talist->state_cpo_name;} ?></td>
                                <?php } ?>


                                
                                <td>
                                    <div class="data_table_action">
                                        <a href="<?php echo base_url('tournament-allocation-edit/'.$talist->event_id); ?>" class="">
                                            <i class="far fa-edit" style="font-size:20px;color:#7942D1"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            $slno++ ;
                            $i++;
                        }
                    }
                        ?>
                    </tbody>
                </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {

       
        $.fn.dataTable.ext.pager.numbers_length = 5;
        $('#tm_listing_dtable').DataTable({
            "autoWidth": false,
            language: {search: "_INPUT_", searchPlaceholder: "Search"},
            dom:'<"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"flr>><"table-responsive ptb5"t><"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"ip>>'
        });
        $(".dataTables_filter input").addClass('form-control dtable_search');
        $(".dataTables_length select").addClass('form-control dtable_select');

        $("#cal_session, #state_cpo, #sport_id").change(function () {
            var sessionVal = $("#cal_session").val();
            var stateCpoVal = $("#state_cpo").val();
            var sportVal = $("#sport_id").val();

            var url = '<?php echo base_url('tournament-allocation') ?>?';

            var params = [];
            if (sessionVal) {
                params.push('session=' + encodeURIComponent(sessionVal));
            }
            if (stateCpoVal) {
                params.push('state_cpo=' + encodeURIComponent(stateCpoVal));
            }
            if(sportVal){
               params.push('sport_id=' + encodeURIComponent(sportVal)); 
            }

            window.location.href = url + params.join('&');
        });
    });
</script>

