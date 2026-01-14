<style>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-left: 256px;
    margin-top: 96px;
    padding: 3rem;
    width: auto;
}
 .page_card{border-radius: 12px;
    padding: 15px 20px;}
.ascb_prnt + .ascb_prnt {margin-top: 40px;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="Prnt-page">
                    <div class="boton_imprimir">
                        <button type="button" class="imprimir"> Print</button>
                        <a href="<?php echo base_url('registration-detail-section?event='.ce_event_slug()); ?>" class="imprimir_gb"> Go Back</a>
                    </div>

                    <div class="Printheader">
                        <?= get_event_details_info_by_event_id($event_id);?>
                    </div>

                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Organization Details</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td colspan="4">
                                            <span style="font-weight:normal;">State/CPO</span>
                                            <span style="padding-left:26px;"><?php echo $state_cpo['gov_org']->state_cpo_name; ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" width="50%">
                                            <span style="font-weight:normal;">Designation</span>
                                            <span style="padding-left:15px;"><?php echo $Sports; ?></span>
                                        </td>
                                        <td colspan="2" width="50%">
                                            <span style="font-weight:normal;">Gender</span>
                                            <span style="padding-left:15px;"><?php echo $Gender; ?></span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Player List</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <thead>
                                    <tr><th colspan="3"></th></tr>
                                    <tr>
                                        <th style="font-weight:normal;">NAME</th>
                                        <th style="font-weight:normal;">IMAGE</th>
                                        <th style="font-weight:normal;">EVENT</th>
                                        <th style="font-weight:normal;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $event_aipscb_url = $this->config->item('event_aipscb_url');
                                    //echo "<pre>";
                                   //print_r($state_cpo);
                                    foreach ($state_cpo['players'] as $player)
                                    {
                                        $sport_details = $this->entry_form_lib->get_event_text($player->player_event, $event_id, 'badminton');
                                        preg_match('/' . preg_quote($_GET['sport_name'], '/') . ' \[.*?\]/s', $sport_details, $matches);
                                        if (!empty($matches)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $player->player_name; ?></td>
                                            <td>
                                                <?php
                                                if ($player->image_uploaded == 1)
                                                {
                                                    $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                                                    $extn = end(explode('.', $player->image_path.$player->image_name));
                                                    $title = url_title($player->player_name,'_',true) . '.' . $extn;
                                                    ?>
                                                    <div class="image_container">
                                                        <span><img src="<?php echo $img; ?>" alt=""></span>
                                                        <a href="<?php echo $img; ?>" download="<?php echo $title; ?>" target="_blank" class="hideOnPrint btn btn-xs btn_text_white plain_green" title="Download Image">
                                                            <i class="fa fa-download" style="font-size: 12px;" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </td>
                                            <td><?php 
                                                // print_r($this->entry_form_lib->get_event_text($player->player_event, $event_id, 'badminton'));
                                                
                                                // $sport_details = $this->entry_form_lib->get_event_text($player->player_event, $event_id, 'badminton');
                                                // preg_match('/' . preg_quote($_GET['sport_name'], '/') . ' \[.*?\]/s', $sport_details, $matches);
                                                // if (!empty($matches)) {
                                                    echo $matches[0]; 
                                                // } else {
                                                //     echo $_GET['sport_name'] ." section not found.";
                                                // }
                                            
                                             ?></td>
                                            <td><?php echo $player->status=='qualify' ? 'Qualified' : '-'; ?></td>
                                        </tr>
                                        <?php
                                        }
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
</div>

<div class="mt15">&nbsp;</div>

<script>
    $(function() {
        $('body').on('click', '.imprimir', function(e) {
            print();
        })
    });
</script>