<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="sports_gallery" class="portfolio color-bg text-center">
    <div class="container outter">
        <div class="section-title bottom_30">
            <span>EVENT GALLERY - 2021</span>
            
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
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "13th Senior National Bodybuilding Championship - 2021"' data-filter=".bodybuilding" href="javascript:;">Bodybuilding Championship 2021</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "30th Senior National Wushu Championship - 2021"' data-filter=".wushu" href="javascript:;">Wushu</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "70th All India Police Hockey Championship - 2021"' data-filter=".hockey" href="javascript:;">Hockey</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "21st All India Police Water Sports Championship - 2021"' data-filter=".water_sports" href="javascript:;">Water Sports</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "10th All India Police Archery Championship - 2021"' data-filter=".archery" href="javascript:;">Archery</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "Rashtriya Ekta Diwas - 2021"' data-filter=".ekta_diwas" href="javascript:;">Rashtriya Ekta Diwas</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "5th Elite Women&apos;s National Boxing Championship - 2021"' data-filter=".women_boxing" href="javascript:;">5th Elite Women's National Boxing Championship</a></li>
                <li><a onclick='document.getElementById("gallery_title").innerHTML = "40th NTPC Senior (M&W) National Archery Championship - 2021"' data-filter=".national_archery" href="javascript:;">40th National Archery</a></li>
            </ul>
        </div>

        <div id="mobile_filters_2019" class="top_30 bottom_15">
            <select class="form-control mobile_filter_gallery" onchange="changeTitle2019(this.value)">
                <option value="*">All</option>                
                <option value=".bodybuilding">Bodybuilding Championship 2021</option>
                <option value=".wushu">Wushu</option>
                <option value=".hockey">Hockey</option>
                <option value=".water_sports">Water Sports</option>
                <option value=".archery">Archery</option>
                <option value=".ekta_diwas">Rashtriya Ekta Diwas</option>
                <option value=".women_boxing">5th Elite Women's National Boxing Championship</option>
                <option value=".national_archery">40th National Archery</option>
            </select>
            <script>
                function changeTitle2019(objVal)
                {
                    if (objVal=='*') {
                        document.getElementById("gallery_title").innerHTML = "";                    
                    } else if (objVal=='.bodybuilding') {
                        document.getElementById("gallery_title").innerHTML = "13th Senior National Bodybuilding Championship - 2021";
                    } else if (objVal=='.wushu') {
                        document.getElementById("gallery_title").innerHTML = "30th Senior National Wushu Championship - 2021";
                    } else if (objVal=='.hockey') {
                        document.getElementById("gallery_title").innerHTML = "70th All India Police Hockey Championship - 2021";
                    } else if (objVal=='.water_sports') {
                        document.getElementById("gallery_title").innerHTML = "21st All India Police Water Sports Championship - 2021";
                    } else if (objVal=='.archery') {
                        document.getElementById("gallery_title").innerHTML = "10th All India Police Archery Championship - 2021";
                    } else if (objVal=='.ekta_diwas') {
                        document.getElementById("gallery_title").innerHTML = "Rashtriya Ekta Diwas - 2021";
                    } else if (objVal=='.women_boxing') {
                        document.getElementById("gallery_title").innerHTML = "5th Elite Women&apos;s National Boxing Championship - 2021";
                    } else if (objVal=='.national_archery') {
                        document.getElementById("gallery_title").innerHTML = "40th NTPC Senior (M&W) National Archery Championship - 2021";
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
                    <!-- Bodybuilding Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-1.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-1.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-2.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-2.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-3.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-3.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-4.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-4.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-5.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-5.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-6.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-6.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-7.jpg');?>" class="single_item bodybuilding link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/bodybuilding/bodybuilding-7.jpg');?>" alt="13th Senior National Bodybuilding Championship - 2021">
                        </a>
                    <!-- Bodybuilding Ends -->

                    <!-- Wushu Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-1.jpg');?>" class="single_item wushu link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-1.jpg');?>" alt="30th Senior National Wushu Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-2.jpg');?>" class="single_item wushu link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-2.jpg');?>" alt="30th Senior National Wushu Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-3.jpg');?>" class="single_item wushu link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-3.jpg');?>" alt="30th Senior National Wushu Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-4.jpg');?>" class="single_item wushu link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/wushu/wushu-4.jpg');?>" alt="30th Senior National Wushu Championship - 2021">
                        </a>
                    <!-- Wushu Ends -->

                    <!-- Hockey Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-88.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-88.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-89.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-89.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-90.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-90.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-91.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-91.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-92.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-92.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-93.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-93.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-94.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-94.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-95.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-95.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-96.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-96.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-97.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-97.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-98.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-98.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-99.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-99.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-100.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-100.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-101.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-101.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-102.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-102.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-103.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-103.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-104.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-104.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-105.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-105.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-106.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-106.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-107.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-107.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-108.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-108.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-109.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-109.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-110.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-110.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-111.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-111.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-112.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-112.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-59.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-59.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-60.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-60.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-61.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-61.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-62.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-62.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-63.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-63.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-64.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-64.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-65.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-65.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-66.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-66.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-67.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-67.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-68.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-68.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-69.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-69.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-70.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-70.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-71.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-71.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-72.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-72.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-73.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-73.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-74.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-74.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-75.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-75.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-76.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-76.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-77.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-77.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-78.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-78.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-79.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-79.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-80.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-80.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-81.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-81.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-82.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-82.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-83.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-83.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-84.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-84.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-85.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-85.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-86.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-86.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-87.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-87.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-46.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-46.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-47.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-47.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-48.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-48.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-49.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-49.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-50.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-50.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-51.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-51.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-52.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-52.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-53.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-53.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-54.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-54.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-55.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-55.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-56.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-56.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-57.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-57.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-58.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-58.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-16.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-16.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-17.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-17.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-18.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-18.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-19.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-19.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-20.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-20.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-21.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-21.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-22.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-22.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-23.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-23.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-24.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-24.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-25.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-25.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-26.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-26.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-27.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-27.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-28.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-28.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-29.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-29.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-30.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-30.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-31.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-31.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-32.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-32.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-33.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-33.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-34.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-34.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-35.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-35.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-36.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-36.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-37.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-37.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-38.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-38.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-39.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-39.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-40.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-40.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-41.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-41.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-42.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-42.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-43.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-43.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-44.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-44.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-45.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-45.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-1.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-1.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-2.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-2.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-3.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-3.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-4.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-4.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-5.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-5.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-6.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-6.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-7.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-7.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-8.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-8.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-9.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-9.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-10.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-10.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-11.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-11.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-12.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-12.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-13.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-13.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-14.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-14.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-15.jpg');?>" class="single_item hockey link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/hockey/hockey-15.jpg');?>" alt="70th All India Police Hockey Championship - 2021">
                        </a>
                    <!-- Hockey Ends -->

                    <!-- Water Sports Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-19.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-19.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-20.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-20.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-21.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-21.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-22.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-22.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-23.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-23.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-24.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-24.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-25.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-25.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-26.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-26.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-27.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-27.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-28.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-28.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-29.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-29.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-1.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-1.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-2.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-2.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-3.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-3.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-4.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-4.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-5.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-5.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-6.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-6.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-7.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-7.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-8.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-8.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-9.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-9.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-10.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-10.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-11.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-11.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-12.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-12.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-13.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-13.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-14.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-14.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-15.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-15.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-16.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-16.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-17.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-17.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-18.jpg');?>" class="single_item water_sports link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/water-sports/water-sports-18.jpg');?>" alt="21st All India Police Water Sports Championship - 2021">
                        </a>
                    <!-- Water Sports Ends -->

                    <!-- Archery Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-1.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-1.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-2.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-2.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-3.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-3.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-4.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-4.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-5.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-5.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-6.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-6.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-7.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-7.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-8.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-8.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-9.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-9.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-10.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-10.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-11.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-11.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-12.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-12.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-13.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-13.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-14.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-14.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-15.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-15.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-16.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-16.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-17.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-17.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-18.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-18.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-19.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-19.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-20.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-20.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-21.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-21.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-22.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-22.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-23.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-23.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-24.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-24.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-25.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-25.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-26.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-26.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-27.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-27.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-28.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-28.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-29.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-29.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-30.jpg');?>" class="single_item archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/archery/archery-30.jpg');?>" alt="10th All India Police Archery Championship - 2021">
                        </a>
                    <!-- Archery Ends -->

                    <!-- Rashtriya Ekta Diwas Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-1.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-1.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-2.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-2.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-3.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-3.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-4.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-4.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-5.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-5.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-6.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-6.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-7.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-7.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-8.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-8.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-9.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-9.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-10.jpg');?>" class="single_item ekta_diwas link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/ekta-diwas/ekta-diwas-10.jpg');?>" alt="Rashtriya Ekta Diwas - 2021">
                        </a>
                    <!-- Rashtriya Ekta Diwas Ends -->

                    <!-- Women's Boxing Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/women-boxing/women-boxing-1.jpg');?>" class="single_item women_boxing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/women-boxing/women-boxing-1.jpg');?>" alt="5th Elite Women&apos;s National Boxing Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/women-boxing/women-boxing-2.jpg');?>" class="single_item women_boxing link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/women-boxing/women-boxing-2.jpg');?>" alt="5th Elite Women&apos;s National Boxing Championship - 2021">
                        </a>
                    <!-- Women's Boxing Ends -->

                    <!-- National Archery Starts -->
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-1.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-1.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-2.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.9s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-2.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-3.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-3.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-4.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.5s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-4.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-5.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-5.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-6.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-6.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-7.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.8s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-7.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                        <a href="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-8.jpg');?>" class="single_item national_archery link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                            <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2021/national-archery/national-archery-8.jpg');?>" alt="40th NTPC Senior (M&W) National Archery Championship - 2021">
                        </a>
                    <!-- National Archery Ends -->
                </div>
            </div>
        </div>
    </div>
</section>