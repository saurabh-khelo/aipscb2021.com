    <!-- #Start Contact Section -->
        <section id="contact" class="contact text-center">
            <div class="container">
                <div class="section-title bottom_15">
                    <span>GET IN TOUCH</span>
                    <h2 class="title">AIPSCB Sports enquiry</h2>
                </div>
                <p>For any query regarding upcoming or ongoing and registration for an event, feel free to contact us.</p>

                <div class="download_app">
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
            </div>
        </section>
    <!-- #End Contact Section -->
    </div><!-- Wrapper Closed -->

<!-- #Start Footer Section -->
<footer class="text-center">
    <div class="container">
        <p>Hall No 02 Ground Floor, IBCTS Building</p>
        <p>New Delhi-110021</p>
        <p>Phone/Mobile: 011-26118830 / 9868891074</p>
        <p>Telefax: 011-26118830</p>
        <p>E-mail: aipscb-mha@gov.in / aipscb@gmail.com</p>
        <ul class="list-inline footer_privacy">
            <li class="list-inline-item"><a href="<?php echo base_url('privacy-policy');?>">Privacy Policy</a></li>
            <li class="list-inline-item"><a href="<?php echo base_url('terms-conditions');?>">Terms & Conditions</a></li>
        </ul>
    </div>
</footer>
<!-- #End Footer Section -->

<!-- #Start event organizer modal -->
<div class="modal_customize modal fade" id="event_orgnzr" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Login For:</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="location_area work-areas flex_display flex_align_center flex_align_vertical">
                        <a href="<?php echo $this->config->base_url('eo_adminlogin');?>" class="location_block big_login_buttons">Qualifying Process</a>
                        <a href="<?php echo $this->config->item('event_aipscb_url').'login?ref=aipscb-tournament-organizer';?>" class="location_block big_login_buttons">Tournament Management</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- #End event organizer modal -->

<!-- #Start player details modal -->
<div class="modal_customize modal fade" id="hof_player_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content siteMdlCntnt">
            <div class="modal-header siteMdlHeader">
                <a href="javascript:void(0);" class="close gradnt_bgBtnSm" data-dismiss="modal"></a>
            </div>
            <div class="modal-body siteMdlBody">
                <div class="siteMdlDataHead">
                    <h4 id="player_modal_title">Player Details</h4>
                </div>
                <div id="player_modal_body"></div>
            </div>
        </div>
    </div>
</div>
<!-- #End player details modal -->

<?php if (isset($page) && $page=='index') {?>
    <?php if (false) {?>
        <!-- #Start Olympics Modal -->
        <div class="modal fade" id="olympics_modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg opacity-animate3">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" style="font-size:22px; color:#402c9f;">
                            <b>CONGRATULATIONS AIPSCB WOMEN'S TEAM!</b><br>
                            <span style="font-size:18px;line-height:25px;display:block;">for win Bronze Medal in 2nd Hockey India Senior Women Inter Department National Championship 2022</span>
                        </h3>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body" style="padding: 30px 30px 0 30px;">
                        <div class="perfectScroll">
                            <div class="row">
                                <a href="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-winner.jpg');?>" class="single_item link col-md-12 col-sm-12" data-fancybox="NTPC Archery Gallery">
                                    <img src="<?php echo base_url('assets/img/games-gallery/2022/ntpc-archery/ntpc-archery-winner.jpg');?>" alt="32nd National Kayaking and Canoeing Sprint" style="box-shadow:none;">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- #End Olympics Modal -->
        <script>
            setTimeout(function() {
                $('#olympics_modal').modal({
                    keyboard: false
                });
            }, 1000);

            $('#open_olympics_2020_modal').click(function(event) {
                event.preventDefault();
                $('#olympics_modal').modal({
                    keyboard: false
                });
            });
        </script>
    <?php } ?>
<?php } ?>

