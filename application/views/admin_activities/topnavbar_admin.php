<!-- Wll be visible on every page -->
<div class="logoBar">
    <div class="block_fluid_container w_100">
        <div class="mobile_title_logo">
            <h4 class="hideOnPrint">
                <?php
                echo "Welcome ";
                echo $allsport_profile_name = allsport_profile_name($this->tank_auth->get_user_id_admin());
                echo "<!--".$this->tank_auth->get_email_admin()."-->";
                ?>
            </h4>
        </div>
        <ul class="list-inline lgoBarUl">
            <li class="desktop_title_logo">
                <h4>
                    <?php
                    echo "Welcome ";
                    echo $allsport_profile_name;
                    echo "<!--".$this->tank_auth->get_email_admin()."-->";
                    ?>
                </h4>
            </li>
            <li>
                <a class="lgoBarLogo" href="<?php echo base_url('adminlogin');?>">
                    <img src="<?php echo base_url('assets/img/admin-logo.png'); ?>" class="img-responsive" alt="AIPSCB" />
                </a>
            </li>
            <li>
                <a href="<?php echo base_url('adminlogout'); ?>" class="btn site_btn plain_red">
                    <i class="glyphicon glyphicon-log-out" style="padding-right:5px;"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<?php
if (isset($page) && !in_array($page, array('aa_index')))
{
    ?>
    <div class="menuItemBar">
        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#itemSsBar">
                        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span> 
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="itemSsBar">
                    <ul class="nav navbar-nav">
                        <li>
                            <a href="<?php echo base_url();?>adminlogin">Home</a>
                        </li>
                        <li class="<?php if ($page=='aa_rgs_dtl' || $page=='aa_reg_dtl_indv' || $page=='aa_reg_dtl_plyr_list') { echo"active"; } ?>">
                            <a href="<?php echo base_url('registration-detail') ?>">Registration Details</a>
                        </li>
                        <li class="<?php if ($page=='aa_mis_event_wise_athletics2019' || $page=='aa_mis_travel_plan_dynamic2019' || $page=='aa_mis_athletics2019' || $page=='aa_mis_shootingaipdm2019' || $page=='aa_mis_voly_c2019' || $page=='aa_mis_shootingc2019' || $page=='aa_mis_badminton2019' || $page=='aa_mis_ws2019' || $page=='aa_mis_commando2019' || $page=='aa_mis' || $page=='aa_mis_fc2019'|| $page=='aa_mis_hc2019'|| $page=='aa_mis_bandc2019' || $page=='aa_mis_wrestlec2019' || $page=='aa_mis_jc2019' || $page=='aa_mis_jc2017' || $page=='aa_mis_ac2018' || $page=='aa_mis_ac2019' ||$page=='aa_mis_golf2019'|| $page=='aa_mis_fc2018' || $page=='aa_mis_bandc2018' || $page=='aa_mis_wrestlec2018' || $page=='aa_mis_shootingc2018' || $page=='aa_mis_aqua_cc_wp_c2018' || $page=='aa_mis_voly_c2018' || $page=='aa_mis_dutymeet_c2018' || $page=='aa_mis_dutymeet_c2018_dog_squad' || $page=='aa_mis_dutymeet_c2019' || $page=='aa_mis_dutymeet_c2019_dog_squad' || (isset($page_module) && $page_module == 'mis_section') ) { echo"active"; } ?>">
                            <a href="<?php echo base_url('mis') ?>">MIS</a>
                        </li>
                        <li class="<?php if ($page=='aa_fcm') { echo"active"; } ?>">
                            <a href="<?php echo base_url('fcm') ?>">App Notifications</a>
                        </li>
                        <li class="<?php if ($page=='aa_notf_gnrl') { echo"active"; } ?>">
                            <a href="<?php echo base_url('notification') ?>">Message</a>
                        </li>
                        <li class="<?php if ($page=='aa_prs_rls') { echo"active"; } ?>">
                            <a href="<?php echo base_url('press-release') ?>">Basic Announcements</a>
                        </li>
                        <?php
                        if ($this->tank_auth->get_admin_access_role()=='mas')
                        {
                            ?>
                            <li class="<?php if ($page=='i_medal_w') { echo"active"; } ?>">
                                <a href="<?php echo base_url("international-medal-winners"); ?>">Medal Winners</a>
                            </li>
                            <li class="<?php if ($page=='aa_mng_clst') { echo"active"; } ?>">
                                <a href="<?php echo base_url("cluster"); ?>">Cluster</a>
                            </li>
                            <li class="<?php if ($page=='fs_index' || $page=='fs_setting' || $page=='fs_timeline' || $page=='fs_acreate_post' || $page=='fs_updt_reply' || $page=='fs_dashb' || $page=='fs_faq') { echo"active"; } ?>">
                                <a href="<?php echo base_url('feedback-suggestion-dashboard') ?>">Feedback & Suggestion</a>
                            </li>
                            <li class="<?php if ($page=='ta_index' || $page=='ta_add' || $page=='ta_edit') { echo"active"; } ?>">
                                <a href="<?php echo base_url("tournament-allocation"); ?>">Event / Tournament Allocation</a>
                            </li>
                            <?php
                        }
                        else
                        { 
                            ?>
                            <li class="<?php if ($page=='fs_index' || $page=='fs_setting' || $page=='fs_timeline' || $page=='fs_acreate_post' || $page=='fs_updt_reply' || $page=='fs_dashb' || $page=='fs_faq') { echo"active"; } ?>">
                                <a href="<?php echo base_url('feedback-suggestion-dashboard') ?>">Feedback & Suggestion</a>
                            </li>

                            <li class="<?php if ($page=='ta_index' || $page=='ta_add' || $page=='ta_edit') { echo"active"; } ?>">
                                <a href="<?php echo base_url("tournament-allocation"); ?>">Event / Tournament Allocation</a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>  
    </div>  
    <?php
}

$message = $this->session->flashdata('message');

if ($message)
{
    ?>
    <div class="Generic_Info__Messages alert alert-info container" style="margin-top: 30px;">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 text-center">
                <?php echo $message; ?>
            </div>
            <div class="col-lg-2"></div>
        </div>
    </div>
    <?php
}

$err_message = $this->session->flashdata('err_message');

if ($err_message)
{
    ?>
    <div class="Generic_Error__Messages alert alert-danger container" style="margin-top: 30px;">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 text-center">
                <?php echo $err_message; ?>
            </div>
            <div class="col-lg-2"></div>
        </div>
    </div>
    <?php
}
?>