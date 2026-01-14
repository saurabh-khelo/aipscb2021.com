<div class="page_container">
    <div class="dashboard_container">
        <div class="container w_m_100">
            <div class="feedback_dashboard_block">
                <h1>Feedback / Suggestion / FAQ's Form</h1>
                <ul class="list-inline">
                    <li>
                        <a href="<?php echo base_url('feedback-suggestion'); ?>">
                            <i class="fa fa-comment" aria-hidden="true"></i>
                            <h5>Feedback Suggestion</h5>
                        </a>
                    </li>
                    <?php
                    if ($this->tank_auth->get_admin_access_role() === 'mas')
                    {
                        ?>
                        <li>
                            <a href="<?php echo base_url('feedback-suggestion-faq'); ?>">
                                <i class="fa fa-question-circle" aria-hidden="true"></i>
                                <h5>FAQ</h5>
                            </a>
                        </li>
                        <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>