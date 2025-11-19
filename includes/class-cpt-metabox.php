<?php 




if(!defined('ABSPATH')) {
     exit; // Exit if accessed directly
}

class BCPT_CPT_Metabox{

     public function __construct() {
          add_action('add_meta_boxes', array($this, 'add_books_metabox_info'));
          add_action('save_post', array($this, 'save_books_metabox_info'));
     }

     //add books metabox info
     public function add_books_metabox_info() {
          add_meta_box(
               'books_metabox_info',
               'Books Metabox Info',
               array($this, 'books_metabox_info_callback'),
               'books',
               'side'
          );
     }

     public function books_metabox_info_callback($post) {

          $author = get_post_meta($post->ID, 'bcpt_author', true);
          $price = get_post_meta($post->ID, 'bcpt_number', true);
          ?>

          <p>     
               <label for="">Author:</label>
               <input type="text" name="bcpt_author" value="<?php echo esc_attr($author);?>">
          </p>
          <p>
               <label for="">Price:</label>
               <input type="number" name="bcpt_number" value="<?php echo esc_attr($price);?>">
          </p>

          <?php 
     }


     // Save metabox info
     public function save_books_metabox_info($post_id) {
          if(isset($_POST['bcpt_author'])) {
               update_post_meta($post_id, 'bcpt_author', sanitize_text_field($_POST['bcpt_author']));
          }


           if(isset($_POST['bcpt_number'])) {
               update_post_meta($post_id, 'bcpt_number', sanitize_text_field($_POST['bcpt_number']));
          }
     }
}


?>