<?php if (false) {?>
    <!-- #Start Olympics Modal -->
    <div class="modal fade" id="olympics_modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg opacity-animate3">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" style="font-size:22px; color:#000;"><b>POSTPONED! POSTPONED</b></h3>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="marquee_holder">
                        <style>
                            .marquee_holder ul>li::before{content:".";font-size:65px;line-height:3px;color:#402c9f;position:absolute;top:0;left:-25px}
                        </style>
                        <ul class="d-flex flex-wrap p-0 pl-4 m-0 list-unstyled">
                            <li class="mb-3 position-relative">
                                <a href="javascript:;" target="_blank" style="pointer-events: none">
                                    <span class="blink_text">70th AIP WRESTLING CLUSTER POSTPONED.</span>
                                </a>
                            </li>
                            <li class="mb-3 position-relative">
                                <a href="javascript:;" target="_blank" style="pointer-events: none">
                                    <span class="blink_text">6th AIP JUDO CLUSTER POSTPONED.</span>
                                </a>
                            </li>
                            <li class="mb-3 position-relative">
                                <a href="javascript:;" target="_blank" style="pointer-events: none">
                                    <span class="blink_text">70th AIP VOLLEYBALL CLUSTER POSTPONED.</span>
                                </a>
                            </li>
                            <li class="mb-3 position-relative">
                                <a href="javascript:;" target="_blank" style="pointer-events: none">
                                    <span class="blink_text">14th AIP BADMINTON CHAMPIONSHIP POSTPONED.</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- #End Olympics Modal -->
    <script>
        setTimeout(function() {
            $('#olympics_modal').modal({
                keyboard: false
            });
        }, 1000);

        $('#open_olympics_2020_modal').click(function(event) {
            event.preventDefault();
            $('#olympics_modal').modal({
                keyboard: false
            });
        });
    </script>
<?php } ?>

<?php foreach ($javascript as $path) {
    echo '<script src="'.base_url($path).'"></script>';
}?>

<?php
if (isset($page))
{
    if ($page=='index')
    {
        ?>
        <script>
            $(function() {
                $('a.sprts_gallery[href^="#"]').on('click', function(e) {
                    var target = $(this.getAttribute('href'));
                    if( target.length ) {
                        e.preventDefault();
                        $('html, body').stop().animate({
                            scrollTop: target.offset().top
                        }, 1000);
                    }

                    if ($(window).width() < 991) {
                        $('.navbar-collapse').collapse('hide');
                    }
                });

                blinkeffect(".blink_btn");
                function blinkeffect(selector) {
                    $(selector).fadeOut(800, function() {
                        $(this).fadeIn(800, function() {
                            blinkeffect(this);
                        });
                    });
                }
            });
        </script>
        <?php
    }
    else if ($page=='fire-games-2019')
    {
        ?>
        <script>
            $(function() {
                $('#fire_players_table').DataTable({
                    autoWidth: false,
                    responsive: true,
                    lengthMenu:[25,50,75,100,125],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search",
                        paginate: {
                            next: '<i class="fa fa-arrow-right" aria-hidden="true"></i>',
                            previous: '<i class="fa fa-arrow-left" aria-hidden="true"></i>'
                        }
                    },
                    dom: '<"fire_filters dt_search_append"f><"ptb5"t><"fire_filters"iplr>',
                    deferRender: true,
                    initComplete: function() {
                        var column = this.api().column(3);
                        var values = [];
                        column.data().each(function(d, j) {
                            d.split(",").forEach(function(data) {
                                data = data.trim();
                                if (values.indexOf(data) === -1) {
                                    values.push(data);
                                }
                            });
                        });

                        $('<select class="custom-select custom-select-sm form-control form-control-sm dtable_select options_Event filter"><option value="">Filter by Event</option></select>')
                        .append(values.sort().map(function(o) {
                            return '<option value="' + o + '">' + o + '</option>';
                        }))
                        .on('change', function() {
                            column.search(this.value ? '\\b' + this.value + '\\b' : "", true, false).draw();
                        })
                        .appendTo('#table_sports_filter');
                    }
                });

                $('#table_sports_filter').appendTo('.dt_search_append')

                var hash = window.location.hash;
                hash && $('.custom_tab_header ul.nav a[href="' + hash + '"]').tab('show');
                var section_height = $('.site_navbar').height() + $('.fire_banner').height() + $('.medal_tally_section').height();
                $('.custom_tab_header .nav-tabs a').click(function (e) {
                    $(this).tab('show');
                    var scrollmem = $('body').scrollTop() + section_height + 80;
                    window.location.hash = this.hash;
                    $('html,body').animate({
                        scrollTop: scrollmem
                    }, 1000)
                });

                $('.myButton').click(function() {
                    $( "#myTab" ).tab('show');
                    var hash = this.hash;
                    var scrollmem = $('body').scrollTop() + section_height + 80;
                    $('html,body').animate({
                        scrollTop: scrollmem
                    }, 1000)
                });
            });
        </script>
        <?php
    }
    else if ($page=='aipscb-2018-brief')
    {
        ?>
        <script>
            imageBookPath = $path+"assets/img/aipscb-2019-events";
            $(".book_thumb").attr("src", imageBookPath+"/page-0.jpg")

            $(function() {
                $('.features').wowBook({
                    width: 595 * 2,
                    height: 622,
                    pageCount: 24,
                    firstPageNumber: 3,
                    flipSound: false,
                    images: imageBookPath + "/page-{{x}}.jpg",
                    centeredWhenClosed: true,
                    hardcovers: true,
                    style: "wowbook-cs-white",
                    toolbar: "lastLeft, left, currentPage, right, lastRight, zoomin, zoomout, slideshow, fullscreen",
                    perspective: 4000,
                    responsiveHandleWidth: 50,
                    updateBrowserURL: false,
                    scaleToFit: ".book_container"
                });
            });
        </script>
        <?php
    }
    else if ($page=='gallery-2018')
    {
        ?>
        <script>
            $(function() {
                blinkeffect(".blink_btn");
                function blinkeffect(selector) {
                    $(selector).fadeOut(800, function() {
                        $(this).fadeIn(800, function() {
                            blinkeffect(this);
                        });
                    });
                }
            });
        </script>
        <?php
    }
    else {

    }
}
?>

<?php $this->config->load('lascot'); ?>
<?php echo $this->config->item('google_analytics'); ?>
<?php echo $this->config->item('add_this_share'); ?>
</body>
</html>