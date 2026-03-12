<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package IMM_blog
 */

get_header();
?>
<style type="text/css">
    .top-head{background: rgb(8 8 8 / 36%);}
  </style>
<section class="bg-purple">
  <div class="container-fluid">
    <div class="row flex-row-reverse align-items-center pl-lg-5">
      <div class="col-lg-12 p-0">
        <img src="<?php echo site_url();?>/wp-content/themes/imm-blog/asset/image/404.gif" class="w-100">
         
      </div>
      <div class="col-lg-5 px-4 text-white">
        <h1 class="gt-sectra"><?php echo get_the_title();?></h1>
        <p class="py-4 mb-0 font-18 pr-lg-5"><?php the_content();?></p>
      </div>
    </div>
  </div>
</section>
<?php
get_footer();
