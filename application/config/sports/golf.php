<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['golf']['type_1']['type_0'] = array(
    'sport_id' => 10,
    'sport_patten' => 2,
    'display_as' => 'Select Event',
        'data' => array(
            'Men' => array(
                        'team_a' => 'Team A',
                        'team_b' => 'Team B',
                        'individual' => 'Individual'
            ),
            'Women' => array(
                        'team_a' => 'Team A',
                        'team_b' => 'Team B',
                        'individual' => 'Individual'
            )

        )
);

$config['golf']['type_1']['type_1'] = array(
    
    'team_a_m'  => array('s'=>'golf','s_t'=>'Team A','s_i'=>10,'g'=>'men','g_t'=>'Men','t'=>'Team A Men','t2'=>false),
    'team_b_m'  => array('s'=>'golf','s_t'=>'Team B','s_i'=>10,'g'=>'men','g_t'=>'Men','t'=>'Team B Men','t2'=>false),
    'individual_m'  => array('s'=>'golf','s_t'=>'Individual','s_i'=>10,'g'=>'men','g_t'=>'Men','t'=>'Individual Men','t2'=>false),

    'team_a_w'  => array('s'=>'golf','s_t'=>'Team A','s_i'=>10,'g'=>'women','g_t'=>'Women','t'=>'Team A Women','t2'=>false),
    'team_b_w'  => array('s'=>'golf','s_t'=>'Team B','s_i'=>10,'g'=>'women','g_t'=>'Women','t'=>'Team B Women','t2'=>false),
    'individual_w'  => array('s'=>'golf','s_t'=>'Individual','s_i'=>10,'g'=>'women','g_t'=>'Women','t'=>'Individual Women','t2'=>false)
    
);
$config['golf']['type_1']['type_2'] = array(
    
    'team_a',
    'team_b',
    'individual'

);


