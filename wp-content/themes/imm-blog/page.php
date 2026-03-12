<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IMM_blog
 */

get_header();
?>
<section class="bg-purple">
  <div class="container-fluid">
    <div class="row flex-row-reverse align-items-center pl-lg-5">
      <div class="col-lg-7 p-0">
        <img src="<?php echo wp_get_attachment_url( get_post_thumbnail_id($post->ID), 'large'); ?>" class="w-100">
         
      </div>
      <div class="col-lg-5 px-4 text-white">
        <h1 class="gt-sectra"><?php echo get_the_title();?></h1>
      </div>
    </div>
  </div>
</section>
  <section class="bg-light-gray2">
  <div class="inner-container container py-5">
    <div class="row">  
      <div class="col-md-12 p-12">
        <div class="news-box">
          <div class="position-relative">
          <h4 class="font-600"><?php echo get_the_title();?></h4>
          </div>
          <div class="event-slider-content p-3">
              <?php echo get_the_content();?> 
          </div>
        </div>
      </div>  
    </div>
  </div>
</section>
<?php
get_footer();
