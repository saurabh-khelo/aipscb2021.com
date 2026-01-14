<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['sepak_takraw']['type_1']['type_0'] = array(
    'sport_id' => 44,
    'sport_patten' => 2,
    'display_as' => 'Sepaktakraw',
        'data' => array(
            'Men' => array(

                'sepak_takraw' =>  array(

                 "title"=>"Sepaktakraw",
                 "description"=> array(
                        'team_m'   => 'Team Event',
                        'regu_m'   => 'Regu Event',
                        'quad_m'   => 'Quad Event',
                        'double_m' => 'Double Event'
                    )
                ),
                'sepak_takraw_reserve' => array(

                     "title"=>"Sepaktakraw Reserve",
                     "description"=> array(
                            'team_reserve_m'   => 'Reserve Team Event',
                            'regu_reserve_m'   => 'Reserve Regu Event',
                            'quad_reserve_m'   => 'Reserve Quad Event',
                            'double_reserve_m' => 'Reserve Double Event'
                    )
                )
    
            ),
           'Women' => array(

                'sepak_takraw' =>  array(

                 "title"=>"Sepaktakraw",
                 "description"=> array(
                        'team_w'   => 'Team Event',
                        'regu_w'   => 'Regu Event',
                        'quad_w'   => 'Quad Event',
                        'double_w' => 'Double Event'
                    )
                ),
                'sepak_takraw_reserve' => array(

                     "title"=>"Sepaktakraw Reserve",
                     "description"=> array(
                            'team_reserve_w'   => 'Reserve Team Event',
                            'regu_reserve_w'   => 'Reserve Regu Event',
                            'quad_reserve_w'   => 'Reserve Quad Event',
                            'double_reserve_w' => 'Reserve Double Event'
                    )
                )
    
            )

        )
);

$config['sepak_takraw']['type_1']['type_1'] = array(

    'team_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Team Event Men','t2'=>false),
    'regu_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Regu Event Men','t2'=>false),
    'quad_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Quad Event Men','t2'=>false),
    'double_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Double Event Men','t2'=>false),

    'team_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Team Event Women','t2'=>false),
    'regu_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Regu Event Women','t2'=>false),
    'quad_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Quad Event Women','t2'=>false),
    'double_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Double Event Women','t2'=>false),

    'team_reserve_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Reserve Team Event Men','t2'=>false),
    'regu_reserve_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Reserve Regu Event Men','t2'=>false),
    'quad_reserve_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Reserve Quad Event Men','t2'=>false),
    'double_reserve_m'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'men','g_t'=>'Men','t'=>'Reserve Double Event Men','t2'=>false),

    'team_reserve_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Reserve Team Event Women','t2'=>false),
    'regu_reserve_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Reserve Regu Event Women','t2'=>false),
    'quad_reserve_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Reserve Quad Event Women','t2'=>false),
    'double_reserve_w'  => array('s'=>'sepak_takraw','s_t'=>'Sepak Takraw','s_i'=>44,'g'=>'women','g_t'=>'Women','t'=>'Reserve Double Event Women','t2'=>false)
);
$config['sepak_takraw']['type_1']['type_2'] = array(
    
    'team_m',
    'regu_m',
    'quad_m',
    'double_m',

    'team_w',
    'regu_w',
    'quad_w',
    'double_w',

    'team_reserve_m',
    'regu_reserve_m',
    'quad_reserve_m',
    'double_reserve_m',

    'team_reserve_w',
    'regu_reserve_w',
    'quad_reserve_w',
    'double_reserve_w'          
);

$config['sepak_takraw']['type_1']['setting'] = array(
    
        'team_m' => array('max_players'=>9, 'min_players'=>9, 'sport_cat_text'=> 'Sepak Takraw Team Event Men'),
        'regu_m'=> array('max_players'=>3,'min_players'=>3, 'sport_cat_text'=> 'Sepak Takraw Regu Event Men'),
        'quad_m'=> array('max_players'=>4,'min_players'=>4, 'sport_cat_text'=> 'Sepak Takraw Quad Event Men'),
        'double_m'=> array('max_players'=>2,'min_players'=>2, 'sport_cat_text'=> 'Sepak Takraw Double Event Men'),

        'team_w' => array('max_players'=>9, 'min_players'=>9, 'sport_cat_text'=> 'Sepak Takraw Team Event Women'),
        'regu_w'=> array('max_players'=>3,'min_players'=>3, 'sport_cat_text'=> 'Sepak Takraw Regu Event Women'),
        'quad_w'=> array('max_players'=>4,'min_players'=>4, 'sport_cat_text'=> 'Sepak Takraw Quad Event Women'),
        'double_w'=> array('max_players'=>2,'min_players'=>2, 'sport_cat_text'=> 'Sepak Takraw Double Event Women'),

        'team_reserve_m' => array('max_players'=>6, 'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Team Event Men'),
        'regu_reserve_m'=> array('max_players'=>2,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Regu Event Men'),
        'quad_reserve_m'=> array('max_players'=>2,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Quad Event Men'),
        'double_reserve_m'=> array('max_players'=>1,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Double Event Men'),

        'team_reserve_w' => array('max_players'=>6, 'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Team Event Women'),
        'regu_reserve_w'=> array('max_players'=>2,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Regu Event Women'),
        'quad_reserve_w'=> array('max_players'=>2,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Quad Event Women'),
        'double_reserve_w'=> array('max_players'=>1,'min_players'=>0, 'sport_cat_text'=> 'Reserve Sepak Takraw Double Event Women')
);


