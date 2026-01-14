<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="sports_gallery" class="portfolio color-bg text-center">
<div class="container outter">

    <div class="section-title bottom_30">
    <span>EVENT GALLERY - 2022</span>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
            <div class="blink_btn">
                <a class="site-btn site-btn-sm" href="<?php echo base_url('#sports_gallery');?>">Latest Year Gallery</a>
            </div>
        </div>
    </div>

    <h2 class="title" id="gallery_title"></h2>

    <div id="desktop_filters_2019" class="portfolio_filter">
        <ul class="navbar-nav">
            <li><a onclick='document.getElementById("gallery_title").innerHTML = ""' data-filter="*" href="javascript:;" class="select-cat">All</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st All India Police Athletics Cluster - 2022"' data-filter=".athletics" href="javascript:;">71st All India Police Athletics Cluster - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "13th All India Police Commando Competition - 2022"' data-filter=".commando" href="javascript:;">13th All India Police Commando Competition - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st B.N. Mullick Football Championship - 2022"' data-filter=".football" href="javascript:;">71st B.N. Mullick Football Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "26th All India Police Golf (GOs) Tournament - 2022"' data-filter=".golf" href="javascript:;">26th All India Police Golf (GOs) Tournament - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "22nd All India Police Water Sports (Men & Women) - 2022"' data-filter=".water_sports" href="javascript:;">22nd All India Police Water Sports (Men & Women) - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "23rd All India Police Band Competition - 2022"' data-filter=".band" href="javascript:;">23rd All India Police Band Competition - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "15th All India Police Badminton Championship - 2022"' data-filter=".badminton" href="javascript:;">15th All India Police Badminton Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "66th All India Police Duty Meet - 2022"' data-filter=".duty_meet" href="javascript:;">66th All India Police Duty Meet - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "23rd All India Police Shooting (AIPDM) - 2022"' data-filter=".shooting_aipdm" href="javascript:;">23rd All India Police Shooting (AIPDM) - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "11th AIP Archery - 2022"' data-filter=".archery" href="javascript:;">11th AIP Archery - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st AIP Volleyball Cluster - 2022"' data-filter=".volleyball" href="javascript:;">71st AIP Volleyball Cluster - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st Hockey Championship - 2022"' data-filter=".hockey" href="javascript:;">71st Hockey Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st Wrestling Cluster - 2022"' data-filter=".wrestling" href="javascript:;">71st Wrestling Cluster - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "23rd Lawn Tennis(GOs) Championship - 2022"' data-filter=".lawn_tennis" href="javascript:;">23rd Lawn Tennis(GOs) Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "41st All India Police Equestrian & Mounted Police Duty Meet - 2022"' data-filter=".equestrian" href="javascript:;">41st All India Police Equestrian & Mounted Police Duty Meet - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "Senior National Pencaksilat Championship - 2022"' data-filter=".pencaksilat" href="javascript:;">Senior National Pencaksilat Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "7th AIP Judo Cluster - 2022"' data-filter=".judo" href="javascript:;">7th AIP Judo Cluster - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "Senior National Judo Championship - 2022-23"' data-filter=".judo_championship" href="javascript:;">Senior National Judo Championship - 2022-23</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "71st AIP Aquatic & Cross Country Championship - 2022"' data-filter=".aquatic" href="javascript:;">71st AIP Aquatic & Cross Country Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "Equestrian and Police Duty Meet - 2022"' data-filter=".equestrian_duty_meet" href="javascript:;">Equestrian and Police Duty Meet - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "2nd Hockey India Senior Women Inter Department National Championship - 2022"' data-filter=".intdep_senw_national_hockey" href="javascript:;">2nd Hockey India Senior Women Inter Department National Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "41st NTPC Sr (M&W) National Archery Championship - 2022"' data-filter=".ntpc_archery" href="javascript:;">41st NTPC Sr (M&W) National Archery Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "IWLF Sr (Men & Women) National Weightlifting Championship - 2022"' data-filter=".iwlf_weightlifiting" href="javascript:;">IWLF Sr (Men & Women) National Weightlifting Championship - 2022</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "32nd National Kayaking and Canoeing Sprint Senior Men and Women Championship - 2022"' data-filter=".canoeing" href="javascript:;">32nd National Kayaking and Canoeing Sprint - 2022</a></li>            
        </ul>
    </div>

    <div id="mobile_filters_2019" class="top_30 bottom_15">
        <select class="form-control mobile_filter_gallery" onchange="changeTitle2019(this.value)">
            <option value="*">All</option>
            <option value=".athletics">71st All India Police Athletics Cluster - 2022</option>
            <option value=".commando">13th All India Police Commando Competition - 2022</option>
            <option value=".football">71st B.N. Mullick Football Championship - 2022</option>
            <option value=".golf">26th All India Police Golf (GOs) Tournament - 2022</option>
            <option value=".water_sports">22nd All India Police Water Sports (Men & Women) - 2022</option>
            <option value=".band">23rd All India Police Band Competition - 2022</option>
            <option value=".badminton">15th AIP Badminton Championship - 2022</option>
            <option value=".duty_meet">66th All India Police Duty Meet - 2022</option>
            <option value=".shooting_aipdm">23rd All India Police Shooting (AIPDM) - 2022</option>
            <option value=".archery">11th AIP Archery - 2022</option>
            <option value=".volleyball">71st AIP Volleyball Cluster - 2022</option>
            <option value=".hockey">71st Hockey Championship - 2022</option>
            <option value=".wrestling">71st Wrestling Cluster - 2022</option>
            <option value=".lawn_tennis">23rd Lawn Tennis(GOs) Championship - 2022</option>
            <option value=".equestrian">41st All India Police Equestrian & Mounted Police Duty Meet - 2022</option>
            <option value=".pencaksilat">Senior National Pencaksilat Championship - 2022</option>
            <option value=".judo">7th AIP Judo Cluster - 2022</option>
            <option value=".judo_championship">Senior National Judo Championship - 2022-23</option>
            <option value=".aquatic">71st AIP Aquatic & Cross Country Championship - 2022</option>
            <option value=".equestrian_duty_meet">Equestrian and Police Duty Meet - 2022</option>
            <option value=".intdep_senw_national_hockey">2nd Hockey India Senior Women Inter Department National Championship - 2022</option>
            <option value=".ntpc_archery">41st NTPC Sr (M&W) National Archery Championship - 2022</option>
            <option value=".iwlf_weightlifiting">IWLF Sr (Men & Women) National Weightlifting Championship - 2022</option>
            <option value=".canoeing">32nd National Kayaking and Canoeing Sprint - 2022</option>            
        </select>
        <script>
            function changeTitle2019(objVal)
            {
                if (objVal=='*') {
                    document.getElementById("gallery_title").innerHTML = "";
                }   else if (objVal=='.athletics') {
                    document.getElementById("gallery_title").innerHTML = "71st All India Police Athletics Cluster - 2022";
                }   
                    else if (objVal=='.commando') {
                    document.getElementById("gallery_title").innerHTML = "13th All India Police Commando Competition - 2022";
                }   else if (objVal=='.football') {
                    document.getElementById("gallery_title").innerHTML = "71st B.N. Mullick Football Championship - 2022";
                }   else if (objVal=='.golf') {
                    document.getElementById("gallery_title").innerHTML = "26th All India Police Golf (GOs) Tournament - 2022";
                }   else if (objVal=='.water_sports') {
                    document.getElementById("gallery_title").innerHTML = "22nd All India Police Water Sports (Men & Women) - 2022";
                }   else if (objVal=='.band') {
                    document.getElementById("gallery_title").innerHTML = "23rd All India Police Band Competition - 2022";
                }   else if (objVal=='.badminton') {
                    document.getElementById("gallery_title").innerHTML = "15th AIP Badminton Championship - 2022";
                }   else if (objVal=='.duty_meet') {
                    document.getElementById("gallery_title").innerHTML = "66th All India Police Duty Meet - 2022";
                }   else if (objVal=='.shooting_aipdm') {
                    document.getElementById("gallery_title").innerHTML = "23rd All India Police Shooting (AIPDM) - 2022";
                }  else if (objVal=='.archery') {
                    document.getElementById("gallery_title").innerHTML = "11th AIP Archery - 2022";
                } else if (objVal=='.volleyball') {
                    document.getElementById("gallery_title").innerHTML = "71st AIP Volleyball Cluster - 2022";
                } else if (objVal=='.hockey') {
                    document.getElementById("gallery_title").innerHTML = "71st Hockey Championship - 2022";
                } else if (objVal=='.wrestling') {
                    document.getElementById("gallery_title").innerHTML = "71st Wrestling Cluster - 2022";
                } else if (objVal=='.lawn_tennis') {
                    document.getElementById("gallery_title").innerHTML = "23rd Lawn Tennis(GOs) Championship - 2022";
                } else if (objVal=='.equestrian') {
                    document.getElementById("gallery_title").innerHTML = "41st All India Police Equestrian & Mounted Police Duty Meet - 2022";
                } else if (objVal=='.pencaksilat') {
                    document.getElementById("gallery_title").innerHTML = "Senior National Pencaksilat Championship - 2022";
                } else if (objVal=='.judo') {
                    document.getElementById("gallery_title").innerHTML = "7th AIP Judo Cluster - 2022";
                } else if (objVal=='.judo_championship') {
                    document.getElementById("gallery_title").innerHTML = "Senior National Judo Championship - 2022-23";
                } else if (objVal=='.aquatic') {
                    document.getElementById("gallery_title").innerHTML = "71st AIP Aquatic & Cross Country Championship - 2022";
                } else if (objVal=='.equestrian_duty_meet') {
                    document.getElementById("gallery_title").innerHTML = "Equestrian and Police Duty Meet - 2022";
                } else if (objVal=='.intdep_senw_national_hockey') {
                    document.getElementById("gallery_title").innerHTML = "2nd Hockey India Senior Women Inter Department National Championship - 2022";
                } else if (objVal=='.ntpc_archery') {
                    document.getElementById("gallery_title").innerHTML = "41st NTPC Sr (M&W) National Archery Championship - 2022";
                } else if (objVal=='.iwlf_weightlifiting') {
                    document.getElementById("gallery_title").innerHTML = "IWLF Sr (Men & Women) National Weightlifting Championship - 2022";
                } else if (objVal=='.canoeing') {
                    document.getElementById("gallery_title").innerHTML = "32nd National Kayaking and Canoeing Sprint Senior Men and Women Championship - 2022";
                }
            }
        </script>
    </div>
