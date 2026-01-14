<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['taolu']['type_1']['type_0'] = array(
    'sport_id' => 55,
    'sport_patten' => 2,
    'display_as' => 'Taolu',
        'data' => array(
            'Men' => array(
                        'changquan_m' => 'Changquan',
                        'daoshu_gunshu_m' => 'Daoshu & Gunshu',
                        'nanquan_nanqun_m' => 'Nanquan & Nanqun',
                        'tajiquan_taijijiyan_m' => 'Tajiquan & Taijijiyan'
            ),
            'Women' => array(
                        'changquan_w' => 'Changquan',
                        'jianshu_qiangshu_w' => 'Jianshu & Qiangshu',
                        'nanqun_nandao_w' => 'Nanqun & Nandao',
                        'taijiquan_taijijiyan_w' => 'Taijiquan & Taijijiyan'
            )

        )
);

$config['taolu']['type_1']['type_1'] = array(

    
    'changquan_m'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'men','g_t'=>'Men','t'=>'Changquan Men','t2'=>false),
    'daoshu_gunshu_m'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'men','g_t'=>'Men','t'=>'Daoshu & Gunshu Men','t2'=>false),
    'nanquan_nanqun_m'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'men','g_t'=>'Men','t'=>'Nanquan & Nanqun Men','t2'=>false),
    'tajiquan_taijijiyan_m'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'men','g_t'=>'Men','t'=>'Tajiquan & Taijijiyan Men','t2'=>false),

    'changquan_w'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'women','g_t'=>'Women','t'=>'Changquan Women','t2'=>false),
    'jianshu_qiangshu_w'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'women','g_t'=>'Women','t'=>'Jianshu & Qiangshu Women','t2'=>false),
    'nanqun_nandao_w'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'women','g_t'=>'Women','t'=>'Nanqun & Nandao Women','t2'=>false),
    'taijiquan_taijijiyan_w'  => array('s'=>'taolu','s_t'=>'Taolu','s_i'=>55,'g'=>'women','g_t'=>'Women','t'=>'Taijiquan & Taijijiyan Women','t2'=>false),
   
    
);
$config['taolu']['type_1']['type_2'] = array(
    
        'changquan_m',
        'daoshu_gunshu_m',
        'nanquan_nanqun_m',
        'tajiquan_taijijiyan_m',

        'changquan_w',
        'jianshu_qiangshu_w',
        'nanqun_nandao_w',
        'taijiquan_taijijiyan_w'
        
);


