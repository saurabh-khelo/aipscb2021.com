<style>
    @media all and (min-width: 768px) {
        .hidden-desktop {
            display: none !important;
        }
        
    }
    @media all and (max-width: 767px) {
        .hidden-mobile {
            display: none !important;
        }
        .mobile_logo{
            height: 40px !important;
        }
        .aipscb_mob_logo{

            margin-right:130px;
            margin-left: 0px !important;
        }
    }
</style>
<?php
if (isset($page) && !in_array($page, array('archery_cluster')))
{
    ?>
    <div class="site_navbar">
        <div class="social_bar">
            <div class="container flex_display flex_align_center">
              <?php  if (false)
                { ?>
                <ul class="list-inline social_list">
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            About Us
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_1">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'about.php';?>">About AIPSCB</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'history.php';?>">History</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'calender.php';?>">Previous Year Sports Calender</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'about.php';?>">Affiliation with National Federation</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Members
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_2">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'members.php?id=153';?>">Board Members</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'members.php?id=155';?>">List of Associated members</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'members.php?id=156';?>">Eligibility for Membership</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'members.php?id=157';?>">Empanelled Judges &amp; Referees</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Events
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_3">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=160';?>">AIP Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=161';?>">AIP Duty Meet Events</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=163';?>">Host &amp; Winners of Past Events</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=170';?>">List of Medals And Trophies</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=205';?>">Upcoming Events</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'events.php?id=216';?>">National Sports Calendar 2018-19</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('world-police-and-fire-games');?>">World Police and Fire Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('la-games');?>">La Games</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" id="menu_4" href="javascript:;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Rule
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_4">
                            <!-- <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=164';?>">AIP Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=165';?>">Duty Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=166';?>">Equestrian Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=167';?>">Band Competition</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=168';?>">Duty Meet Shooting</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=204';?>">PM Medal for Life Saving</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=212';?>">Commando Competition </a></li> -->
                            <li><a class="dropdown-item" href="<?php echo base_url('aip-games');?>">AIP Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('duty-meet');?>">Duty Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('equistrian-meet');?>">Equestrian Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('band-competition');?>">Band Competition</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('duty-meet-shooting');?>">Duty Meet Shooting</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('pm-medal-for-life-saving');?>">PM Medal for Life Saving</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('commando-competition');?>">Commando Competition </a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" id="menu_5" href="javascript:;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Rewards
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_5">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=171';?>">To Olympic Medal Winners </a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=172';?>">To Commonwealth Games Winners</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=173';?>">To Asian Games Winners</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=174';?>">To National Games Winners</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=177';?>">To Rajiv Gandhi Khel Ratna Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=180';?>">To Arjuna Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=181';?>">For Bettering National Records</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=182';?>">To PM Medal Awardees for Life Saving</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rewards.php?id=210';?>">AIP Duty Meet</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_6" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Achievements
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_6">
                            <li class="dropdown-submenu">
                                <a class="dropdown-item dropdown-toggle" href="javascript:;">In AIPSCB Games Events</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'year.php?cid=44';?>">2015</a></li>
                                    <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'year.php?cid=55';?>">2016</a></li>
                                    <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'year.php?cid=56';?>">2017</a></li>
                                    <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'year.php?cid=57';?>">2018</a></li>
                                </ul>
                            </li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=184';?>">In National Games/Events</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=187';?>">List of Padma Bhushan Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=188';?>">List of Padma Shri Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=189';?>">List of Rajiv Gandhi Khel Ratna Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=190';?>">List of Dronacharya Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=192';?>">List of Arjuna Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=194';?>">List of Medalist in Commonwealth Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=195';?>">List of Medalist in Asian Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=211';?>">List of Medalist in Olympic Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=213';?>">World Police &amp; Fire Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=214';?>">List of Dhyan chand Awardees</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'achievements.php?id=215';?>">National Medal Winner</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Dope
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_7">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'dope.php?id=196';?>">Doping Norms By NADA</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'dope.php?id=197';?>">Dope Penalty</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'dope.php?id=199';?>">List of Dope Positive Cases (History)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_8" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Facilities
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_8">
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'facilities.php?id=200';?>">For Participation in NG/Championship</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'facilities.php?id=201';?>">For Participation in WP &amp; FG</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'facilities.php?id=202';?>">Additional Facilities</a></li>
                        </ul>
                    </li>
                    <li class="nav-item list-inline-item">
                        <a class="nav-link" href="<?php echo $this->config->item('aipscb_nic_in').'contact.php';?>">Contact Us</a>
                    </li>
                </ul>
            <?php } ?>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a style="margin-left:60px;padding-right:15px;" href="<?php echo base_url();?>" class="aipscb_mob_logo"><img src="<?php echo base_url();?>/assets/img/logo.png" style="height: 80px;" class="mobile_logo"></a>
        <a href="https://www.wpfg2023.com/" target="_blank" class="hidden-desktop"><img src="<?php echo base_url();?>/assets/img/wpfg.png" style="height: 80px;margin-right:36px;" class="mobile_logo"></a>
        
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarToggler" aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarToggler">
                <ul class="navbar-nav mr-auto mt-2 mt-lg-0 flex_align_center" style="width: 100%;">
                    <?php
                    if (isset($page) && in_array($page, array('privacy-policy', 'terms-conditions', 'fire-games-2019', 'aipscb-2018-brief', 'previous-calendar', 'gallery-2018', 'band-tune', 'latest_sports_calender', 'gallery-2021','aip_games', 'band_competition', 'commando_competition', 'duty_meet', 'duty_meet_shooting', 'equistrian_meet', 'pm_medal_for_life_saving','gallery-2022','gallery-2023')))
                    {
                        ?>
                        <!-- <li class="nav-item menu_pad_right">
                            <a class="nav-link" href="<?php echo base_url();?>">Home</a>
                        </li> -->
                        <?php
                    }
                    else
                    {
                        ?>
                        <!-- <li class="nav-item active menu_pad_right">
                            <a class="nav-link" href="<?php echo base_url();?>">Home</a>
                        </li> -->
                        <?php
                    }
                    ?>
                    <li class="nav-item dropdown menu_pad_right">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_10" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Login
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_10">
                            <li>
                                <?php if ($this->tank_auth->is_logged_in_admin()) { ?>
                                    <a class="dropdown-item" href="<?php echo base_url('admin-panel');?>">Go to Admin Panel</a>
                                <?php } else { ?>
                                    <a class="dropdown-item" href="<?php echo base_url('adminlogin');?>">AIPSCB Admin Login</a>
                                <?php } ?>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo $this->config->item('event_aipscb_url').'login?ref=aipscb-member-login';?>">Member Login</a>
                            </li>
                            <li>
                                <a href="javascript:;" class="dropdown-item open_event_orgnzr_modal">Event/Host Login</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo $this->config->item('event_aipscb_url').'login?ref=aipscb-athlete-login';?>">Athlete Login</a>
                            </li>
                        </ul>
                    </li>                    
                    
                    <li class="nav-item menu_pad_right">
                        <a class="nav-link" href="<?php echo $this->config->item('event_aipscb_url').'feedback-suggestion';?>">Feedback & Suggestion</a>
                    </li>                    
                    <?php if (false) {?>
                        <li class="list-inline-item dropdown">
                            <a href="javascript:;" class="nav-link dropdown-toggle" id="event_dropdown" data-toggle="dropdown">Latest Events</a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="event_dropdown">
                                <a class="dropdown-item" href="<?php echo $this->config->item('event_aipscb_url').'event_manager/athletics';?>" title="68th All India Police Athletics Championship - 2019">68<sup>th</sup> All India Police Athletics<br>Championship - 2019</a>
                                <a class="dropdown-item" href="<?php echo $this->config->item('event_aipscb_url').'event_manager/wrestling';?>" title="68th All India Police Wrestling Cluster - 2019">68<sup>th</sup> All India Police Wrestling<br>Cluster - 2019</a>
                            </div>
                        </li>
                    <?php } ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $this->config->item('event_aipscb_url').'community/aipscb';?>">Multimedia Wall</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('world-police-and-fire-games');?>">WPFG</a>
                    </li> -->
                    <?php
                    if (isset($page) && in_array($page, array('privacy-policy', 'terms-conditions', 'fire-games-2019', 'aipscb-2018-brief', 'previous-calendar', 'gallery-2018', 'gallery-2019', 'band-tune', 'latest_sports_calender', 'gallery-2021','aip_games', 'band_competition', 'commando_competition', 'duty_meet', 'duty_meet_shooting', 'equistrian_meet', 'pm_medal_for_life_saving','gallery-2022','gallery-2023')))
                    {
                        ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('#calendar_table');?>">Sports Calendar</a>
                        </li>
                        <?php
                    }
                    else
                    {
                        ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('#calendar_table');?>" class="ready_to_jump">Sports Calendar</a>
                        </li>
                        <?php
                    }
                    ?>
                    <li class="nav-item dropdown menu_pad_right">
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="menu_9" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Gallery &amp; News
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_9">
                            <?php
                            if (isset($page) && in_array($page, array('privacy-policy', 'terms-conditions', 'fire-games-2019', 'aipscb-2018-brief', 'previous-calendar', 'gallery-2018', 'gallery-2019', 'band-tune', 'latest_sports_calender', 'gallery-2021','aip_games', 'band_competition', 'commando_competition', 'duty_meet', 'duty_meet_shooting', 'equistrian_meet', 'pm_medal_for_life_saving','gallery-2022','gallery-2023')))
                            {
                                ?>
                                <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('#sports_gallery');?>">Event Gallery - 2024</a></li>
                                <?php
                            }
                            else
                            {
                                ?>
                                <li><a class="dropdown-item sprts_gallery" href="#sports_gallery">Event Gallery - 2024</a></li>
                                <?php
                            }
                            ?>
                            <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('aipscb-gallery-2023');?>">Event Gallery - 2023</a></li>
                            <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('aipscb-gallery-2022');?>">Event Gallery - 2022</a></li>
                            <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('aipscb-gallery-2021');?>">Event Gallery - 2021</a></li>
                            <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('aipscb-gallery-2019');?>">Event Gallery - 2019</a></li>
                            <li><a class="dropdown-item sprts_gallery" href="<?php echo base_url('aipscb-gallery-2018');?>">Event Gallery - 2018</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'awardee-gallery.php';?>">Awardees Gallery</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'media-coverage.php';?>">Media Coverage</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'circulars.php';?>">Circulars</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'news.php';?>">News</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('world-police-and-fire-games');?>" class="ready_to_jump">World Police and Fire Games</a>
                    </li>
                    <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('tenders-and-notices');?>" class="ready_to_jump">Tenders & Notices</a>
                    </li>
                    <!-- <li class="nav-item dropdown menu_pad_right list-inline-item">
                        <a class="nav-link dropdown-toggle" id="menu_4" href="javascript:;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Rule
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menu_4">
                            <!-- <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=164';?>">AIP Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=165';?>">Duty Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=166';?>">Equestrian Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=167';?>">Band Competition</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=168';?>">Duty Meet Shooting</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=204';?>">PM Medal for Life Saving</a></li>
                            <li><a class="dropdown-item" href="<?php echo $this->config->item('aipscb_nic_in').'rule.php?id=212';?>">Commando Competition </a></li> -->
                            <!-- <li><a class="dropdown-item" href="<?php echo base_url('aip-games');?>">AIP Games</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('duty-meet');?>">Duty Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('equistrian-meet');?>">Equestrian Meet</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('band-competition');?>">Band Competition</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('duty-meet-shooting');?>">Duty Meet Shooting</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('pm-medal-for-life-saving');?>">PM Medal for Life Saving</a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('commando-competition');?>">Commando Competition </a></li>
                        </ul>
                    </li>-->
                </ul>
            </div>
            <a href="https://www.wpfg2023.com/" target="_blank" class="hidden-mobile"><img src="<?php echo base_url();?>/assets/img/wpfg.png" style="height:80px;margin-right:36px;padding-right:25px;" class="mobile_logo"></a>
        </nav>
    </div>
    <?php
}
?>

