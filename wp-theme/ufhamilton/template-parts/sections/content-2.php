<?php
/**
 * Section: Content 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large">
	<div class="uk-container uk-position-relative">
		<div class="uk-child-width-expand@s uk-text-left@s uk-text-center uk-flex-middle" uk-grid>
			<div>
				<div class="uk-position-relative">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="z-index:2;" class="content-img"><?php endif; ?>
				</div>
			</div>
			<div class="uk-flex-first@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-width-3-4@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php the_sub_field( 'text' ); ?></div>
				<?php the_sub_field( 'text_2' ); ?>
			</div>
		</div>
	</div>
</div>
