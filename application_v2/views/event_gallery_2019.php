<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="sports_gallery" class="portfolio color-bg text-center">
    <div class="container outter">
        <div class="section-title bottom_30">
            <span>EVENT GALLERY - 2019</span>
            
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
                    <div class="blink_btn">
                        <a class="site-btn site-btn-sm" href="<?php echo base_url('#sports_gallery');?>">Latest Year Gallery</a>
                    </div>
                </div>
            </div>

            <h2 class="title" id="gallery_title"></h2>

            <div id="desktop_filters" class="portfolio_filter">
                <ul class="navbar-nav">
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = ""' data-filter="*" href="javascript:;" class="select-cat">All</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "23rd All India Police Golf Tournament - 2019"' data-filter=".golf" href="javascript:;">Golf</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "8th All India Police Archery Championship - 2019"' data-filter=".archery" href="javascript:;">Archery</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "19th All India Police Water Sports Championship - 2019"' data-filter=".water_sports" href="javascript:;">Water Sports</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "10th All India Police Commando Competition - 2019"' data-filter=".commando" href="javascript:;">Commando</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "68th All India Police Hockey Championship - 2019"' data-filter=".hockey" href="javascript:;">Hockey</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "4th All India Police Judo Cluster Championship - 2019"' data-filter=".judo" href="javascript:;">Judo Cluster</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "68th B.N. Mullik Memorial All India Police Football Championship - 2019"' data-filter=".football" href="javascript:;">Football</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "20th All India Police Lawn Tennis Championship - 2019"' data-filter=".lawn-tennis" href="javascript:;">Lawn Tennis</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "13th All India Police Shooting (Sports) Championship - 2019"' data-filter=".shooting-sports" href="javascript:;">Shooting (Sports)</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "12th All India Police Badminton Championship - 2019"' data-filter=".badminton" href="javascript:;">Badminton</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "20th All India Police Band Competition - 2019"' data-filter=".band" href="javascript:;">Band</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "68th All India Police Wrestling Cluster - 2019"' data-filter=".wrestling" href="javascript:;">Wrestling Cluster</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "68th All India Police Athletics Championship - 2019"' data-filter=".athletics" href="javascript:;">Athletics</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "World Police and Fire Games - 2019"' data-filter=".wpfg-2019" href="javascript:;">WPFG - 2019</a></li>
                </ul>
            </div>

            <div id="mobile_filters" class="top_30 bottom_15">
                <select class="form-control mobile_filter_gallery" onchange="changeTitle2019(this.value)">
                    <option value="*">All</option>
                    <option value=".golf">Golf</option>
                    <option value=".archery">Archery</option>
                    <option value=".water_sports">Water Sports</option>
                    <option value=".commando">Commando</option>
                    <option value=".hockey">Hockey</option>
                    <option value=".judo">Judo Cluster</option>
                    <option value=".football">Football</option>
                    <option value=".lawn-tennis">Lawn Tennis</option>
                    <option value=".shooting-sports">Shooting (Sports)</option>
                    <option value=".badminton">Badminton</option>
                    <option value=".band">Band</option>
                    <option value=".wrestling">Wrestling Cluster</option>
                    <option value=".athletics">Athletics</option>
                    <option value=".wpfg-2019">WPFG - 2019</option>
                </select>
                <script>
                    function changeTitle2019(objVal)
                    {
                        if (objVal=='*') {
                            document.getElementById("gallery_title").innerHTML = "";
                        } else if (objVal=='.golf') {
                            document.getElementById("gallery_title").innerHTML = "23rd All India Police Golf Tournament - 2019";
                        } else if (objVal=='.archery') {
                            document.getElementById("gallery_title").innerHTML = "8th All India Police Archery Championship - 2019";
                        } else if (objVal=='.water_sports') {
                            document.getElementById("gallery_title").innerHTML = "19th All India Police Water Sports Championship - 2019";
                        } else if (objVal=='.commando') {
                            document.getElementById("gallery_title").innerHTML = "10th All India Police Commando Competition - 2019";
                        } else if (objVal=='.hockey') {
                            document.getElementById("gallery_title").innerHTML = "68th All India Police Hockey Championship - 2019";
                        } else if (objVal=='.judo') {
                            document.getElementById("gallery_title").innerHTML = "4th All India Police Judo Cluster Championship - 2019";
                        } else if (objVal=='.football') {
                            document.getElementById("gallery_title").innerHTML = "68th B.N. Mullik Memorial All India Police Football Championship - 2019";
                        } else if (objVal=='.lawn-tennis') {
                            document.getElementById("gallery_title").innerHTML = "20th All India Police Lawn Tennis Championship - 2019";
                        } else if (objVal=='.shooting-sports') {
                            document.getElementById("gallery_title").innerHTML = "13th All India Police Shooting (Sports) Championship - 2019";
                        } else if (objVal=='.badminton') {
                            document.getElementById("gallery_title").innerHTML = "12th All India Police Badminton Championship - 2019";
                        } else if (objVal=='.band') {
                            document.getElementById("gallery_title").innerHTML = "20th All India Police Band Competition - 2019";
                        } else if (objVal=='.wrestling') {
                            document.getElementById("gallery_title").innerHTML = "68th All India Police Wrestling Cluster - 2019";
                        } else if (objVal=='.athletics') {
                            document.getElementById("gallery_title").innerHTML = "68th All India Police Athletics Championship - 2019";
                        } else if (objVal=='.wpfg-2019') {
                            document.getElementById("gallery_title").innerHTML = "World Police and Fire Games - 2019";
                        }
                    }
                </script>
            </div>
        </div>

        <!--Portfolio Items-->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="perfectScroll">
                            <div class="isotope_items flex_display">
                                <!-- Golf Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-1.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-1.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-2.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-2.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-3.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-3.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-4.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-4.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-5.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-5.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-6.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-6.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-7.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-7.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-8.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-8.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-9.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-9.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-10.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-10.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-11.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-11.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-12.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-12.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-13.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-13.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-14.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-14.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-15.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-15.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-16.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-16.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-17.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-17.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-18.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-18.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-19.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-19.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-20.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-20.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-21.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-21.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-22.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-22.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-23.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-23.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-24.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-24.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-25.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-25.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-26.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-26.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-27.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-27.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-28.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-28.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-29.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-29.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-30.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-30.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-31.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-31.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-32.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-32.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-33.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-33.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-34.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-34.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-35.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-35.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-36.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-36.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-37.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-37.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-38.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-38.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-39.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-39.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-40.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-40.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-41.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-41.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-42.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-42.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-43.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-43.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-44.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-44.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-45.jpg');?>" class="single_item golf link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/golf/golf-45.jpg');?>" alt="23rd All India Police Golf Tournament - 2019">
                                    </a>
                                <!-- Golf Ends -->

                                <!-- Archery Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-1.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-1.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-2.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-2.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-3.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-3.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-4.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-4.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-5.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-5.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-6.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-6.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-7.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-7.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-8.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-8.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-9.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-9.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-10.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-10.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-11.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-11.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-12.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-12.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-13.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-13.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-14.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-14.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-15.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-15.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-16.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-16.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-17.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-17.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-18.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-18.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-19.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-19.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-20.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-20.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-21.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-21.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-22.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-22.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-23.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-23.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-24.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-24.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-25.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-25.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-26.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-26.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-27.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-27.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-28.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-28.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-29.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-29.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-30.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-30.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-31.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-31.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-32.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-32.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-33.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-33.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-34.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-34.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-35.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-35.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-36.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-36.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-37.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-37.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-38.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-38.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-39.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-39.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-40.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-40.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-41.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-41.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-42.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-42.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-43.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-43.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-44.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-44.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-45.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-45.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-46.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-46.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-47.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-47.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-48.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-48.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-49.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-49.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-50.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-50.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-51.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-51.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-52.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-52.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-53.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-53.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-54.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-54.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-55.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/archery/archery-55.jpg');?>" alt="8th All India Police Archery Championship - 2019">
                                    </a>
                                <!-- Archery Ends -->

                                <!-- Water Sports Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-1.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-1.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-2.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-2.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-3.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-3.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-4.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-4.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-5.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-5.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-6.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-6.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-7.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-7.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-8.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-8.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-9.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-9.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-10.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-10.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-11.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-11.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-12.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-12.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-13.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-13.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-14.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-14.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-15.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/water_sports/water_sports-15.jpg');?>" alt="19th All India Police Water Sports Championship - 2019">
                                    </a>
                                <!-- Water Sports Ends -->

                                <!-- Commando Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-1.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-1.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-2.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-2.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-3.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-3.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-4.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-4.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-5.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-5.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-6.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-6.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-7.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-7.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-8.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-8.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-9.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-9.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-10.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-10.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-11.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-11.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-12.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-12.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-13.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-13.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-14.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-14.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-15.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-15.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-16.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-16.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-17.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-17.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-18.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-18.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-19.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-19.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-20.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-20.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-21.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-21.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-22.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-22.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-23.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-23.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-24.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-24.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-25.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-25.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-26.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-26.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-27.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-27.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-28.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-28.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-29.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-29.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-30.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-30.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-31.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-31.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-32.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-32.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-33.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-33.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-34.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-34.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-35.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-35.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-36.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-36.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-37.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-37.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-38.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-38.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-39.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-39.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-40.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-40.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-41.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-41.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-42.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-42.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-43.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-43.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-44.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-44.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-45.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-45.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-46.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-46.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-47.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-47.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-48.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-48.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-49.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-49.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-50.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-50.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-51.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-51.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-52.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-52.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-53.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-53.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-54.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-54.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-55.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-55.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-56.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-56.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-57.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-57.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-58.jpg');?>" class="single_item commando link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/commando/commando-58.jpg');?>" alt="10th All India Police Commando Competition - 2019">
                                    </a>
                                <!-- Commando Ends -->

                                <!-- Hockey Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-1.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-1.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-2.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-2.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-3.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-3.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-4.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-4.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-5.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-5.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-6.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-6.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-7.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-7.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-8.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-8.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-9.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-9.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-10.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-10.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-11.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-11.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-12.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-12.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-13.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-13.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-14.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-14.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-15.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-15.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-16.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-16.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-17.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-17.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-18.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-18.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-19.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-19.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-20.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-20.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-21.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-21.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-22.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-22.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-23.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-23.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-24.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-24.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-25.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-25.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-26.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-26.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-27.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-27.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-28.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-28.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-29.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-29.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-30.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/hockey/hockey-30.jpg');?>" alt="68th All India Police Hockey Championship - 2019">
                                    </a>
                                <!-- Hockey Ends -->

                                <!-- Judo Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-1.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-1.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-2.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-2.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-3.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-3.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-4.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-4.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-5.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-5.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-6.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-6.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-7.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-7.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-8.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-8.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-9.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-9.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-10.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-10.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-11.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-11.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-12.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-12.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-13.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-13.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-14.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-14.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-15.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-15.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-16.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-16.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-17.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-17.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-18.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-18.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-19.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-19.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-20.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-20.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-21.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-21.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-22.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-22.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-23.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-23.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-24.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-24.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-25.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-25.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-26.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-26.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-27.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-27.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-28.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-28.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-29.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-29.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-30.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-30.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-31.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-31.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-32.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-32.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-33.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-33.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-34.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-34.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-35.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-35.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-36.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-36.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-37.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-37.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-38.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-38.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-39.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/judo/judo-39.jpg');?>" alt="4th All India Police Judo Cluster Championship - 2019">
                                    </a>
                                <!-- Judo Ends -->

                                <!-- Football Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-1.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-1.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-2.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-2.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-3.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-3.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-4.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-4.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-5.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-5.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-6.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-6.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-7.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-7.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-8.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-8.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-9.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-9.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-10.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-10.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-11.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-11.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-12.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-12.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-13.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-13.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-14.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-14.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/football/football-15.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/football/football-15.jpg');?>" alt="68th B.N. Mullik Memorial All India Police Football Championship - 2019">
                                    </a>
                                <!-- Football Ends -->

                                <!-- Lawn Tennis Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-1.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-1.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-2.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-2.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-3.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-3.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-4.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-4.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-5.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-5.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-6.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-6.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-7.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-7.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-8.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-8.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-9.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-9.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-10.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-10.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-11.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-11.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-12.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-12.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-13.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-13.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-14.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-14.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-15.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-15.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-16.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-16.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-17.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-17.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-18.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-18.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-19.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-19.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-20.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-20.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-21.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-21.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-22.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-22.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-23.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-23.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-24.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-24.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-25.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-25.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-26.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-26.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-27.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-27.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-28.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-28.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-29.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-29.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-30.jpg');?>" class="single_item lawn-tennis link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/lawn-tennis/lawn-tennis-30.jpg');?>" alt="20th All India Police Lawn Tennis Championship-2019">
                                    </a>
                                <!-- Lawn Tennis Ends -->

                                <!-- Shooting (Sports) Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-1.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-1.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-2.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-2.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-3.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-3.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-4.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-4.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-5.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-5.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-6.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-6.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-7.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-7.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-8.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-8.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-9.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-9.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-10.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-10.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-11.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-11.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-12.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-12.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-13.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-13.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-14.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-14.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-15.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-15.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-16.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-16.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-17.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-17.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-18.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-18.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-19.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-19.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-20.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-20.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-21.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-21.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-22.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-22.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-23.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-23.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-24.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-24.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-25.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-25.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-26.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-26.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-27.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-27.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-28.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-28.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-29.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-29.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-30.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-30.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-31.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-31.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-32.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-32.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-33.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-33.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-34.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-34.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-35.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-35.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-36.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-36.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-37.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-37.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-38.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-38.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-39.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-39.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-40.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-40.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-41.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-41.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-42.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-42.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-43.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-43.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-44.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-44.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-45.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-45.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-46.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-46.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-47.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-47.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-48.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-48.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-49.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-49.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-50.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-50.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-51.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-51.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-52.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-52.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-53.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-53.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-54.jpg');?>" class="single_item shooting-sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/shooting-sports/shooting-sports-54.jpg');?>" alt="13th All India Police Shooting (Sports) Championship - 2019">
                                    </a>
                                <!-- Shooting (Sports) Ends -->

                                <!-- Badminton Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-1.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-1.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-2.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-2.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-3.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-3.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-4.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-4.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-5.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-5.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-6.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-6.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-7.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-7.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-8.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-8.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-9.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-9.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-10.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-10.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-11.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-11.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-12.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-12.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-13.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-13.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-14.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-14.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-15.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-15.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-16.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-16.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-17.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-17.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-18.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-18.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-19.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-19.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-20.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-20.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-21.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-21.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-22.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-22.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-23.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-23.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-24.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-24.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-25.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-25.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-26.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-26.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-27.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-27.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-28.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-28.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-29.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-29.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-30.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-30.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-31.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-31.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-32.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-32.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-33.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-33.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-34.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-34.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-35.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-35.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-36.jpg');?>" class="single_item badminton link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/badminton/badminton-36.jpg');?>" alt="12th All India Police Badminton Championship - 2019">
                                    </a>
                                <!-- Badminton Ends -->

                                <!-- Band Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-1.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-1.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-2.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-2.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-3.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-3.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-4.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-4.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-5.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-5.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-6.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-6.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-7.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-7.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-8.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-8.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-9.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-9.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-10.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-10.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-11.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-11.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-12.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-12.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-13.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-13.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-14.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-14.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-15.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-15.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-16.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-16.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-17.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-17.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-18.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-18.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-19.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-19.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-20.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-20.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-21.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-21.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-22.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-22.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-23.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-23.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-24.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-24.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-25.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-25.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-26.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-26.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-27.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-27.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-28.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-28.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-29.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-29.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-30.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-30.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-31.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-31.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-32.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-32.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-33.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-33.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-34.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-34.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-35.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-35.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-36.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-36.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-37.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-37.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-38.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-38.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-39.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-39.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-40.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-40.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-41.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-41.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-42.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-42.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-43.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-43.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-44.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-44.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-45.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-45.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-46.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-46.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-47.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-47.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-48.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-48.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-49.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-49.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-50.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-50.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-51.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-51.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-52.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-52.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-53.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-53.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-54.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-54.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-55.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-55.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-56.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-56.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-57.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-57.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-58.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-58.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-59.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-59.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-60.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-60.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-61.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-61.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/band/band-62.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/band/band-62.jpg');?>" alt="20th All India Police Band Competition - 2019">
                                    </a>
                                <!-- Band Ends -->

                                <!-- Wrestling Cluster Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-1.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-1.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-2.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-2.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-3.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-3.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-4.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-4.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-5.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-5.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-6.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-6.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-7.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-7.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-8.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-8.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-9.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-9.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-10.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-10.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-11.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-11.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-12.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-12.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-13.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-13.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-14.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-14.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-15.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-15.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-16.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-16.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-17.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-17.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-18.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-18.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-19.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-19.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-20.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-20.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-21.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-21.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-22.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-22.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-23.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-23.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-24.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-24.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-25.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-25.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-26.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-26.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-27.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-27.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-28.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-28.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-29.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-29.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-30.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-30.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-31.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-31.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-32.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-32.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-33.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-33.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-34.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-34.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-35.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-35.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-36.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-36.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-37.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-37.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-38.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-38.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-39.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-39.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-40.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-40.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-41.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-41.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-42.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/wrestling/wrestling-42.jpg');?>" alt="68th All India Police Wrestling Cluster - 2019">
                                    </a>
                                <!-- Wrestling Cluster Ends -->

                                <!-- Athletics Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-1.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-1.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-2.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-2.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-3.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-3.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-4.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-4.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-5.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-5.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-6.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-6.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-7.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-7.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-8.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-8.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-9.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-9.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-10.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-10.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-11.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-11.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-12.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-12.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-13.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-13.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-14.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-14.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-15.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-15.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-16.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-16.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-17.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-17.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-18.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-18.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-19.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-19.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-20.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-20.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-21.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-21.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-22.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-22.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-23.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-23.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-24.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-24.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-25.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-25.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-26.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-26.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-27.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-27.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-28.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-28.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-29.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-29.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-30.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-30.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-31.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-31.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-32.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-32.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-33.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-33.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-34.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-34.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-35.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-35.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-36.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-36.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-37.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-37.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-38.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-38.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-39.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-39.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-40.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-40.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-41.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-41.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-42.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-42.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-43.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-43.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-44.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-44.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-45.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-45.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-46.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-46.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-47.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-47.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-48.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-48.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-49.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-49.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-50.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-50.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-51.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-51.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-52.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-52.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-53.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-53.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-54.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-54.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-55.jpg');?>" class="single_item athletics link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2019/athletics/athletics-55.jpg');?>" alt="68th All India Police Athletics Championship - 2019">
                                    </a>
                                <!-- Athletics Ends -->

                                <!-- WPFG - 2019 Starts -->
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-47.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-47.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-48.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-48.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-50.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-50.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-51.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-51.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-52.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-52.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-53.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-53.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-54.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-54.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-55.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-55.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-56.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-56.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-57.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-57.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-58.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-58.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-59.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-59.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-60.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-60.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-46.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-46.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-25.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-25.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-26.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-26.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-27.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-27.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-28.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-28.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-29.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-29.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-30.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-30.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-31.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-31.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-32.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-32.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-33.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-33.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-34.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-34.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-35.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-35.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-36.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-36.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-37.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-37.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-38.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-38.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-39.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-39.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-40.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-40.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-41.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-41.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-42.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-42.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-43.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-43.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-44.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-44.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-45.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-45.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-1.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-1.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-2.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-2.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-3.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-3.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-4.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-4.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-5.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-5.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-6.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-6.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-7.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-7.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-8.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-8.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-9.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-9.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-10.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-10.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-11.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-11.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-12.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-12.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-13.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-13.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-14.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-14.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-15.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-15.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-16.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-16.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-17.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-17.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-18.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-18.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-19.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-19.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-20.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-20.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-21.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-21.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-22.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-22.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-23.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-23.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                    <a href="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-24.jpg');?>" class="single_item wpfg-2019 link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                        <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wpfg-2019/wpfg-2019-24.jpg');?>" alt="World Police and Fire Games - 2019">
                                    </a>
                                <!-- WPFG - 2019 Ends -->
                            </div>
                        </div>
            </div>
        </div>
        <img class="wave-shape" src="<?php echo base_url('assets/img/bottom.png');?>" alt="All India Police Sports Control Board">
    </div>
</section>

