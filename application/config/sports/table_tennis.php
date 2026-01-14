<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['table_tennis']['type_1']['type_0'] = array(
    'sport_id' => 3,
    'sport_patten' => 2,
    'display_as' => 'Table Tennis',
        'data' => array(
            'Men' => array(
                        'men_team' => 'Men’s Team',
                        'men_singles' => 'Men’s singles',
                        'men_doubles' => 'Men’s doubles',
                        'men_mixed_doubles' => 'Mixed doubles'
                
            ),
            'Women' => array(
                        'women_team' => 'Women’s Team',
                        'women_singles' => 'Women’s singles',
                        'women_doubles' => 'Women’s doubles',
                        'women_mixed_doubles' => 'Mixed doubles'
            )

        )
);

$config['table_tennis']['type_1']['type_1'] = array(

    
    'men_team'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'men','g_t'=>'Men','t'=>'Men’s Team','t2'=>false),
    'men_singles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','t2'=>false),
    'men_doubles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','t2'=>false),
    'men_mixed_doubles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','t2'=>false),
    'women_team'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'women','g_t'=>'Women','t'=>'Women’s Team','t2'=>false),
    'women_singles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'women','g_t'=>'Women','t'=>'Women’s singles','t2'=>false),
    'women_doubles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'women','g_t'=>'Women','t'=>'Women Doubles','t2'=>false),
    'women_mixed_doubles'  => array('s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>3,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','t2'=>false),
   
   
);
$config['table_tennis']['type_1']['type_2'] = array(
    
        'men_team',
        'men_singles',
        'men_doubles',
        'men_mixed_doubles',
        'women_team',
        'women_singles',
        'women_doubles',
        'women_mixed_doubles'
);


