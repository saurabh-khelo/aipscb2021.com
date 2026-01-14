<div class="registration-container">

<!-- Heading -->
    <div class="registration-header">Registration Details</div>

<!-- Stat Cards + Year Dropdown -->
    <div class="stat-card-container">
        <div class="filter-block">
            <div class="year-dropdown">
                <select onchange="filterEventsByYear(this.value)">
                <option value="2024" selected>2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
                <option value="2021">2021</option>
                <option value="2019">2019</option>
                <option value="2018">2018</option>
                </select>
            </div>
        </div>

        <div class="stat-pods">
            <div class="stat-card">
            <span>Total Events</span>
            <div class="value"><span class="icon-blue"><img src="assets\v2\images\calendarreg.svg"></span>196</div>
            </div>
            <div class="stat-card">
            <span>Completed Registration</span>
            <div class="value"><span class="icon-green"><img src="assets\v2\images\usercheck.svg"></span>120</div>
            </div>
            <div class="stat-card">
            <span>Incomplete Registration</span>
            <div class="value"><span class="icon-red"><img src="assets\v2\images\userblock.svg"></span>64</div>
            </div>
        </div>
    </div>

    <!-- Search Event -->
    <div class="search-section1">
        <!-- <div class="search-section">
            <div class="search-title">Search Event</div>
        <div class="event-select-wrapper">
            <select id="selectYear" onchange="filterEventsByYear(this.value)">
                <option value="" disabled selected>Select Year</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
                <option value="2021">2021</option>
                <option value="2019">2019</option>
                <option value="2018">2018</option>
            </select>
            <select id="selectEvent" onchange="goToEvent(this.value)">
                <option value="" disabled selected>Select Event</option>
            </select>
        </div>
        </div> -->

<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div>
                <?php
                function setstr($class='',$user_id=0,$sport_id=0,$gender_id,$val='',$gender=NULL)
                {
                    if($class != 'class="emptea"')
                    {
                        $s = '<a class="hideOnPrint" href="'.base_url('registration-detail-cpo-section?event='.ce_event_slug().'&user='.$user_id.'&sport='.$sport_id.'&gender='.$gender_id).'">';
                        $e = '</a>';
                        $a = '<span class="showOnPrint">';
                        $b = '</span>';
                    }
                    else
                    {
                        $s = '<span class="hideOnPrint">';
                        $e = '</span>';
                        $a = '<span class="showOnPrint">';
                        $b = '</span>';
                    }

                    if($gender == NULL)
                    {
                        if ($val < 1)
                        {
                            return $val;
                        }
                        else
                        {
                            return $s.$val.$e.$a.$val.$b;
                        }
                    }
                    else
                    {
                        if ($val < 1)
                        {
                            return $val.' <span style="font-size:11px">('.ucwords($gender).')</span>';
                        }
                        else
                        {
                            return $s.$val.$e.$a.$val.$b.' <span style="font-size:11px">('.ucwords($gender).')</span>';
                        }
                    }
                }
                ?>
                <div class="Prnt-page" id="tableDivInCenter">
                    <div class="boton_imprimir">
                        <div class="team-manager-title">
                            <h2>Team Manager List</h2>
                        </div>
                    </div>
                    <div class="boton_imprimir">
                            <div class="tm-title">
                            <p class="event-name"><?= get_event_details_info_by_event_id($event_id);?></p>
                            </div>

                            <div>
                                <!-- <button type="button" class="imprimir">Print</button>
                        <a href="<?php echo base_url('registration-detail-section'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report-section?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a> -->
                        <div class="table-btns">
                           <button type="button" class="imprimir" 
                              style="padding: 8px 16px;
                              background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%);
                              border-radius: 8px;
                              font-weight: 500;
                              font-size: 16px;
                              line-height: 150%;
                              letter-spacing: 0%;
                              text-align: center;
                              color: #fff;
                              border: none;
                              min-width: 88px">Export</button>

                              <button type="button" class="imprimir" 
                              style="padding: 8px 16px;
                              background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%);
                              border-radius: 8px;
                              font-weight: 500;
                              font-size: 16px;
                              line-height: 150%;
                              letter-spacing: 0%;
                              text-align: center;
                              color: #fff;
                              border: none;
                              min-width: 88px">Print</button>
                            </div>
                    </div>
                </div>
                        

                <div style="overflow-x: auto; width: 100%; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <table class="table table-bordered" style="border-collapse: separate; border-spacing: 0; border-radius: 12px;">
        <thead style="background: linear-gradient(270deg, #2A1647 0%, #7942D1 100%); color: #fff; font-weight: 500; font-size: 14px;">
        <tr>
            <th width="5%">Sr.No</th>
            <th width="30%">Team Manager Name</th>
            <th width="30%">State/CPO</th>
            <th width="10%">Rank</th>
            <th width="25%">Contact No</th>
        </tr>
    </thead>
    <tbody style="font-size: 12px; font-weight: 500;">
        <?php
        $I=0;
        if(count($state_cpo)>0){
        foreach ($state_cpo as $key => $value)
        {
            $I++;
        ?>
        <tr>
            <td><?php echo str_pad($I, 2, "0", STR_PAD_LEFT); ?></td>
            <td><?php echo $value['team_manager_name']; ?></td>
            <td><?php echo $value['name']; ?></td>
            <td><?php echo $value['team_manager_designation']; ?></td>
            <td><?php echo $value['team_manager_mobile']; ?></td>
        </tr>
        <?php
        }
        } else { ?>
        <tr><td colspan="5" align="center">Team Manager List is not available</td></tr>
        <?php } ?>
    </tbody>
</table>
</div>

                </div>
            </div>
        </div>
    </div>
</div>

</div>