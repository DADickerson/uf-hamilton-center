<?php
/**
 * Section: Story
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
		<?php the_sub_field( 'text' ); ?>
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-1-1 uk-margin-bottom"><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-meta"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		<?php the_sub_field( 'text_3' ); ?>
	</div>
</div>
