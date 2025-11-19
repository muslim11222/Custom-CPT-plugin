<?php 




/**
 * Plugin Name: Books Custom Post Type Plugin
 * Description: A plugin to create a custom post type for Books.
 * Version: 1.0
 * Author: Muslim Khan
 * License: GPL2
 */

if(!defined('ABSPATH')) {
     exit; // Exit if accessed directly
}

define('BOOKS_CPT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BOOKS_CPT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include the custom post type registration file
require_once BOOKS_CPT_PLUGIN_DIR . 'includes/class-cpt-books.php';
require_once BOOKS_CPT_PLUGIN_DIR . 'includes/class-cpt-metabox.php';

// Initialize the custom post type and metabox
new Books_cpt();
new BCPT_CPT_Metabox();

?>