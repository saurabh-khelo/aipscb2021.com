<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="site_intro">
    <div class="container">
        <div class="banner_content">
            <div class="row flex_align_vertical flex_align_center">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="banner-text">
                        <span>Welcome to</span><br>
                        All India Police<br>
                        Sports Control Board
                    </div>
                    <div class="download_app">
                        <h4>Install <b>AIPSCB APP</b> from &nbsp;<i class="fa fa-long-arrow-right" aria-hidden="true"></i></h4>
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <a href="https://play.google.com/store/apps/details?id=com.allsport.aipscb" target="_blank">
                                    <img src="<?php echo base_url('assets/img/play-store.svg');?>" alt="Get It on Google Play">
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="https://apps.apple.com/us/app/aipscb/id1451056079?ls=1" target="_blank">
                                    <img src="<?php echo base_url('assets/img/apple-store.svg');?>" alt="Download on the App Store">
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="sports_calendar_btn top_30">
                        <a href="<?php echo base_url('#calendar_table');?>" class="site-btn">Sports Calendar 2024-25</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="banner_logo">
                        <a href="<?php echo base_url();?>">
                            <img src="<?php echo base_url('assets/img/logo.png');?>" alt="All India Police Sports Control Board">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="banner-waves">
        <img src="<?php echo base_url('assets/img/banner-wave.svg');?>" class="banner-wave-1" alt="All India Police Sports Control Board">
        <img src="<?php echo base_url('assets/img/banner-wave2.svg');?>" class="banner-wave-2" alt="All India Police Sports Control Board">
    </div>
</section>

<?php
if (false)
{
    ?>
    <section id="home" class="home">
        <div class="home-inner">
            <div class="banner_logo">
                <a href="<?php echo base_url();?>">
                    <img src="<?php echo base_url('assets/img/logo.png');?>" alt="All India Police Sports Control Board">
                </a>
            </div>
            <h1>
                <span>Welcome to AIPSCB</span>
            </h1>
            <a href="#about" class="smoothScroll scroll-down" address="true"></a>
        </div>
        <div class="banner-waves">
            <img src="<?php echo base_url('assets/img/banner-wave.svg');?>" class="banner-wave-1" alt="All India Police Sports Control Board">
            <img src="<?php echo base_url('assets/img/banner-wave2.svg');?>" class="banner-wave-2" alt="All India Police Sports Control Board">
        </div>
    </section>
    <?php
}
?>

