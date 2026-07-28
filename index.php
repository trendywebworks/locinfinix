<?php 
/* Template Name: Homepage */

get_header(); 
get_template_part( 'partials/home/_section', 'hero' );
get_template_part( 'partials/home/_section', 'services' );
get_template_part( 'partials/home/_section', 'about' );
//get_template_part( 'partials/home/_section', 'portfolio' );
get_template_part( 'partials/home/_section', 'team' );
get_template_part( 'partials/home/_section', 'skills' );
get_template_part( 'partials/home/_section', 'milestones' );
get_template_part( 'partials/home/_section', 'contact' );
get_footer(); 

?>