<?php 




if(!defined('ABSPATH')) {
     exit; // Exit if accessed directly
}

class Books_cpt {

     public function __construct() {
          add_action('init', array($this, 'register_books_cpt'));
     }

     // Register the Books custom post type
     public function register_books_cpt() {

          register_post_type('books', array(
               'public' => true,
               'labels' => array(
                    'name' => __('Books CPTt'),
                    'singular_name' => __('Book'),
                    'add_new' => __('Add New Book'),
                    'add_new_item' => __('Add New Book'),
                    'edit_item' => __('Edit Book'),
               ),

               'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
               // 'show_in_rest' => true,
          ));
     }
}


?>