<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="sports_gallery" class="portfolio color-bg text-center">
<div class="container outter">

    <div class="section-title bottom_30">
    <span>EVENT GALLERY - 2023</span>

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
            <!-- <li><a onclick='document.getElementById("gallery_title").innerHTML = ""' data-filter="*" href="javascript:;" class="select-cat">All</a></li>
            <!-- <li><a onclick='document.getElementById("gallery_title").innerHTML = "Equestrian and Police Duty Meet - 2022"' data-filter=".equestrian_duty_meet" href="javascript:;">Equestrian and Police Duty Meet - 2022</a></li> -->
            <li>Images not available.</li>
                        
        </ul>
    </div>

    <div id="mobile_filters_2019" class="top_30 bottom_15">
        <select class="form-control mobile_filter_gallery" onchange="changeTitle2019(this.value)">
            <option value="*">All</option>
            <!-- <option value=".equestrian_duty_meet">Equestrian and Police Duty Meet - 2022</option>  -->          
        </select>
        <script>
            function changeTitle2019(objVal)
            {
                if (objVal=='*') {
                    document.getElementById("gallery_title").innerHTML = "";
                }/* else if (objVal=='.equestrian_duty_meet') {
                    document.getElementById("gallery_title").innerHTML = "Equestrian and Police Duty Meet - 2022";
                }*/
            }
        </script>
    </div>
</div>

<!--Gallery 2019 -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="perfectScroll">
            <div class="isotope_items flex_display">
                <!-- Start Equestrian and Police Duty Meet -->
                <!-- <a href="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-13.jpg');?>" class="single_item equestrian_duty_meet link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.6s" data-fancybox="Gallery">
                    <img class="lazyload" data-src="<?php echo base_url('assets/img/games-gallery/2022/equestrian-duty-meet/equestrian-duty-meet-13.jpg');?>" alt="Equestrian and Police Duty Meet - 2022">
                </a> -->
                <!-- End Equestrian and Police Duty Meet -->
                
            </div>
        </div>
    </div>
</div>