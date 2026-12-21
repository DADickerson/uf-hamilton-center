<?php
/**
 * Section: Event
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php the_sub_field( 'text' ); ?>
		<div class="uk-margin">
			<div class="uk-child-width-1-2@m" uk-grid>
				<div>
					<div class="uk-cover-container">
						<canvas width="800" height="500"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
				</div>
				<div>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_5' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_6' ); ?>
				</div>
			</div>
		</div>
	</div>
</div>
