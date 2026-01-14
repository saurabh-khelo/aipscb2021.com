<style>
    .page_card {
        display: inline-block;
        width: 100%;
        margin-top: 30px;
    }
</style>
<div class="page_container">
    <div class="block_fluid_container w_100">
        <div class="page_header m-t30">
            <h4>Event / Tournament  List</h4>
            <span class="d_flex">
                <select name="cal_session" id="cal_session" class="form-control m-rt_15">
                    <option value="">Select Session Year</option>
                    <option value="all" <?php if(isset($_GET['session'])){ if($_GET['session']=='all'){ ?>selected <?php } } ?>>All</option>
                    <option value="2018-2019" <?php if(isset($_GET['session'])){ if($_GET['session']=='2018-2019'){ ?>selected <?php } } ?>>2018-2019</option>
                    <option value="2019-2020" <?php if(isset($_GET['session'])){ if($_GET['session']=='2019-2020'){ ?>selected <?php } } ?>>2019-2020</option>
                    <option value="2020-2021" <?php if(isset($_GET['session'])){ if($_GET['session']=='2020-2021'){ ?>selected <?php } } ?>>2020-2021</option>
                    <option value="2021-2022" <?php if(isset($_GET['session'])){ if($_GET['session']=='2021-2022'){ ?>selected <?php } } ?>>2021-2022</option>
                    <option value="2022-2023" <?php if(isset($_GET['session'])){ if($_GET['session']=='2022-2023'){ ?>selected <?php } } ?>>2022-2023</option>
                    <option value="2023-2024" <?php if(isset($_GET['session'])){ if($_GET['session']=='2023-2024'){ ?>selected <?php } } ?>>2023-2024</option>
                    <option value="2024-2025" <?php if(isset($_GET['session'])){ if($_GET['session']=='2024-2025'){ ?>selected <?php } } ?>>2024-2025</option>
                </select>

                <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                    <a href="<?php echo base_url('tournament-allocation-add'); ?>" class="btn btn-sm btn_text_white plain_green d_flex align_items_center">
                        <i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>
                        <span>Add Event</span>
                    </a>
                <?php } ?>
            </span>

        </div>

    </div> 
    <div class="block_fluid_container w_100">
        <div class="page_card m-b-t30">
            <div class="feedback_custom_table">
                <table class="table no-footer table-striped" id="tm_listing_dtable">
                    <thead>
                        <tr>
                            <th width="5%" data-orderable="false">SL No.</th>
                            <th width="15%">Event Name</th>
                            <th width="30%">Sports</th>
                            <th width="10%">Reg Date</th>
                            <th width="10%">Event Date</th>
                            <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                            <th width="15%">State/CPO</th>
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

                                <?php if($this->tank_auth->get_admin_access_role() == 'mas') { ?>
                                <td><?php if(!$talist->state_cpo_name){ echo 'Yet to be decided';}else{ echo $talist->state_cpo_name;} ?></td>
                                <td><?php echo $a=$talist->show_on_web==1?'Yes':'No'; ?></td>
                                <?php } else { ?>
                                <td><?php if(!$talist->state_cpo_name){ echo 'Yet to be decided';}else{ echo $talist->state_cpo_name;} ?></td>
                                <?php } ?>


                                
                                <td>
                                    <div class="data_table_action">
                                        <a href="<?php echo base_url('tournament-allocation-edit/'.$talist->event_id); ?>" class="btn site_btn custom_xs">
                                            <i class="glyphicon glyphicon-edit"></i>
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

        $("#cal_session").change(function() {

            var selectedVal = this.value;
            window.location.href =  '<?php echo base_url('tournament-allocation')?>?session='+selectedVal;



        });


    });
</script>

