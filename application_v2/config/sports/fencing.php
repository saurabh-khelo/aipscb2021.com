<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['fencing']['type_1']['type_0'] = array(
    'sport_id' => 42,
    'sport_patten' => 2,
    'display_as' => 'Fencing',
    'data' => array(
        'Men' => array(

            'foil' => array(

                'title' => 'Foil',
                'description' => array(
                    'foil_individual_m'  => 'Foil Individual',
                    'foil_team_m'  => 'Foil Team'
                )

            ),
            'epee' => array(

                'title' => 'Epee',
                'description' => array(
                    'epee_individual_m'  => 'Epee Individual',
                    'epee_team_m'  => 'Epee Team'
                )

            ),
            'sabre' => array(

                'title' => 'Sabre',
                'description' => array(
                    'sabre_individual_m'  => 'Sabre Individual',
                    'sabre_team_m'  => 'Sabre Team'
                )

            )
        ),

        'Women' => array(

            'foil' => array(

                'title' => 'Foil',
                'description' => array(
                    'foil_individual_w'  => 'Foil Individual',
                    'foil_team_w'  => 'Foil Team'
                )

            ),
            'epee' => array(

                'title' => 'Epee',
                'description' => array(
                    'epee_individual_w'  => 'Epee Individual',
                    'epee_team_w'  => 'Epee Team'
                )

            ),
            'sabre' => array(

                'title' => 'Sabre',
                'description' => array(
                    'sabre_individual_w'  => 'Sabre Individual',
                    'sabre_team_w'  => 'Sabre Team'
                )

            )
        )
    )
);
$config['fencing']['type_1']['type_1'] = array(

            'foil_individual_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Foil Individual Men','t2'=>false),
            'foil_team_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Foil Team Men','t2'=>false),

            'foil_individual_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Foil Individual Women','t2'=>false),
            'foil_team_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Foil Team Women','t2'=>false),

            'epee_individual_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Epee Individual Men','t2'=>false),
            'epee_team_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Epee Team Men','t2'=>false),

            'epee_individual_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Epee Individual Women','t2'=>false),
            'epee_team_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Epee Team Women','t2'=>false),

            'sabre_individual_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Sabre Individual Men','t2'=>false),
            'sabre_team_m'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'men','g_t'=>'Men','t'=>'Sabre Team Men','t2'=>false),

            'sabre_individual_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Sabre Individual Women','t2'=>false),
            'sabre_team_w'  => array('s'=>'fencing','s_t'=>'Fencing','s_i'=>42,'g'=>'women','g_t'=>'Women','t'=>'Sabre Team Women','t2'=>false),
           
);
$config['fencing']['type_1']['type_2'] = array(
    
        'foil_individual_m',
        'foil_team_m',
        'epee_individual_m',
        'epee_team_m',
        'sabre_individual_m',
        'sabre_team_m',

        'foil_individual_w',
        'foil_team_w',
        'epee_individual_w',
        'epee_team_w',
        'sabre_individual_w',
        'sabre_team_w', 
);

$config['fencing']['type_1']['setting'] = array(
    
        'foil_individual_m' => array('max_players'=>4, 'min_players'=>0, 'sport_cat_text'=> 'Fencing Foil Individual Men'),
        'foil_team_m'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Foil Team Men'),
        'epee_individual_m'=> array('max_players'=>4,'min_players'=>0, 'sport_cat_text'=> 'Fencing Epee Individual Men'),
        'epee_team_m'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Epee Team Men'),
        'sabre_individual_m'=> array('max_players'=>4,'min_players'=>0, 'sport_cat_text'=> 'Fencing Sabre Individual Men'),
        'sabre_team_m'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Sabre Team Men'),

        'foil_individual_w'=> array('max_players'=>4,'min_players'=>0, 'sport_cat_text'=> 'Fencing Foil Individual Women'),
        'foil_team_w'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Foil Team Women'),
        'epee_individual_w'=> array('max_players'=>4,'min_players'=>0, 'sport_cat_text'=> 'Fencing Epee Individual Women'),
        'epee_team_w'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Epee Team Women'),
        'sabre_individual_w'=> array('max_players'=>4,'min_players'=>0, 'sport_cat_text'=> 'Fencing Sabre Individual Women'),
        'sabre_team_w'=> array('max_players'=>4,'min_players'=>3, 'sport_cat_text'=> 'Fencing Sabre Team Women'), 
);