<!-- #Start Archery Cluster page header -->
<?php
if (isset($page) && $page=='archery_cluster')
{
    ?>
    <div class="clstrBar gradnt_bg">
        <div class="container">
            <div class="clstrBarCntnt">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a href="javascript:void(0);" class="nav-link dropdown-toggle trimMe" data-toggle="dropdown">Download Files</a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <ul class="list-unstyled">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo base_url('assets/pdf/joining-instructions.pdf');?>" target="_blank" download>Download Joining Instruction</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo base_url('assets/pdf/travel-plan.pdf');?>" target="_blank" download>Download Travel Plan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo base_url('assets/pdf/committees.pdf');?>" target="_blank" download>Committees</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link lastUser" href="<?php echo base_url('assets/pdf/user-guide.pdf');?>" target="_blank" download>User Guide</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <a class="userTrim" href="https://crpf.allsport.in/crpfsport.apk">
                    <img src="<?php echo base_url('assets/archery_cluster/img/play-store.png');?>" alt="Get Android App" style="width:20px;height:20px;
                    margin-right:5px;">
                    Get Android App
                </a>
                <a class="nav-link usrNameMenuItem" style="background:rgba(255,255,255,0.5);" href="<?php echo $this->config->item('alsprt_url'),'login?ref=crpf&gameforsport=',$this->input->get('gameforsport');?>">
                    State/CPO Login
                </a>
            </div>
        </div>
    </div>

    <div class="container d-flex justify-content-between">
        <div class="clstrNavbar">
            <div class="clstrLogo">
                <a href="<?php echo base_url('7th-all-india-police-archery-championship-2018');?>">
                    <img src="<?php echo base_url('assets/archery_cluster/img/logo.png');?>" alt="7th All India Police Archery Championship-2018">
                </a>
                <p>
                    <a href="<?php echo base_url('7th-all-india-police-archery-championship-2018');?>">7<sup>th</sup> All India Police Archery Championship-2018</a>
                </p>
            </div>
            <div class="state_cpo">
                <a style="background:#222294;" href="<?php echo base_url('assets/archery_cluster/pdf/user-guide.pdf');?>" target="_blank" download>User Guide</a>
            </div>
        </div>
    </div>
    <?php
}
?>
<!-- #End Archery Cluster page header -->