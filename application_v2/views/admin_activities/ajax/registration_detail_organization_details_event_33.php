<style>.modal-body h4{margin-left:10px;}.block_fieldset:last-child{margin-bottom:5px;}</style>
<div class="m-t15"></div>
<?php
if (isset($details->team_mngr_f1) || isset($details->team_mngr_f5) || isset($details->team_mngr_f4) || isset($details->team_mngr_f3) || isset($details->team_mngr_f2)){
    echo '<div class="block_fieldset">';
    echo '<h3>Team Manager Details</h3>';
    if (isset($details->team_mngr_f1)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Manager Name</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_mngr_f1; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_mngr_f5)) {
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Manager Designation</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_mngr_f5; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_mngr_f4)) {
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Tel/Fax No.</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_mngr_f4; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_mngr_f3)) {
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Mobile Number</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_mngr_f3; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_mngr_f2)) {
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_mngr_f2; ?></div>
        </div>
        <?php
    }
    echo '</div>';
}

if (isset($details->coach_b_f1)|| isset($details->coach_b_f5)|| isset($details->coach_b_f4)|| isset($details->coach_b_f3)|| isset($details->coach_b_f2)){
    echo '<div class="block_fieldset">';
    echo '<h3>Asst. Team Manager Details</h3>';
    if (isset($details->coach_b_f1)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Manager Name</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f1; ?></div>
        </div>
        <?php
    }
    if (isset($details->coach_b_f5)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Manager Designation</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f5; ?></div>
        </div>
        <?php
    }
    if (isset($details->coach_b_f4)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Tel/Fax No.</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f4; ?></div>
        </div>
        <?php
    }
    if (isset($details->coach_b_f3)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Mobile Number</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f3; ?></div>
        </div>
        <?php
    }
    if (isset($details->coach_b_f2)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f2; ?></div>
        </div>
        <?php
    }
    echo '</div>';
}

if (isset($details->team_captain_f1) || isset($details->team_captain_f2) || isset($details->team_captain_f3) || isset($details->team_captain_f4) || isset($details->team_captain_f5)){
    echo '<div class="block_fieldset">';
    echo '<h3>Team Captain Details</h3>';
    if (isset($details->team_captain_f1)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Captain Name</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_captain_f1; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_captain_f5)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Team Captain Designation</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_captain_f5; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_captain_f4)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Tel/Fax No.</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_captain_f4; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_captain_f3)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Mobile Number</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_captain_f3; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_captain_f2)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_captain_f2; ?></div>
        </div>
        <?php
    }
    echo '</div>';
}

if (isset($details->nodl_ofcr_f1) || isset($details->nodl_ofcr_f3) || isset($details->nodl_ofcr_f2)){
    echo '<div class="block_fieldset">';
    echo '<h3>Nodal Officer Details</h3>';
    if (isset($details->nodl_ofcr_f1)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Nodal Officer Name</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->nodl_ofcr_f1; ?></div>
        </div>
        <?php
    }
    if (isset($details->nodl_ofcr_f3)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->nodl_ofcr_f3; ?></div>
        </div>
        <?php
    }
    if (isset($details->nodl_ofcr_f2)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->nodl_ofcr_f2; ?></div>
        </div>
        <?php
    }
    echo '</div>';
}

if (isset($details->coach_a_f1) || isset($details->coach_a_f2) || isset($details->coach_a_f3) || isset($details->coach_a_f4) || isset($details->coach_a_f5) || isset($details->coach_a_f6) || isset($details->coach_a_f7) || isset($details->coach_a_f8) || isset($details->coach_a_f9)) {
    echo '<div class="block_fieldset">';
    echo '<h3>Scientific Aids to Investigation Competition</h3>';

    if (isset($details->coach_a_f1) || isset($details->coach_a_f2) || isset($details->coach_a_f3)) {
        echo '<h5>Chief Coach Details</h5>';
        if (isset($details->coach_a_f1)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f1; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f2)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f2; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f3)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f3; ?></div>
            </div>
            <?php
        }
    }

    if (isset($details->coach_a_f4) || isset($details->coach_a_f5) || isset($details->coach_a_f6)) {
        echo '<h5>Asst. Coach Details</h5>';
        if (isset($details->coach_a_f4)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f4; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f5)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f5; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f6)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f6; ?></div>
            </div>
            <?php
        }
    }

    if (isset($details->coach_a_f7) || isset($details->coach_a_f8) || isset($details->coach_a_f9)) {
        echo '<h5>Photo Coach Details</h5>';
        if (isset($details->coach_a_f7)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Photo Coach Name</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f7; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f8)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f8; ?></div>
            </div>
            <?php
        }
        if (isset($details->coach_a_f9)){
            ?>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f9; ?></div>
            </div>
            <?php
        }
    }
    echo '</div>';
}

