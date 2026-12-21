<?php if (have_posts()): while (have_posts()) : the_post(); ?>
	
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-2@s uk-margin" uk-grid>
	        <?php if ( has_post_thumbnail()) : ?>
             <div class="uk-card-media-left uk-cover-container">
			    <canvas width="600" height="350"></canvas>
			    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'medium'); ?>" alt="<?php the_title(); ?>" uk-cover>
			    
			    <a href="<?php the_permalink(); ?>" class="uk-position-cover"></a>
            </div>
            <?php endif; ?>
            <div>
				<div class="uk-card-body">
					<h4 class="uk-article-meta uk-text-secondary uk-margin-remove"><?php the_time('F j, Y'); ?> <?php /*&nbsp;|&nbsp; <?php the_category(', '); */ ?></h4>
                	<h3 class="uk-card-title uk-text-primary uk-margin-small-top"><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="uk-link-reset"><?php the_title(); ?></a></h3>
					<?php alt_wp_excerpt('short_excerpt'); ?>
				</div>
            </div>
        </div>
    </article>

<?php endwhile; ?>

<?php else: ?>

	<!-- article -->
	<article>
		<h2><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h2>
	</article>
	<!-- /article -->

<?php endif; ?>
