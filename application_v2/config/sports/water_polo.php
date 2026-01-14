<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['water_polo']['type_1']['type_0'] = array(
    'sport_id' => 28,
    'sport_patten' => 2,
    'display_as' => 'Water Polo',
    'data' => array(
        'Men' => array(
                'water_polo_cls_aq_m' => 'Water Polo',
                'water_polo_cls_aq_reserve_m' => 'Reserve Water Polo'
        ),
        'Women' => array(
                'water_polo_cls_aq_w' => 'Water Polo',
                'water_polo_cls_aq_reserve_w' => 'Reserve Water Polo'
        )
    )
);
$config['water_polo']['type_1']['type_1'] = array(

        'water_polo_cls_aq_m' => array('s'=>'water_polo','s_t'=>'Water Polo','s_i'=>28,'g'=>'men','g_t'=>'Men','t'=>'Participated','t2'=>false),
        'water_polo_cls_aq_reserve_m'  => array('s'=>'water_polo','s_t'=>'Water Polo','s_i'=>28,'g'=>'men','g_t'=>'Men','t'=>'Reserve','t2'=>false),

        'water_polo_cls_aq_w'  => array('s'=>'water_polo','s_t'=>'Water Polo','s_i'=>28,'g'=>'women','g_t'=>'Women','t'=>'Participated','t2'=>false),

        'water_polo_cls_aq_reserve_w'    => array('s'=>'water_polo','s_t'=>'Water Polo','s_i'=>28,'g'=>'women','g_t'=>'Women','t'=>'Reserve','t2'=>false)
            
);
$config['water_polo']['type_1']['type_2'] = array(
    
        'water_polo_cls_aq_m',
        'water_polo_cls_aq_reserve_m',
        'water_polo_cls_aq_w',
        'water_polo_cls_aq_reserve_w'
        
);

