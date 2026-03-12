<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package IMM_blog
 */

?>

<footer>
  
  <div class="container">
    <div class="row">

    <div class="col-md-3 mb-4">
      <div class="footer-ul">
        <?php
            wp_nav_menu( array(
            'container' => '',
            'menu'              => 'Community',
            'theme_location'    => 'community',
            'items_wrap'        => '<ul class="list-unstyled quick_linkks mb-0">%3$s</ul>',
            'add_li_class'      => ''
             )
             );
        ?>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="footer-ul">
        <?php
          wp_nav_menu( array(
          'container' => '',
          'menu'              => 'Contact',
          'theme_location'    => 'academics',
          'items_wrap'        => '<ul class="list-unstyled quick_linkks mb-0">%3$s</ul>',
          'add_li_class'      => ''
          )
          );
        ?>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="footer-ul eml-ul">
        <?php if(is_active_sidebar('footer-1')){ dynamic_sidebar('footer-1');}?>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="sosal-ul">
        <h3>Subscribe to Newsletter</h3>
        <?php echo do_shortcode('[contact-form-7 id="101" title="Subscribe to Newsletter"]');?>
        <h3>Follow Us</h3>
        <ul>
        <li><a href="<?php echo get_theme_mod( "myfb_links" ); ?>"> <!-- facebook --> </a></li>
        <li><a href="<?php echo get_theme_mod( "mytwit_links" ); ?>"> <!-- twitter --> </a></li>
        <li><a href="<?php echo get_theme_mod( "myinst_links" ); ?>"> <!-- instagram --> </a></li>
        <li><a href="<?php echo get_theme_mod( "mylind_links" ); ?>"> <!-- linkedin --> </a></li>
      </div>
    </div>


  </div>
  </div>

</footer>
<div class="copi-rit">Copyright All Right Reserved 2021.</div>
<?php wp_footer(); ?>
</body>
</html>