$config['table_tennis']['type_2']['type_0'] = array(
    'sport_id' => 3,
    'sport_patten' => '',
    'display_as' => 'Table Tennis',
    'data' => array(
        'men' => array(
            'go' => array(
                array(
                    'event' => 'Team Event',
                    'tournament' => array(
                        'tt_ev__team_evnt_open_all__tm__men_go' => 'Open to all ranks'
                    )
                ),
                array(
                    'event' => 'Open Category – Open to all ranks (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__open_all__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__open_all__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__open_all__tm__men_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only (40+ to 50 years) - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_40__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__veteran_40__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__veteran_40__tm__men_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only 50+ - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_50__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__veteran_50__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__veteran_50__tm__men_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Open Category (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__go_all__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__go_all__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__go_all__tm__men_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Veteran Category (40+ to 50 years)',
                    'tournament' => array(
                        'tt_ev__go_veteran_40__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__go_veteran_40__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__go_veteran_40__tm__men_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Veteran Category 50+',
                    'tournament' => array(
                        'tt_ev__go_veteran_50__tm__men_go_m_s' => 'Men’s singles',
                        'tt_ev__go_veteran_50__tm__men_go_m_d' => 'Men’s doubles',
                        'tt_ev__go_veteran_50__tm__men_go_x_d' => 'Mixed doubles'
                    )
                )
            ),
            'ngo' => array(
                array(
                    'event' => 'Team Event',
                    'tournament' => array(
                        'tt_ev__team_evnt_open_all__tm__men_ngo' => 'Open to all ranks'
                    )
                ),
                array(
                    'event' => 'Open Category – Open to all ranks  (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__open_all__tm__men_ngo_m_s' => 'Men’s singles',
                        'tt_ev__open_all__tm__men_ngo_m_d' => 'Men’s doubles',
                        'tt_ev__open_all__tm__men_ngo_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only (40+ to 50 Years) - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_40__tm__men_ngo_m_s' => 'Men’s singles',
                        'tt_ev__veteran_40__tm__men_ngo_m_d' => 'Men’s doubles',
                        'tt_ev__veteran_40__tm__men_ngo_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only 50+ - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_50__tm__men_ngo_m_s' => 'Men’s singles',
                        'tt_ev__veteran_50__tm__men_ngo_m_d' => 'Men’s doubles',
                        'tt_ev__veteran_50__tm__men_ngo_x_d' => 'Mixed doubles'
                    )
                )
            )
        ),
        'women' => array(
            'go' => array(
                array(
                    'event' => 'Team Event',
                    'tournament' => array(
                        'tt_ev__team_evnt_open_all__tm__women_go' => 'Open to all ranks'
                    )
                ),
                array(
                    'event' => 'Open Category – Open to all ranks (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__open_all__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__open_all__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__open_all__tm__women_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only (40+ to 50 years) - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_40__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__veteran_40__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__veteran_40__tm__women_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only 50+ - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_50__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__veteran_50__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__veteran_50__tm__women_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Open Category (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__go_all__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__go_all__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__go_all__tm__women_go_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Veteran Category (40+ to 50 years)',
                    'tournament' => array(
                        'tt_ev__go_veteran_40__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__go_veteran_40__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__go_veteran_40__tm__women_go_x_d' => 'Mixed doubles'
                        
                    )
                ),
                array(
                    'event' => 'Gazetted Officers only – Veteran Category 50+',
                    'tournament' => array(
                        'tt_ev__go_veteran_50__tm__women_go_w_s' => 'Ladies singles',
                        'tt_ev__go_veteran_50__tm__women_go_w_d' => 'Ladies doubles',
                        'tt_ev__go_veteran_50__tm__women_go_x_d' => 'Mixed doubles'
                    )
                )
            ),
            'ngo' => array(
                array(
                    'event' => 'Team Event',
                    'tournament' => array(
                        'tt_ev__team_evnt_open_all__tm__women_ngo' => 'Open to all ranks'
                    )
                ),
                array(
                    'event' => 'Open Category – Open to all ranks (18+ to 40 years)',
                    'tournament' => array(
                        'tt_ev__open_all__tm__women_ngo_w_s' => 'Ladies singles',
                        'tt_ev__open_all__tm__women_ngo_w_d' => 'Ladies doubles',
                        'tt_ev__open_all__tm__women_ngo_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only (40+ to 50 years) - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_40__tm__women_ngo_w_s' => 'Ladies singles',
                        'tt_ev__veteran_40__tm__women_ngo_w_d' => 'Ladies doubles',
                        'tt_ev__veteran_40__tm__women_ngo_x_d' => 'Mixed doubles'
                    )
                ),
                array(
                    'event' => 'Veteran Category Only 50+ - Open to all ranks',
                    'tournament' => array(
                        'tt_ev__veteran_50__tm__women_ngo_w_s' => 'Ladies singles',
                        'tt_ev__veteran_50__tm__women_ngo_w_d' => 'Ladies doubles',
                        'tt_ev__veteran_50__tm__women_ngo_x_d' => 'Mixed doubles'
                    )
                )
            )
        )
    )
);
$config['table_tennis']['type_2']['type_1'] = array(

    'tt_ev__team_evnt_open_all__tm__men_go' => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Team Event','cat'=>'GO Team Event Open to all ranks','showtxt'=>'Team Event Open to all ranks','t2'=>false),

    'tt_ev__open_all__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'GO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks GO','t2'=>false),
    'tt_ev__open_all__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'GO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks GO','t2'=>false),
    'tt_ev__open_all__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'GO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks GO','t2'=>false),


    'tt_ev__veteran_40__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'GO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
    'tt_ev__veteran_40__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'GO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
    'tt_ev__veteran_40__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'GO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),


    'tt_ev__veteran_50__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'GO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
    'tt_ev__veteran_50__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'GO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
    'tt_ev__veteran_50__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'GO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),


    'tt_ev__go_all__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'only Gazetted Officers – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),
    'tt_ev__go_all__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'only Gazetted Officers – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),
    'tt_ev__go_all__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'only Gazetted Officers – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),

    'tt_ev__go_veteran_40__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'only Gazetted Officers – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),
    'tt_ev__go_veteran_40__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'only Gazetted Officers – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),
    'tt_ev__go_veteran_40__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'only Gazetted Officers – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),


    'tt_ev__go_veteran_50__tm__men_go_m_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'only Gazetted Officers – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),
    'tt_ev__go_veteran_50__tm__men_go_m_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'only Gazetted Officers – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),
    'tt_ev__go_veteran_50__tm__men_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'only Gazetted Officers – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),




    'tt_ev__team_evnt_open_all__tm__men_ngo' => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Team Event','cat'=>'NGO Team Event Open to all ranks','showtxt'=>'Team Event Open to all ranks','t2'=>false),

    'tt_ev__open_all__tm__men_ngo_m_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'NGO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks NGO','t2'=>false),
    'tt_ev__open_all__tm__men_ngo_m_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'NGO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks NGO','t2'=>false),
    'tt_ev__open_all__tm__men_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'NGO Open Category – Open to all ranks','showtxt'=>'Open Category – Open to all ranks NGO','t2'=>false),
   

   'tt_ev__veteran_40__tm__men_ngo_m_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'NGO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__men_ngo_m_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'NGO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__men_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'NGO Veteran Category Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),


   'tt_ev__veteran_50__tm__men_ngo_m_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s singles','cat'=>'NGO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__men_ngo_m_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Men’s doubles','cat'=>'NGO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__men_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'men','g_t'=>'Men','t'=>'Mixed doubles','cat'=>'NGO Veteran Category Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),



   'tt_ev__team_evnt_open_all__tm__women_go' => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Team Event','cat'=>'GO Team Event Open to all ranks','showtxt'=>'Team Event Open to all ranks','t2'=>false),

   'tt_ev__open_all__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'GO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),
   'tt_ev__open_all__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'GO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),
   'tt_ev__open_all__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'GO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),


   'tt_ev__veteran_40__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'GO Veteran Category Women Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'GO Veteran Category Women Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'GO Veteran Category Women Only 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),


   'tt_ev__veteran_50__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'GO Veteran Category Women Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'GO Veteran Category Women Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'GO Veteran Category Women Only 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),

   'tt_ev__go_all__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'only Gazetted Officers Women GO – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),
   'tt_ev__go_all__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'only Gazetted Officers Women GO – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),
   'tt_ev__go_all__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'only Gazetted Officers Women GO – Open Category','showtxt'=>'Gazetted Officers only – Open Category','t2'=>false),


   'tt_ev__go_veteran_40__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'only Gazetted Officers Women GO – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),
   'tt_ev__go_veteran_40__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'only Gazetted Officers Women GO – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),
   'tt_ev__go_veteran_40__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'only Gazetted Officers Women GO – Veteran Category 40+ to 50','showtxt'=>'Gazetted Officers only – Veteran Category 40+ to 50','t2'=>false),

   'tt_ev__go_veteran_50__tm__women_go_w_s'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'only Gazetted Officers Women GO – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),
   'tt_ev__go_veteran_50__tm__women_go_w_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'only Gazetted Officers Women GO – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),
   'tt_ev__go_veteran_50__tm__women_go_x_d'  => array('dsgn'=>'go','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'only Gazetted Officers Women GO – Veteran Category 50+','showtxt'=>'Gazetted Officers only – Veteran Category 50+','t2'=>false),

   'tt_ev__team_evnt_open_all__tm__women_ngo' => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Team Event','cat'=>'NGO Team Event Open to all ranks','showtxt'=>'Team Event Open to all ranks','t2'=>false),

   'tt_ev__open_all__tm__women_ngo_w_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'NGO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),
   'tt_ev__open_all__tm__women_ngo_w_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'NGO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),
   'tt_ev__open_all__tm__women_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'NGO Open Category Women – Open to all ranks','showtxt'=>'Open Category – Open to all ranks','t2'=>false),


   'tt_ev__veteran_40__tm__women_ngo_w_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'Only Veteran Category Women NGO 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__women_ngo_w_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'Only Veteran Category Women NGO 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),
   'tt_ev__veteran_40__tm__women_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'Only Veteran Category Women NGO 40+ to 50 Open to all ranks','showtxt'=>'Veteran Category Only 40+ to 50 Open to all ranks','t2'=>false),

   'tt_ev__veteran_50__tm__women_ngo_w_s'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies singles','cat'=>'Only Veteran Category Women NGO 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__women_ngo_w_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Ladies doubles','cat'=>'Only Veteran Category Women NGO 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),
   'tt_ev__veteran_50__tm__women_ngo_x_d'  => array('dsgn'=>'ngo','s'=>'table_tennis','s_t'=>'Table Tennis','s_i'=>6,'g'=>'women','g_t'=>'Women','t'=>'Mixed doubles','cat'=>'Only Veteran Category Women NGO 50+Open to all ranks','showtxt'=>'Veteran Category Only 50+Open to all ranks','t2'=>false),

);
$config['table_tennis']['type_2']['type_2'] = array(
    
	 'tt_ev__team_evnt_open_all__tm__men_go',
     'tt_ev__open_all__tm__men_go_m_s',
     'tt_ev__open_all__tm__men_go_m_d',
     'tt_ev__open_all__tm__men_go_x_d',

     'tt_ev__veteran_40__tm__men_go_m_s',
     'tt_ev__veteran_40__tm__men_go_m_d',
     'tt_ev__veteran_40__tm__men_go_x_d',

     'tt_ev__veteran_50__tm__men_go_m_s',
     'tt_ev__veteran_50__tm__men_go_m_d',
     'tt_ev__veteran_50__tm__men_go_x_d',

     'tt_ev__go_all__tm__men_go_m_s',
     'tt_ev__go_all__tm__men_go_m_d',
     'tt_ev__go_all__tm__men_go_x_d',
     'tt_ev__go_veteran_40__tm__men_go_m_s',
     'tt_ev__go_veteran_40__tm__men_go_m_d',
     'tt_ev__go_veteran_40__tm__men_go_x_d',
     'tt_ev__go_veteran_50__tm__men_go_m_s',
     'tt_ev__go_veteran_50__tm__men_go_m_d',
     'tt_ev__go_veteran_50__tm__men_go_x_d',

     'tt_ev__team_evnt_open_all__tm__men_ngo',

     'tt_ev__open_all__tm__men_ngo_m_s',
     'tt_ev__open_all__tm__men_ngo_m_d',
     'tt_ev__open_all__tm__men_ngo_x_d',
     'tt_ev__veteran_40__tm__men_ngo_m_s',
     'tt_ev__veteran_40__tm__men_ngo_m_d',
     'tt_ev__veteran_40__tm__men_ngo_x_d',
     'tt_ev__veteran_50__tm__men_ngo_m_s',
     'tt_ev__veteran_50__tm__men_ngo_m_d',
     'tt_ev__veteran_50__tm__men_ngo_x_d',

     'tt_ev__team_evnt_open_all__tm__women_go',

     'tt_ev__open_all__tm__women_go_w_s',
     'tt_ev__open_all__tm__women_go_w_d',
     'tt_ev__open_all__tm__women_go_x_d',


     'tt_ev__veteran_40__tm__women_go_w_s',
     'tt_ev__veteran_40__tm__women_go_w_d',
     'tt_ev__veteran_40__tm__women_go_x_d',

     'tt_ev__veteran_50__tm__women_go_w_s',
     'tt_ev__veteran_50__tm__women_go_w_d',
     'tt_ev__veteran_50__tm__women_go_x_d',

     'tt_ev__go_all__tm__women_go_w_s',
     'tt_ev__go_all__tm__women_go_w_d',
     'tt_ev__go_all__tm__women_go_x_d',

     'tt_ev__go_veteran_40__tm__women_go_w_s',
     'tt_ev__go_veteran_40__tm__women_go_w_d',
     'tt_ev__go_veteran_40__tm__women_go_x_d',

     'tt_ev__go_veteran_50__tm__women_go_w_s',
     'tt_ev__go_veteran_50__tm__women_go_w_d',
     'tt_ev__go_veteran_50__tm__women_go_x_d',

     'tt_ev__team_evnt_open_all__tm__women_ngo',
     'tt_ev__open_all__tm__women_ngo_w_s',
     'tt_ev__open_all__tm__women_ngo_w_d',
     'tt_ev__open_all__tm__women_ngo_x_d',

     'tt_ev__veteran_40__tm__women_ngo_w_s',
     'tt_ev__veteran_40__tm__women_ngo_w_d',
     'tt_ev__veteran_40__tm__women_ngo_x_d',

     'tt_ev__veteran_50__tm__women_ngo_w_s',
     'tt_ev__veteran_50__tm__women_ngo_w_d',
     'tt_ev__veteran_50__tm__women_ngo_x_d'
);




