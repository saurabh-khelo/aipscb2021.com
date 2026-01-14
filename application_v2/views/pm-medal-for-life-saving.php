<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<section id="calendar_table" class="event_calendar">
    <div class="container text-center outter">
        <div class="section-title bottom_30 text-center">
            <span class="mb0">PM MEDAL FOR LIFE SAVING</span>
            <h2 class="title">Rules</h2>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right bottom_15">
                <div class="mobile_padding">
                    <a class="site-btn site-btn-sm" href="<?php echo base_url('assets/pdf/rules-pdf/pm-medal-for-life-saving.pdf'); ?>" target="_blank">Download</a>
                </div>
            </div>
        </div>
        <div class="content-side col-12">
            <section class="services-single">
                <div class="inner-box">
                    <div class="lower-content">
                        <div class="pdf_embed">
                            <object data="<?php echo base_url('assets/pdf/rules-pdf/pm-medal-for-life-saving.pdf'); ?>" type="application/pdf">
                                <p>
                                    This browser does not support PDFs. Please download the PDF to view it:
                                    <a href="<?php echo base_url('assets/pdf/rules-pdf/pm-medal-for-life-saving.pdf'); ?>">Download PDF</a>.
                                </p>
                            </object>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</section>