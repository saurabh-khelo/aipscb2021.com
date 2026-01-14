<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="sports_gallery" class="portfolio color-bg text-center">
    <div class="container outter">
        <div class="section-title bottom_30">
            <span>EVENT GALLERY - 2018</span>
            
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
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "Indian Police Mount Everest Expedition -2019"' data-filter=".mountaineering" href="javascript:;">Mountaineering - 2019</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "Judo Cluster<br> organized by Odisha Police -2018"' data-filter=".judo" href="javascript:;">Judo Cluster</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "7th All India Police<br> Archery Championship-2018-19"' data-filter=".archery" href="javascript:;">Archery</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "67th B.N.Mullik Memorial All<br> India Police Football Championship -2018-19"' data-filter=".football" href="javascript:;">Football</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "19th All India Police<br> Band Competition - 2018"' data-filter=".band" href="javascript:;">Band</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "12th All India Police<br> Shooting (Sports) Championship - 2018"' data-filter=".shooting" href="javascript:;">Shooting (Sports)</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "67th All India Police Wrestling Cluster - 2018"' data-filter=".wrestling" href="javascript:;">Wrestling Cluster</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "67th All India Police Aquatic &<br> Cross Country Championship - 2018"' data-filter=".aquatic" href="javascript:;">Aquatic & Cross Country</a></li>
                    <li><a onclick='document.getElementById("gallery_title").innerHTML = "62nd All India Police Duty Meet - 2018"' data-filter=".dutymeet" href="javascript:;">Duty Meet - 2018</a></li>
                </ul>
            </div>

            <div id="mobile_filters" class="top_30 bottom_15">
                <select class="form-control mobile_filter_gallery" onchange="changeTitle(this.value)">
                    <option value="*">All</option>
                    <option value=".mountaineering">Mountaineering - 2019</option>
                    <option value=".judo">Judo Cluster</option>
                    <option value=".archery">Archery</option>
                    <option value=".football">Football</option>
                    <option value=".band">Band</option>
                    <option value=".shooting">Shooting (Sports)</option>
                    <option value=".wrestling">Wrestling Cluster</option>
                    <option value=".aquatic">Aquatic & Cross Country</option>
                    <option value=".dutymeet">Duty Meet - 2018</option>
                </select>
                <script>
                    function changeTitle(objVal)
                    {
                        if (objVal=='*') {
                            document.getElementById("gallery_title").innerHTML = "";
                        } else if (objVal=='.mountaineering') {
                            document.getElementById("gallery_title").innerHTML = "Indian Police Mount Everest Expedition -2019";
                        } else if (objVal=='.judo') {
                            document.getElementById("gallery_title").innerHTML = "Judo Cluster<br> organized by Odisha Police -2018";
                        } else if (objVal=='.archery') {
                            document.getElementById("gallery_title").innerHTML = "7th All India Police<br> Archery Championship-2018-19";
                        } else if (objVal=='.football') {
                            document.getElementById("gallery_title").innerHTML = "67th B.N.Mullik Memorial All<br> India Police Football Championship -2018-19";
                        } else if (objVal=='.band') {
                            document.getElementById("gallery_title").innerHTML = "19th All India Police<br> Band Competition - 2018";
                        } else if (objVal=='.shooting') {
                            document.getElementById("gallery_title").innerHTML = "12th All India Police<br> Shooting (Sports) Championship - 2018";
                        } else if (objVal=='.wrestling') {
                            document.getElementById("gallery_title").innerHTML = "67th All India Police Wrestling Cluster - 2018";
                        } else if (objVal=='.aquatic') {
                            document.getElementById("gallery_title").innerHTML = "67th All India Police Aquatic &<br> Cross Country Championship - 2018";
                        } else if (objVal=='.dutymeet') {
                            document.getElementById("gallery_title").innerHTML = "62nd All India Police Duty Meet - 2018";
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
                        <a href="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-1.jpg');?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-1.jpg');?>" alt="">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-2.jpg');?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-2.jpg');?>" alt="">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-3.jpg');?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-3.jpg');?>" alt="">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-4.jpg');?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/17th-fire-games/17th-fire-games-4.jpg');?>" alt="">
                        </a>

                        <!-- Mountaineering Starts-->
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-6.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-6.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-4.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-4.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-1.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-1.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-2.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-2.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-3.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-3.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-5.jpg');?>" class="single_item mountaineering link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/mountaineering-2019/mountaineering-5.jpg');?>" alt="Mountaineering - 2019">
                            </a>
                        <!-- Mountaineering Ends-->

                        <!-- Judo Starts -->
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-1.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-1.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-2.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-2.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-3.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-3.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-4.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-4.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-5.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-5.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-6.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-6.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-7.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-7.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-8.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-8.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-9.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-9.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-10.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-10.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-11.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-11.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-12.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-12.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-13.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-13.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-14.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-14.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-15.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-15.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-16.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-16.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-17.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-17.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-18.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-18.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-19.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-19.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-20.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-20.jpg');?>" alt="Judo Cluster">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/judo/judo-21.jpg');?>" class="single_item judo link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/judo/judo-21.jpg');?>" alt="Judo Cluster">
                            </a>
                        <!-- Judo End -->

                        <!-- Archery Starts -->
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-1.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-1.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-2.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-2.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-3.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-3.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-4.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-4.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-5.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-5.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-6.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-6.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-7.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-7.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-8.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-8.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-9.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-9.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-10.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-10.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-11.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-11.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-12.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-12.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-13.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-13.jpg');?>" alt="Archery">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/archery/archery-14.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/archery/archery-14.jpg');?>" alt="Archery">
                            </a>
                        <!-- Archery Ends -->

                        <!-- Football Starts -->
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-19.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-19.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-1.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-1.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-2.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-2.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-3.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-3.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-4.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-4.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-5.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-5.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-6.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-6.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-7.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-7.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-8.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-8.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-9.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-9.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-10.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-10.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-11.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-11.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-12.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-12.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-13.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-13.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-14.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-14.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-15.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-15.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-16.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-16.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-17.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-17.jpg');?>" alt="Football">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/football/football-18.jpg');?>" class="single_item football link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/football/football-18.jpg');?>" alt="Football">
                            </a>
                        <!-- Football Ends -->

                        <!-- Band Starts -->
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-17.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-17.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-18.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-18.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-19.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-19.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-20.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-20.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-21.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-21.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-22.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-22.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-23.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-23.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-1.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-1.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-2.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-2.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-3.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-3.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-4.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-4.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-5.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-5.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-6.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-6.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-7.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-7.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-8.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-8.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-9.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-9.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-10.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-10.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-11.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-11.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-12.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-12.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-13.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-13.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-14.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-14.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-15.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-15.jpg');?>" alt="Band">
                            </a>
                            <a href="<?php echo base_url('assets/img/games-gallery/band/band-16.jpg');?>" class="single_item band link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                                <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/band/band-16.jpg');?>" alt="Band">
                            </a>
                        <!-- Band Ends -->

                        <!-- Shooting Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-1.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-1.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-2.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-2.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-3.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-3.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-4.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-4.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-5.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-5.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-6.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-6.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-7.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-7.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-8.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-8.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-9.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-9.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-10.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-10.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-11.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-11.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-12.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-12.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-13.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-13.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-14.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-14.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-15.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-15.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-16.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-16.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-17.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-17.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-18.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-18.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-19.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-19.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-20.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-20.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-21.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-21.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/shooting/shooting-22.jpg');?>" class="single_item shooting link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/shooting/shooting-22.jpg');?>" alt="Shooting (Sports)">
                        </a>
                        <!-- Shooting Ends -->

                        <!-- Wrestling Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-1.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-1.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-2.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-2.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-3.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-3.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-4.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-4.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-5.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-5.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-6.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-6.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-7.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-7.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-8.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-8.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-9.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-9.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-10.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-10.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-11.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-11.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-12.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-12.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-13.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-13.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-14.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-14.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-15.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-15.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-16.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-16.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-17.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-17.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-18.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-18.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-19.jpg');?>" class="single_item wrestling link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/wrestling/wrestling-19.jpg');?>" alt="Wrestling Cluster">
                        </a>
                        <!-- Wrestling Ends -->

                        <!-- Aquatic & Cross Country Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-32.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-32.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-1.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-1.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-2.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-2.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-3.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-3.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-4.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-4.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-5.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-5.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-6.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-6.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-7.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-7.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-8.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-8.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-9.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-9.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-10.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-10.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-11.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-11.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-12.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-12.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-13.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-13.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-14.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-14.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-15.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-15.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-16.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-16.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-17.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-17.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-18.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-18.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-19.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-19.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-20.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-20.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-21.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-21.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-22.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-22.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-23.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-23.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-24.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-24.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-25.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-25.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-26.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-26.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-27.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-27.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-28.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-28.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-29.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-29.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-30.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-30.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-31.jpg');?>" class="single_item aquatic link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/aquatic/aquatic-31.jpg');?>" alt="Aquatic & Cross Country">
                        </a>
                        <!-- Aquatic & Cross Country Ends -->

                        <!-- Duty Meet - 2018 Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-28.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-28.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-29.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-29.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-30.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-30.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-31.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-31.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-32.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-32.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-1.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-1.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-2.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-2.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-3.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-3.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-4.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-4.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-5.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-5.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-6.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-6.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-7.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-7.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-8.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-8.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-9.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-9.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-10.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-10.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-11.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-11.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-12.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-12.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-13.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-13.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-14.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-14.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-15.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-15.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-16.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-16.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-17.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-17.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-18.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-18.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-19.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-19.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-20.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-20.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-21.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-21.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-22.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-22.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-23.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-23.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-24.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-24.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-25.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-25.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-26.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-26.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-27.jpg');?>" class="single_item dutymeet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/dutymeet/dutymeet-27.jpg');?>" alt="Duty Meet - 2018">
                        </a>
                        <!-- Duty Meet - 2018 Ends -->
                    </div>
                </div>
            </div>
        </div>
        <img class="wave-shape" src="<?php echo base_url('assets/img/bottom.png');?>" alt="All India Police Sports Control Board">
    </div>
</section>