<!-- ABOUT -->
<section id="about" class="about color-bg">
    <div class="container text-center outter pd_top_0">

	<!--<div class="marquee_holder">
             <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="10">

                <a target="blank" data-toggle="tooltip" title="click for download" href="<?php echo base_url('assets/pdf/aquatic_new_doc.jpeg');?>" style="cursor:pointer;">68<sup>th</sup>All India Police Aquatic & Cross Country Championship-2019 postponed. New dates will be provided at the earliest.
                <span class="btn btn-primary btn-sm"><i class="fa fa-file-text" aria-hidden="true"></i>&nbsp;Download Memorandum</span>
                </a>

                <a target="blank" data-toggle="tooltip" title="click for download" href="<?php echo base_url('assets/pdf/duty_meet_new_doc.pdf');?>" style="cursor:pointer;">63<sup>rd</sup> All India Police Duty Meet - 2019  postponed. New dates will be provided at the earliest.
                <span class="btn btn-primary btn-sm"><i class="fa fa-file-text" aria-hidden="true"></i>&nbsp;Download Memorandum</span>
                </a>
            </marquee>
        </div>-->
        <div class="marquee_holder">
            <a href="<?php echo base_url('assets/pdf/WPFG_30_Mar2023_Entry_Book.pdf');?>" target="_blank">
                <span class="blink_text">* Entry Book of World Police & Fire Games 2023-24</span>
            </a>
        </div>
        <div class="marquee_holder">
            <a href="<?php echo base_url('assets/pdf/final_book.pdf');?>" target="_blank">
                <span class="blink_text">* Souvenir of the 13th AIP Commando Competition 2022-23 Organized by NSG</span>
            </a>
        </div>
        <div class="marquee_holder">
            <a href="<?php echo base_url('wpfg-vendors-regarding-supply-kit-items');?>" target="_blank">
                <span class="blink_text">* Empanelment of vendors regarding supply of kit items for WP&FG and National Championships</span>
            </a>
        </div>
        
        <div class="marquee_holder" style="margin-bottom:20px;">
            <!-- <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="5"> -->
                
                <a class="blink_text" href="https://event.aipscb.com/band-audio-music-score" target="_blank">* 25th All India Police Band Competition 2024-25</a>
            <!-- </marquee> -->
        </div>
        
        <!-- <div class="marquee_holder"> -->
            <!-- <marquee behavior="scroll" scrolldelay="100" direction="left" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="5"> -->
                <!-- <a class="blink_text" href="<?php echo base_url('assets/pdf/circular-memorandum-2021_new_sport_medal_and_trophy_revised.pdf');?>" target="_blank">Circular Memorandum - 2021 New Sport Medal & Trophy</a> -->
            <!-- </marquee> -->
        <!-- </div> -->
        <?php
        if (false)
        {
            ?>
            <div class="marquee_holder">
                <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="5">
                    <a href="javascript:;" style="cursor:default;">63<sup>rd</sup> All India Police Duty Meet - 2019 organized by Punjab Police. Registration will be open from 25<sup>th</sup> February 2020</a>
                </marquee>
            </div>
            <?php
        }
        ?>
        <div class="location_area work-areas flex_display flex_align_center flex_align_vertical bottom_90">
            <?php
            if ($this->tank_auth->is_logged_in_admin())
            {
                ?>
                <a href="<?php echo base_url('admin-panel');?>" class="location_block big_login_buttons">Go to Admin Panel</a>
                <?php
            }
            else
            {
                ?>
                <a href="<?php echo base_url('adminlogin');?>" class="location_block big_login_buttons">AIPSCB Admin Login</a>
                <?php
            }
            ?>
            <a href="<?php echo $this->config->item('event_aipscb_url').'login?ref=aipscb-member-login';?>" class="location_block big_login_buttons">Member Login</a>
            <a href="javascript:;" class="location_block big_login_buttons open_event_orgnzr_modal">Event/Host Login</a>
            <a href="<?php echo $this->config->item('event_aipscb_url').'login?ref=aipscb-athlete-login';?>" class="location_block big_login_buttons">Athlete Login</a>
            <a href="<?php echo $this->config->item('event_aipscb_url').'feedback-suggestion';?>" class="location_block big_login_buttons">Feedback & Suggestion</a>
        </div>
        <div class="col-lg-8 offset-lg-2 bottom_60">
            <div class="section-title bottom_30">
                <span>ALL INDIA POLICE SPORTS CONTROL BOARD</span>
                <h2 class="title">The aims and objectives of the Board is to organize and conduct All India Police   Games and the All India Police Duty Meet once in a year.</h2>
            </div>
            <p>The All India Police Sports Control Board is a registered body registered under Society Registration Act 1957 vide Registration No. S2853 of 1965 dated October 20, 1965 under the name All India Police Sports Control Board.</p>
        </div>
        <img class="wave-shape" src="<?php echo base_url('assets/img/bottom.png');?>" alt="All India Police Sports Control Board">
    </div>
</section>


