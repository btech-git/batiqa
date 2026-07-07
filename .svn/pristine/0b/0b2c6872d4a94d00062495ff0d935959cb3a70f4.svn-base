<?php
/*
Template Name: Internal
*/
?>	
	<?php get_header(); ?>
<body>	
	
   <?php include 'menu.php' ?>
   
   <section id="content" class="container" style="margin:30px auto 15px">
   	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>   
      	<h1><?php the_title(); ?></h1>      
			<?php the_post_thumbnail(); ?>                         
         <?php the_content(); ?>                 
         <?php endwhile; endif; ?>
     	<?php wp_reset_query(); ?>
   </section>
   
   <?php get_footer(); ?>