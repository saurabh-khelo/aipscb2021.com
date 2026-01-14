<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['karate']['type_1']['type_0'] = array(
    'sport_id' => 17,
    'sport_patten' => 2,
    'display_as' => 'Karate',
    'data' => array(
        'Men' => array(

            'kumite' => array(

                'title' => 'Kumite',
                'description' => array(
                    'kumite_1_55'  => '55 Kg',
                    'kumite_1_60'  => '60 Kg',
                    'kumite_1_67'  => '67 Kg',
                    'kumite_1_75'  => '75 Kg',
                    'kumite_1_84'  => '84 Kg',
                    'kumite_1_a_84'  => '+84 Kg',
                    'kumite_team_m'  => 'Kumite Team',
                )
            ),

            'kata' => array(

                'title' => 'Kata',
                'description' => array(
                    'kata_individual_m'  => 'Kata Individual',
                    'kata_team_m'  => 'Kata Team'
                )
            )

        ), 

        'Women' => array(

            'kumite' => array(

                'title' => 'Kumite',
                'description' => array(
                    'kumite_2_50'  => '50 Kg',
                    'kumite_2_55'  => '55 Kg',
                    'kumite_2_61'  => '61 Kg',
                    'kumite_2_68'  => '68 Kg',
                    'kumite_2_a_68'  => '+68 Kg',
                    'kumite_team_w'  => 'Kumite Team'
                )
            ),

            'kata' => array(

                'title' => 'Kata',
                'description' => array(
                    'kata_individual_w'  => 'Kata Individual',
                    'kata_team_w'  => 'Kata Team'
                )
            )

        )
    )
);
$config['karate']['type_1']['type_1'] = array(

            'kumite_team_m'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite Team Men','t2'=>false),
            'kumite_1_55'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite 55 Kg','t2'=>false),
            'kumite_1_60'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite 60 Kg','t2'=>false),
            'kumite_1_67'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite 67 Kg','t2'=>false),
            'kumite_1_75'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite 75 Kg','t2'=>false),
            'kumite_1_84'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite 84 Kg','t2'=>false),
            'kumite_1_a_84'   => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kumite +84 Kg','t2'=>false),

            'kumite_team_w'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite Team Women','t2'=>false),
            'kumite_2_50'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite 50 Kg','t2'=>false),
            'kumite_2_55'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite 55 Kg','t2'=>false),
            'kumite_2_61'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite 61 Kg','t2'=>false),
            'kumite_2_68'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite 68 Kg','t2'=>false),
            'kumite_2_a_68'   => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kumite +68 Kg','t2'=>false),

            'kata_individual_m'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kata Individual Men','t2'=>false),
            'kata_team_m'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'men','g_t'=>'Men','t'=>'Kata Team Men','t2'=>false),

            'kata_individual_w'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kata Individual Women','t2'=>false),
            'kata_team_w'  => array('s'=>'karate','s_t'=>'Karate','s_i'=>17,'g'=>'women','g_t'=>'Women','t'=>'Kata Team Women','t2'=>false)

);
$config['karate']['type_1']['type_2'] = array(
    
            'kumite_team_m',
            'kumite_1_55',
            'kumite_1_60',
            'kumite_1_67',
            'kumite_1_75',
            'kumite_1_84',
            'kumite_1_a_84',

            'kumite_team_w',
            'kumite_2_50',
            'kumite_2_55',
            'kumite_2_61',
            'kumite_2_68',
            'kumite_2_a_68',

            'kata_individual_m',
            'kata_team_m',

            'kata_individual_w',
            'kata_team_w'

);