<!-- Dynamic Calendar section -->
<?php
if(isset($dynamic_calendar_data))
{
    ?>
    <section id="calendar_table" class="event_calendar">
        <div class="container text-center outter">
            <div class="section-title bottom_30 text-center">
                <!-- <span>SPORTS CALENDAR</span> -->
                <h2 class="title">Sports Calendar of AIPSCB<br class="breakbr">for the year 2024-25</h2>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
                <!-- <div class="mobile_padding">
                         <a class="site-btn site-btn-sm" href="<?php //echo base_url('previous-calendar-2018-19');?>">2018-19 Calendar</a>
                        <a class="site-btn site-btn-sm" href="<?php //echo base_url('previous-calendar-2019-20');?>">2019-20 Calendar</a>
                        <select id="cmbyear" name="cmbyear" onclick="openPage(this.value)">
                            <option value="">Select Session Year</option>
                            <option value="2018-2019">2018-2019</option>
                            <option value="2019-2020">2019-2020</option>
                        </select>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Select Session year
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">                        
                                <a class="dropdown-item" href="<?php //echo base_url('previous-calendar-2018-19');?>">2018-2019</a>
                                <a class="dropdown-item" href="<?php //echo base_url('previous-calendar-2019-20');?>">2019-2020</a>
                            </div>
                        </div> 
                    </div> -->
                    <div class="mobile_padding">
                        <div class="btn-group">
                            <a href="javascript:;" class="site-btn site-btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Previous Year Calendar
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2018-19');?>">2018-2019</a>
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2019-20');?>">2019-2020</a>
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2020-21');?>">2020-2021</a>
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2021-22');?>">2021-2022</a>
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2022-23');?>">2022-2023</a>
                                <a class="dropdown-item" href="<?php echo base_url('previous-calendar-2023-24');?>">2023-2024</a>
                            </div>
                        </div>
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
                                <td><b>Registration Date</b></td>
                                <td><b>Event Date</b></td>
                                <td><b>Remarks</b></td>
                            </tr>
                            <?php
                          
                            //if(count($dynamic_calendar_data)>1){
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
                                                <a target="_blank" href='<?php echo base_url($event_data->path.'/'.$event_data->name); ?>' class="m_both" style="display:block;">
                                                    <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                    <?php echo 'Joining Instruction' ?>
                                                </a>
                                                <?php
                                            }
                                            ?>

                                            <?php
                                            if(isset($event_data->lo_path))
                                            {
                                                ?>
                                                <a target="_blank" href='<?php echo base_url($event_data->lo_path.'/'.$event_data->lo_name); ?>' class="m_both" style="display:block;">
                                                    <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                    <?php echo 'Liaison Officers' ?>
                                                </a>
                                                <?php
                                            }
                                            ?>

                                            <?php
                                            if($event_data->event_id == 32)
                                            {
                                                ?>
                                                <a class="btn-primary btn-sm m_both" href='<?php echo base_url('band-tune');?>' style="display:inline-block;">
                                                    <?php echo 'Band Tune' ?>
                                                </a>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if(!$event_data->state_cpo_name)
                                            {
                                                echo 'Yet to be decided';}else{ echo $event_data->state_cpo_name;
                                            }
                                            ?>
                                        </td>
                                        <?php $registration_from_to = get_date_str_for_listing($event_data->dt_active_reg_from,$event_data->dt_active_reg_to,'tour'); ?>
                                        <td><?php echo $registration_from_to; ?></td>
                                        <?php $myData=get_remarks_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt,$event_data->dt_active_reg_from,$event_data->dt_active_reg_to,$event_data->backend_satus,$event_data->isCancel,$event_data->event_slug, $event_data->event_asgn_org); ?>
                                        <td><?php echo $myData['date']; ?></td>
                                        <td>
                                            <?php echo $myData['remarks']; ?>
                                            <br>
                                            <?php

                                            if(isset($event_data->rpath) && !empty($event_data->rpath))
                                                {
                                                    ?>
                                                    <a target="_blank" href='<?php echo base_url($event_data->rpath.'/'.$event_data->rname); ?>'>
                                                        <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                        <?php echo 'Download Result' ?>
                                                    </a>
                                                    <?php
                                                }
                                            /*if(isset($myData) && $myData['result'] == 1)
                                            {
                                                if(isset($event_data->rpath))
                                                {
                                                    ?>
                                                    <a target="_blank" href='<?php echo base_url($event_data->rpath.'/'.$event_data->rname); ?>'>
                                                        <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                                                        <?php echo 'Download Result' ?>
                                                    </a>
                                                    <?php
                                                }
                                            }*/
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                    $slno++;
                                }
                            }
                        //} 
                        //else
                        //{
                            //echo '<tr><td colspan="5">No data found</td></tr>';
                            
                        //}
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

<!-- AIPSCB Community -->
<section id="calendar_table" class="event_calendar">
    <div class="container text-center outter">
        <div class="section-title bottom_30 text-center">
            <span>MULTIMEDIA WALL</span>
            <h2 class="title">Post Images & Videos<br class="breakbr"> Share on Social Media</h2>
        </div>
        <div class="banner_community">
            <a href="<?php echo $this->config->item('event_aipscb_url').'community/aipscb';?>">
                <img src="<?php echo base_url('assets/img/aipscb-community.jpg');?>" alt="All India Police Sports Control Board Community">
            </a>
        </div>
    </div>
</section>
<!-- AIPSCB Community ends -->

<!--Sports Gallery-->
<section id="sports_gallery" class="portfolio color-bg text-center">
    <img class="wave-shape shape_top" src="<?php echo base_url('assets/img/bottom.png');?>" alt="All India Police Sports Control Board">
    <div class="container outter">
        <!-- Event Gallery Starts from here -->
        <?php $site_event_gallery = new event_gallery(); ?>
        <?php echo $site_event_gallery->view_event_gallery(); ?>
        <!-- Event Gallery ends here -->
        <img class="wave-shape" src="<?php echo base_url('assets/img/bottom.png');?>" alt="All India Police Sports Control Board">
    </div>
</section>

<!-- #Start players gallery section -->
<?php
/*if (!is_null($imw_list))*/
if (false)
{
    ?>
    <section id="player_gallery">
        <div class="container outter">
            <div class="section-title bottom_30 text-center">
                <span>AIPSCB SPORTSPERSONS</span>
                <h2 class="title">Medal Winners</h2>
            </div>
            <div class="member_gallery">
                <?php
                foreach ($imw_list as $key => $imw)
                {
                    ?>
                    <?php $rand = rand(); ?>
                    <div class="member_block">
                        <div class="card bg-dark text-white">
                            <img class="card-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" data-src="<?php echo base_url($imw->path.'/'.$imw->name.'?'.$rand);?>" alt="<?php echo $imw->disp_name; ?>">
                            <div class="card-img-overlay">
                                <h5 class="card-title">
                                    <a href="javascript:void(0);" class="hof_player_detail" data-type="name" data-type="player" data-content="#player_details_1" data-w="<?php echo $imw->winner_id; ?>"><?php echo $imw->disp_name; ?></a>
                                    <span><?php echo $imw->disp_sport; ?></span>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <?php
}
?>
<!-- #End players gallery section -->