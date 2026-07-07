<?php if(comments_open()) : ?>  
    <?php if(get_option('comment_registration') && !$user_ID) : ?>  
        <p>You must be <a href="<?php echo get_option('siteurl'); ?>/wp-login.php?redirect_to=<?php echo urlencode(get_permalink()); ?>">logged in</a> to post a comment.</p><?php else : ?> 
        <h3>Post New Comments</h3> 
        <form action="<?php echo get_option('siteurl'); ?>/wp-comments-post.php" method="post" class="wpcf7">  
        		<table width="620">
            <?php if($user_ID) : ?>  
                <tr><td colspan="2">Logged in as <a href="<?php echo get_option('siteurl'); ?>/wp-admin/profile.php"><?php echo $user_identity; ?></a>. <a href="<?php echo get_option('siteurl'); ?>/wp-login.php?action=logout" title="Log out of this account">Log out &raquo;</a></td></tr>  
            <?php else : ?>  
               <tr>
                  <td>Name*</td>
                  <td><input type="text" name="author" id="author" value="<?php echo $comment_author; ?>" class="inputbox"/></td>
               </tr>
               <tr>
                  <td>Mail*</td>  
                  <td><input type="text" name="email" id="email" value="<?php echo $comment_author_email; ?>" class="inputbox"/></td>  
               </tr>
               <tr> 
                  <td>Website</td> 
                  <td><input type="text" name="url" id="url" value="<?php echo $comment_author_url; ?>" class="inputbox"/></td>  
               </tr>  
            <?php endif; ?>  
            	<tr>
               	<td>Comments</td>
               	<td><textarea name="comment" id="comment" class="inputbox" rows="4"></textarea></td> 
               </tr>
               <tr>
                  <td><input name="submit" type="submit" class="wpcf7-form-control  wpcf7-submit" tabindex="5" value="Submit" />
                  	 
                      <input type="hidden" name="comment_post_ID" value="<?php echo $id; ?>" />
                      <?php do_action('comment_form', $post->ID); ?>
                  </td>
                  <td>&nbsp;</td>
               </tr>
            </table>  
        </form>  
    <?php endif; ?>  
<?php else : ?>  
    <p>The comments are closed.</p>  
<?php endif; ?> 