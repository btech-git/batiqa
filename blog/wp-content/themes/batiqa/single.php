
	<?php get_header(); ?>
<body>
	
   <?php include 'menu.php' ?>
   
   <section id="content" class="container" style="margin:30px auto 15px">
   	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>   
      	<h1><?php the_title(); ?></h1>      
			<?php the_post_thumbnail(); ?>                         
         <?php the_content(); ?>  
         <div id="social-media">
                        <!-- Facebook Like Button -->
                        <iframe src="//www.facebook.com/plugins/like.php?href=<?php the_permalink(); ?>&amp;send=false&amp;layout=button_count&amp;width=100&amp;show_faces=false&amp;font&amp;colorscheme=light&amp;action=like&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:100px; height:21px;" allowTransparency="true"></iframe>
                        
                        <!-- Twitter Share Button -->
                        <a href="https://twitter.com/share" class="twitter-share-button" data-url="<?php the_permalink(); ?>">Tweet</a>
      <script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>
                  
                        <!-- Place this tag where you want the +1 button to render. -->
                        <div class="g-plusone" data-size="medium" data-annotation="inline" data-width="100" data-href="<?php the_permalink(); ?>"></div>
                     </div>               
         <?php endwhile; endif; ?>
     	<?php wp_reset_query(); ?>
   </section>
   
   <?php get_footer(); ?>