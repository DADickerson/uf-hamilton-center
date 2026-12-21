<?php
/**
 * Page not found. Shows the imported "404" page when there is one, so it can be edited like any other.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$dd_page = dd_imported_id( '404' );
if ( ! $dd_page || ! dd_render_sections( $dd_page ) ) :
	?>
	<div class="uk-section">
		<div class="uk-container uk-container-small uk-text-center">
			<h1>Page not found</h1>
			<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the home page</a></p>
		</div>
	</div>
	<?php
endif;

get_footer();
