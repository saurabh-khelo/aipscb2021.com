<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('jcs_sports_list'))
{
    function jcs_sports_list()
    {
        $data = array();

        $data['judo'] = array(
            'display_as' => 'Judo',
            'data' => array(
                'Men' => array(
                    'judo_men_uni_60'       => 'Upto & including 60 Kg',
                    'judo_men_o_60_uni_66'  => 'Over 60 Kg. upto & including 66 Kg',
                    'judo_men_o_66_uni_73'  => 'Over 66 Kg. upto & including 73 Kg',
                    'judo_men_o_73_uni_81'  => 'Over 73 Kg. upto & including 81 Kg',
                    'judo_men_o_81_uni_90'  => 'Over 81 Kg. upto & including 90 Kg',
                    'judo_men_o_90_uni_100' => 'Over 90 Kg. upto & including 100 Kg',
                    'judo_men_a_100'        => 'Above 100 Kg'
                ),
                'Women' => array(
                    'judo_women_uni_48'      => 'Upto & including 48 Kg',
                    'judo_women_o_48_uni_52' => 'Over 48 Kg. upto & including 52 Kg',
                    'judo_women_o_52_uni_57' => 'Over 52 Kg. upto & including 57 Kg',
                    'judo_women_o_57_uni_63' => 'Over 57 Kg. upto & including 63 Kg',
                    'judo_women_o_63_uni_70' => 'Over 63 Kg. upto & including 70 Kg',
                    'judo_women_o_70_uni_78' => 'Over 70 Kg. upto & including 78 Kg',
                    'judo_women_a_78'        => 'Above 78 Kg'
                )
            )
        );

        $data['gymnastics'] = array(
            'display_as' => 'Gymnastics',
            'data' => array(
                'Men' => array(
                    'gymnastics_men_all'            => 'All',
                    'gymnastics_men_floor_exercise' => 'Floor Exercise',
                    'gymnastics_men_pommel_horse'   => 'Pommel Horse',
                    'gymnastics_men_roman_ring'     => 'Roman Ring',
                    'gymnastics_men_table_vault'    => 'Table Vault',
                    'gymnastics_men_parallel_bars'  => 'Parallel Bars',
                    'gymnastics_men_horizontal_bar' => 'Horizontal Bar'
                ),
                'Women' => array()
            )
        );

        $data['wushu'] = array(
            'display_as' => 'Wushu',
            'data' => array(
                'Men' => array(
                    'wushu_men_uni_48'      => 'Upto & including 48 Kg',
                    'wushu_men_o_48_uni_52' => 'Over 48 Kg. upto & including 52 Kg',
                    'wushu_men_o_52_uni_56' => 'Over 52 Kg. upto & including 56 Kg',
                    'wushu_men_o_56_uni_60' => 'Over 56 Kg. upto & including 60 Kg',
                    'wushu_men_o_60_uni_65' => 'Over 60 Kg. upto & including 65 Kg',
                    'wushu_men_o_65_uni_70' => 'Over 65 Kg. upto & including 70 Kg',
                    'wushu_men_o_70_uni_75' => 'Over 70 Kg. upto & including 75 Kg',
                    'wushu_men_o_75_uni_80' => 'Over 75 Kg. upto & including 80 Kg',
                    'wushu_men_o_80_uni_85' => 'Over 80 Kg. upto & including 85 Kg',
                    'wushu_men_o_85_uni_90' => 'Over 85 Kg. upto & including 90 Kg',
                    'wushu_men_a_90'        => 'Above 90 Kg'
                ),
                'Women' => array(
                    'wushu_women_uni_45'      => 'Upto & including 45 Kg',
                    'wushu_women_o_45_uni_48' => 'Over 45 Kg. upto & including 48 Kg',
                    'wushu_women_o_48_uni_52' => 'Over 48 Kg. upto & including 52 Kg',
                    'wushu_women_o_52_uni_56' => 'Over 52 Kg. upto & including 56 Kg',
                    'wushu_women_o_56_uni_60' => 'Over 56 Kg. upto & including 60 Kg',
                    'wushu_women_o_60_uni_65' => 'Over 60 Kg. upto & including 65 Kg',
                    'wushu_women_o_65_uni_70' => 'Over 65 Kg. upto & including 70 Kg',
                    'wushu_women_o_70_uni_75' => 'Over 70 Kg. upto & including 75 Kg'
                )
            )
        );

        $data['taekwondo'] = array(
            'display_as' => 'Taekwondo',
            'data' => array(
                'Men' => array(
                    'taekwondo_men_uni_54'      => 'Upto & including 54 Kg',
                    'taekwondo_men_o_54_uni_58' => 'Over 54 Kg. upto & including 58 Kg',
                    'taekwondo_men_o_58_uni_63' => 'Over 58 Kg. upto & including 63 Kg',
                    'taekwondo_men_o_63_uni_68' => 'Over 63 Kg. upto & including 68 Kg',
                    'taekwondo_men_o_68_uni_74' => 'Over 68 Kg. upto & including 74 Kg',
                    'taekwondo_men_o_74_uni_80' => 'Over 74 Kg. upto & including 80 Kg',
                    'taekwondo_men_o_80_uni_87' => 'Over 80 Kg. upto & including 87 Kg',
                    'taekwondo_men_a_87'        => 'Above 87 Kg'
                ),
                'Women' => array(
                    'taekwondo_women_uni_46'      => 'Upto & including 46 Kg',
                    'taekwondo_women_o_46_uni_49' => 'Over 46 Kg. upto & including 49 Kg',
                    'taekwondo_women_o_49_uni_53' => 'Over 49 Kg. upto & including 53 Kg',
                    'taekwondo_women_o_53_uni_57' => 'Over 53 Kg. upto & including 57 Kg',
                    'taekwondo_women_o_57_uni_62' => 'Over 57 Kg. upto & including 62 Kg',
                    'taekwondo_women_o_62_uni_67' => 'Over 62 Kg. upto & including 67 Kg',
                    'taekwondo_women_o_67_uni_73' => 'Over 67 Kg. upto & including 73 Kg',
                    'taekwondo_women_a_73'        => 'Above 73 Kg'
                )
            )
        );

        return $data;
    }
}

