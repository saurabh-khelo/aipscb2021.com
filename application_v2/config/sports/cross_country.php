<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['cross_country']['type_1']['type_0'] = array(
    'sport_id' => 43,
    'sport_patten' => 2,
    'display_as' => 'Cross Country',
    'data' => array(
        'Men' => array(
                 'cross_country_cls_aq_m'=>'Cross Country',
                 'cross_country_cls_aq_reserve_m'=>'Reserve Cross Country'
        ),
        'Women' => array(
                'cross_country_cls_aq_w'=>'Cross Country',
                'cross_country_cls_aq_reserve_w'=>'Reserve Cross Country'
        )
    )
);
$config['cross_country']['type_1']['type_1'] = array(

        'cross_country_cls_aq_m'  => array('s'=>'cross_country','s_t'=>'Cross Country','s_i'=>43,'g'=>'men','g_t'=>'Men','t'=>'Participated','t2'=>false),

        'cross_country_cls_aq_w'  => array('s'=>'cross_country','s_t'=>'Cross Country','s_i'=>43,'g'=>'women','g_t'=>'Women','t'=>'Participated','t2'=>false),
        'cross_country_cls_aq_reserve_m'  => array('s'=>'cross_country','s_t'=>'Cross Country','s_i'=>43,'g'=>'men','g_t'=>'Men','t'=>'Reserve','t2'=>false),

        'cross_country_cls_aq_reserve_w'  => array('s'=>'cross_country','s_t'=>'Cross Country','s_i'=>43,'g'=>'women','g_t'=>'Women','t'=>'Reserve','t2'=>false)
);
$config['cross_country']['type_1']['type_2'] = array(
        
        'cross_country_cls_aq_m',
        'cross_country_cls_aq_w',
        'cross_country_cls_aq_reserve_m',
        'cross_country_cls_aq_reserve_w'
);

