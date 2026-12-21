<?php 
// Assuming you have an ACF field named 'custom_url' for the URL
$customUrl = get_field('redirect');

// Check if the ACF field is filled
if ($customUrl) {
    // Perform the redirection
    wp_redirect($customUrl);
    exit; 
}

	
get_header(); ?>

<!-- Body
================================================== -->
<div class="uk-section">
	<div class="uk-container">
		
		<div uk-grid>
			<div class="uk-width-3-4@s">

			<?php if (have_posts()): while (have_posts()) : the_post(); ?>

			<!-- article -->
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

				<div class="uk-text-center">
					<!-- post thumbnail -->
					<?php if ( has_post_thumbnail()) : ?>
						<?php the_post_thumbnail(); ?>
					<?php endif; ?>
					<!-- /post thumbnail -->

					<!-- post title -->
					<h2 class="uk-text-primary uk-article-title"><?php the_title(); ?></h2>
					<!-- /post title -->

					<!-- post details -->
					<p class="uk-article-meta">
						<span class="date"><?php the_time('F j, Y'); ?></span> &nbsp;|&nbsp;
						<?php the_category(', '); ?>
					</p>
					<!-- /post details -->
				</div>

				<?php the_content(); // Dynamic Content ?>

				<?php the_tags( __( 'Tags: ', 'html5blank' ), ', ', '<br>'); ?>

				<p class="uk-article-meta"><?php _e( 'This post was written by ', 'html5blank' ); the_author(); ?>.</p>

				<?php edit_post_link(); ?>

			</article>
			<!-- /article -->

			<?php endwhile; ?>

			<?php else: ?>

				<!-- article -->
				<article>

					<h1><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h1>

				</article>
				<!-- /article -->

			<?php endif; ?>

			</div>

			<div class="uk-width-1-4@s">	
						
				<?php get_sidebar('blog'); ?>

			</div>
		</div>

	</div><!-- container -->
</div>


<?php get_footer(); ?>