if (isset($details->coach_a_f10) || isset($details->coach_a_f11) || isset($details->coach_a_f12) || isset($details->coach_a_f13) || isset($details->coach_a_f14) || isset($details->coach_a_f15)){
    ?>
    <div class="block_fieldset">
        <h3>Anti Sabotage Check</h3>
        <?php
        if (isset($details->coach_a_f10) || isset($details->coach_a_f11) || isset($details->coach_a_f12)){
            echo '<h5>Chief Coach Details</h5>';
            if (isset($details->coach_a_f10)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f10; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f11)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f11; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f12)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f12; ?></div>
                </div>
                <?php
            }
        }
        if (isset($details->coach_a_f13) || isset($details->coach_a_f14) || isset($details->coach_a_f15)){
            echo '<h5>Asst. Coach Details</h5>';
            if (isset($details->coach_a_f13)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f13; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f14)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f14; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f15)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f15; ?></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

if (isset($details->coach_a_f16) || isset($details->coach_a_f17) || isset($details->coach_a_f18) || isset($details->coach_b_f24) || isset($details->coach_a_f19) || isset($details->coach_a_f20)){
    ?>
    <div class="block_fieldset">
        <h3>Computer Awareness Competition</h3>
        <?php
        if (isset($details->coach_a_f16) || isset($details->coach_a_f17) || isset($details->coach_a_f18)){
            echo '<h5>Chief Coach Details</h5>';
            if (isset($details->coach_a_f16)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f16; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f17)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f17; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f18)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f18; ?></div>
                </div>
                <?php
            }
        }
        if (isset($details->coach_b_f24) || isset($details->coach_a_f19) || isset($details->coach_a_f20)){
            echo '<h5>Asst. Coach Details</h5>';
            if (isset($details->coach_b_f24)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f24; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f19)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f19; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_a_f20)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_a_f20; ?></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

if (isset($details->coach_b_f6) || isset($details->coach_b_f7) || isset($details->coach_b_f8) || isset($details->coach_b_f9) || isset($details->coach_b_f10) || isset($details->coach_b_f11)){
    ?>
    <div class="block_fieldset">
        <h3>Photography</h3>
        <?php
        if (isset($details->coach_b_f6) || isset($details->coach_b_f7) || isset($details->coach_b_f8)){
            echo '<h5>Chief Coach Details</h5>';
            if (isset($details->coach_b_f6)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f6; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f7)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f7; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f8)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f8; ?></div>
                </div>
                <?php
            }
        }
        if (isset($details->coach_b_f9) || isset($details->coach_b_f10) || isset($details->coach_b_f11)){
            echo '<h5>Asst. Coach Details</h5>';
            if (isset($details->coach_b_f9)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f9; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f10)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f10; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f11)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f11; ?></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

if (isset($details->coach_b_f12) || isset($details->coach_b_f13) || isset($details->coach_b_f14) || isset($details->coach_b_f15) || isset($details->coach_b_f16) || isset($details->coach_b_f17)){
    ?>
    <div class="block_fieldset">
        <h3>Videography</h3>
        <?php
        if (isset($details->coach_b_f12) || isset($details->coach_b_f13) || isset($details->coach_b_f14)){
            echo '<h5>Chief Coach Details</h5>';
            if (isset($details->coach_b_f12)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f12; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f13)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f13; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f14)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f14; ?></div>
                </div>
                <?php
            }
        }
        if (isset($details->coach_b_f15) || isset($details->coach_b_f16) || isset($details->coach_b_f17)){
            echo '<h5>Asst. Coach Details</h5>';
            if (isset($details->coach_b_f15)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f15; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f16)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f16; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f17)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f17; ?></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

