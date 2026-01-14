<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['athletics']['type_1']['type_0'] = array(
    'sport_id' => 9,
    'sport_patten' => 2,
    'display_as' => 'Athletics',
    'data' => array(
        'Men' => array(

                'track' => array(

                    "title"=>"Track Event",
                    "description"=> array(
                        'track_100_mtr_run_m'  => '100 Mtr Run',
                        'track_200_mtr_run_m'  => '200 Mtr Run',
                        'track_400_mtr_run_m'  => '400 Mtr Run',
                        'track_800_mtr_run_m'  => '800 Mtr Run',
                        'track_1500_mtr_run_m'  => '1500 Mtr Run',
                        'track_5000_mtr_run_m'  => '5000 Mtr Run',
                        'track_10000_mtr_run_m'  => '10000 Mtr Run',
                        'track_110_mtr_hurdles_m'  => '110 Mtr Hurdles',
                        'track_400_mtr_hurdles_m'  => '400 Mtr Hurdles',
                        'track_3000_mtr_steeple_chase_m'  => '3000 Mtr Steeple Chase',
                        'track_marathon_m'  => 'Marathon',
                        'track_20km_walk_m'  => '20KM Walk',
                        'track_decathlon_m'  => 'Decathlon',
                        'track_4x100_mtr_relay_m'  => '4X100 Mtr Relay',
                        'track_4x400_mtr_relay_m'  => '4X400 Mtr Relay'
                    )
                ),

                'field' => array(

                    "title"=>"Field Event",
                    "description"=> array(
                        'field_long_jump_m'      => 'Long Jump',
                        'field_high_jump_m'      => 'High Jump',
                        'field_triple_jump_m'      => 'Triple Jump',
                        'field_pole_vault_m'      => 'Pole Vault',
                        'field_shot_put_m'      => 'Shot Put',
                        'field_discus_throw_m'      => 'Discus Throw',
                        'field_hammer_throw_m'      => 'Hammer Throw',
                        'field_jeevlin_throw_m'      => 'Javelin Throw'                                
                    )
                ),

                'track_reserve' => array(

                    "title"=>"Reserve Track Event",
                    "description"=> array(
                        'track_100_mtr_run_reserve_m'  => 'Reserve 100 Mtr Run',
                        'track_200_mtr_run_reserve_m'  => 'Reserve 200 Mtr Run',
                        'track_400_mtr_run_reserve_m'  => 'Reserve 400 Mtr Run',
                        'track_800_mtr_run_reserve_m'  => 'Reserve 800 Mtr Run',
                        'track_1500_mtr_run_reserve_m'  => 'Reserve 1500 Mtr Run',
                        'track_5000_mtr_run_reserve_m'  => 'Reserve 5000 Mtr Run',
                        'track_10000_mtr_run_reserve_m'  => 'Reserve 10000 Mtr Run',
                        'track_110_mtr_hurdles_reserve_m'  => 'Reserve 110 Mtr Hurdles',
                        'track_400_mtr_hurdles_reserve_m'  => 'Reserve 400 Mtr Hurdles',
                        'track_3000_mtr_steeple_chase_reserve_m'  => 'Reserve 3000 Mtr Steeple Chase',
                        'track_marathon_reserve_m'  => 'Reserve Marathon',
                        'track_20km_walk_reserve_m'  => 'Reserve 20KM Walk',
                        'track_decathlon_reserve_m'  => 'Reserve Decathlon',
                        'track_4x100_mtr_relay_reserve_m'  => 'Reserve 4X100 Mtr Relay',
                        'track_4x400_mtr_relay_reserve_m'  => 'Reserve 4X400 Mtr Relay'                                          
                    )
                ),

                'field_reserve' =>  array(

                    "title"=>"Reserve Field Event",
                    "description"=> array(
                        'field_long_jump_reserve_m'      => 'Reserve Long Jump',
                        'field_high_jump_reserve_m'      => 'Reserve High Jump',
                        'field_triple_jump_reserve_m'      => 'Reserve Triple Jump',
                        'field_pole_vault_reserve_m'      => 'Reserve Pole Vault',
                        'field_shot_put_reserve_m'      => 'Reserve Shot Put',
                        'field_discus_throw_reserve_m'      => 'Reserve Discus Throw',
                        'field_hammer_throw_reserve_m'      => 'Reserve Hammer Throw',
                        'field_jeevlin_throw_reserve_m'      => 'Reserve Javelin Throw'                                
                    )  
                )                   
        ),

        'Women' => array(

            'track' => array(
                "title"=>"Track Event",
                "description"=> array(
                    'track_100_mtr_run_w'  => '100 Mtr Run',
                    'track_200_mtr_run_w'  => '200 Mtr Run',
                    'track_400_mtr_run_w'  => '400 Mtr Run',
                    'track_800_mtr_run_w'  => '800 Mtr Run',
                    'track_1500_mtr_run_w'  => '1500 Mtr Run',
                    'track_5000_mtr_run_w'  => '5000 Mtr Run',
                    'track_10000_mtr_run_w'  => '10000 Mtr Run',
                    'track_100_mtr_hurdles_w'  => '100 Mtr Hurdle',
                    'track_400_mtr_hurdles_w'  => '400 Mtr Hurdles ',
                    'track_3000_mtr_steeple_chase_w'  => '3000 Mtr Steeple Chase ',
                    'track_10km_walk_w'  => '10KM Walk',
                    'track_4x100_mtr_relay_w'  => '4X100 Mtr Relay',
                    'track_4x400_mtr_relay_w'  => '4X400 Mtr Relay',
                    'track_heptathlon_w'  => 'Heptathlon',
               )
            ),

            'field' => array(

                "title"=>"Field Event",
                "description"=> array(
                    'field_long_jump_w'      => 'Long Jump',
                    'field_high_jump_w'      => 'High Jump',
                    'field_triple_jump_w'      => 'Triple Jump',
                    'field_pole_vault_w'      => 'Pole Vault',
                    'field_shot_put_w'      => 'Shot Put',
                    'field_discus_throw_w'      => 'Discus Throw',
                    'field_hammer_throw_w'      => 'Hammer Throw',
                    'field_jeevlin_throw_w'      => 'Javelin Throw'
                )
            ),

            'track_reserve' => array(

                "title"=>"Reserve Track Event",
                "description"=> array(
                    'track_100_mtr_run_reserve_w'  => '100 Mtr Run',
                    'track_200_mtr_run_reserve_w'  => '200 Mtr Run',
                    'track_400_mtr_run_reserve_w'  => '400 Mtr Run',
                    'track_800_mtr_run_reserve_w'  => '800 Mtr Run',
                    'track_1500_mtr_run_reserve_w'  => '1500 Mtr Run',
                    'track_5000_mtr_run_reserve_w'  => '5000 Mtr Run',
                    'track_10000_mtr_run_reserve_w'  => '10000 Mtr Run',
                    'track_100_mtr_hurdles_reserve_w'  => '100 Mtr Hurdle',
                    'track_400_mtr_hurdles_reserve_w'  => '400 Mtr Hurdles ',
                    'track_3000_mtr_steeple_chase_reserve_w'  => '3000 Mtr Steeple Chase ',
                    'track_10km_walk_reserve_w'  => '10KM Walk',
                    'track_4x100_mtr_relay_reserve_w'  => '4X100 Mtr Relay',
                    'track_4x400_mtr_relay_reserve_w'  => '4X400 Mtr Relay',
                    'track_heptathlon_reserve_w'  => 'Reserve Heptathlon',

                )
            ),
            'field_reserve' =>  array(

                "title"=>"Reserve Field Event",
                "description"=> array(
                    'field_long_jump_reserve_w'      => 'Long Jump',
                    'field_high_jump_reserve_w'      => 'High Jump',
                    'field_triple_jump_reserve_w'      => 'Triple Jump',
                    'field_pole_vault_reserve_w'      => 'Pole Vault',
                    'field_shot_put_reserve_w'      => 'Shot Put',
                    'field_discus_throw_reserve_w'      => 'Discus Throw',
                    'field_hammer_throw_reserve_w'      => 'Hammer Throw',
                    'field_jeevlin_throw_reserve_w'      => 'Javelin Throw'
                )
            )

        )
    )
);
$config['athletics']['type_1']['type_1'] = array(

    
        'track_100_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'100 Mtr Run','t2'=>false),

        'track_200_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'200 Mtr Run','t2'=>false),

        'track_400_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'400 Mtr Run','t2'=>false),

        'track_800_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'800 Mtr Run','t2'=>false),

        'track_1500_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'1500 Mtr Run','t2'=>false),

        'track_5000_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'5000 Mtr Run','t2'=>false),

        'track_10000_mtr_run_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'10000 Mtr Run','t2'=>false),

        'track_110_mtr_hurdles_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'110 Mtr Hurdles','t2'=>false),

        'track_400_mtr_hurdles_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'400 Mtr Hurdles','t2'=>false),

        'track_3000_mtr_steeple_chase_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'3000 Mtr Steeple Chase','t2'=>false),

        'track_marathon_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Marathon','t2'=>false),

        'track_20km_walk_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'20KM Walk','t2'=>false),

        'track_decathlon_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Decathlon','t2'=>false),

        'track_4x100_mtr_relay_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'4X100 Mtr Relay','t2'=>false),

        'track_4x400_mtr_relay_m'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'4X400 Mtr Relay','t2'=>false),



        'track_100_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'100 Mtr Run','t2'=>false),

        'track_200_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'200 Mtr Run','t2'=>false),

        'track_400_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'400 Mtr Run','t2'=>false),

        'track_800_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'800 Mtr Run','t2'=>false),

        'track_1500_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'1500 Mtr Run','t2'=>false),

        'track_5000_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'5000 Mtr Run','t2'=>false),

        'track_10000_mtr_run_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'10000 Mtr Run','t2'=>false),

        'track_100_mtr_hurdles_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'100 Mtr Hurdles','t2'=>false),

        'track_400_mtr_hurdles_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'400 Mtr Hurdles','t2'=>false),

        'track_3000_mtr_steeple_chase_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'3000 Mtr Steeple Chase','t2'=>false),

        'track_marathon_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Marathon','t2'=>false),

        'track_10km_walk_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'10KM Walk','t2'=>false),

        'track_decathlon_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Decathlon','t2'=>false),

        'track_4x100_mtr_relay_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'4X100 Mtr Relay','t2'=>false),

        'track_4x400_mtr_relay_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'4X400 Mtr Relay','t2'=>false),

        'track_heptathlon_w'  => array('s'=>'track','s_t'=>'Track Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Heptathlon','t2'=>false),



        'field_long_jump_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Long Jump','t2'=>false),
        'field_high_jump_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'High Jump','t2'=>false),
        'field_triple_jump_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Triple Jump','t2'=>false),
        'field_pole_vault_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Pole Vault','t2'=>false),
        'field_shot_put_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Shot Put','t2'=>false),
        'field_discus_throw_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Discus Throw','t2'=>false),
        'field_hammer_throw_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Hammer Throw','t2'=>false),
        'field_jeevlin_throw_m'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Javelin Throw','t2'=>false),


        'field_long_jump_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Long Jump','t2'=>false),
        'field_high_jump_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'High Jump','t2'=>false),
        'field_triple_jump_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Triple Jump','t2'=>false),
        'field_pole_vault_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Pole Vault','t2'=>false),
        'field_shot_put_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Shot Put','t2'=>false),
        'field_discus_throw_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Discus Throw','t2'=>false),
        'field_hammer_throw_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Hammer Throw','t2'=>false),
        'field_jeevlin_throw_w'  => array('s'=>'field','s_t'=>'Field Event','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Javelin Throw','t2'=>false),



        // Reserve Player settings


        'track_100_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 100 Mtr Run','t2'=>false),

        'track_200_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 200 Mtr Run','t2'=>false),

        'track_400_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 400 Mtr Run','t2'=>false),

        'track_800_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 800 Mtr Run','t2'=>false),

        'track_1500_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 1500 Mtr Run','t2'=>false),

        'track_5000_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 5000 Mtr Run','t2'=>false),

        'track_10000_mtr_run_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 10000 Mtr Run','t2'=>false),

        'track_110_mtr_hurdles_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 110 Mtr Hurdles','t2'=>false),

        'track_400_mtr_hurdles_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 400 Mtr Hurdles','t2'=>false),

        'track_3000_mtr_steeple_chase_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 3000 Mtr Steeple Chase','t2'=>false),

        'track_marathon_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Marathon','t2'=>false),

        'track_20km_walk_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 20KM Walk','t2'=>false),

        'track_decathlon_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Decathlon','t2'=>false),

        'track_4x100_mtr_relay_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 4X100 Mtr Relay','t2'=>false),

        'track_4x400_mtr_relay_reserve_m'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve 4X400 Mtr Relay','t2'=>false),



        'track_100_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 100 Mtr Run','t2'=>false),

        'track_200_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 200 Mtr Run','t2'=>false),

        'track_400_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 400 Mtr Run','t2'=>false),

        'track_800_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 800 Mtr Run','t2'=>false),

        'track_1500_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 1500 Mtr Run','t2'=>false),

        'track_5000_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 5000 Mtr Run','t2'=>false),

        'track_10000_mtr_run_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 10000 Mtr Run','t2'=>false),

        'track_100_mtr_hurdles_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 100 Mtr Hurdles','t2'=>false),

        'track_400_mtr_hurdles_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 400 Mtr Hurdles','t2'=>false),

        'track_3000_mtr_steeple_chase_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 3000 Mtr Steeple Chase','t2'=>false),

        'track_marathon_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Marathon','t2'=>false),

        'track_10km_walk_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 10KM Walk','t2'=>false),

        'track_decathlon_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Decathlon','t2'=>false),

        'track_4x100_mtr_relay_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 4X100 Mtr Relay','t2'=>false),

        'track_4x400_mtr_relay_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve 4X400 Mtr Relay','t2'=>false),

        'track_heptathlon_reserve_w'  => array('s'=>'track','s_t'=>'Track Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Heptathlon','t2'=>false),



        'field_long_jump_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Long Jump','t2'=>false),
        'field_high_jump_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve High Jump','t2'=>false),
        'field_triple_jump_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Triple Jump','t2'=>false),
        'field_pole_vault_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Pole Vault','t2'=>false),
        'field_shot_put_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Shot Put','t2'=>false),
        'field_discus_throw_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Discus Throw','t2'=>false),
        'field_hammer_throw_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Hammer Throw','t2'=>false),
        'field_jeevlin_throw_reserve_m'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'men','g_t'=>'Men','t'=>'Reserve Javelin Throw','t2'=>false),


        'field_long_jump_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Long Jump','t2'=>false),
        'field_high_jump_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve High Jump','t2'=>false),
        'field_triple_jump_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Triple Jump','t2'=>false),
        'field_pole_vault_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Pole Vault','t2'=>false),
        'field_shot_put_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Shot Put','t2'=>false),
        'field_discus_throw_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Discus Throw','t2'=>false),
        'field_hammer_throw_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Hammer Throw','t2'=>false),
        'field_jeevlin_throw_reserve_w'  => array('s'=>'field','s_t'=>'Field Event Reserve','s_i'=>9,'g'=>'women','g_t'=>'Women','t'=>'Reserve Javelin Throw','t2'=>false)

);
$config['athletics']['type_1']['type_2'] = array(
    
        'track_100_mtr_run_m',
        'track_200_mtr_run_m',
        'track_400_mtr_run_m',
        'track_800_mtr_run_m',
        'track_1500_mtr_run_m',
        'track_5000_mtr_run_m',
        'track_10000_mtr_run_m',
        'track_110_mtr_hurdles_m',
        'track_400_mtr_hurdles_m',
        'track_3000_mtr_steeple_chase_m',
        'track_marathon_m',
        'track_20km_walk_m',
        'track_decathlon_m',
        'track_4x100_mtr_relay_m',
        'track_4x400_mtr_relay_m',
        'track_100_mtr_run_w',
        'track_200_mtr_run_w',
        'track_400_mtr_run_w',
        'track_800_mtr_run_w',
        'track_1500_mtr_run_w',
        'track_5000_mtr_run_w',
        'track_10000_mtr_run_w',
        'track_100_mtr_hurdles_w',
        'track_400_mtr_hurdles_w',
        'track_3000_mtr_steeple_chase_w',
        'track_10km_walk_w',
        'track_4x100_mtr_relay_w',
        'track_4x400_mtr_relay_w',
        'track_heptathlon_w',
        'field_long_jump_m',    
        'field_high_jump_m',    
        'field_triple_jump_m',  
        'field_pole_vault_m',   
        'field_shot_put_m',     
        'field_discus_throw_m',
        'field_hammer_throw_m', 
        'field_jeevlin_throw_m',
        'field_long_jump_w' ,   
        'field_high_jump_w' ,   
        'field_triple_jump_w', 
        'field_pole_vault_w',   
        'field_shot_put_w',     
        'field_discus_throw_w', 
        'field_hammer_throw_w', 
        'field_jeevlin_throw_w',
        'track_100_mtr_run_reserve_m',
        'track_200_mtr_run_reserve_m',
        'track_400_mtr_run_reserve_m',
        'track_800_mtr_run_reserve_m',
        'track_1500_mtr_run_reserve_m',
        'track_5000_mtr_run_reserve_m',
        'track_10000_mtr_run_reserve_m',
        'track_110_mtr_hurdles_reserve_m',
        'track_400_mtr_hurdles_reserve_m',
        'track_3000_mtr_steeple_chase_reserve_m',
        'track_marathon_reserve_m',
        'track_20km_walk_reserve_m',
        'track_decathlon_reserve_m',
        'track_4x100_mtr_relay_reserve_m',
        'track_4x400_mtr_relay_reserve_m',
        'track_100_mtr_run_reserve_w',
        'track_200_mtr_run_reserve_w',
        'track_400_mtr_run_reserve_w',
        'track_800_mtr_run_reserve_w',
        'track_1500_mtr_run_reserve_w',
        'track_5000_mtr_run_reserve_w',
        'track_10000_mtr_run_reserve_w',
        'track_100_mtr_hurdles_reserve_w',
        'track_400_mtr_hurdles_reserve_w',
        'track_3000_mtr_steeple_chase_reserve_w',
        'track_10km_walk_reserve_w',
        'track_4x100_mtr_relay_reserve_w',
        'track_4x400_mtr_relay_reserve_w',
        'track_heptathlon_reserve_w',
        'field_long_jump_reserve_m',    
        'field_high_jump_reserve_m',    
        'field_triple_jump_reserve_m',  
        'field_pole_vault_reserve_m',   
        'field_shot_put_reserve_m',     
        'field_discus_throw_reserve_m',
        'field_hammer_throw_reserve_m', 
        'field_jeevlin_throw_reserve_m',
        'field_long_jump_reserve_w' ,   
        'field_high_jump_reserve_w' ,   
        'field_triple_jump_reserve_w', 
        'field_pole_vault_reserve_w',   
        'field_shot_put_reserve_w',     
        'field_discus_throw_reserve_w', 
        'field_hammer_throw_reserve_w', 
        'field_jeevlin_throw_reserve_w'
);

