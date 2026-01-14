<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['commando']['type_1']['type_0'] = array(
    'sport_id' => 52,
    'sport_patten' => 1,
    'display_as' => 'Commando',
	    'data' => array(
	        'Men' => array(
	        			'cluster_commando_m' => 'Cluster Commando Men'
	        	),
	        'Women' => array(
	        			'cluster_commando_w' => 'Cluster Commando Women'

	    	)
	    )
);
$config['commando']['type_1']['type_1'] = array(

    'cluster_commando_m'  => array('s'=>'commando','s_t'=>'Commando','s_i'=>52,'g'=>'men','g_t'=>'Men','t'=>'Cluster Commando Men','t2'=>false),
    'cluster_commando_w'  => array('s'=>'commando','s_t'=>'Commando','s_i'=>52,'g'=>'women','g_t'=>'Women','t'=>'Cluster Commando Women','t2'=>false)
);
$config['commando']['type_1']['type_2'] = array(
    
			    'cluster_commando_m',
			    'cluster_commando_w'
);

    