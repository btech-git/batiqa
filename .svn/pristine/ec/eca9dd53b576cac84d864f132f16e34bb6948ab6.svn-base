<?php
add_theme_support( 'post-thumbnails' );
remove_action('wp_head', 'wp_generator');

function getTwitterStatus($userid,$tweets){
	$url = "https://api.twitter.com/1/statuses/user_timeline/$userid.xml?count=$tweets&include_rts=1callback=?";
	$ratelimit = "https://api.twitter.com/1/account/rate_limit_status.json"; 
	$json   = file_get_contents($ratelimit);
	$count = json_decode($json);
	if($count->remaining_hits == 0){
		echo "Twitter Rate Limit Exceeded<br/>";
		echo "Try again in a few minutes";
	}
	else{
		$xml = simplexml_load_file($url) or die("could not connect");
		foreach($xml->status as $status){
			$link = '<a href="https://twitter.com/' . $userid . '">@soundworksprod</a><br />';
			$created = explode(" ",$status->created_at);
			$timestamp = strtotime($created[1] . " " .$created[2]. " " .$created[5]. " " . $created[3]);
			$newDate = $timestamp + (7*60*60);
			$text .= $link . twitterify($status->text)."<br/><span id='time'>".date('j M Y  g.i a',$newDate)."</span><br/><br/>";
		}
		echo $text;
	}	
}
function twitterify($ret) {
	$ret = preg_replace("#(^|[\n ])([\w]+?://[\w]+[^ \"\n\r\t< ]*)#", "\\1<a href=\"\\2\" >\\2</a>", $ret);
	$ret = preg_replace("#(^|[\n ])((www|ftp)\.[^ \"\t\n\r< ]*)#", "\\1<a href=\"http://\\2\" >\\2</a>", $ret);
	$ret = preg_replace("/@(\w+)/", "<a href=\"http://www.twitter.com/\\1\" >@\\1</a>", $ret);
	$ret = preg_replace("/#(\w+)/", "<a href=\"http://search.twitter.com/search?q=\\1\" >#\\1</a>", $ret);
	return $ret;
}

//function you might also like
function alsoLike($id,$count){
	$category = get_the_category($id); 
	//use the first category as the selector for other posts you might like
	$cat = $category[0]->cat_ID;
	$tags = get_the_tags($id);
	if ($tags) {
		foreach($tags as $tag) {
			$querytag = $tag->name . ','; 
		}
	}
	
	$args = array(
		'cat' => $cat,
		'tag' => $querytag,
		'posts_per_page' => $count,
		'orderby'    => 'rand',
		'post__not_in' => array($id)
	);

	query_posts( $args );
	
	if ( have_posts() ) : while ( have_posts() ) : the_post();
   	$text .= '<div class="like">';
		
		/*
		if(strlen(get_the_title()) >= 40) 
		{
			$text .= '<a href="'.get_permalink().'"><h4 style="line-height:1.5em;">'.substr(get_the_title(),0,37).' ...</h4></a>';
		}
		else
		{
			$text .= '<a href="'.get_permalink().'"><h4 style="line-height:1.5em;">'.get_the_title().'</h4></a>';
		}
		*/
		$text .= '<p><a href="'.get_permalink().'">'.get_the_title().'</a></p>';
		$text .= '</div>';	
   endwhile;
	else:
		$text .= '<p>No related post found</p>';
	endif;
	
	// Reset Query
   wp_reset_query();
	return $text;
	
}
add_filter( 'wpcf7_form_class_attr', 'your_custom_form_class_attr' );

function your_custom_form_class_attr( $class ) {
	$class .= ' custom';
	return $class;
}
function upperroom_scripts() {
	wp_enqueue_script(
		'foundation',
		get_template_directory_uri() . '/js/foundation.min.js',
		array('jquery')
	);
	wp_enqueue_script(
		'foundation_form',
		get_template_directory_uri() . '/js/foundation/foundation.forms.js',
		array('jquery')
	);
	wp_enqueue_script(
		'upperroom',
		get_template_directory_uri() . '/js/upperroom.js',
		array('foundation')
	);
}

function blog_excerpt( $length ) {
	return 50;
}
add_filter( 'excerpt_length', 'blog_excerpt', 50 );

function new_excerpt_more( $more ) {
	return '.. <a class="read-more" href="'. get_permalink( get_the_ID() ) . '">Read More</a>';
}
add_filter( 'excerpt_more', 'new_excerpt_more' );