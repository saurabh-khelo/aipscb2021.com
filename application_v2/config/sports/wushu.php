<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['wushu']['type_1']['type_0'] = array(
	'sport_id' => 41,
	'sport_patten' => 2,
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

			/* ----------------- due to unexpected changes from bd team ----------------- */
			// 'wushu_men_a_90'        => 'Above 90 Kg',
			'wushu_men_a_90' 		=> 'Over 90 Kg. upto & including 100 Kg',
			'wushu_men_a_100'       => 'Above 100 Kg',


		),
		'Women' => array(

			'wushu_women_uni_45'      => 'Upto & including 45 Kg',
			'wushu_women_o_45_uni_48' => 'Over 45 Kg. upto & including 48 Kg',
			'wushu_women_o_48_uni_52' => 'Over 48 Kg. upto & including 52 Kg',
			'wushu_women_o_52_uni_56' => 'Over 52 Kg. upto & including 56 Kg',
			'wushu_women_o_56_uni_60' => 'Over 56 Kg. upto & including 60 Kg',
			'wushu_women_o_60_uni_65' => 'Over 60 Kg. upto & including 65 Kg',
			'wushu_women_o_65_uni_70' => 'Over 65 Kg. upto & including 70 Kg',
			'wushu_women_o_70_uni_75' => 'Over 70 Kg. upto & including 75 Kg',
			'wushu_women_a_75' 		  => 'Above 75 Kg'
		)
	)
);
$config['wushu']['type_1']['type_1'] = array(

	'wushu_men_uni_48'         => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '48 Kg', 't2' => false),
	'wushu_men_o_48_uni_52'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '48-52 Kg', 't2' => false),
	'wushu_men_o_52_uni_56'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '52-56 Kg', 't2' => false),
	'wushu_men_o_56_uni_60'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '56-60 Kg', 't2' => false),
	'wushu_men_o_60_uni_65'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '60-65 Kg', 't2' => false),
	'wushu_men_o_65_uni_70'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '65-70 Kg', 't2' => false),
	'wushu_men_o_70_uni_75'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '70-75 Kg', 't2' => false),
	'wushu_men_o_75_uni_80'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '75-80 Kg', 't2' => false),
	'wushu_men_o_80_uni_85'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '80-85 Kg', 't2' => false),
	'wushu_men_o_85_uni_90'          => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '85-90 Kg', 't2' => false),
	'wushu_men_a_90'         		 => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '90-100 Kg', 't2' => false),
	'wushu_men_a_100'					=> array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'men', 'g_t' => 'Men', 't' => '+100 Kg', 't2' => false),

	'wushu_women_uni_45'          => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '45 Kg', 't2' => false),
	'wushu_women_o_45_uni_48'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '45-48 Kg', 't2' => false),
	'wushu_women_o_48_uni_52'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '48-52 Kg', 't2' => false),
	'wushu_women_o_52_uni_56'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '52-56 Kg', 't2' => false),
	'wushu_women_o_56_uni_60'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '56-60 Kg', 't2' => false),
	'wushu_women_o_60_uni_65'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '60-65 Kg', 't2' => false),
	'wushu_women_o_65_uni_70'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '65-70 Kg', 't2' => false),
	'wushu_women_o_70_uni_75'            => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '70-75 Kg', 't2' => false),
	'wushu_women_a_75'					 => array('s' => 'wushu', 's_t' => 'Wushu', 's_i' => 41, 'g' => 'women', 'g_t' => 'Women', 't' => '+75 Kg', 't2' => false),
);
$config['wushu']['type_1']['type_2'] = array(

	'wushu_men_uni_48',
	'wushu_men_o_48_uni_52',
	'wushu_men_o_52_uni_56',
	'wushu_men_o_56_uni_60',
	'wushu_men_o_60_uni_65',
	'wushu_men_o_65_uni_70',
	'wushu_men_o_70_uni_75',
	'wushu_men_o_75_uni_80',
	'wushu_men_o_80_uni_85',
	'wushu_men_o_85_uni_90',
	'wushu_men_a_90',
	'wushu_men_a_100',
	
	'wushu_women_uni_45',
	'wushu_women_o_45_uni_48',
	'wushu_women_o_48_uni_52',
	'wushu_women_o_52_uni_56',
	'wushu_women_o_56_uni_60',
	'wushu_women_o_60_uni_65',
	'wushu_women_o_65_uni_70',
	'wushu_women_o_70_uni_75',
	'wushu_women_a_75'
);
