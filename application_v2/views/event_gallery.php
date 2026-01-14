<div class="section-title bottom_30">
    <span>EVENT GALLERY - 2024</span>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
            <div class="mobile_padding">
                <div class="btn-group">
                    <a href="javascript:;" class="site-btn site-btn-sm dropdown-toggle" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        Previous Years Gallery
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo base_url('aipscb-gallery-2018'); ?>">Event Gallery -
                            2018</a>
                        <a class="dropdown-item" href="<?php echo base_url('aipscb-gallery-2019'); ?>">Event Gallery -
                            2019</a>
                        <a class="dropdown-item" href="<?php echo base_url('aipscb-gallery-2021'); ?>">Event Gallery -
                            2021</a>
                        <a class="dropdown-item" href="<?php echo base_url('aipscb-gallery-2022'); ?>">Event Gallery -
                            2022</a>
                        <a class="dropdown-item" href="<?php echo base_url('aipscb-gallery-2023'); ?>">Event Gallery -
                            2023</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="title" id="gallery_title"></h2>

    <div id="desktop_filters_2019" class="portfolio_filter">
        <ul class="navbar-nav">
            <li><a onclick='document.getElementById("gallery_title").innerHTML = ""' data-filter="*" href="javascript:;"
                    class="select-cat">All</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "9th All India Police Judo Cluster - 2024"'
                    data-filter=".judo_cluster" href="javascript:;">9th All India Police Judo Cluster - 2024</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "73rd All India Police Wrestling Cluster 2024-25 (Men & Women)"'
                    data-filter=".wrestling_cluster" href="javascript:;">73rd All India Police Wrestling Cluster 2024
                    (Men & Women)</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "1st All India Police Weightlifting Cluster - 2024"'
                    data-filter=".Weightlifting_cluster" href="javascript:;">1st All India Police Weightlifting Cluster
                    - 2024</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "73rd All India Police Athletics Cluster  - 2024 (Mens & Womens)"'
                    data-filter=".Athletics_cluster" href="javascript:;">73rd All India Police Athletics Cluster - 2024
                    (Mens & Womens)</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "25th All India Police Lawn Tennis Championship 2024-25(GOs)"'
                    data-filter=".Tennis_cluster" href="javascript:;">25th All India Police Lawn Tennis Championship
                    2024-25(GOs)</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "13th All India Police Archery 2024-25"'
                    data-filter=".Archery_cluster" href="javascript:;">13th All India Police Archery 2024-25</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "28th All India Police Golf Tournament (GOs) 2024-25"'
                    data-filter=".Golf_cluster" href="javascript:;">28th All India Police Golf Tournament (GOs)
                    2024-25</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "15th All India Police Commando Competition 2024-25"'
                    data-filter=".Commando_cluster" href="javascript:;">15th All India Police Commando Competition
                    2024-25</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "68th All India Police Duty Meet 2024-25 Opening Ceremony"'
                    data-filter=".dutymeet_cluster" href="javascript:;">68th All India Police Duty Meet 2024-25 Opening
                    Ceremony</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)"'
                    data-filter=".kabaddi_cluster" href="javascript:;">1st All India Police Kabaddi Cluster 2024-25 (Men
                    & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)</a></li>
            <li><a onclick='document.getElementById("gallery_title").innerHTML = "1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)"'
                    data-filter=".handball_cluster" href="javascript:;">1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)</a></li>
            <!-- <li>Images not available.</li> -->

        </ul>
    </div>

    <div id="mobile_filters_2019" class="top_30 bottom_15">
        <select class="form-control mobile_filter_gallery" onchange="changeTitle2019(this.value)">
            <option value="*">All</option>
            <option value=".judo_cluster">9th All India Police Judo Cluster - 2024</option>
            <option value=".wrestling_cluster">73rd All India Police Wrestling Cluster - 2024</option>
            <option value=".Weightlifting_cluster">1st All India Police Weightlifting Cluster - 2024</option>
            <option value=".Athletics_cluster">73rd All India Police Athletics Cluster - 2024 (Mens & Womens)</option>
            <option value=".Tennis_cluster">25th All India Police Lawn Tennis Championship 2024-25(GOs)</option>
            <option value=".Archery_cluster">13th All India Police Archery 2024-25</option>
            <option value=".Golf_cluster">28th All India Police Golf Tournament (GOs) 2024-25</option>
            <option value=".Commando_cluster">15th All India Police Commando Competition 2024-25</option>
            <option value=".dutymeet_cluster">68th All India Police Duty Meet 2024-25 Opening Ceremony</option>
            <option value=".kabaddi_cluster">1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi,
                Gymnastics, Fencing & Kho-Kho)</option>
            <option value=".handball_cluster">1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)</option>
        </select>
        <script>
        function changeTitle2019(objVal) {
            if (objVal == '*') {
                document.getElementById("gallery_title").innerHTML = "";
            } else if (objVal == '.judo_cluster') {
                document.getElementById("gallery_title").innerHTML = "9th All India Police Judo Cluster - 2024";
            } else if (objVal == '.wrestling_cluster') {
                document.getElementById("gallery_title").innerHTML = "73rd All India Police Wrestling Cluster - 2024";
            } else if (objVal == '.Weightlifting_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "1st All India Police Weightlifting Cluster - 2024";
            } else if (objVal == '.Athletics_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "73rd All India Police Athletics Cluster - 2024 (Mens & Womens)";
            } else if (objVal == '.Tennis_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "25th All India Police Lawn Tennis Championship 2024-25(GOs)";
            } else if (objVal == '.Archery_cluster') {
                document.getElementById("gallery_title").innerHTML = "13th All India Police Archery 2024-25";
            } else if (objVal == '.Golf_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "28th All India Police Golf Tournament (GOs) 2024-25";
            } else if (objVal == '.Commando_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "15th All India Police Commando Competition 2024-25";
            } else if (objVal == '.dutymeet_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "68th All India Police Duty Meet 2024-25 Opening Ceremony";
            } else if (objVal == '.kabaddi_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)";
            }else if (objVal == '.handball_cluster') {
                document.getElementById("gallery_title").innerHTML =
                    "1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)";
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
                
                <!-- Start Judo Cluster -->
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_1.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_1.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_2.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_2.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_3.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_3.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_4.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_4.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_5.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_5.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_6.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_6.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_7.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_7.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_8.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_8.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_9.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_9.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_10.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_10.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_11.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_11.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_12.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_12.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_13.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_13.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_14.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_14.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_15.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_15.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_16.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_16.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_17.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_17.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_18.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_18.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_19.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_19.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_20.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_20.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_21.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_21.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_22.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_22.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_23.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_23.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_24.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_24.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_25.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_25.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_26.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_26.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_27.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_27.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_28.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_28.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_29.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_29.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_30.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_30.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_31.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_31.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_32.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_32.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_33.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_33.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_34.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_34.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_35.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_35.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_36.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_36.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_37.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_37.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_38.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_38.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_39.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_39.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_40.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_40.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_41.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_41.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_42.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_42.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_43.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_43.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_44.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_44.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_45.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_45.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_46.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_46.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_47.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_47.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_48.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_48.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_49.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_49.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_50.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_50.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_52.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_52.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_53.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_53.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_58.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_58.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_59.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_59.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_60.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_60.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_61.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_61.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_62.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_62.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_63.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_63.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_64.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_64.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_65.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_65.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_66.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_66.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_67.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_67.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_68.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_68.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_69.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_69.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_70.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_70.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_71.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_71.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_72.jpg'); ?>"
                    class="single_item judo_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/judo/judo_72.jpg'); ?>"
                        alt="9th All India Police Judo Cluster - 2024">
                </a>

                <!-- End Equestrian and Police Duty Meet -->

                <!-- Wrestling cluster -->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_1.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_1.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_2.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_2.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_3.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_3.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_4.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_4.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_5.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_5.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_6.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_6.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_7.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_7.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_8.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_8.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_9.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_9.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_10.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_10.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_11.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_11.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_12.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_12.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_13.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_13.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_14.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_14.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_15.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_15.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_16.jpg'); ?>"
                    class="single_item wrestling_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/wrestling/wrestling_16.jpg'); ?>"
                        alt="73rd All India Police Wrestling Cluster - 2024">
                </a>

                <!-- End Wrestling Cluster -->

                <!-- Start Weightlifting cluster -->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_1.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_1.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_2.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_2.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_3.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_3.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_4.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_4.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_5.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_5.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_6.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_6.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_7.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_7.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_8.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_8.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_9.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_9.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_10.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_10.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_11.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_11.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_12.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_12.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_13.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_13.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_14.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_14.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_15.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_15.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_16.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_16.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_17.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_17.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_18.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_18.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_19.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_19.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_20.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_20.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_21.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_21.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_22.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_22.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_23.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_23.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_24.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_24.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_25.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_25.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_26.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_26.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_27.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_27.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_28.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_28.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_29.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_29.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_30.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_30.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_30.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_30.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_31.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_31.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_32.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_32.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_33.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_33.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_34.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_34.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_35.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_35.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_36.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_36.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_37.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_37.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_38.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_38.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_39.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_39.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_40.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_40.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_41.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_41.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_42.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_42.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_43.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_43.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_44.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_44.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_45.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_45.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_46.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_46.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_47.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_47.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_48.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_48.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_49.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_49.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_50.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_50.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_51.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_51.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_52.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_52.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_53.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_53.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_54.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_54.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_55.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_55.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_56.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_56.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_57.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_57.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_58.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_58.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_59.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_59.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_60.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_60.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_61.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_61.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_62.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_62.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_63.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_63.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_64.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_64.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_65.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_65.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_66.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_66.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_67.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_67.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_68.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_68.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_69.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_69.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_70.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_70.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_71.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_71.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_72.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_72.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_73.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_73.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_74.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_74.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_75.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_75.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_76.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_76.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_77.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_77.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_78.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_78.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_79.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_79.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_80.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_80.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_81.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_81.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_82.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_82.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_83.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_83.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_84.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_84.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_85.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_85.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_86.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_86.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_87.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_87.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_88.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_88.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_89.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_89.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_90.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_90.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_91.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_91.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_92.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_92.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_93.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_93.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_94.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_94.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_95.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_95.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_96.JPG'); ?>"
                    class="single_item Weightlifting_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/Weightlifting/wl_96.JPG'); ?>"
                        alt="1st All India Police Weightlifting Cluster - 2024">
                </a>

                <!-- End Weightlifting cluster -->

                <!-- Start Athletics Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_1.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_1.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_2.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_2.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_3.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_3.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_4.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_4.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_5.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_5.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_6.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_6.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_7.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_7.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_8.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_8.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_9.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_9.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_10.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_10.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_11.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_11.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_12.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_12.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_13.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_13.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_14.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_14.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_15.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_15.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_16.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_16.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_17.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_17.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_18.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_18.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_19.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_19.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_20.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_20.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_21.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_21.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_22.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_22.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_23.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_23.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_24.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_24.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_25.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_25.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_26.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_26.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_27.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_27.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_28.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_28.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_29.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_29.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_30.JPG'); ?>"
                    class="single_item Athletics_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/athletics/aa_30.JPG'); ?>"
                        alt="73rd All India Police Athletics Cluster - 2024 (Mens & Womens)">
                </a>

                <!-- End Athletics Cluster-->
                <!-- Start Tennis Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_1.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_1.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_2.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_2.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_3.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_3.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_4.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_4.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_5.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_5.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_6.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_6.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_7.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_7.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_8.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_8.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_9.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_9.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_10.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_10.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_11.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_11.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_12.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_12.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_13.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_13.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_14.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_14.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_15.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_15.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_16.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_16.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_17.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_17.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_18.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_18.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_19.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_19.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_20.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_20.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_21.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_21.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_22.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_22.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_23.jpeg'); ?>"
                    class="single_item Tennis_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/tennis/tennis_23.jpeg'); ?>"
                        alt="25th All India Police Lawn Tennis Championship 2024-25(GOs)">
                </a>

                <!-- End Tennis Cluster-->
                <!-- Start Archery Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_1.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_1.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_2.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_2.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_3.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_3.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_4.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_4.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_5.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_5.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_6.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_6.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_7.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_7.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_8.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_8.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_9.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_9.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_10.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_10.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_11.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_11.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_12.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_12.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_13.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_13.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_14.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_14.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_15.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_15.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_16.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_16.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_17.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_17.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_18.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_18.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_19.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_19.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_20.JPG'); ?>"
                    class="single_item Archery_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/archery/ac_20.JPG'); ?>"
                        alt="13th All India Police Archery 2024-25">
                </a>

                <!-- End Archery Cluster-->
                <!-- Start Golf Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_1.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_1.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_2.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_2.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_3.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_3.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_4.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_4.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_5.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_5.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_6.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_6.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_7.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_7.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_8.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_8.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_9.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_9.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_10.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_10.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_11.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_11.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_12.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_12.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_13.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_13.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_14.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_14.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_15.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_15.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_16.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_16.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_17.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_17.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_18.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_18.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_19.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_19.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_20.JPG'); ?>"
                    class="single_item Golf_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/golf/golf_20.JPG'); ?>"
                        alt="28th All India Police Golf Tournament (GOs) 2024-25">
                </a>

                <!-- End Golf Cluster-->
                <!-- Start Commando Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc1.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc1.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc2.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc2.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc3.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc3.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc4.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc4.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc5.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc5.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc6.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc6.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc7.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc7.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc8.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc8.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc9.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc9.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc10.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc10.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc11.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc11.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc12.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc12.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc13.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc13.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc14.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc14.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc15.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc15.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc16.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc16.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc17.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc17.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc18.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc18.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc19.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc19.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/commando/coc20.jpg'); ?>"
                    class="single_item Commando_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/commando/coc20.jpg'); ?>"
                        alt="15th All India Police Commando Competition 2024-25">
                </a>

                <!-- End Commando Cluster-->
                <!-- Start Duty Meet Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm1.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm1.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm2.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm2.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm3.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm3.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm4.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm4.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm5.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm5.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm6.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm6.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm7.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm7.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm8.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm8.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm9.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm9.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm10.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm10.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm11.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm11.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm12.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm12.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm13.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm13.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm14.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm14.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm15.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm15.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm16.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm16.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm17.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm17.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm18.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm18.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm19.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm19.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm20.png'); ?>"
                    class="single_item dutymeet_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/dutymeet/dm20.png'); ?>"
                        alt="68th All India Police Duty Meet 2024-25 Opening Ceremony">
                </a>

                <!-- End Duty Meet Cluster-->
                <!--Start kabaddi Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_1.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_1.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_2.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_2.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_3.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_3.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_4.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_4.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_5.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_5.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_6.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_6.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_7.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_7.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_8.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_8.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_9.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_9.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_10.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_10.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_11.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_11.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_12.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_12.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_13.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_13.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_14.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_14.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_15.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_15.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_16.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_16.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_17.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_17.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_18.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_18.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_19.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_19.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_20.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_20.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_21.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_21.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_22.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_22.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_23.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_23.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_24.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_24.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_25.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_25.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_26.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_26.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_27.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_27.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_28.jpeg'); ?>"
                    class="single_item kabaddi_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/kabaddi/kabaddi_28.jpeg'); ?>"
                        alt="1st All India Police Kabaddi Cluster 2024-25 (Men & Women) (Kabaddi, Gymnastics, Fencing & Kho-Kho)">
                </a>

                <!-- End kabaddi Cluster-->
                <!-- Start handball Cluster-->

                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_1.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_1.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_2.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_2.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_3.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_3.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_4.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_4.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_5.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_5.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_6.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_6.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_7.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_7.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_8.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_8.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_9.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_9.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_10.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_10.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_11.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_11.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_12.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_12.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_13.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_13.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_14.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_14.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_15.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_15.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_16.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_16.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_17.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_17.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_18.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_18.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_19.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_19.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_20.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_20.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_21.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_21.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_22.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_22.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <a href="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_23.jpeg'); ?>"
                    class="single_item handball_cluster link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s"
                    data-fancybox="Gallery">
                    <img class="lazyload"
                        data-src="<?php echo base_url('assets/img/games-gallery/2024/handball/ball_23.jpeg'); ?>"
                        alt="1st All India Police Handball Cluster 2024-25 (Men & Women), (Handball & Basketball)">
                </a>
                <!-- End handball Cluster-->
            </div>
        </div>
    </div>
</div>