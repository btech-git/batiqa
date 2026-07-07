	<?php get_header(); ?>
	<body>

	<?php include 'menu.php' ?>		       
  
   <section id="content" class="container" style="margin:30px auto 15px">
   	<?php get_sidebar(); ?>
      <?php wp_reset_query(); ?>
   	<div id="maincontent" class="two-third left">
      	<?php 
				global $more;    // Declare global $more (before the loop).
				$more = 0;       // Set (inside the loop) to display content above the more tag.
				$args = array(
					'category__not_in' => array(2),
					'orderby'  =>'post_date',
					'order'    => 'DESC',
					'posts_per_page' => 0,			
				);
				query_posts( $args );
			?> 
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>   
         	<article class="blog-entry">
               <a href="<?php the_permalink()?>"><h1><?php the_title(); ?></h1></a> 
              	<div class="meta"><?php echo (qtrans_getLanguage() == 'en') ? 'By' : 'Oleh'; ?> <span class="author"><?php the_author(); ?></span> <?php echo (qtrans_getLanguage() == 'en') ? 'Posted on' : 'Diterbitkan pada'; ?> <span class="date"><?php the_time('F j, Y'); ?></span></div>   
               <?php the_post_thumbnail(); ?>                         
               <?php the_excerpt(); ?>  
               <div id="social-media">
                        <!-- Facebook Like Button -->
                        <iframe src="//www.facebook.com/plugins/like.php?href=<?php the_permalink(); ?>&amp;send=false&amp;layout=button_count&amp;width=100&amp;show_faces=false&amp;font&amp;colorscheme=light&amp;action=like&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:100px; height:21px;" allowTransparency="true"></iframe>
                        
                        <!-- Twitter Share Button -->
                        <a href="https://twitter.com/share" class="twitter-share-button" data-url="<?php the_permalink(); ?>">Tweet</a>
      <script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>
                  
                        <!-- Place this tag where you want the +1 button to render. -->
                        <div class="g-plusone" data-size="medium" data-annotation="inline" data-width="100" data-href="<?php the_permalink(); ?>"></div>
                     </div>   
            </article>            
            <?php endwhile; endif; ?>
         <?php wp_reset_query(); ?>
      </div>
      
      <div class="clear"></div>
   </section>
      
	<?php get_footer(); ?>