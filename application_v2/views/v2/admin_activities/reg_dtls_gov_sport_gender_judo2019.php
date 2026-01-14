<style>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-top: 30px;}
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
                        <a href="<?php echo base_url('registration-detail?event='.ce_event_slug()); ?>" class="imprimir_gb"> Go Back</a>
                    </div>
                    <div class="Printheader">
                        <small>4<sup>th</sup> All India Police Judo Cluster-2019</small>
                        <small>to be held at I.G Stadium, New Delhi</small>
                        <small>(From 3<sup>rd</sup> January to 7<sup>th</sup> January, 2020)</small>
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
                                            <span style="font-weight:normal;">Sport</span>
                                            <span style="padding-left:54px;"><?php echo $Sports; ?></span>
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
                                        <th style="font-weight:normal;">PARTICIPATION</th>
                                        <th style="font-weight:normal;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $event_aipscb_url = $this->config->item('event_aipscb_url');
                                    foreach ($state_cpo['players'] as $player)
                                    {
                                        $added_tournament = explode('|', $player->player_event);
                                        $name_of_tournament = '';
                                        $count=0;
                                        $f1=1;
                                        foreach ($added_tournament as $category)
                                        { 
                                            if (array_key_exists($category, $sports_details))
                                            {
                                                
                                                $ref_data_category = $sports_details[$category];

                                                if($ref_data_category['s_t']=='Gymnastics'){ 
                                                    $count++;
                                                }
                                            }
                                        } 
                                        $x=0;
                                        foreach ($added_tournament as $tournament)
                                        {
                                            if (array_key_exists($tournament,$sports_details))
                                            {

                                                $ref_data_category = $sports_details[$tournament];
                                                if($ref_data_category['s_t']=='Gymnastics'){           
                                                    $x++;     
                                                    if ($f1==1 && $ref_data_category['s_t']=='Gymnastics') {
                                                        $name_of_tournament .= '<br>Gymnastics(';                  
                                                        $f1=0;
                                                    }
                                                    if ($ref_data_category['t2'])
                                                    {
                                                        $name_of_tournament .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                                                    }
                                                    else
                                                    {    

                                                        if($count==$x)
                                                        {
                                                            $name_of_tournament .= ''.$ref_data_category['t'].')';
                                                        }else{
                                                            $name_of_tournament .= ''.$ref_data_category['t'].', ';
                                                        }

                                                    }

                                                }

                                                else{


                                                    $tm_data = $sports_details[$tournament];

                                                    if ($name_of_tournament == '')
                                                    {
                                                        $name_of_tournament .= $tm_data['s_t'];
                                                        if ($tm_data['t2'])
                                                        {
                                                            $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                                                        }
                                                        else
                                                        {
                                                            $name_of_tournament .= ' ('.$tm_data['t'].')';
                                                        }
                                                    }
                                                    else
                                                    {
                                                        $name_of_tournament .= '<br>'.$tm_data['s_t'];
                                                        if ($tm_data['t2'])
                                                        {
                                                            $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                                                        }
                                                        else
                                                        {
                                                            $name_of_tournament .= ' ('.$tm_data['t'].')';
                                                        }
                                                    }
                                                }


                                            }
                                        }

                                   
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
                                            <td><?php echo $name_of_tournament; ?></td>
                                            <td><?php echo $player->status=='qualify' ? 'Qualified' : '-'; ?></td>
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
</div>

<div class="mt15">&nbsp;</div>

<script>
    $(function() {
        $('body').on('click', '.imprimir', function(e) {
            print();
        })
    });
</script>