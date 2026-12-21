<?php
/**
 * Pages are built from sections. A page without any shows its title and text.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! dd_render_sections() ) :
		?>
		<div class="uk-section">
			<div class="uk-container uk-container-small">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</div>
		</div>
		<?php
	endif;
endwhile;

get_footer();
