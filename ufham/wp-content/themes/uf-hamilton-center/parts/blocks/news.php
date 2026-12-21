<?php 
$num = get_field('number_of_posts');
$controls = get_field('controls');
$title = get_field('news_title');


if(get_field('type') == 'All'):
	global $post;
	$args = array(
	    'posts_per_page' => $num,
	    'post_status' => 'publish'
	);
	$posts = get_posts($args);
elseif(get_field('type') == 'Restricted'):
	$posts = get_field('news');
endif;

// Output the posts
if ($posts) : ?>
<!-- News
================================================== -->
<div class="uk-section uk-section-default" id="news">
	<div class="uk-container">
		
		<?php if($title): ?>
		<h2 class="uk-text-center uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 400"><?php echo $title; ?></h2>
		<?php endif; ?>
		
		<?php if($controls): ?>
		<div class="uk-grid-small uk-child-width-expand@m uk-text-center uk-margin-bottom" uk-grid>
			<div>
				<?php /*<button class="uk-button uk-button-filter margin-top-filter" type="button">Date</button>
				<div uk-dropdown="animation: slide-top; animate-out: true; duration: 700">
					<ul class="uk-nav uk-dropdown-nav">
						<li class="uk-active"><a href="#">Fall 2023</a></li>
						<li><a href="#">Spring 2023</a></li>
					</ul>
				</div>*/ ?>
				&nbsp;
			</div>
			
			<div class="uk-width-auto@s">
				<form class="uk-search uk-search-default uk-width-1-1" method="get" action="<?php echo home_url(); ?>" role="search">
			        <span class="uk-search-icon-flip" uk-search-icon></span>
			        <input class="uk-search-input" type="search" name="s" placeholder="Search...">
			    </form>
			</div>
		</div>
		<?php endif; ?>
		
		<div id="postsContainer">
			<div class="uk-grid-small" uk-grid>
				<?php $i=1; foreach( $posts as $post ): setup_postdata($post); ?>
				<div class="post <?php if($i==1 OR $i==4): ?> uk-width-2-3@m <?php else: ?> uk-width-1-3@m<?php endif; ?>  ">
					<div class="uk-cover-container uk-background-primary">
						<canvas <?php if($i==1 OR $i==4): ?> width="720" height="370"<?php else: ?>width="300" height="370"<?php endif; ?>></canvas>
						
						<?php if(get_the_post_thumbnail_url(get_the_ID())): ?>
						<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'full'); ?>" alt="" uk-cover />
						<?php endif; ?>
						
						<div class="uk-position-bottom overlay-card uk-padding">
							<div class="uk-width-1-1@m">
								<div class="date"><?php the_time('F j, Y'); ?></div>
								<div class="uk-text-large lh2"><?php the_title(); ?></div>
							</div>
						</div>
						
						<a href="<?php echo get_permalink(); ?>" class="uk-position-cover"></a>
					</div>
				</div>
				<?php $i++; endforeach; ?>
			</div>
		</div>
	
		<p class="uk-text-center"><button id="loadMoreButton" class="uk-button">Load More</button></p>
		
	</div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#loadMoreButton').on('click', function() {
        var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
        var offset = $('.post').length;
		console.log(offset);
		
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'load_more_posts',
                offset: offset
            },
            success: function(response) {
                var html = response.html;
                $('#postsContainer').append(html);
                // Hide load more button if no more posts to load
                if (!response.hasMore) {
                    $('#loadMoreButton').hide();
                }
            }
        });
    });
});
</script>

<?php 
wp_reset_postdata();	

endif;
?>