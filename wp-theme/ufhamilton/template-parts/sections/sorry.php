<?php
/**
 * Section: Sorry
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-text-center">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
