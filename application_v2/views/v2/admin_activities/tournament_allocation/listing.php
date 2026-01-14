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
            <h4>Event / Tournament List</h4>
            <span>
                <a href="<?php echo base_url('tournament-allocation-add'); ?>" class="btn btn-sm btn_text_white plain_red">
                    <i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>
                    <span>Add Event</span>
                </a>
            </span>
        </div>
    </div> 
    <div class="block_fluid_container w_100">
        <div class="page_card m-b-t30">
            <div class="custom_dtable">
                <table class="table no-footer" id="tm_listing_dtable">
                    <thead>
                        <tr>
                            <th data-orderable="false">SL No.</th>
                            <th>Event Name</th>
                            <th>Sports</th>
                            <th>Reg Date</th>
                            <th>Event Date</th>
                            <th>State/CPO</th>
                            <th data-orderable="false">Visible</th>
                            <th data-orderable="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $slno=1;
                        foreach ($allocated_tournament_list as $talist)
                        {
                            $i=1;
                            ?>
                            <tr>
                                <td><?php echo $slno; ?></td>
                                <td><?php echo $talist->event_name; ?></td>
                                <?php 
                                 $sport_id_ary = explode('|', $talist->event_sports);?>
                                <td>
                                    <?php
                                    $sportname = '';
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
                                </td>
                                <td>
                                    <?php
                                   
                                    echo get_date_str_for_listing($talist->dt_active_reg_from,$talist->dt_active_reg_to, 'registration');
                                   
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    echo get_date_str_for_listing($talist->ta_start_dt,$talist->ta_end_dt, 'tour');
                                     ?>
                                </td>
                              
                                <td><?php echo $talist->state_cpo_name; ?></td>
                                <td><?php echo $a=$talist->show_on_web==1?'Yes':'No'; ?></td>
                                <td>
                                    <div class="data_table_action">
                                        <a href="<?php echo base_url('tournament-allocation-editing?event_id='.$talist->event_id); ?>" class="btn site_btn custom_xs">
                                            <!-- <i class="glyphicon glyphicon-edit"></i> -->
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            $slno++ ;
                            $i++;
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
        $('#tm_listing_dtable').DataTable({
            language: {search: "_INPUT_", searchPlaceholder: "Search"}
        });
        $(".dataTables_filter input").addClass('form-control dtable_search');
        $(".dataTables_length select").addClass('form-control dtable_select');
    } );
</script>
