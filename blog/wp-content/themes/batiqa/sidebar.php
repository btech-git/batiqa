<?php
/**
 * The sidebar containing the main widget area.
 *
 * If no active widgets in sidebar, let's hide it completely.
 *
 * @package WordPress
 * @subpackage Twenty_Twelve
 * @since Twenty Twelve 1.0
 */
?>

<aside id="sidebar" class="one-third left">
	<div class="widget">
   	<article>
      	<h2><?php echo (qtrans_getLanguage() == 'en') ? 'Search' : 'Pencarian'; ?></h2>
   	 <?php get_search_form(); ?> 
       </article>
   </div>
	<div class="widget">
   	<article>
   	 <?php 
			$page_id = 10; 		
			$page_data = get_page( $page_id ); 				
			$custom_content = apply_filters('the_content', $page_data->post_content); 	
			$custom_title = apply_filters('the_title', $page_data->post_title);
		?>      
   	<h2><?php echo $custom_title; ?></h2>
      <?php echo $custom_content; ?>
      </article>
   </div>
   <div class="widget">
   	<article>
      	<h2><?php echo (qtrans_getLanguage() == 'en') ? 'Archives' : 'Arsip'; ?></h2>
   		<ul>
				<?php
            global $post;
            $myposts = get_posts('numberposts=10&category=1&order=DESC');
				if(get_the_ID()==18)
					$myposts = get_posts('numberposts=10&category=2&order=DESC');
            foreach($myposts as $post) :
            ?>
            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
            <?php endforeach; ?>
            </ul> 
      </article>
   </div>
   <div class="widget">
   	<article>
      <?php 
			$page_id = 15; 		
			$page_data = get_page( $page_id ); 				
			$custom_content = apply_filters('the_content', $page_data->post_content); 	
			$custom_title = apply_filters('the_title', $page_data->post_title);
		?>      
   	<h2><?php echo $custom_title; ?></h2>
      <?php echo $custom_content; ?>
      </article>
   </div>
   <div class="widget">
   	<article>
      <h2><?php echo (qtrans_getLanguage() == 'en') ? 'Socials' : 'Komunitas'; ?></h2>
      	<ul class="socials">
         	<li><a class="foundicon-facebook" href="#"></a></li>
				<li><a class="foundicon-twitter" href="#"></a></li>
            <li><a class="foundicon-google-plus" href="#"></a></li>
         </ul>
      </article>
   </div>
   <div class="widget">
   	<article>
      	<?php 
			$page_id = 16; 		
			$page_data = get_page( $page_id ); 				
			$custom_content = apply_filters('the_content', $page_data->post_content); 	
			$custom_title = apply_filters('the_title', $page_data->post_title);
		?>      
   	<h2><?php echo $custom_title; ?></h2>
      <?php echo $custom_content; ?>
      </article>
   </div>  
</aside>