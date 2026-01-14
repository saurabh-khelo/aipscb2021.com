<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section class="fire_banner">
    <picture>
        <source srcset="<?php echo base_url('assets/img/fire_games_banner.jpg');?>" media="(min-width: 768px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_767w.jpg');?>" media="(min-width: 577px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_576w.jpg');?>" media="(min-width: 481px)" />
        <source srcset="<?php echo base_url('assets/img/fire_games_banner_480w.jpg');?>" media="(min-width: 320px)" />
        <img src="<?php echo base_url('assets/img/fire_games_banner.jpg');?>" alt="World Police and Fire Games - 2019" />
    </picture>
</section>

<section class="top_100 bottom_50 medal_tally_section">
    <div class="container">
        <div class="medal_details_blocks text-center">
            <h2>286 medals won in World Police and Fire Games - 2019, Chengdu, China</h2>
            <div class="medals_container flex_display flex_align_center flex_align_vertical">
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/gold-medal.svg');?>" alt="Gold Medal in WPFG-2019"></span>
                    <strong>
                        139
                        <b>Gold</b>
                    </strong>
                </div>
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/silver-medal.svg');?>" alt="Silver Medal in WPFG-2019"></span>
                    <strong>
                        81
                        <b>Silver</b>
                    </strong>
                </div>
                <div class="medal_block flex_display flex_align_vertical">
                    <span><img src="<?php echo base_url('assets/img/bronze-medal.svg');?>" alt="Bronze Medal in WPFG-2019"></span>
                    <strong>
                        66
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
                <a href="<?php echo $this->config->item('event_aipscb_url').'event_manager/wpfg2019#leader_sec';?>" class="location_block big_login_buttons">Medal Tally</a>
                <a href="<?php echo base_url('world-police-and-fire-games-2019#participants');?>" class="location_block big_login_buttons myButton">Participants List</a>
                <a href="<?php echo $this->config->item('event_aipscb_url').'community/aipscb';?>" class="location_block big_login_buttons">Multimedia Wall</a>
                <a href="<?php echo base_url('aipscb-2018-events-brief');?>" class="location_block big_login_buttons">AIPSCB in WPFG Games</a>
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
                                <span>WORLD POLICE AND FIRE GAMES - 2019</span>
                                <h2 class="title">Eventwise list of sportspersons participated<br class="breakbr">in 2019 world police and fire games</h2>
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
                                            <td>1.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/1.png');?>" alt="Akashdeep Singh">
                                                </span>
                                            </td>
                                            <td>Akashdeep Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>2.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/2.png');?>" alt="Jagmeet Singh">
                                                </span>
                                            </td>
                                            <td>Jagmeet Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>3.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/3.png');?>" alt="Angrej Singh">
                                                </span>
                                            </td>
                                            <td>Angrej Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>4.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/4.png');?>" alt="Anup Kumar">
                                                </span>
                                            </td>
                                            <td>Anup Kumar</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>5.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/5.png');?>" alt="Pawan Verma">
                                                </span>
                                            </td>
                                            <td>Pawan Verma</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>6.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/6.png');?>" alt="Lovepreet Singh">
                                                </span>
                                            </td>
                                            <td>Lovepreet Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>7.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/7.png');?>" alt="Mehakpreet Singh">
                                                </span>
                                            </td>
                                            <td>Mehakpreet Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>8.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/8.png');?>" alt="Ranjit Singh">
                                                </span>
                                            </td>
                                            <td>Ranjit Singh</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>9.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/9.png');?>" alt="Thanga Vasanth Murugan">
                                                </span>
                                            </td>
                                            <td>Thanga Vasanth Murugan</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>10.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/10.png');?>" alt="Jasdeep Singh Dhillon">
                                                </span>
                                            </td>
                                            <td>Jasdeep Singh Dhillon</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>11.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/11.png');?>" alt="Prabhjot Singh">
                                                </span>
                                            </td>
                                            <td>Prabhjot Singh</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>12.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/12.png');?>" alt="Ankit Rathi">
                                                </span>
                                            </td>
                                            <td>Ankit Rathi</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>13.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/13.png');?>" alt="Navjor Singh">
                                                </span>
                                            </td>
                                            <td>Navjor Singh</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                            <td>5</td>
                                        </tr>
                                        <tr>
                                            <td>14.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/14.png');?>" alt="Gurlal Singh Dhaliwal">
                                                </span>
                                            </td>
                                            <td>Gurlal Singh Dhaliwal</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>15.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/15.png');?>" alt="Amarjeet">
                                                </span>
                                            </td>
                                            <td>Amarjeet</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>16.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/16.png');?>" alt="Nirvair Singh">
                                                </span>
                                            </td>
                                            <td>Nirvair Singh</td>
                                            <td>Track & Field</td>
                                            <td>4</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>5</td>
                                        </tr>
                                        <tr>
                                            <td>17.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/17.png');?>" alt="Ravindra Singh Rautela">
                                                </span>
                                            </td>
                                            <td>Ravindra Singh Rautela</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>3</td>
                                            <td>1</td>
                                            <td>6</td>
                                        </tr>
                                        <tr>
                                            <td>18.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/18.png');?>" alt="Gova Ram">
                                                </span>
                                            </td>
                                            <td>Gova Ram</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>3</td>
                                            <td>6</td>
                                        </tr>
                                        <tr>
                                            <td>19.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/19.png');?>" alt="Gagan Kumar Yadav">
                                                </span>
                                            </td>
                                            <td>Gagan Kumar Yadav</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>20.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/20.png');?>" alt="Radhey Kumar">
                                                </span>
                                            </td>
                                            <td>Radhey Kumar</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>4</td>
                                            <td>1</td>
                                            <td>6</td>
                                        </tr>
                                        <tr>
                                            <td>21.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/21.png');?>" alt="Ranga Kunnath">
                                                </span>
                                            </td>
                                            <td>Ranga Kunnath</td>
                                            <td>Track & Field</td>
                                            <td>3</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>22.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/22.png');?>" alt="Ayana Thomas">
                                                </span>
                                            </td>
                                            <td>Ayana Thomas</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>5</td>
                                        </tr>
                                        <tr>
                                            <td>23.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/23.png');?>" alt="Kochuthrasia Karimbanakuzhiyil Lalu">
                                                </span>
                                            </td>
                                            <td>Kochuthrasia Karimbanakuzhiyil Lalu</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>3</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>24.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/24.png');?>" alt="Khushbu Gupta">
                                                </span>
                                            </td>
                                            <td>Khushbu Gupta</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>25.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/25.png');?>" alt="Meenu">
                                                </span>
                                            </td>
                                            <td>Meenu</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>26.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/26.png');?>" alt="Veerpal Kaur">
                                                </span>
                                            </td>
                                            <td>Veerpal Kaur</td>
                                            <td>Track & Field</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>3</td>
                                            <td>5</td>
                                        </tr>
                                        <tr>
                                            <td>27.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/27.png');?>" alt="Athira Mohanan Chundapoyil Mohanan">
                                                </span>
                                            </td>
                                            <td>Athira Mohanan Chundapoyil Mohanan</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>28.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/28.png');?>" alt="Uma Maheswari Muniyandi">
                                                </span>
                                            </td>
                                            <td>Uma Maheswari Muniyandi</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                            <td>5</td>
                                        </tr>
                                        <tr>
                                            <td>29.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/29.png');?>" alt="Sonam">
                                                </span>
                                            </td>
                                            <td>Sonam</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>30.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/30.png');?>" alt="Tunlai Narzary">
                                                </span>
                                            </td>
                                            <td>Tunlai Narzary</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>31.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/31.png');?>" alt="Himani">
                                                </span>
                                            </td>
                                            <td>Himani</td>
                                            <td>Track & Field</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>32.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/32.png');?>" alt="Anita">
                                                </span>
                                            </td>
                                            <td>Anita</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>33.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/33.png');?>" alt="Rupinder Kaur">
                                                </span>
                                            </td>
                                            <td>Rupinder Kaur</td>
                                            <td>Track & Field</td>
                                            <td>3</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>34.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/34.png');?>" alt="Kumari Sangeeta">
                                                </span>
                                            </td>
                                            <td>Kumari Sangeeta</td>
                                            <td>Track & Field</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>35.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/35.png');?>" alt="Arvinda Rathwa">
                                                </span>
                                            </td>
                                            <td>Arvinda Rathwa</td>
                                            <td>Track & Field</td>
                                            <td>3</td>
                                            <td>3</td>
                                            <td>-</td>
                                            <td>6</td>
                                        </tr>

                                        <tr>
                                            <td>36.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/36.png');?>" alt="Sajan Prakash">
                                                </span>
                                            </td>
                                            <td>Sajan Prakash</td>
                                            <td>Swimming</td>
                                            <td>6</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>9</td>
                                        </tr>
                                        <tr>
                                            <td>37.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/37.png');?>" alt="Mandar Anandrao Divase">
                                                </span>
                                            </td>
                                            <td>Mandar Anandrao Divase</td>
                                            <td>Swimming</td>
                                            <td>8</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>10</td>
                                        </tr>
                                        <tr>
                                            <td>38.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/38.png');?>" alt="Puneet Rana">
                                                </span>
                                            </td>
                                            <td>Puneet Rana</td>
                                            <td>Swimming</td>
                                            <td>4</td>
                                            <td>2</td>
                                            <td>2</td>
                                            <td>8</td>
                                        </tr>
                                        <tr>
                                            <td>39.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/39.png');?>" alt="Vinay Krishna Chindiri">
                                                </span>
                                            </td>
                                            <td>Vinay Krishna Chindiri</td>
                                            <td>Swimming</td>
                                            <td>4</td>
                                            <td>5</td>
                                            <td>-</td>
                                            <td>9</td>
                                        </tr>
                                        <tr>
                                            <td>40.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/40.png');?>" alt="Richa Mishra">
                                                </span>
                                            </td>
                                            <td>Richa Mishra</td>
                                            <td>Swimming</td>
                                            <td>6</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>9</td>
                                        </tr>

                                        <tr>
                                            <td>41.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/41.png');?>" alt="Chaman Singh">
                                                </span>
                                            </td>
                                            <td>Chaman Singh</td>
                                            <td>Archery</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>42.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/42.png');?>" alt="Kilenmeren">
                                                </span>
                                            </td>
                                            <td>Kilenmeren</td>
                                            <td>Archery</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>43.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/43.png');?>" alt="Robert Sharma Gurumayum">
                                                </span>
                                            </td>
                                            <td>Robert Sharma Gurumayum</td>
                                            <td>Archery</td>
                                            <td>3</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>44.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/44.png');?>" alt="Bhagwan Das">
                                                </span>
                                            </td>
                                            <td>Bhagwan Das</td>
                                            <td>Archery</td>
                                            <td>3</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>45.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/45.png');?>" alt="Zhokhoto Demo">
                                                </span>
                                            </td>
                                            <td>Zhokhoto Demo</td>
                                            <td>Archery</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>46.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/46.png');?>" alt="Basanta Singh Sorokhaibam">
                                                </span>
                                            </td>
                                            <td>Basanta Singh Sorokhaibam</td>
                                            <td>Archery</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>47.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/47.png');?>" alt="Ishita">
                                                </span>
                                            </td>
                                            <td>Ishita</td>
                                            <td>Archery</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>48.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/48.png');?>" alt="Sumandeep Kaur">
                                                </span>
                                            </td>
                                            <td>Sumandeep Kaur</td>
                                            <td>Archery</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>49.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/49.png');?>" alt="Monali Chandraharsh Jadhao">
                                                </span>
                                            </td>
                                            <td>Monali Chandraharsh Jadhao</td>
                                            <td>Archery</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>50.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/50.png');?>" alt="Supyar">
                                                </span>
                                            </td>
                                            <td>Supyar</td>
                                            <td>Archery</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>51.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/51.png');?>" alt="Shimphrui Lydia">
                                                </span>
                                            </td>
                                            <td>Shimphrui Lydia</td>
                                            <td>Archery</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>52.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/52.png');?>" alt="Pallabi Das">
                                                </span>
                                            </td>
                                            <td>Pallabi Das</td>
                                            <td>Archery</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>

                                        <tr>
                                            <td>53.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/53.png');?>" alt="Ashish">
                                                </span>
                                            </td>
                                            <td>Ashish</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>54.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/54.png');?>" alt="Sahdev Hooda">
                                                </span>
                                            </td>
                                            <td>Sahdev Hooda</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>55.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/55.png');?>" alt="Parmod Kumar">
                                                </span>
                                            </td>
                                            <td>Parmod Kumar</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>56.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/56.png');?>" alt="Rohit">
                                                </span>
                                            </td>
                                            <td>Rohit</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>57.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/57.png');?>" alt="Brijesh Yadav">
                                                </span>
                                            </td>
                                            <td>Brijesh Yadav</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>58.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/58.png');?>" alt="Berinder Singh">
                                                </span>
                                            </td>
                                            <td>Berinder Singh</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>59.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/59.png');?>" alt="Krishan Sharma">
                                                </span>
                                            </td>
                                            <td>Krishan Sharma</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>60.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/60.png');?>" alt="Vanlalduati">
                                                </span>
                                            </td>
                                            <td>Vanlalduati</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>61.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/61.png');?>" alt="Meenakumari Devi Maisnam">
                                                </span>
                                            </td>
                                            <td>Meenakumari Devi Maisnam</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>62.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/62.png');?>" alt="Sandhyarani Devi Yengkhom">
                                                </span>
                                            </td>
                                            <td>Sandhyarani Devi Yengkhom</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>63.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/63.png');?>" alt="Rekha Tewatia">
                                                </span>
                                            </td>
                                            <td>Rekha Tewatia</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>64.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/64.png');?>" alt="Lalbuatsaihi">
                                                </span>
                                            </td>
                                            <td>Lalbuatsaihi</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>65.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/65.png');?>" alt="Priyanka Thakur">
                                                </span>
                                            </td>
                                            <td>Priyanka Thakur</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>66.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/66.png');?>" alt="Bunty">
                                                </span>
                                            </td>
                                            <td>Bunty</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>67.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/67.png');?>" alt="Lalfakmawii Ralte">
                                                </span>
                                            </td>
                                            <td>Lalfakmawii Ralte</td>
                                            <td>Boxing</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>68.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/68.png');?>" alt="Kavita">
                                                </span>
                                            </td>
                                            <td>Kavita</td>
                                            <td>Boxing</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>

                                        <tr>
                                            <td>69.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/69.png');?>" alt="Manohar Singh">
                                                </span>
                                            </td>
                                            <td>Manohar Singh</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>70.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/70.png');?>" alt="Rajender Kumar">
                                                </span>
                                            </td>
                                            <td>Rajender Kumar</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>71.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/71.png');?>" alt="Youngdeep Singh">
                                                </span>
                                            </td>
                                            <td>Youngdeep Singh</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>72.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/72.png');?>" alt="Chhagan Meena">
                                                </span>
                                            </td>
                                            <td>Chhagan Meena</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>73.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/73.png');?>" alt="Gurpreet Singh">
                                                </span>
                                            </td>
                                            <td>Gurpreet Singh</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>74.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/74.png');?>" alt="Harpreet Singh">
                                                </span>
                                            </td>
                                            <td>Harpreet Singh</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>75.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/75.png');?>" alt="Sumit">
                                                </span>
                                            </td>
                                            <td>Sumit</td>
                                            <td>Wrestling</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>76.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/76.png');?>" alt="Baljit">
                                                </span>
                                            </td>
                                            <td>Baljit</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>77.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/77.png');?>" alt="Pardeep Kumar">
                                                </span>
                                            </td>
                                            <td>Pardeep Kumar</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>78.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/78.png');?>" alt="Sombir">
                                                </span>
                                            </td>
                                            <td>Sombir</td>
                                            <td>Wrestling</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>79.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/79.png');?>" alt="Naresh Kumar">
                                                </span>
                                            </td>
                                            <td>Naresh Kumar</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>80.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/80.png');?>" alt="Vishal Singh">
                                                </span>
                                            </td>
                                            <td>Vishal Singh</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>81.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/82.png');?>" alt="Manjeet">
                                                </span>
                                            </td>
                                            <td>Manjeet </td>
                                            <td>Wrestling</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>82.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/84.png');?>" alt="Dushyant Kumar">
                                                </span>
                                            </td>
                                            <td>Dushyant Kumar</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>83.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/85.png');?>" alt="Nirmala Devi">
                                                </span>
                                            </td>
                                            <td>Nirmala Devi</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>84.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/86.png');?>" alt="Mamta">
                                                </span>
                                            </td>
                                            <td>Mamta</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>85.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/87.png');?>" alt="Neetu">
                                                </span>
                                            </td>
                                            <td>Neetu</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>86.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/88.png');?>" alt="Manisha">
                                                </span>
                                            </td>
                                            <td>Manisha</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>87.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/89.png');?>" alt="Pooja Tomar">
                                                </span>
                                            </td>
                                            <td>Pooja Tomar</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>88.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/90.png');?>" alt="Geetika Jakhar">
                                                </span>
                                            </td>
                                            <td>Geetika Jakhar</td>
                                            <td>Wrestling</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>89.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/91.png');?>" alt="Mohani">
                                                </span>
                                            </td>
                                            <td>Mohani</td>
                                            <td>Wrestling</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>

                                        <tr>
                                            <td>90.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/92.png');?>" alt="Sansuma Narzary">
                                                </span>
                                            </td>
                                            <td>Sansuma Narzary</td>
                                            <td>Taekwondo</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>91.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/93.png');?>" alt="Sunil Kumar">
                                                </span>
                                            </td>
                                            <td>Sunil Kumar</td>
                                            <td>Taekwondo</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>92.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/94.png');?>" alt="Suraj Sanjay Singh">
                                                </span>
                                            </td>
                                            <td>Suraj Sanjay Singh</td>
                                            <td>Taekwondo</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>93.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/95.png');?>" alt="Ajaypal Singh">
                                                </span>
                                            </td>
                                            <td>Ajaypal Singh</td>
                                            <td>Taekwondo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>94.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/96.png');?>" alt="Seema Kannaujiya">
                                                </span>
                                            </td>
                                            <td>Seema Kannaujiya</td>
                                            <td>Taekwondo</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>95.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/97.png');?>" alt="Sabita Ramchiary">
                                                </span>
                                            </td>
                                            <td>Sabita Ramchiary</td>
                                            <td>Taekwondo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>96.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/98.png');?>" alt="Aarti Khakal">
                                                </span>
                                            </td>
                                            <td>Aarti Khakal</td>
                                            <td>Taekwondo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>97.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/99.png');?>" alt="Vimmie Moirangthem">
                                                </span>
                                            </td>
                                            <td>Vimmie Moirangthem</td>
                                            <td>Taekwondo</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>

                                        <tr>
                                            <td>98.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/100.png');?>" alt="Harmeet">
                                                </span>
                                            </td>
                                            <td>Harmeet</td>
                                            <td>Judo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>99.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/101.png');?>" alt="Jasleen Singh Saini">
                                                </span>
                                            </td>
                                            <td>Jasleen Singh Saini</td>
                                            <td>Judo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>100.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/102.png');?>" alt="Vishal Ruhil">
                                                </span>
                                            </td>
                                            <td>Vishal Ruhil</td>
                                            <td>Judo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>101.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/103.png');?>" alt="Jobandeep Singh">
                                                </span>
                                            </td>
                                            <td>Jobandeep Singh</td>
                                            <td>Judo</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>102.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/105.png');?>" alt="Avtar Singh">
                                                </span>
                                            </td>
                                            <td>Avtar Singh</td>
                                            <td>Judo</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>103.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/106.png');?>" alt="Udayvir Singh">
                                                </span>
                                            </td>
                                            <td>Udayvir Singh</td>
                                            <td>Judo</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>104.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/109.png');?>" alt="Jina Devi Chongtham">
                                                </span>
                                            </td>
                                            <td>Jina Devi Chongtham</td>
                                            <td>Judo</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>105.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/110.png');?>" alt="Priyanka">
                                                </span>
                                            </td>
                                            <td>Priyanka</td>
                                            <td>Judo</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>

                                        <tr>
                                            <td>106.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/111.png');?>" alt="Sahil">
                                                </span>
                                            </td>
                                            <td>Sahil</td>
                                            <td>Shooting</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>107.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/112.png');?>" alt="Maneesh Kumar">
                                                </span>
                                            </td>
                                            <td>Maneesh Kumar</td>
                                            <td>Shooting</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>108.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/113.png');?>" alt="Ram Swaroop">
                                                </span>
                                            </td>
                                            <td>Ram Swaroop</td>
                                            <td>Shooting</td>
                                            <td>2</td>
                                            <td>-</td>
                                            <td>2</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>109.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/114.png');?>" alt="Shamsher Singh Bhandari">
                                                </span>
                                            </td>
                                            <td>Shamsher Singh Bhandari</td>
                                            <td>Shooting</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>110.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/115.png');?>" alt="Vimlesh Kumar Rathour">
                                                </span>
                                            </td>
                                            <td>Vimlesh Kumar Rathour</td>
                                            <td>Shooting</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>111.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/116.png');?>" alt="Monu Kumar">
                                                </span>
                                            </td>
                                            <td>Monu Kumar</td>
                                            <td>Shooting</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>112.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/117.png');?>" alt="Samaresh Jung">
                                                </span>
                                            </td>
                                            <td>Samaresh Jung</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>113.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/118.png');?>" alt="Harpreet Singh">
                                                </span>
                                            </td>
                                            <td>Harpreet Singh</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>114.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/119.png');?>" alt="Mahendra Singh">
                                                </span>
                                            </td>
                                            <td>Mahendra Singh</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>115.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/120.png');?>" alt="Amit Kumar">
                                                </span>
                                            </td>
                                            <td>Amit Kumar</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>116.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/121.png');?>" alt="Pawan Kumar Thami">
                                                </span>
                                            </td>
                                            <td>Pawan Kumar Thami</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>117.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/122.png');?>" alt="Suresh Mali">
                                                </span>
                                            </td>
                                            <td>Suresh Mali</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>118.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/123.png');?>" alt="Anjum Moudgil">
                                                </span>
                                            </td>
                                            <td>Anjum Moudgil</td>
                                            <td>Shooting</td>
                                            <td>5</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>6</td>
                                        </tr>
                                        <tr>
                                            <td>119.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/124.png');?>" alt="Elizabeth Susan Koshy">
                                                </span>
                                            </td>
                                            <td>Elizabeth Susan Koshy</td>
                                            <td>Shooting</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>120.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/125.png');?>" alt="Kuheli Gangulee">
                                                </span>
                                            </td>
                                            <td>Kuheli Gangulee</td>
                                            <td>Shooting</td>
                                            <td>1</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>2</td>
                                        </tr>
                                        <tr>
                                            <td>121.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/126.png');?>" alt="Ruby Rani">
                                                </span>
                                            </td>
                                            <td>Ruby Rani</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>3</td>
                                        </tr>
                                        <tr>
                                            <td>122.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/127.png');?>" alt="Lajjakumari Tilakpuri Gauswami">
                                                </span>
                                            </td>
                                            <td>Lajjakumari Tilakpuri Gauswami</td>
                                            <td>Shooting</td>
                                            <td>2</td>
                                            <td>1</td>
                                            <td>1</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>123.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/128.png');?>" alt="Pushpanjali Rana">
                                                </span>
                                            </td>
                                            <td>Pushpanjali Rana</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>124.</td>
                                            <td>
                                                <span class="fire_table_img">
                                                    <img src="<?php echo base_url('assets/img/chengdu-players/129.png');?>" alt="Neeraj Kaur">
                                                </span>
                                            </td>
                                            <td>Neeraj Kaur</td>
                                            <td>Shooting</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="wpfg-gallery">
                        <div class="section-title top_30 bottom_30 text-center">
                            <span>WORLD POLICE AND FIRE GAMES - 2019</span>
                            <h2 class="title">Gallery</h2>
                        </div>
                        <div class="isotope_items flex_display">
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-47.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-47.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-48.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-48.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-50.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-50.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-51.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-51.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-52.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-52.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-53.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-53.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-54.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-54.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-55.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-55.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-56.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-56.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-57.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-57.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-58.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-58.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-59.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-59.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-60.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-60.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>

                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-46.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-46.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-25.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-25.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-26.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-26.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-27.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-27.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-28.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-28.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-29.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-29.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-30.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-30.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-31.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-31.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-32.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-32.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-33.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-33.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-34.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-34.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-35.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-35.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-36.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-36.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-37.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-37.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-38.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-38.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-39.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-39.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-40.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-40.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-41.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-41.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-42.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-42.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-43.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-43.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-44.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-44.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-45.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-45.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-1.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-1.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-2.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-2.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-3.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-3.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-4.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-4.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-5.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-5.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-6.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-6.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-7.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-7.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-8.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-8.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-9.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-9.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-10.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-10.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-11.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-11.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-12.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-12.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-13.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-13.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-14.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-14.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-15.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-15.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-16.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-16.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-17.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-17.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-18.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-18.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-19.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-19.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-20.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-20.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-21.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-21.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-22.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-22.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-23.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-23.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-24.jpg');?>" class="wpfg_img link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <span>
                                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-24.jpg');?>" alt="World Police and Fire Games - 2019">
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>