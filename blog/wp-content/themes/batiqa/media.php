<?php
/*
Template Name: Media
*/
?>	
	<?php get_header(); ?>
<body>	
	
   <?php include 'menu.php' ?>
   
  	<script>
		jQuery(document).ready(function(e) {
         jQuery('#box-container').masonry({
				gutter: 20,
			  itemSelector: '.box'
			});
      });
	</script>
   
   <?php if (get_the_ID() == 18 ) : ?>      	
		        
   <style>
		.box { width:48%; margin:0 0 20px; background:none; border:1px solid #e3e3e3}
		.media-logo img { margin:0 auto 10px; display:block; width:auto; height:90px;}
	</style> 
   
   <section id="content" class="container" style="margin:30px auto 15px">
   	<?php get_sidebar(); ?>
       <?php wp_reset_query(); ?>
   	<div id="maincontent" class="two-third right">
      	<h1><?php the_title();?></h1>
		<?php $increment = 0;?>
      <?php 
			global $more;    // Declare global $more (before the loop).
			$more = 0;       // Set (inside the loop) to display content above the more tag.
			$args = array(
				'category__in' => array(2),
				'orderby'  =>'post_date',
				'order'    => 'DESC',
				'posts_per_page' => 0,			
			);
			query_posts( $args );
      ?> 
      <div id="box-container">
   	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      	<?php if($increment%2==0):?>
         	<div class="box left">   
            	<div class="media-logo">   		   
						<?php the_post_thumbnail(); ?>
            	</div>                         
         	<?php the_content(); ?>
            </div>  
         <?php else : ?>
         	<div class="box right">      		
					<div class="media-logo">   		   
						<?php the_post_thumbnail(); ?>
            	</div>                       
         	<?php the_content(); ?>
            </div>  
         <?php endif; ?>
         <?php $increment++; ?>               
      <?php endwhile; endif; ?>
      <?php wp_reset_query(); ?>   
      </div>   
      </div>
      
      <div class="clear"></div>
   </section>
  <?php endif; ?>
   
   <?php get_footer(); ?>