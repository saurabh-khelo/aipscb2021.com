<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['diving']['type_1']['type_0'] = array(
    'sport_id' => 50,
    'sport_patten' => 2,
    'display_as' => 'Diving',
    'data' => array(

        'Men' => array(

            'diving' =>  array(

                 "title"=>"Diving",
                 "description"=> array(
                        'diving_spring_board_01_mtr_m' => 'Diving Spring Board 01 Mtr',
                        'diving_spring_board_03_mtr_m' => 'Diving Spring Board 03 Mtr',
                        'diving_high_board_10_mtr_m'   => 'Diving Platform (High Board) 10 Mtr'
                    )
                ),
            'diving_reserve' => array(

                 "title"=>"Diving Reserve",
                 "description"=> array(
                        'diving_spring_board_01_mtr_reserve_m' => 'Reserve Diving Spring Board 01 Mtr',
                        'diving_spring_board_03_mtr_reserve_m' => 'Reserve Diving Spring Board 03 Mtr',
                        'diving_high_board_10_mtr_reserve_m'   => 'Reserve Diving Platform (High Board) 10 Mtr'
                    )
                )
            ),
        'Women'=> array( 

                'diving' => array(

                    "title"=>"Diving",
                    "description"=> array(

                        'diving_spring_board_01_mtr_w' => 'Diving Spring Board 01 Mtr',
                        'diving_spring_board_03_mtr_w' => 'Diving Spring Board 03 Mtr',
                        'diving_high_board_10_mtr_w'   => 'Diving Platform (High Board) 10 Mtr'
                    )
                ),
                'diving_reserve' => array(

                    "title"=>"Diving Reserve",
                    "description"=> array(

                         'diving_spring_board_01_mtr_reserve_w' => 'Reserve Diving Spring Board 01 Mtr',
                         'diving_spring_board_03_mtr_reserve_w' => 'Reserve Diving Spring Board 03 Mtr',
                         'diving_high_board_10_mtr_reserve_w'   => 'Reserve Diving Platform (High Board) 10 Mtr'
                    )
                )
        )
    )
);
$config['diving']['type_1']['type_1'] = array(

        'diving_spring_board_01_mtr_m' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Diving Spring Board 01 Mtr','t2'=>false),

        'diving_spring_board_03_mtr_m' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Diving Spring Board 03 Mtr','t2'=>false),

        'diving_high_board_10_mtr_m' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Diving Platform (High Board) 10 Mtr','t2'=>false),

        'diving_spring_board_01_mtr_w' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Diving Spring Board 01 Mtr','t2'=>false),            
        'diving_spring_board_03_mtr_w' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Diving Spring Board 03 Mtr','t2'=>false),            
        'diving_high_board_10_mtr_w' => array('s'=>'diving','s_t'=>'Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Diving Platform (High Board) 10 Mtr','t2'=>false),

        'diving_spring_board_01_mtr_reserve_m'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Reserve Diving Spring Board 01 Mtr','t2'=>false),

        'diving_spring_board_03_mtr_reserve_m'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Reserve Diving Spring Board 03 Mtr','t2'=>false),

        'diving_high_board_10_mtr_reserve_m'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'men','g_t'=>'Men','t'=>'Reserve Diving Platform (High Board) 10 Mtr','t2'=>false),

        'diving_spring_board_01_mtr_reserve_w'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Reserve Diving Spring Board 01 Mtr','t2'=>false),            
        'diving_spring_board_03_mtr_reserve_w'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Reserve Diving Spring Board 03 Mtr','t2'=>false),            
        'diving_high_board_10_mtr_reserve_w'  => array('s'=>'diving','s_t'=>'Reserve-Diving','s_i'=>50,'g'=>'women','g_t'=>'Women','t'=>'Reserve Diving Platform (High Board) 10 Mtr','t2'=>false)
);
$config['diving']['type_1']['type_2'] = array(
    
        'diving_spring_board_01_mtr_m', 
        'diving_spring_board_03_mtr_m',
        'diving_high_board_10_mtr_m',

        'diving_spring_board_01_mtr_w',
        'diving_spring_board_03_mtr_w', 
        'diving_high_board_10_mtr_w',

        'diving_spring_board_01_mtr_reserve_m',
        'diving_spring_board_03_mtr_reserve_m',
        'diving_high_board_10_mtr_reserve_m',
        
        'diving_spring_board_01_mtr_reserve_w',
        'diving_spring_board_03_mtr_reserve_w',
        'diving_high_board_10_mtr_reserve_w'
);