</div>

<!--Gallery 2019 -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="perfectScroll">
            <div class="isotope_items flex_display">


                <!-- Athletics Event  -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_1.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_1.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_2.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_2.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_3.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_3.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_4.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_4.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_5.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_5.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_6.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_6.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_7.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_7.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_8.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_8.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_9.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_9.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_10.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_10.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_11.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_11.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_12.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_12.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_13.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_13.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_14.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_14.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_15.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_15.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_16.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_16.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_17.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_17.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_18.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_18.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_19.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_19.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_20.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_20.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_21.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_21.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_22.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_22.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_23.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_23.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_24.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_24.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_25.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_25.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_26.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_26.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_27.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_27.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_28.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_28.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_29.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_29.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_30.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_30.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_31.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_31.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_32.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_32.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_33.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_33.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_34.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_34.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_35.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_35.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_36.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_36.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_37.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_37.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_38.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_38.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_39.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_39.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_40.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_40.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_41.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_41.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_42.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_42.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_43.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_43.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_44.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_44.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_45.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_45.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_46.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_46.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_47.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_47.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_48.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_48.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_49.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_49.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_50.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_50.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_51.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_51.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_52.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_52.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_53.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_53.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_54.jpg');?>" class="single_item athletics link col-md-4 colsm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_54.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_55.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_55.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_56.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/athletics/athletics_56.jpg');?>" alt="71st All India Police Athletics Cluster - 2022">
                </a>

                <!-- End Athletic Event -->


                <!-- Commando Event  -->

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_1.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_1.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_2.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_2.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_3.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_3.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_4.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_4.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_5.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_5.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_6.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_6.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_7.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_7.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_8.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_8.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_9.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_9.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_10.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_10.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_11.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_11.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_12.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_12.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_13.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_13.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_14.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_14.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_15.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_15.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_16.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_16.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_17.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_17.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_18.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_18.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_19.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_19.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_20.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_20.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_21.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_21.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_22.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_22.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_23.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_23.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_24.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_24.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_25.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_25.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_26.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_26.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_27.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_27.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_28.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_28.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_29.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_29.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_30.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_30.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a> -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_31.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_31.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_32.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_32.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_33.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_33.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_34.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_34.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_35.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_35.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_36.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_36.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_37.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_37.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_38.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_38.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_39.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_39.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_40.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_40.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_41.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_41.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_42.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_42.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_43.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_43.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_44.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_44.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_45.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_45.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_46.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_46.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_47.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_47.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_48.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_48.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_49.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_49.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_50.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_50.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_51.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_51.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_52.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_52.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_53.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_53.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_54.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_54.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_55.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_55.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_56.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_56.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_57.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_57.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_58.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_58.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_59.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_59.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_60.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_60.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_61.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_61.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_62.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_62.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_63.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_63.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_64.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_64.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_65.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_65.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_66.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_66.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_67.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_67.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_68.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_68.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_69.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_69.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_70.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_70.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_71.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_71.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_72.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_72.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_73.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/commando/commando_73.jpg');?>" alt="13th All India Police Commando Competition - 2022">
                </a>

                <!-- End Commando Event -->

                <!-- Football Event  -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_1.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_1.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_2.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_2.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_3.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_3.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_4.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_4.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_5.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_5.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_6.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_6.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_7.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_7.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_8.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_8.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_9.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_9.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_10.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_10.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_11.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_11.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_12.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_12.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_13.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_13.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_14.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_14.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_15.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_15.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_16.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_16.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_17.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_17.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_18.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_18.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_19.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_19.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_20.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_20.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_21.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_21.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_22.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_22.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_23.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_23.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_24.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_24.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_25.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_25.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_26.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_26.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_27.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_27.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_28.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_28.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_29.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_29.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_30.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_30.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_31.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_31.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_32.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_32.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_33.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_33.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_34.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_34.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_35.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_35.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_36.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_36.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_37.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_37.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_38.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_38.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_39.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_39.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_40.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_40.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_41.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_41.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_42.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_42.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/football/football_43.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/football/football_43.jpg');?>" alt="71st B.N. Mullick Football Championship - 2022">
                </a>

                <!-- Golf Event  -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_1.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_1.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_2.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_2.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_3.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_3.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_4.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_4.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_5.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_5.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_6.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_6.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_7.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_7.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_8.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_8.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_9.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_9.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_10.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_10.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_11.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/golf/golf_11.jpg');?>" alt="26th All India Police Golf (GOs) Tournament - 2022">
                </a>
                <!-- End Golf Event -->
                <!-- Water Sports  -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_1.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_1.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_2.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_2.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_3.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_3.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_4.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_4.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_5.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_5.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_6.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_6.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_7.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_7.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_8.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_8.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_9.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_9.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_10.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_10.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_11.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_11.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_12.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_12.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_13.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_13.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_14.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/water-sports/water_sports_14.jpg');?>" alt="22nd All India Police Water Sports (Men & Women) - 2022">
                </a>

                <!-- End Water Sports  -->

                <!-- Band Event Start  -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_1.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_1.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_2.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_2.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_3.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_3.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_4.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_4.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_5.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_5.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_6.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_6.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_7.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_7.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_8.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_8.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_9.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_9.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_10.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_10.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_11.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_11.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_12.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_12.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_13.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_13.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_14.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_14.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_15.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_15.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_16.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_16.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_17.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_17.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_18.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_18.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_19.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_19.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_20.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_20.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_21.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_21.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_22.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_22.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_23.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_23.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_24.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_24.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_25.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_25.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_26.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_26.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_27.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_27.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_28.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_28.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_29.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_29.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_30.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_30.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_31.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_31.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_32.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_32.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_33.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_33.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_34.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_34.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_35.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_35.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/band/band_36.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/band/band_36.jpg');?>" alt="23rd All India Police Band Competition - 2022">
                </a>

                <!-- Band Event End -->

                <!-- Badminton Event Start -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_1.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_1.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_2.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_2.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_3.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_3.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_4.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_4.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_5.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_5.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_6.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_6.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_7.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_7.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_8.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_8.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_9.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_9.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_10.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_10.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_11.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_11.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_12.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_12.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_13.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_13.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_14.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_14.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_15.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_15.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_16.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_16.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_17.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_17.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_18.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_18.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_19.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_19.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_20.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_20.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_21.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_21.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_22.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_22.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_23.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_23.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_24.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/badminton/badminton_24.jpg');?>" alt="15th AIP Badminton Championship - 2022">
                </a>

                <!-- Badminton Event End -->

                <!-- Duty Meet starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_1.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_1.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_2.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_2.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_3.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_3.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_4.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_4.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_5.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_5.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_6.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_6.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_7.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_7.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_8.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_8.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_9.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_9.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_10.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_10.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_11.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_11.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_12.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_12.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_13.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_13.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_14.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_14.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_15.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_15.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_16.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_16.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_17.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_17.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_18.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_18.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_19.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_19.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_20.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_20.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_21.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_21.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_22.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_22.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_23.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_23.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_24.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_24.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_25.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_25.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_26.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_26.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_27.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_27.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_28.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_28.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_29.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_29.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_30.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_30.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_31.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_31.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_32.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_32.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_33.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_33.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_34.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_34.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_35.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_35.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_36.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_36.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_37.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_37.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_38.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_38.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_39.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_39.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_40.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_40.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_41.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_41.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_42.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_42.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_43.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_43.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_44.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_44.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_45.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_45.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_46.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_46.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_47.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_47.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_48.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_48.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_49.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_49.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_50.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_50.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_51.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_51.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_52.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_52.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_53.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_53.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_54.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_54.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_55.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_55.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_56.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_56.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_57.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_57.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_58.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_58.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_59.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_59.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_60.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_60.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_61.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_61.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_62.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_62.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_63.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_63.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_64.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_64.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_65.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_65.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_66.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_66.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_67.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_67.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_68.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_68.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_69.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_69.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_70.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_70.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_71.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_71.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_72.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_72.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_73.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_73.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_74.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_74.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_75.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_75.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_76.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_76.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_77.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_77.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_78.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_78.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_79.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_79.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_80.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_80.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_81.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_81.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_82.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_82.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_83.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_83.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_84.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_84.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_85.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_85.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_86.jpg');?>" class="single_item duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/duty-meet/duty_meet_86.jpg');?>" alt="66th All India Police Duty Meet - 2022">
                </a>
                <!-- Duty Meet End -->
                <!-- Shooting AIPDM starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-1.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-1.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-2.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-2.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-3.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-3.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-4.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-4.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-5.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-5.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-6.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-6.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-7.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-7.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-8.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-8.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-9.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-9.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-10.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-10.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-11.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-11.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-12.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-12.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-13.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-13.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-14.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-14.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-15.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-15.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-16.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-16.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-17.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-17.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-18.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-18.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-19.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-19.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-20.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-20.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-21.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-21.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-22.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-22.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-23.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-23.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a> -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-24.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-24.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-25.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-25.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-26.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-26.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-27.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-27.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-28.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-28.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a> -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-29.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-29.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-30.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-30.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-31.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-31.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a> -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-32.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-32.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-33.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-33.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a> -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-34.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-34.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-35.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-35.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-36.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-36.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-37.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-37.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-38.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-38.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-39.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-39.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-40.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-40.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-41.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-41.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-42.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-42.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-43.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-43.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-44.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-44.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-45.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-45.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-46.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-46.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-47.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-47.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-48.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-48.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-49.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-49.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-50.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-50.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-51.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-51.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-52.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-52.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-53.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-53.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-54.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-54.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-55.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-55.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-56.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-56.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-57.jpg');?>" class="single_item shooting_aipdm link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/shooting-aipdm/aipdm-57.jpg');?>" alt="23rd All India Police Shooting (AIPDM) - 2022">
                </a>
                <!-- Shooting AIPDM END -->
                <!-- Archery starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-68.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-68.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-69.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-69.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-70.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-70.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-71.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-71.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-72.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-72.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-73.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-73.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-74.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-74.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-75.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-75.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-76.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-76.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-77.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-77.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-1.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-1.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-2.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-2.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-3.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-3.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-4.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-4.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-5.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-5.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-6.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-6.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-7.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-7.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-8.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-8.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-9.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-9.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-10.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-10.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-11.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-11.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-12.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-12.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-13.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-13.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-14.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-14.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-15.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-15.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-16.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-16.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-17.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-17.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-18.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-18.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-19.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-19.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-20.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-20.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-21.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-21.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-22.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-22.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-23.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-23.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-24.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-24.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-25.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-25.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-26.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-26.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-27.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-27.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-28.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-28.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-29.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-29.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-30.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-30.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-31.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-31.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-32.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-32.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-33.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-33.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-34.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-34.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-35.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-35.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-36.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-36.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-37.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-37.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-38.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-38.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-39.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-39.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-40.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-40.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-41.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-41.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-42.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-42.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-43.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-43.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-44.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-44.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-45.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-45.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-46.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-46.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-47.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-47.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-48.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-48.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-49.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-49.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-50.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-50.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-51.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-51.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-52.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-52.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-53.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-53.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-54.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-54.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-55.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-55.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-56.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-56.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-57.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-57.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-58.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-58.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-59.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-59.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-60.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-60.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-61.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-61.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-62.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-62.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-63.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-63.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-64.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-64.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-65.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-65.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-66.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-66.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-67.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/archery/archery-67.jpg');?>" alt="11th AIP Archery - 2022">
                </a>
                <!-- Archery ends -->

                <!-- Volleyball starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-42.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-42.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-43.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-43.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-44.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-44.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-45.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-45.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-46.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-46.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-47.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-47.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-48.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-48.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-49.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-49.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-50.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-50.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-51.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-51.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-52.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-52.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-53.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-53.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-54.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-54.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-55.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-55.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-56.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-56.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-57.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-57.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-58.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-58.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-59.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-59.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-22.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-22.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-23.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-23.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-24.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-24.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-25.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-25.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-26.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-26.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-27.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-27.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-28.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-28.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-29.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-29.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-30.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-30.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-31.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-31.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-32.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-32.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-33.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-33.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-34.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-34.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-35.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-35.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-36.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-36.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-37.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-37.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-38.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-38.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-39.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-39.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-40.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-40.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-41.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-41.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-1.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-1.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-2.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-2.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-3.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-3.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-4.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-4.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-5.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-5.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-6.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-6.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-7.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-7.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-8.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-8.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-9.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-9.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-10.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-10.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-11.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-11.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-12.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-12.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-13.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-13.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-14.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-14.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-15.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-15.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-16.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-16.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-17.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-17.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-18.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-18.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-19.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-19.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-20.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-20.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-21.jpg');?>" class="single_item volleyball link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/volleyball/volleyball-21.jpg');?>" alt="71st AIP Volleyball Cluster - 2022">
                </a>
                <!-- Volleyball ends -->

                <!-- Hokcey starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-32.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-32.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-33.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-33.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-34.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-34.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-35.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-35.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-36.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-36.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-37.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-37.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-38.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-38.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-39.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-39.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-40.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-40.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-41.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-41.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-42.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-42.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-43.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-43.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-44.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-44.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-45.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-45.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-46.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-46.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-47.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-47.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-48.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-48.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-49.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-49.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-50.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-50.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-1.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-1.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-2.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-2.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-3.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-3.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-4.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-4.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-5.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-5.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-6.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-6.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-7.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-7.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-8.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-8.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-9.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-9.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-10.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-10.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-11.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-11.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-12.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-12.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-13.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-13.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-14.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-14.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-15.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-15.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-16.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-16.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-17.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-17.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-18.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-18.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-19.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-19.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-21.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-21.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-22.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-22.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-23.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-23.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-24.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-24.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-25.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-25.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-26.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-26.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-27.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-27.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-28.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-28.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-29.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-29.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-30.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-30.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-31.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/hockey/hockey-31.jpg');?>" alt="71st Hockey Championship - 2022">
                </a>
                <!-- Hokcey ends -->

                <!-- Wrestling starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-5.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-5.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-6.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-6.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-7.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-7.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-8.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-8.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-9.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-9.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-10.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-10.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-11.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-11.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-12.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-12.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-13.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-13.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-14.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-14.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-15.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-15.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-16.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-16.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-17.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-17.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-18.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-18.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-19.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-19.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-20.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-20.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-21.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-21.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-22.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-22.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-23.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-23.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-24.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-24.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-25.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-25.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-26.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-26.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-27.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-27.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-28.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-28.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-29.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-29.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-30.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-30.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-31.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-31.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-32.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-32.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-33.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-33.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-34.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-34.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-35.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-35.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-36.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-36.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-37.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-37.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-38.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-38.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-1.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-1.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-2.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-2.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-3.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-3.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-4.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/wrestling/wrestling-4.jpg');?>" alt="71st Wrestling Cluster - 2022">
                </a>
                <!-- Wrestling ends -->

                <!-- Lawn Tennis Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-1.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-1.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-2.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-2.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-3.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-3.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-4.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-4.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-5.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-5.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-6.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-6.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-7.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-7.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-8.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-8.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-9.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-9.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-10.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-10.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-11.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-11.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-12.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-12.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-13.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-13.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-14.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-14.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-15.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-15.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-16.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-16.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-17.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-17.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-18.jpg');?>" class="single_item lawn_tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/lawn-tennis/lawn-tennis-18.jpg');?>" alt="23rd Lawn Tennis(GOs) Championship - 2022">
                </a>
                <!-- Lawn Tennis Ends -->

                <!-- Equestrian Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-31.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-31.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-32.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-32.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-33.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-33.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-34.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-34.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-35.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-35.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-36.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-36.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-37.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-37.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-38.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-38.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-39.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-39.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-40.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-40.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-41.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-41.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-42.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-42.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-43.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-43.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-44.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-44.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-45.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-45.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-46.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-46.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-47.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-47.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-48.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-48.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-49.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-49.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-50.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-50.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-51.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-51.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-52.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-52.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-53.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-53.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-54.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-54.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-55.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-55.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-56.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-56.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-21.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-21.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-22.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-22.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-23.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-23.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-24.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-24.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-25.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-25.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-26.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-26.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-27.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-27.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-28.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-28.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-29.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-29.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-30.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-30.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-1.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-1.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-2.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-2.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-3.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-3.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-4.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-4.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-5.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-5.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-6.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-6.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-7.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-7.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-8.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-8.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-9.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-9.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-10.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-10.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-11.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-11.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-12.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-12.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-13.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-13.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-14.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-14.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-15.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-15.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-16.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-16.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-17.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-17.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-18.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-18.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-19.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-19.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-20.jpg');?>" class="single_item equestrian link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian/equestrian-20.jpg');?>" alt="41st All India Police Equestrian & Mounted Police Duty Meet - 2022">
                </a>
                <!-- Equestrian Ends -->

                <!-- Pencaksilat Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-1.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-1.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-2.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-2.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-3.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-3.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-4.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-4.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-5.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-5.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-6.jpg');?>" class="single_item pencaksilat link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/pencaksilat/pencaksilat-6.jpg');?>" alt="Senior National Pencaksilat Championship - 2022">
                </a>
                <!-- Pencaksilat Ends -->

                <!-- Judo Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-78.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-78.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-79.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-79.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-80.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-80.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-81.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-81.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-82.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-82.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-83.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-83.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-84.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-84.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-85.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-85.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-86.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-86.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-87.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-87.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-88.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-88.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-89.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-89.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-90.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-90.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-91.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-91.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-92.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-92.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-93.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-93.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-94.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-94.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-95.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-95.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-96.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-96.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-97.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-97.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-98.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-98.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-99.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-99.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-100.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-100.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-101.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-101.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-102.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-102.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-103.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-103.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-104.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-104.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-105.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-105.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-106.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-106.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-107.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-107.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-108.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-108.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-109.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-109.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-1.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-1.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-2.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-2.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-3.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-3.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-4.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-4.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-5.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-5.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-6.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-6.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-7.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-7.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-8.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-8.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-9.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-9.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-10.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-10.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-11.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-11.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-12.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-12.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-13.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-13.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-14.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-14.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-15.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-15.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-16.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-16.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-17.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-17.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-18.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-18.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-19.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-19.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-20.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-20.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-21.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-21.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-22.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-22.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-23.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-23.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-24.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-24.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-25.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-25.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-26.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-26.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-27.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-27.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-28.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-28.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-29.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-29.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-30.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-30.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-31.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-31.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-32.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-32.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-33.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-33.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-34.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-34.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-35.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-35.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-36.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-36.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-37.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-37.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-38.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-38.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-39.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-39.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-40.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-40.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-41.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-41.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-42.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-42.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-43.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-43.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-44.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-44.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-45.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-45.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-46.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-46.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-47.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-47.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-48.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-48.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-49.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-49.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-50.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-50.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-51.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-51.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-52.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-52.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-53.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-53.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-54.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-54.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-55.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-55.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-56.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-56.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-57.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-57.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-58.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-58.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-59.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-59.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-60.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-60.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-61.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-61.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-62.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-62.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-63.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-63.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-64.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-64.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-65.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-65.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-66.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-66.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-67.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-67.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-68.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-68.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-69.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-69.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-70.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-70.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-71.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-71.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-72.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-72.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-73.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-73.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-74.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-74.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-75.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-75.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-76.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-76.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-77.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo/judo-77.jpg');?>" alt="7th AIP Judo Cluster - 2022">
                </a>
                <!-- Judo Ends -->

                <!-- Senior National Judo Championship Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo-championship/judo-championship-1.jpg');?>" class="single_item judo_championship link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo-championship/judo-championship-1.jpg');?>" alt="Senior National Judo Championship - 2022-23">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/judo-championship/judo-championship-2.jpg');?>" class="single_item judo_championship link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/judo-championship/judo-championship-2.jpg');?>" alt="Senior National Judo Championship - 2022-23">
                </a>
                <!-- Senior National Judo Championship Ends -->

                <!-- Aquatic Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-1.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-1.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-2.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-2.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-3.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-3.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-4.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-4.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-5.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-5.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-6.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-6.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-7.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-7.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-8.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-8.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-9.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-9.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-10.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-10.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-11.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-11.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-12.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-12.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-13.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-13.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-14.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-14.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-15.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-15.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-16.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-16.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-17.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-17.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-18.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-18.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-19.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-19.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-20.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-20.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-21.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-21.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-22.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-22.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-23.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-23.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-24.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-24.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-25.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-25.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-26.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-26.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-27.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-27.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-28.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-28.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-29.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-29.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-30.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-30.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-31.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-31.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-32.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/aquatic/aquatic-32.jpg');?>" alt="71st AIP Aquatic & Cross Country Championship - 2022">
                </a>
                <!-- Aquatic Ends -->

                <!-- Start Equestrian and Police Duty Meet -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-13.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-13.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-14.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-14.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-15.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-15.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-10.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-10.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-11.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-11.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-12.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-12.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-7.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-7.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-8.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-8.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-9.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-9.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-1.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-1.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-2.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-2.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-3.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-3.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-4.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-4.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-5.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-5.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-6.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-6.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a>
                <!-- End Equestrian and Police Duty Meet -->

                <!-- NTPC Archery Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-9.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-9.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-10.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-10.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-5.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-5.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-6.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-6.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-7.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-7.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-8.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-8.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>

                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-1.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-1.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-2.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-2.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-3.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-3.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-4.jpg');?>" class="single_item ntpc_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-4.jpg');?>" alt="41st NTPC Sr (M&W) National Archery Championship - 2022">
                </a>
                <!-- NTPC Archery Ends -->

                <!-- IWLF Weightlifting Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-1.jpg');?>" class="single_item iwlf_weightlifiting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-1.jpg');?>" alt="IWLF Sr (Men & Women) National Weightlifting Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-2.jpg');?>" class="single_item iwlf_weightlifiting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-2.jpg');?>" alt="IWLF Sr (Men & Women) National Weightlifting Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-3.jpg');?>" class="single_item iwlf_weightlifiting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-3.jpg');?>" alt="IWLF Sr (Men & Women) National Weightlifting Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-4.jpg');?>" class="single_item iwlf_weightlifiting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/iwlf-weightlifting/iwlf-weightlifting-4.jpg');?>" alt="IWLF Sr (Men & Women) National Weightlifting Championship - 2022">
                </a>
                <!-- IWLF Weightlifting Ends -->

                <!-- Canoeing Starts -->
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-15.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-15.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-16.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-16.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-17.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-17.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-12.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-12.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-13.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-13.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-14.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-14.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-1.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-1.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-2.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-2.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-3.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-3.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-4.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-4.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-5.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-5.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-6.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-6.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-7.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-7.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-8.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-8.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-9.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-9.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-10.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-10.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-11.jpg');?>" class="single_item canoeing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/canoeing/canoeing-11.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint Senior Men's and Women's Championship - 2022">
                </a>
                <!-- Canoeing Ends -->
            </div>
        </div>
    </div>
</div>
</section>