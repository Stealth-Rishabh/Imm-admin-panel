<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IMM_blog
 */

get_header();
?>
<section class="mb-5 mt-3">
<div id="demodk" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner top-flex-img">
    <div class="carousel-item active" style="">
      <img src="<?php echo wp_get_attachment_url( get_post_thumbnail_id($post->ID), 'large'); ?>" alt="" class="w-100">
      <div class="bnr-abslut">
      <div class="container">
        <div class="row">
        <div class="col-md-5">
        <div class="top-banner-txt">
            <h1><?php echo get_the_title();?></h1>
        </div>
        </div>
        </div>
        </div>
        </div>
    </div>
  </div>

</div>
</section>
<section class="bg-light-gray2">
  <div class="inner-container container py-5">

    <div class="row">

      <?php  
      $posts = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => -1, 'tax_query' => array(array('taxonomy' => 'category','field' => 'slug','terms' => 'blog')), 'order' => 'ASC' ) );
         while($posts->have_posts()) : $posts->the_post();
      ?>  
      <div class="col-md-4 p-3">
        <div class="news-box">
          <div class="position-relative">
          <img src="<?php the_field('thumbnail'); ?>" class="w-100">
           <h5 class="color-dark-black tag font-weight-bold px-2 py-1 news-ylw  d-inline-block">
            <?php 
              $terms = get_the_terms( $post->ID , 'category' ); 
              foreach ( $terms as $term ) {
              $cat_id = $term->term_id;  echo $term->name;} 
            ?>
          </h5>
          </div>
          <div class="event-slider-content p-3">
            <h4 class="font-600"><?php echo get_the_title();?></h4>
            <p class="py-2">
              <?php echo get_the_excerpt();?> 
            </p>
            <a href="<?php the_permalink(); ?>" class="color-dark-black font-18 font-weight-bold">Read More <img src="<?php echo site_url();?>/wp-content/uploads/2022/01/to-the-right.png" class="ml-2"></a>
          </div>
        </div>
      </div>  
      <?php endwhile; wp_reset_postdata();?>
    </div>
  </div>
</section>
<?php
get_footer();
