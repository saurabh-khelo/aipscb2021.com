<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['tennis']['type_1']['type_0'] = array(
    'sport_id' => 4,
    'sport_patten' => 2,
    'display_as' => 'Lawn Tennis',
        'data' => array(
            'Men' => array(
                        'team_championship' => 'Team Championship',
                        'open_singles' => 'Open Singles',
                        'open_doubles' => 'Open Doubles',
                        'veteran_singles_50_plus' => 'Veteran Singles 50+',
                        'veteran_doubles_50_plus' => 'Veteran Doubles 50+'
            ),
            'Women' => array(
                        'women_team_championship' => 'Team Championship',
                        'women_singles' => 'Women Singles',
                        'women_doubles' => 'Women Doubles'
            )

        )
);

$config['tennis']['type_1']['type_1'] = array(

    
    'team_championship'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'men','g_t'=>'Men','t'=>'Team Championship','t2'=>false),
    'open_singles'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'men','g_t'=>'Men','t'=>'Open Singles','t2'=>false),
    'open_doubles'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'men','g_t'=>'Men','t'=>'Open Doubles','t2'=>false),
    'veteran_singles_50_plus'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'men','g_t'=>'Men','t'=>'Veteran Singles 50+','t2'=>false),
    'veteran_doubles_50_plus'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'men','g_t'=>'Men','t'=>'Veteran Doubles 50+','t2'=>false),
    'women_team_championship' => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'women','g_t'=>'Women','t'=>'Team Championship','t2'=>false),
    'women_singles'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'women','g_t'=>'Women','t'=>'Women Singles','t2'=>false),
    'women_doubles'  => array('s'=>'tennis','s_t'=>'Lawn Tennis','s_i'=>4,'g'=>'women','g_t'=>'Women','t'=>'Women Doubles','t2'=>false)
   
   
);
$config['tennis']['type_1']['type_2'] = array(
    
        'team_championship',
        'open_singles',
        'open_doubles',
        'veteran_singles_50_plus',
        'veteran_doubles_50_plus',
        'women_singles',
        'women_doubles',
        'women_team_championship'

);


