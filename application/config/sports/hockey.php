<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['hockey']['type_1']['type_0'] = array(
    'sport_id' => 5,
    'sport_patten' => 1,
    'display_as' => 'Hockey',
	    'data' => array(
	        'Men' => array(
	        			'cluster_hockey_m' => 'Cluster Hockey Men'
	        	),
	        'Women' => array(
	        			'cluster_hockey_w' => 'Cluster Hockey Women'

	    	)
	    )
);
$config['hockey']['type_1']['type_1'] = array(

    'cluster_hockey_m'  => array('s'=>'hockey','s_t'=>'Hockey','s_i'=>5,'g'=>'men','g_t'=>'Men','t'=>'Cluster Hockey Men','t2'=>false),
    'cluster_hockey_w'  => array('s'=>'hockey','s_t'=>'Hockey','s_i'=>5,'g'=>'women','g_t'=>'Women','t'=>'Cluster Hockey Women','t2'=>false)
);
$config['hockey']['type_1']['type_2'] = array(
    
			    'cluster_hockey_m',
			    'cluster_hockey_w'
);