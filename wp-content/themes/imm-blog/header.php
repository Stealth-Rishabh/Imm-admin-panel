<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package IMM_blog
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
<header class="top-head">
  <div class="top-head-idx">
    <div class="container">
    <!--a href="<?php //echo get_theme_mod( "applynow_links" ); ?>">Apply Now (PGDM)</a-->
	<a href="https://admissions.immindia.edu.in/">Apply Now (PGDM)</a>

  <!--a href="<?php //echo get_theme_mod( "paynow_links" ); ?>">Apply Now (Global Bachelors Program)</a-->
		<a href="https://admissions.immindia.edu.in/">Apply Now (Global Bachelors Program)</a>
</div>
</div>

<div class="container-fluid px-4"> 
      <nav class="navbar navbar-expand-lg  navbar-light">
        <a class="navbar-brand" href="https://immindia.edu.in/">
          <?php 
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $custom_logo_data = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                    $custom_logo_url = $custom_logo_data[0];
          ?>
          <img src="<?php echo esc_url( $custom_logo_url ); ?>" class="phn-logo1" alt="<?php echo esc_attr(get_bloginfo('name'));?>" />

        </a>
        <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse-main navbar-collapse collapse" id="navbarTogglerDemo02" style="">
          <ul class=" navbar-nav px-3 ml-auto">
            <li class="nav-item dropdown">
              <a class="nav-link" href="https://immindia.edu.in/about-imm.php">
                ABOUT
              </a>
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="https://immindia.edu.in/legacy.php">IMM Legacy</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/vision-mission.php">Vision & Mission</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/director.php">Leadership</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/advisory-board.php">Advisory Board</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link" href="https://immindia.edu.in/why-imm.php">
                WHY IMM
              </a>
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="https://immindia.edu.in/affiliations-and-accreditations.php">Affiliations and Accreditations</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/awards-achievements.php">Awards & Achievements</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Placements</a></li>
              </ul>
            </li>



            <li class="nav-item dropdown">
              <a class="nav-link" href="javascript:void(0)" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">PROGRAMS</a>
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li class="dropdown-submenu"><a class="dropdown-item" href="https://immindia.edu.in/program.php">PGDM</a>
                  <ul class="dropdown-menu rounded-0 pgdmdk">
                    <li><a class="dropdown-item" href="https://immindia.edu.in/program#about-course">About the Course</a></li>
                    <li><a class="dropdown-item" href="https://immindia.edu.in/curriculum-certifications.php">Curriculum & Certifications</a></li>
                    <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Case Studies and Internships</a></li>
                    <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Placements</a></li>
                    <li><a class="dropdown-item" href="https://immindia.edu.in/apply-online.php">Apply Now</a></li>
                    <li><a class="dropdown-item" target="_blank" href="https://immindia.edu.in/uploads/Brochure/PGDM_Brochure_2021.pdf">Download Brochure</a></li>
                    <li><a class="dropdown-item" href="https://immindia.edu.in/apply-online.php">Admissions Process & Fees (Loan assisstance mention)</a></li>
                  </ul>
                </li>
                <li class="dropdown-submenu"><a class="dropdown-item" href="https://immindia.nopaperforms.com/">Global Bachelors Program</a></li>

                  <li class="dropdown-submenu"><a class="dropdown-item" href="javascript:void(0)">MDPs</a></li>
                
              </ul>
            </li>
             
            <li class="nav-item dropdown">
              <a class="nav-link" href="https://immindia.edu.in/faculty.php">
                FACULTY
              </a>
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="https://immindia.edu.in/faculty.php">Our Faculty</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)">Industry Faculty</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)">Research and Publications </a></li>
              </ul>
            </li>
          
            <li class="nav-item dropdown">
              <a class="nav-link" href="https://immindia.edu.in/corporate-connect.php">
                CORPORATE CONNECT
              </a>
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <!-- <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Placements</a></li> -->
                <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Case Studies and Internships</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/corporate-connect.php">Webinars</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link  " href="https://immindia.edu.in/student-life.php">STUDENT LIFE</a>

              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="https://immindia.edu.in/student-life.php#infrastrucre">Infrastructure and Smart Classrooms</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/student-life.php#events">Events & Activities</a></li>
                <li><a class="dropdown-item" href="https://immindia.edu.in/student-life.php#club">Clubs & Societies</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link  " href="https://immindia.edu.in/alumni.php">ALUMNI</a>
              
              <ul class="dropdown-menu rounded-0" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="https://immindia.edu.in/alumni.php">Alumni Committee</a></li>
                <li><a class="dropdown-item" href="#">Alumni Interactions</a></li>
                <li><a class="dropdown-item" href="#">Alumni Achievements</a></li>
              </ul>
            </li>
            <li class="nav-item active">
              <a class="nav-link border-right-0" href="<?php echo site_url();?>">BLOG</a>
            </li>
        </ul>
      </div>
    </nav>
  </div>

</header>