<?php get_header(); ?>
<body>
	
   <?php include 'menu.php' ?>
   
   <section id="content" class="container" style="margin:30px auto 15px">
   	<?php get_sidebar(); ?>
   	<div id="maincontent" class="two-third right">
         	<h1>Search results for: "<?php echo get_search_query();?>"</h1>           
         	<?php if( have_posts() ) : while ( have_posts() ) : the_post(); ?>
         	
        		<div class="wrapper">
            	<article class="blog-entry">
         		<a href="<?php the_permalink();?>"><h2 style="margin-bottom:5px;"><?php the_title();?></h2></a>
               <?php the_excerpt('read more...'); ?>
               <div class="bottom">
                  <div class="posted" style="color:#999">
                     Posted on <?php the_time('F j, Y'); ?> by <?php the_author(); ?> in <?php the_category(', ');?> | <?php comments_number('No Comments', '1 Comment', '% Comments'); ?>
                  </div>
                  <div class="clear"></div>
               </div>
              
            </div>
            </article>
            <?php endwhile; ?>
				<?php else :?>
               <h1>Search not found</h1>
            <?php endif; ?>
            <?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } ?>
            <?php // Reset Query ?>
            <?php wp_reset_query(); ?>
         </div>
         
                       
      <!-- END OF Search Result -->  
	<?php get_footer(); ?>