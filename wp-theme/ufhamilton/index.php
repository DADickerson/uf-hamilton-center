<?php
/**
 * Fallback list for archives and search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
		<h1><?php echo wp_kses_post( is_search() ? 'Search results' : ( is_archive() ? get_the_archive_title() : 'Latest' ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="uk-margin-medium">
					<h2 class="uk-h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>Nothing here yet.</p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