if (!function_exists('jcs_sports_list_indexed'))
{
    function jcs_sports_list_indexed()
    {
        $data = array();

        $data['judo_men_uni_60']       = 'Upto & including 60 Kg';
        $data['judo_men_o_60_uni_66']  = 'Over 60 Kg. upto & including 66 Kg';
        $data['judo_men_o_66_uni_73']  = 'Over 66 Kg. upto & including 73 Kg';
        $data['judo_men_o_73_uni_81']  = 'Over 73 Kg. upto & including 81 Kg';
        $data['judo_men_o_81_uni_90']  = 'Over 81 Kg. upto & including 90 Kg';
        $data['judo_men_o_90_uni_100'] = 'Over 90 Kg. upto & including 100 Kg';
        $data['judo_men_a_100']        = 'Above 100 Kg';

        $data['judo_women_uni_48']      = 'Upto & including 48 Kg';
        $data['judo_women_o_48_uni_52'] = 'Over 48 Kg. upto & including 52 Kg';
        $data['judo_women_o_52_uni_57'] = 'Over 52 Kg. upto & including 57 Kg';
        $data['judo_women_o_57_uni_63'] = 'Over 57 Kg. upto & including 63 Kg';
        $data['judo_women_o_63_uni_70'] = 'Over 63 Kg. upto & including 70 Kg';
        $data['judo_women_o_70_uni_78'] = 'Over 70 Kg. upto & including 78 Kg';
        $data['judo_women_a_78']        = 'Above 78 Kg';

        $data['gymnastics_men_all']            = 'All';
        $data['gymnastics_men_floor_exercise'] = 'Floor Exercise';
        $data['gymnastics_men_pommel_horse']   = 'Pommel Horse';
        $data['gymnastics_men_roman_ring']     = 'Roman Ring';
        $data['gymnastics_men_table_vault']    = 'Table Vault';
        $data['gymnastics_men_parallel_bars']  = 'Parallel Bars';
        $data['gymnastics_men_horizontal_bar'] = 'Horizontal Bar';

        $data['wushu_men_uni_48']      = 'Upto & including 48 Kg';
        $data['wushu_men_o_48_uni_52'] = 'Over 48 Kg. upto & including 52 Kg';
        $data['wushu_men_o_52_uni_56'] = 'Over 52 Kg. upto & including 56 Kg';
        $data['wushu_men_o_56_uni_60'] = 'Over 56 Kg. upto & including 60 Kg';
        $data['wushu_men_o_60_uni_65'] = 'Over 60 Kg. upto & including 65 Kg';
        $data['wushu_men_o_65_uni_70'] = 'Over 65 Kg. upto & including 70 Kg';
        $data['wushu_men_o_70_uni_75'] = 'Over 70 Kg. upto & including 75 Kg';
        $data['wushu_men_o_75_uni_80'] = 'Over 75 Kg. upto & including 80 Kg';
        $data['wushu_men_o_80_uni_85'] = 'Over 80 Kg. upto & including 85 Kg';
        $data['wushu_men_o_85_uni_90'] = 'Over 85 Kg. upto & including 90 Kg';
        $data['wushu_men_a_90']        = 'Above 90 Kg';

        $data['wushu_women_uni_45']      = 'Upto & including 45 Kg';
        $data['wushu_women_o_45_uni_48'] = 'Over 45 Kg. upto & including 48 Kg';
        $data['wushu_women_o_48_uni_52'] = 'Over 48 Kg. upto & including 52 Kg';
        $data['wushu_women_o_52_uni_56'] = 'Over 52 Kg. upto & including 56 Kg';
        $data['wushu_women_o_56_uni_60'] = 'Over 56 Kg. upto & including 60 Kg';
        $data['wushu_women_o_60_uni_65'] = 'Over 60 Kg. upto & including 65 Kg';
        $data['wushu_women_o_65_uni_70'] = 'Over 65 Kg. upto & including 70 Kg';
        $data['wushu_women_o_70_uni_75'] = 'Over 70 Kg. upto & including 75 Kg';

        $data['taekwondo_men_uni_54']      = 'Upto & including 54 Kg';
        $data['taekwondo_men_o_54_uni_58'] = 'Over 54 Kg. upto & including 58 Kg';
        $data['taekwondo_men_o_58_uni_63'] = 'Over 58 Kg. upto & including 63 Kg';
        $data['taekwondo_men_o_63_uni_68'] = 'Over 63 Kg. upto & including 68 Kg';
        $data['taekwondo_men_o_68_uni_74'] = 'Over 68 Kg. upto & including 74 Kg';
        $data['taekwondo_men_o_74_uni_80'] = 'Over 74 Kg. upto & including 80 Kg';
        $data['taekwondo_men_o_80_uni_87'] = 'Over 80 Kg. upto & including 87 Kg';
        $data['taekwondo_men_a_87']        = 'Above 87 Kg';

        $data['taekwondo_women_uni_46']      = 'Upto & including 46 Kg';
        $data['taekwondo_women_o_46_uni_49'] = 'Over 46 Kg. upto & including 49 Kg';
        $data['taekwondo_women_o_49_uni_53'] = 'Over 49 Kg. upto & including 53 Kg';
        $data['taekwondo_women_o_53_uni_57'] = 'Over 53 Kg. upto & including 57 Kg';
        $data['taekwondo_women_o_57_uni_62'] = 'Over 57 Kg. upto & including 62 Kg';
        $data['taekwondo_women_o_62_uni_67'] = 'Over 62 Kg. upto & including 67 Kg';
        $data['taekwondo_women_o_67_uni_73'] = 'Over 67 Kg. upto & including 73 Kg';
        $data['taekwondo_women_a_73']        = 'Above 73 Kg';

        return $data;
    }
}

