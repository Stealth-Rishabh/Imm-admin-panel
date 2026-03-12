<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IMM_blog
 */
get_header();
?>

<section>
	<img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id($post->ID), 'large'); ?>" class="w-100">
</section>

<section>
	<div class="inner-container container py-5">
		<div class="row">
			<div class="col-md-12">
				<div class="news-box">
					<div class="event-slider-content p-3">
						<h1 class="font-600 gt-sectra font-48 ">
							<?php echo get_the_title(); ?>
						</h1>
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
$related_query = new WP_Query(
	array(
		'post_type' => 'post',
		'category__in' => wp_get_post_categories(get_the_ID()),
		'post__not_in' => array(get_the_ID()),
		'posts_per_page' => 3,
		'orderby' => 'date',
	)
);

?>
<?php if ($related_query->have_posts()) { ?>
	<section class="bg-light-gray2">
		<div class="inner-container container py-5">
			<h2 class="gt-sectra text-center font-48 ">Related</h2>
			<div class="row">
				<?php while ($related_query->have_posts()) { ?>
					<?php $related_query->the_post(); ?>

					<?php $related_post_img = get_field('thumbnail_blog', $post->ID); ?>
					<div class="col-md-4 p-3">
						<div class="news-box">
							<div class="position-relative">
								<img src="<?php echo $related_post_img['url']; ?>" class="w-100"
									alt="<?php echo $related_post_img['title']; ?>">
								<h5 class="color-dark-black tag font-weight-bold px-2 py-1 news-ylw d-inline-block">
									<?php
									$terms = get_the_terms($post->ID, 'category');
									foreach ($terms as $term) {
										$cat_id = $term->term_id;
										echo $term->name;
									}
									?>
								</h5>
							</div>
							<div class="event-slider-content p-3">
								<h4 class="font-600">
									<?php echo get_the_title(); ?>
								</h4>
								<p class="py-2">
									<?php echo get_the_excerpt(); ?>
								</p>
								<a href="<?php the_permalink(); ?>" class="color-dark-black font-18 font-weight-bold">Read More
									<img src="<?php echo site_url(); ?>/wp-content/uploads/2022/01/to-the-right.png"
										class="ml-2">
								</a>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php } ?>
<?php get_footer(); ?>