if (isset($details->coach_b_f18) || isset($details->coach_b_f19) || isset($details->coach_b_f20) || isset($details->coach_b_f21) || isset($details->coach_b_f22) || isset($details->coach_b_f23)){
    ?>
    <div class="block_fieldset">
        <h3>Dog Competition</h3>
        <?php
        if (isset($details->coach_b_f18) || isset($details->coach_b_f19) || isset($details->coach_b_f20)){
            echo '<h5>Chief Coach Details</h5>';
            if (isset($details->coach_b_f18)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Chief Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f18; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f19)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f19; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f20)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f20; ?></div>
                </div>
                <?php
            }
        }
        if (isset($details->coach_b_f21) || isset($details->coach_b_f22) || isset($details->coach_b_f23)){
            echo '<h5>Asst. Coach Details</h5>';
            if (isset($details->coach_b_f21)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Asst. Coach Name</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f21; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f22)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f22; ?></div>
                </div>
                <?php
            }
            if (isset($details->coach_b_f23)){
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->coach_b_f23; ?></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

if (isset($details->team_doc_f1) || isset($details->team_doc_f2) || isset($details->team_doc_f3)) {
    echo '<div class="block_fieldset">';
    echo '<h3>Doctor/Physiotherapist Details</h3>';
    if (isset($details->team_doc_f1)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Doctor/Physiotherapist Name</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_doc_f1; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_doc_f3)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Contact Number</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_doc_f3; ?></div>
        </div>
        <?php
    }
    if (isset($details->team_doc_f2)){
        ?>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">Email</div>
            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left"><?php echo $details->team_doc_f2; ?></div>
        </div>
        <?php
    }
    echo '</div>';
}

$no_of_assistant = 0;
$no_of_officials = 0;
$assistants = array();
$officials = array();
$extras = isset($details->extras)?json_decode($details->extras,true):array();

if (array_key_exists('assistants', $extras)){
    if (array_key_exists('count',$extras['assistants'])){
        $no_of_assistant = $extras['assistants']['count'];
    }
    if (array_key_exists('data',$extras['assistants'])){
        $assistants = $extras['assistants']['data'];
    }
}

if (array_key_exists('ofc_staff', $extras)){
    if (array_key_exists('count',$extras['ofc_staff'])){
        $no_of_officials = $extras['ofc_staff']['count'];
    }
    if (array_key_exists('data',$extras['ofc_staff'])){
        $officials = $extras['ofc_staff']['data'];
    }
}

echo '<div class="block_fieldset">';
echo '<h3>Assistant Details</h3>';
if ($no_of_assistant > 0){
    ?>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px 20px 0px 20px;">
            <table class="table" style="margin-bottom: 0px;">
                <thead>
                    <tr>
                        <th>Sr.No.</th>
                        <th>Rank/Category</th>
                        <th>Name</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($assistants as $srno => $assistant){
                        echo '<tr>';
                        echo '<td>';echo ++$srno;echo '</td>';
                        echo '<td>';echo $assistant['rank'];echo '</td>';
                        echo '<td>';echo $assistant['name'];echo '</td>';
                        echo '<td>';echo $assistant['gender']==1?'Male':'Female';echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
} else {
    ?>
    <div class="row">
        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">No. of Assistant</div>
        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left">0</div>
    </div>
    <?php
}
echo '</div>';

echo '<div class="block_fieldset">';
echo '<h3>Officials/Staff Details</h3>';
if ($no_of_officials > 0){
    ?>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px 20px 0px 20px;">
            <table class="table" style="margin-bottom: 0px;">
                <thead>
                    <tr>
                        <th>Sr.No.</th>
                        <th>Rank/Category</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($officials as $srno => $official){
                        echo '<tr>';
                        echo '<td>';echo ++$srno;echo '</td>';
                        echo '<td>';echo $official['rank'];echo '</td>';
                        echo '<td>';echo $official['name'];echo '</td>';
                        echo '<td>';echo $official['gender']==1?'Male':'Female';echo '</td>';
                        echo '<td>';echo $official['role'];echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
} else {
    ?>
    <div class="row">
        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-right">No. of Officials/Staff</div>
        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 text-left">0</div>
    </div>
    <?php
}
echo '</div>';
?>