if (!function_exists('jcs_sports_list_indexed_detailed'))
{
    function jcs_sports_list_indexed_detailed()
    {
        /**
         * k   - Sport ID in Database
         * s   - Sport
         * s_t - Sport Display Text
         * g   - Gender
         * g_t - Gender Display Text
         * t   - Sport Category Display Text
         */

        $data = array();

        $data['judo_men_uni_60']       = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Upto & including 60 Kg');
        $data['judo_men_o_60_uni_66']  = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Over 60 Kg. upto & including 66 Kg');
        $data['judo_men_o_66_uni_73']  = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Over 66 Kg. upto & including 73 Kg');
        $data['judo_men_o_73_uni_81']  = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Over 73 Kg. upto & including 81 Kg');
        $data['judo_men_o_81_uni_90']  = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Over 81 Kg. upto & including 90 Kg');
        $data['judo_men_o_90_uni_100'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Over 90 Kg. upto & including 100 Kg');
        $data['judo_men_a_100']        = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'men','g_t'=>'Men','t'=>'Above 100 Kg');

        $data['judo_women_uni_48']      = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Upto & including 48 Kg');
        $data['judo_women_o_48_uni_52'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Over 48 Kg. upto & including 52 Kg');
        $data['judo_women_o_52_uni_57'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Over 52 Kg. upto & including 57 Kg');
        $data['judo_women_o_57_uni_63'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Over 57 Kg. upto & including 63 Kg');
        $data['judo_women_o_63_uni_70'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Over 63 Kg. upto & including 70 Kg');
        $data['judo_women_o_70_uni_78'] = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Over 70 Kg. upto & including 78 Kg');
        $data['judo_women_a_78']        = array('k'=>38,'s'=>'judo','s_t'=>'Judo','g'=>'women','g_t'=>'Women','t'=>'Above 78 Kg');

        $data['gymnastics_men_all']            = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'All');
        $data['gymnastics_men_floor_exercise'] = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Floor Exercise');
        $data['gymnastics_men_pommel_horse']   = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Pommel Horse');
        $data['gymnastics_men_roman_ring']     = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Roman Ring');
        $data['gymnastics_men_table_vault']    = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Table Vault');
        $data['gymnastics_men_parallel_bars']  = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Parallel Bars');
        $data['gymnastics_men_horizontal_bar'] = array('k'=>14,'s'=>'gymnastics','s_t'=>'Gymnastics','g'=>'men','g_t'=>'Men','t'=>'Horizontal Bar');

        $data['wushu_men_uni_48']      = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Upto & including 48 Kg');
        $data['wushu_men_o_48_uni_52'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 48 Kg. upto & including 52 Kg');
        $data['wushu_men_o_52_uni_56'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 52 Kg. upto & including 56 Kg');
        $data['wushu_men_o_56_uni_60'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 56 Kg. upto & including 60 Kg');
        $data['wushu_men_o_60_uni_65'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 60 Kg. upto & including 65 Kg');
        $data['wushu_men_o_65_uni_70'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 65 Kg. upto & including 70 Kg');
        $data['wushu_men_o_70_uni_75'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 70 Kg. upto & including 75 Kg');
        $data['wushu_men_o_75_uni_80'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 75 Kg. upto & including 80 Kg');
        $data['wushu_men_o_80_uni_85'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 80 Kg. upto & including 85 Kg');
        $data['wushu_men_o_85_uni_90'] = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Over 85 Kg. upto & including 90 Kg');
        $data['wushu_men_a_90']        = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'men','g_t'=>'Men','t'=>'Above 90 Kg');

        $data['wushu_women_uni_45']        = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Upto & including 45 Kg');
        $data['wushu_women_o_45_uni_48']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 45 Kg. upto & including 48 Kg');
        $data['wushu_women_o_48_uni_52']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 48 Kg. upto & including 52 Kg');
        $data['wushu_women_o_52_uni_56']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 52 Kg. upto & including 56 Kg');
        $data['wushu_women_o_56_uni_60']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 56 Kg. upto & including 60 Kg');
        $data['wushu_women_o_60_uni_65']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 60 Kg. upto & including 65 Kg');
        $data['wushu_women_o_65_uni_70']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 65 Kg. upto & including 70 Kg');
        $data['wushu_women_o_70_uni_75']   = array('k'=>41,'s'=>'wushu','s_t'=>'Wushu','g'=>'women','g_t'=>'Women','t'=>'Over 70 Kg. upto & including 75 Kg');

        $data['taekwondo_men_uni_54']      = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Upto & including 54 Kg');
        $data['taekwondo_men_o_54_uni_58'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 54 Kg. upto & including 58 Kg');
        $data['taekwondo_men_o_58_uni_63'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 58 Kg. upto & including 63 Kg');
        $data['taekwondo_men_o_63_uni_68'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 63 Kg. upto & including 68 Kg');
        $data['taekwondo_men_o_68_uni_74'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 68 Kg. upto & including 74 Kg');
        $data['taekwondo_men_o_74_uni_80'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 74 Kg. upto & including 80 Kg');
        $data['taekwondo_men_o_80_uni_87'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Over 80 Kg. upto & including 87 Kg');
        $data['taekwondo_men_a_87']        = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'men','g_t'=>'Men','t'=>'Above 87 Kg');

        $data['taekwondo_women_uni_46']      = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Upto & including 46 Kg');
        $data['taekwondo_women_o_46_uni_49'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 46 Kg. upto & including 49 Kg');
        $data['taekwondo_women_o_49_uni_53'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 49 Kg. upto & including 53 Kg');
        $data['taekwondo_women_o_53_uni_57'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 53 Kg. upto & including 57 Kg');
        $data['taekwondo_women_o_57_uni_62'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 57 Kg. upto & including 62 Kg');
        $data['taekwondo_women_o_62_uni_67'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 62 Kg. upto & including 67 Kg');
        $data['taekwondo_women_o_67_uni_73'] = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Over 67 Kg. upto & including 73 Kg');
        $data['taekwondo_women_a_73']        = array('k'=>27,'s'=>'taekwondo','s_t'=>'Taekwondo','g'=>'women','g_t'=>'Women','t'=>'Above 73 Kg');

        return $data;
    }
}

if (!function_exists('jcs_admin_id'))
{
    function jcs_admin_id()
    {
        return 42931;
    }
}

if (!function_exists('jcs_event_state_cpo_tournament'))
{
    function jcs_event_state_cpo_tournament()
    {
        $jcs_admin_id = jcs_admin_id();

        $data = array();

        $data['judo_men_uni_60']       = array($jcs_admin_id=>array(817,371));
        $data['judo_men_o_60_uni_66']  = array($jcs_admin_id=>array());
        $data['judo_men_o_66_uni_73']  = array($jcs_admin_id=>array());
        $data['judo_men_o_73_uni_81']  = array($jcs_admin_id=>array());
        $data['judo_men_o_81_uni_90']  = array($jcs_admin_id=>array());
        $data['judo_men_o_90_uni_100'] = array($jcs_admin_id=>array());
        $data['judo_men_a_100']        = array($jcs_admin_id=>array());

        $data['judo_women_uni_48']         = array($jcs_admin_id=>array(824,371));
        $data['judo_women_o_48_uni_52']    = array($jcs_admin_id=>array());
        $data['judo_women_o_52_uni_57']    = array($jcs_admin_id=>array());
        $data['judo_women_o_57_uni_63']    = array($jcs_admin_id=>array());
        $data['judo_women_o_63_uni_70']    = array($jcs_admin_id=>array());
        $data['judo_women_o_70_uni_78']    = array($jcs_admin_id=>array());
        $data['judo_women_a_78']           = array($jcs_admin_id=>array());

        $data['gymnastics_men_all']            = array($jcs_admin_id=>array());
        $data['gymnastics_men_floor_exercise'] = array($jcs_admin_id=>array());
        $data['gymnastics_men_pommel_horse']   = array($jcs_admin_id=>array());
        $data['gymnastics_men_roman_ring']     = array($jcs_admin_id=>array());
        $data['gymnastics_men_table_vault']    = array($jcs_admin_id=>array());
        $data['gymnastics_men_parallel_bars']  = array($jcs_admin_id=>array());
        $data['gymnastics_men_horizontal_bar'] = array($jcs_admin_id=>array());

        $data['wushu_men_uni_48']      = array($jcs_admin_id=>array());
        $data['wushu_men_o_48_uni_52'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_52_uni_56'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_56_uni_60'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_60_uni_65'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_65_uni_70'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_70_uni_75'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_75_uni_80'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_80_uni_85'] = array($jcs_admin_id=>array());
        $data['wushu_men_o_85_uni_90'] = array($jcs_admin_id=>array());
        $data['wushu_men_a_90']        = array($jcs_admin_id=>array());

        $data['wushu_women_uni_45']        = array($jcs_admin_id=>array());
        $data['wushu_women_o_45_uni_48']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_48_uni_52']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_52_uni_56']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_56_uni_60']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_60_uni_65']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_65_uni_70']   = array($jcs_admin_id=>array());
        $data['wushu_women_o_70_uni_75']   = array($jcs_admin_id=>array());

        $data['taekwondo_men_uni_54']      = array($jcs_admin_id=>array(819,372));
        $data['taekwondo_men_o_54_uni_58'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_o_58_uni_63'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_o_63_uni_68'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_o_68_uni_74'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_o_74_uni_80'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_o_80_uni_87'] = array($jcs_admin_id=>array());
        $data['taekwondo_men_a_87']        = array($jcs_admin_id=>array());

        $data['taekwondo_women_uni_46']      = array($jcs_admin_id=>array(825,372));
        $data['taekwondo_women_o_46_uni_49'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_o_49_uni_53'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_o_53_uni_57'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_o_57_uni_62'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_o_62_uni_67'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_o_67_uni_73'] = array($jcs_admin_id=>array());
        $data['taekwondo_women_a_73']        = array($jcs_admin_id=>array());

        return $data;
    }
}

/* End of file judo_cluster_sports_helper.php */
/* Location: ./application/helpers/judo_cluster_sports_helper.php */
