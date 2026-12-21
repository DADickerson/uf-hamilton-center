<?php 
if(is_home() OR ( is_single() && 'post' == get_post_type() ) OR is_category() OR is_archive()): 
	$pid = get_option( 'page_for_posts' ); 
else: 
	$pid = get_the_ID();
endif;

?>

<!-- Page Title
================================================== -->
<div class="page-title uk-section uk-section-small uk-section-primary uk-text-center">
	<div class="uk-container-alt">

		<h1 class="uk-margin-remove"><?php echo get_the_title($pid); ?></h1>

	</div><!-- container -->
</div>
