<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['band']['type_1']['type_0'] = array(
    'sport_id' => 49,
    'sport_patten' => 2,
    'display_as' => 'Select Team',
        'data' => array(
            'Men' => array(
                        'brass_band' => 'Brass Band',
                        'pipe_band' => 'Pipe Band',
                        'bugler' => 'Bugler'
            ),
            'Women' => array(
                        'brass_band' => 'Brass Band',
                        'pipe_band' => 'Pipe Band',
                        'bugler' => 'Bugler'
            )

        )
);

$config['band']['type_1']['type_1'] = array(

    'brass_band_m'  => array('s'=>'band','s_t'=>'Brass Band','s_i'=>49,'g'=>'men','g_t'=>'Men','t'=>'Brass Band Men','t2'=>false),
    'pipe_band_m'  => array('s'=>'band','s_t'=>'Pipe Band','s_i'=>49,'g'=>'men','g_t'=>'Men','t'=>'Pipe Band Men','t2'=>false),
    'bugler_m'  => array('s'=>'band','s_t'=>'Bugler','s_i'=>49,'g'=>'men','g_t'=>'Men','t'=>'Bugler Men','t2'=>false),
    'brass_band_w'  => array('s'=>'band','s_t'=>'Brass Band','s_i'=>49,'g'=>'women','g_t'=>'Women','t'=>'Brass Band Women','t2'=>false),
    'pipe_band_w'  => array('s'=>'band','s_t'=>'Pipe Band','s_i'=>49,'g'=>'women','g_t'=>'Women','t'=>'Pipe Band Women','t2'=>false),
    'bugler_w'  => array('s'=>'band','s_t'=>'Bugler','s_i'=>49,'g'=>'women','g_t'=>'Women','t'=>'Bugler Women','t2'=>false)
);

$config['band']['type_1']['type_2'] = array(
    
        'brass_band',
        'pipe_band',
        'bugler'
);


$config['band']['type_1']['setting'] = array(
	'brass_band'	=> array('max_players'=>36, 'min_players'=>34, 'sport_cat_text'=> 'Brass Band'),
	'pipe_band'	=> array('max_players'=>19, 'min_players'=>17, 'sport_cat_text'=> 'Pipe Band'),
	'bugler'		=> array('max_players'=>7, 'min_players'=>5, 'sport_cat_text'=> 'Bugler'),
);

