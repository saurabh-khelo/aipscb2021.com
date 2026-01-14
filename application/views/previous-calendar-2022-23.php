<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<!-- Dynamic Calendar section -->
<?php
if(isset($dynamic_calendar_data))
{
    ?>
    <section id="calendar_table" class="event_calendar">
        <div class="container text-center outter">
            <div class="section-title bottom_30 text-center">
                <span>SPORTS CALENDAR</span>
                <h2 class="title">Sports Calendar of AIPSCB<br class="breakbr">for the year 2022-23</h2>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
                    <div class="mobile_padding">
                        <a class="site-btn site-btn-sm" href="<?php echo base_url('#calendar_table');?>">Latest Year Calendar</a>
                    </div>
                </div>
            </div>
            <div class="sport_calendar_table">
                <div class="table-responsive">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><b>S.No.</b></td>
                                <td><b>Name of Event</b></td>
                                <td><b>State/CAPFs</b></td>
                                <td><b>Date</b></td>
                                <td><b>Remarks</b></td>
                            </tr>
                            <?php
                            foreach ($dynamic_calendar_data as $rows)
                            {
                                $slno=1;
                                foreach ($rows as $event_data)
                                {
                                    ?>
                                    <tr>
                                        <td><?php echo $slno; ?></td>
                                        <td><?php echo $event_data->event_name; ?><br>
                                            <?php
                                            if(isset($event_data->path))
                                            {
                                                ?>
                                                <a target="_blank" href='<?php echo base_url($event_data->path.'/'.$event_data->name); ?>'>
                                                    <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                    <?php echo 'Joining Instruction' ?>
                                                </a>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td><?php if(!$event_data->state_cpo_name)
                                        {
                                            echo 'Yet to be decided';}else{ echo $event_data->state_cpo_name;} ?></td>
                                        <?php $myData=get_remarks_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt,$event_data->dt_active_reg_from,$event_data->dt_active_reg_to,$event_data->backend_satus,$event_data->isCancel,$event_data->event_slug, $event_data->event_asgn_org); ?>
                                        <td><?php echo $myData['date']; ?></td>
                                        <td><?php echo $myData['remarks']; ?>
                                            <br>
                                           <?php if(isset($myData) && $myData['result']==1){
                                            if(isset($event_data->rpath))
                                            {
                                            
                                            ?>
                                            <a target="_blank" href='<?php echo base_url($event_data->rpath.'/'.$event_data->rname); ?>'>
                                                <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                <?php echo 'Download Result' ?>
                                            <?php } }
                                            ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                    $slno++;
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!-- End Dynamic Calendar section -->

