<?php
/**
 * Section: Resource Library
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h2 title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-margin">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
		<?php endwhile; ?>
	</div>
</div>
