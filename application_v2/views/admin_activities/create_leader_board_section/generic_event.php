<style>table th {min-width: 150px;} .hl_active, .hl_active td {background: lavender !important;}</style>
<div id="doc_Ready_Not" class="container text-center m-t30">Loading...</div>

<div class="container doc_Ready" style="display:none;">
    <div class="page_header m-t30">
        <h4>
            Create Leader Board
            <?php
            //print_r($lb_cookie['evnt']);
            if ($lb_cookie['evnt']=='Kabaddi')
            {
                echo '<small>(' . $lb_cookie['evnt'] . ')</small>';
            }else{
                echo '<small>(' . $lb_cookie['evnt']['s_t'] . ')</small>';
            }
            ?>
        </h4>
        <span>
            <a href="<?php echo base_url('mis_section?event='.ce_event_slug()); ?>" class="btn btn-sm btn_text_white plain_red">
                <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                <span>Go Back</span>
            </a>
        </span>
    </div>
    <div class="page_card m-t30">
        <div class="feedback_admin_form">
            <?php
            if ($lb_cookie['ntr'])
            {
                ?>
                <div class="form-group form_row">
                    <label>Leader Board Type: </label>&nbsp;
                    <h4>
                        <?php echo ucfirst($lb_cookie['ntr']); ?>
                    </h4>
                </div>
                <?php
            }
            ?>
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <div class="form-group form_row">
                        <span class="has-float-label">
                            <select name="lb_skin" form="create_lb_form" class="form-control">
                                <option value="m" <?php echo $lb_cookie['cstyl']=='m'?'selected':''; ?> > Group </option>
                                <option value="s" <?php echo $lb_cookie['cstyl']=='s'?'selected':''; ?> > Individual </option>
                            </select>
                            <label for="lb_title">Leader Board Format</label>
                        </span>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                    <div class="form-group form_row">
                        <span class="has-float-label">
                            <input type="text" name="lb_title" placeholder="Title" value="<?php echo $lb_title; ?>" form="create_lb_form" class="form-control" />
                            <label for="lb_title">Title</label>
                        </span>
                    </div>
                </div>
            </div>
            <div class="form-group form_row">
                <span class="has-float-label">
                    <textarea name="lb_desc" placeholder="Description" rows="7" form="create_lb_form" class="form-control"><?php echo $lb_desc; ?></textarea>
                    <label for="lb_desc">Description</label>
                </span>
            </div>
            <div class="form-group form_row">
                <span class="has-float-label">
                    <input type="text" name="lb_sport" placeholder="Sport" form="create_lb_form" value="<?php echo $lb_sport; ?>" class="form-control" />
                    <label for="lb_sport">Sport</label>
                </span>
            </div>
            <div class="form-group form_row">
                <span class="has-float-label">
                    <input type="hidden" name="lb_event_category" placeholder="Sport" form="create_lb_form" value="<?php echo $lb_event_category; ?>" class="form-control" />
                    
                </span>
            </div>
            <div class="form-group form_row">
                <span class="has-float-label">
                    <input type="hidden" name="lb_event_gender" placeholder="Sport" form="create_lb_form" value="<?php echo $lb_event_gender; ?>" class="form-control" />
                    
                </span>
            </div>
        </div>
    </div>
    <div class="page_card m-t30">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="feedback_custom_table">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <?php
                                    foreach ($lb_cookie['colm'] as $colm)
                                    {
                                        echo '<th>'.$colm[0].'</th>';
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                for ($i = 0; $i < $table_rows['highest_index']; $i++)
                                {
                                    $j = 0;
                                    echo '<tr>';
                                    foreach ($lb_cookie['colm'] as $colm)
                                    {
                                        if (array_key_exists($colm[1], $table_rows))
                                        {
                                            if ($table_rows[$colm[1]]['data'][$i][0])
                                            {
                                                $nature = 'i';
                                                $value = $table_rows[$colm[1]]['data'][$i][0];
                                            }
                                            else
                                            {
                                                $nature = 't';
                                                $value = $table_rows[$colm[1]]['data'][$i][1];
                                            }

                                            if ($table_rows[$colm[1]]['data'][$i][1])
                                            {
                                                ?>
                                                <td>
                                                    <input type="hidden" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][nt]" value="<?php echo $nature; ?>" form="create_lb_form">
                                                    <input type="hidden" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][vl]" value="<?php echo $value; ?>" form="create_lb_form">
                                                    <?php echo $table_rows[$colm[1]]['data'][$i][1]; ?>
                                                </td>
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                <td>
                                                    <input type="hidden" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][nt]" value="t" form="create_lb_form">
                                                    <input type="text" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][vl]" value="" form="create_lb_form" class="form-control extra_input">
                                                </td>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                            <td>
                                                <input type="hidden" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][nt]" value="t" form="create_lb_form">
                                                <input type="text" name="colm_txt[row][<?php echo $i ?>][colm][<?php echo $j; ?>][vl]" value="" form="create_lb_form" class="form-control extra_input">
                                            </td>
                                            <?php
                                        }
                                        $j++;
                                    }
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page_header m-t30 m-b-t30 tournament_action_bar">
        <h4 class="m-b-t20">
            <p>A Leader Board with <b class="text-muted">Draft</b> status will be created on</p>
            <a href="<?php echo $this->config->item('event_aipscb_url'); ?>login?ref=aipscb-tournament-organizer" target="_blank">
                <?php echo $this->config->item('event_aipscb_url'); ?>
            </a>
            <p>in your profile registered with Email <b class="text-muted"><?php echo $this->tank_auth->get_email_admin(); ?></b></p>
            <p>and Name <b class="text-muted"><?php echo allsport_profile_name($this->tank_auth->get_user_id_admin()); ?></b></p>
        </h4>
        <span>
            <button id="sbmt_create_lb_form" form="create_lb_form" class="btn btn_text_white plain_green">
                <i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>
                Create Leader Board
            </button>
        </span>
    </div>
    <div class="m-t30"></div>
    <form id="create_lb_form">
        <input type="hidden" name="lb_type" value="<?php echo $lb_cookie['ntr']; ?>">
        <?php
        foreach ($lb_cookie['colm'] as $colm)
        {
            ?><input type="hidden" name="colm_ary[]" value="<?php echo $colm[0]; ?>"><?php
        }
        ?>
    </form>
</div>
<script>
    ALSP.APP.highlight = true
</script>