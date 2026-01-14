<div class="container">
    <div class="admnBtns">
        <ul class="list-inline">
            <?php if($this->tank_auth->get_admin_access_role()=='mas'){ ?>
                <li>
                    <a href="<?php echo base_url("registration-detail"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/registration-details.png');?>" alt=""></span>
                        <h4>Registration Details</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("mis"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/mis-report.png');?>" alt=""></span>
                        <h4>MIS</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("fcm"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/app-notifications.png');?>" alt=""></span>
                        <h4>Notifications</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("notification"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/message.png');?>" alt=""></span>
                        <h4>Message</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("press-release"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/press-release.png');?>" alt=""></span>
                        <h4>Basic Announcements</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("international-medal-winners"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/medal-winners.png');?>" alt=""></span>
                        <h4>Medal Winners</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("cluster"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/cluster.png');?>" alt=""></span>
                        <h4>Cluster</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("feedback-suggestion-dashboard"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/feedback-suggestion.png');?>" alt=""></span>
                        <h4>Feedback & Suggestion</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("tournament-allocation"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/tournament-allocation.png');?>" alt=""></span>
                        <h4>Event / Tournament Allocation</h4>
                    </a>
                </li>
            <?php } else { ?>
                <li>
                    <a href="<?php echo base_url("registration-detail"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/registration-details.png');?>" alt=""></span>
                        <h4>Registration Details</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("mis"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/mis-report.png');?>" alt=""></span>
                        <h4>MIS</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("fcm"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/app-notifications.png');?>" alt=""></span>
                        <h4>Notifications</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("notification"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/message.png');?>" alt=""></span>
                        <h4>Message</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("press-release"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/press-release.png');?>" alt=""></span>
                        <h4>Basic Announcements</h4>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("feedback-suggestion-dashboard"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/feedback-suggestion.png');?>" alt=""></span>
                        <h4>Feedback & Suggestion</h4>
                    </a>
                </li>

                <li>
                    <a href="<?php echo base_url("tournament-allocation"); ?>">
                        <span><img src="<?php echo base_url('assets/img/admin-panel/tournament-allocation.png');?>" alt=""></span>
                        <h4>Event / Tournament Allocation</h4>
                    </a>
                </li>
                
            <?php } ?>
        </ul>
    </div>
</div>