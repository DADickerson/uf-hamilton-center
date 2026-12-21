<?php
/**
 * Section: Call To Action
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-contrast uk-position-relative" style="background-image:url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-position-cover overlay"></div>
	<div class="uk-container uk-position-relative uk-text-center">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-contrast uk-h1 title" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-1-2@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 600"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<p uk-scrollspy="cls: uk-animation-fade; delay: 900"><?php if ( get_sub_field( 'link' ) ) : ?><a class="uk-button uk-button-secondary" href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
