<?php 

if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['archery']['type_1']['type_0'] = array(
    'sport_id' => 11,
    'sport_patten' => 2,
    'display_as' => 'Archery',
        'data' => array(
            'Men' => array(
                        'recurve_division' => 'Recurve Division',
                        'compound_division' => 'Compound Division',
                        'indian_round' => 'Indian Round'
            ),
            'Women' => array(
                        'recurve_division' => 'Recurve Division',
                        'compound_division' => 'Compound Division',
                        'indian_round' => 'Indian Round'
            ),

        )
);

$config['archery']['type_1']['type_1'] = array(

    'recurve_division_m'  => array('s'=>'archery','s_t'=>'Recurve Division','s_i'=>11,'g'=>'men','g_t'=>'Men','t'=>'Recurve Division Men','t2'=>false),
    'compound_division_m'  => array('s'=>'archery','s_t'=>'Compound Division','s_i'=>11,'g'=>'men','g_t'=>'Men','t'=>'Compound Division Men','t2'=>false),
    'indian_round_m'  => array('s'=>'archery','s_t'=>'Indian Round','s_i'=>11,'g'=>'men','g_t'=>'Men','t'=>'Indian Round Men','t2'=>false),
    'recurve_division_w'  => array('s'=>'archery','s_t'=>'Recurve Division','s_i'=>11,'g'=>'women','g_t'=>'Women','t'=>'Recurve Division Women','t2'=>false),
    'compound_division_w'  => array('s'=>'archery','s_t'=>'Compound Division','s_i'=>11,'g'=>'women','g_t'=>'Women','t'=>'Compound Division Women','t2'=>false),
    'indian_round_w'  => array('s'=>'archery','s_t'=>'Indian Round','s_i'=>11,'g'=>'women','g_t'=>'Women','t'=>'Indian Round Women','t2'=>false)
);
$config['archery']['type_1']['type_2'] = array(
    
                'recurve_division',
                'compound_division',
                'indian_round' 
);


