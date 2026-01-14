<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section class="fire_banner">
    <picture>
        <!-- <source srcset="<?php echo base_url('assets/img/fire_games_banner.jpg');?>" media="(min-width: 768px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_767w.jpg');?>" media="(min-width: 577px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_576w.jpg');?>" media="(min-width: 481px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_480w.jpg');?>" media="(min-width: 320px)" /> -->
        <img src="<?php echo base_url('assets/img/wpfg2023.jpeg');?>" alt="World Police and Fire Games - 2023" style="height:500px;width:1920px;" height="200" width="1720" />
    </picture>
</section>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15 top_15">
                
                    <div class="mobile_padding">
                        <div class="btn-group">
                            <a href="javascript:;" class="site-btn site-btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Previous Year Games
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="<?php echo base_url('world-police-and-fire-games-2019');?>">2019</a>
                            </div>
                        </div>
                    </div>

                </div>

<section class="top_100 bottom_50 medal_tally_section">
    <div class="container">
        <div class="medal_details_blocks text-center">
            <h2>97 medals won in World Police and Fire Games - 2023, Winnipeg, Canada</h2>
            <div class="medals_container flex_display flex_align_center flex_align_vertical">
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/gold-medal.svg');?>" alt="Gold Medal in WPFG-2019"></span>
                    <strong>
                        75
                        <b>Gold</b>
                    </strong>
                </div>
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/silver-medal.svg');?>" alt="Silver Medal in WPFG-2019"></span>
                    <strong>
                        16
                        <b>Silver</b>
                    </strong>
                </div>
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/bronze-medal.svg');?>" alt="Bronze Medal in WPFG-2019"></span>
                    <strong>
                        6
                        <b>Bronze</b>
                    </strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="top_90 bottom_50 medal_tally_section">
    <div class="container">
        <div class="page_nav_block text-center">
            <div class="location_area work-areas flex_display flex_align_center flex_align_vertical">
                <a href="<?php echo $this->config->item('event_aipscb_url').'event_manager/wpfg#leader_sec';?>" class="location_block big_login_buttons" target="_blank">Medal Tally</a>
                <a href="#" class="location_block big_login_buttons" >Participants List</a>
                <a href="<?php echo $this->config->item('event_aipscb_url').'community/aipscb';?>" class="location_block big_login_buttons" target="_blank">Multimedia Wall</a>
                <!-- <a href="<?php echo base_url('aipscb-2018-events-brief');?>" class="location_block big_login_buttons">AIPSCB in WPFG Games</a> -->
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="card card-nav-tabs page_block">
            <div class="card-header custom_tab_header">
                <div class="nav-tabs-navigation">
                    <div class="nav-tabs-wrapper">
                        <ul class="nav nav-tabs" data-tabs="tabs"> 
                            <li class="nav-item">
                                <a class="nav-link active" tabindex="0" href="#participants" data-toggle="tab" id="myTab">Participants</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link gallery_active" href="#wpfg-gallery" data-toggle="tab">WPFG-Gallery</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body ">
                <div class="tab-content text-center">
                    <div class="tab-pane active" id="participants">
                        <div id="participation_list">
                            <div class="section-title top_30 bottom_30 text-center">
                                <span>WORLD POLICE AND FIRE GAMES - 2023</span>
                                <h2 class="title">Eventwise list of sportspersons participated<br class="breakbr">in 2023 world police and fire games</h2>
                            </div>
                            <div class="fire_table">
                                <div id="table_sports_filter" class="table_filter"></div>
                                <table class="table table-striped display dt-responsive" style="width: 100%" id="fire_players_table">
                                    <thead>
                                        <tr>
                                            <th data-priority="2" data-orderable="false" rowspan="2">S.No.</th>
                                            <th data-priority="3" data-orderable="false" rowspan="2">Photo</th>
                                            <th data-priority="1" data-orderable="false" rowspan="2">Name</th>
                                            <th data-priority="4" data-orderable="false" rowspan="2">Event</th>
                                            <th data-priority="5" data-orderable="false" colspan="3" style="border-bottom:none !important;">Medals</th>
                                            <th data-priority="9" data-orderable="false" rowspan="2">Total</th>
                                        </tr>
                                        <tr>
                                            <th data-priority="6" data-orderable="false">Gold</th>
                                            <th data-priority="7" data-orderable="false">Silver</th>
                                            <th data-priority="9" data-orderable="false">Bronze</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <!-- <tr>
                                            <td>1.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/1.png');?>" alt="Sher Singh">
                                                </span>
                                            </td>
                                            <td>Sher Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr> -->
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="wpfg-gallery">
                        <div class="section-title top_30 bottom_30 text-center">
                            <span>WORLD POLICE AND FIRE GAMES - 2023</span>
                            <h2 class="title">Gallery</h2>
                        </div>
                        <div class="isotope_items flex_display">
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g1.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g1.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g2.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g2.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g3.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g3.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g4.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g4.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g5.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g5.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g6.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g6.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g7.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g7.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g8.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g8.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g9.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g9.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g10.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g10.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g11.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g11.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g12.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g12.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g13.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g13.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g14.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g14.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g15.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2023/g15.jpg');?>" alt="World Police and Fire Games - 2023">
                                </span>
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>