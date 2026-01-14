<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<!-- Band Tune section -->
    <section id="band_tunes" class="event_calendar">
        <div class="container text-center outter">
            <div class="section-title bottom_60 text-center">
                <span>BAND TUNES</span>
                <h2 class="title">Download tunes/music scores for<br>20th All India Police Band Competition-2019</h2>
            </div>
            <div class="location_area work-areas flex_display flex_align_center flex_align_vertical">
                <a href="<?php echo base_url('assets/pdf/bugle_call.pdf');?>" class="location_block big_login_buttons" download>Bugle Call</a>
                <a href="<?php echo base_url('assets/pdf/colonel_bogey.pdf');?>" class="location_block big_login_buttons" download>Colonel Bogey</a>
                <a href="<?php echo base_url('assets/pdf/king_cotton.pdf');?>" class="location_block big_login_buttons" download>King Cotton</a>
                <a href="<?php echo base_url('assets/pdf/overture_fidelio.pdf');?>" class="location_block big_login_buttons" download>Overture - Fidelio</a>
                <a href="<?php echo base_url('assets/pdf/pipe_band_score.pdf');?>" class="location_block big_login_buttons" download>Pipe Band Score</a>
                <a href="<?php echo base_url('assets/pdf/troop_of_colours.pdf');?>" class="location_block big_login_buttons" download>Troop of Colours</a>
            </div>
        </div>
    </section>
<!-- End Band Tune section -->

