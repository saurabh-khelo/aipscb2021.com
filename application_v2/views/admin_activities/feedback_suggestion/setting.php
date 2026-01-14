<style>
    .page_card {
        display: inline-block;
        width: 100%;
        margin-top: 30px;
    }
</style>

<div class="page_container">
    <div class="container w_m_100">
        <div class="page_header m-t30">
            <h4>Setting</h4>
            <span>
                <a href="<?php echo base_url('feedback-suggestion'); ?>" class="btn btn-sm header_btn plain_red">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
            </span>
        </div>
    </div>
    <div class="container w_m_100">
        <div class="page_card">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4>Feedback Category</h4>
                    <?php
                    if ((isset($categories)) && (!is_null($categories)))
                    {
                        ?>
                        <div class="feedback_custom_table">
                            <table class="table no-footer table-striped">
                                <thead>
                                    <tr>
                                        <th>Category Name</th>
                                        <th>Category Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($categories as $category)
                                    {
                                        ?>
                                        <tr>
                                            <td>
                                                <h5><?php echo $category->feedback_name_view; ?></h5>
                                            </td>
                                            <td>
                                                <?php
                                                if ($category->allow_all_event == 1)
                                                {
                                                    ?>
                                                    Tickets Assigned to <b>Event/Host Manager</b> <br>
                                                    Click to see <a href="<?php echo base_url('feedback-suggestion-setting#list_of_events'); ?>">Event List</a>
                                                    <?php
                                                }
                                                else
                                                {
                                                    echo 'Tickets Assigned to <b>';
                                                    echo fh_get_catg_assignto($category->feedback_name_db);
                                                    echo '</b>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="page_card m-b-t30" id="list_of_events">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4>List of Event</h4>
                    <div class="feedback_custom_table">
                        <table class="table no-footer table-striped">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Tickets Assigned to</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach (aipscb_events_list() as $event)
                                {
                                    ?>
                                    <tr>
                                        <td><?php echo $event['event_name']; ?></td>
                                        <td>
                                            <?php
                                            if (array_key_exists($event['event_id'], $eo_assigned))
                                            {
                                                echo '<a href="javascript:;" data-pdtl-id="'.($eo_assigned[$event['event_id']][0]).'">'.($eo_assigned[$event['event_id']][1]).'</a>';
                                            }
                                            else
                                            {
                                                echo 'Yet to be assigned';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>