<?php
/*
  Plugin Name: Qaisar Satti Dashboard Country
  Description: Qaisar Satti Dashboard Country
  Author: Qaisar Satti
  Version: 1.0.0
  Author URI: https://store.qaisarsatti.com/
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Qaisarsatti_Dashboard_Country {
    public function __construct() {
        $this->init();
    }
    
    public function init(){
        add_action( "wp_dashboard_setup", array( $this, "qaisarsatti_dashboard_widgets" ) );
    }
    
    public function qaisarsatti_dashboard_widgets() {
        wp_add_dashboard_widget( "qaisarsatti_dashboard_country", "Country Base Report", array( $this, "qaisarsatti_dashboard_country" ) );

    }
    
   
     public function qaisarsatti_dashboard_country() {
        include_once("templates/country.php");
    }
}

$qaisarsatti_dashboard_widgets = new Qaisarsatti_Dashboard_Country();