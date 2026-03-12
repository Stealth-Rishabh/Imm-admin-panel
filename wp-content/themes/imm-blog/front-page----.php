<?php

/*** Template Name: blog page front */
get_header(); ?>
<section class="mb-5 mt-3">
  <div id="demodk" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner top-flex-img">
      <div class="carousel-item active" style="">
        <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id($post->ID), 'large'); ?>" alt="" class="w-100">
        <div class="bnr-abslut">
          <div class="container">
            <div class="row">
              <div class="col-md-5">
                <div class="top-banner-txt">
                  <h1>
                    <?php echo get_the_title(); ?>
                  </h1>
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
      $paged = get_query_var('page') ? get_query_var('page') : 1; // Fixed the variable name to 'paged'
      $args = array(
        'posts_per_page' => 9,
        'paged' => $paged,
      );

      $latest_posts = new WP_Query($args);
      while ($latest_posts->have_posts()) {
        $latest_posts->the_post();
        $post_id = get_the_ID();

        // Get post feature image
        $thumbnail = get_the_post_thumbnail_url($post_id);
        $thumbnail_img = get_field('thumbnail');

        // Get post categories
        $categories = get_the_category($post_id);
        $cat_name = 'Uncategorized'; // Set a default category name
        if ($categories) {
          $cat_name = $categories[0]->name;
        }
        ?>
        <div class="col-md-4 p-3">
          <div class="news-box">
            <div class="position-relative">
              <img src="<?php echo esc_url($thumbnail); ?>" class="w-100">
              <h5 class="color-dark-black tag font-weight-bold px-2 py-1 news-ylw d-inline-block">
                <?php echo esc_html($cat_name); ?>
              </h5>
            </div>
            <div class="event-slider-content p-3">
              <div class="date_post">
                <?php echo get_the_date('d M Y', $post_id); ?>
              </div>
              <h4 class="font-600">
                <?php the_title(); ?>
              </h4>
              <p class="py-2">
                <?php echo wp_trim_words(get_the_content(), 20, '...'); ?>
              </p>
              <a href="<?php the_permalink(); ?>" class="color-dark-black font-18 font-weight-bold">
                Read More <img src="<?php echo esc_url(site_url() . '/wp-content/uploads/2022/01/to-the-right.png'); ?>"
                  class="ml-2">
              </a>
            </div>
          </div>
        </div>
        <?php
      }
      wp_reset_postdata(); // Reset post data
      ?>
    </div>
    <div class="pagination_sec text-center">
      <?php
      echo paginate_links(
        array(
          'total' => $latest_posts->max_num_pages, // Changed variable name to '$latest_posts'
          'current' => $paged,
          'prev_next' => true,
          'prev_text' => __('&laquo; Previous'),
          'next_text' => __('Next &raquo;'),
        )
      );
      ?>
    </div>


  </div>
</section>

<?php get_footer(); ?>