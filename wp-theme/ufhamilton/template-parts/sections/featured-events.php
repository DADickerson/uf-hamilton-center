<?php
/**
 * Section: Featured Events
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-width-3-4@m uk-align-center">
				<div class="uk-margin event" data-year="2025">
					<div class="uk-flex-middle" uk-grid>
						<div class="uk-width-1-4@s">
							<div class="uk-cover-container">
								<canvas width="350" height="450"></canvas>
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							</div>
						</div>
						<div class="uk-width-expand@s">
							<div class="w800"><?php dd_text( 'text' ); ?><span style="color:#b51;"> |</span> <?php dd_text( 'text_2' ); ?></div>
							<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-margin-remove-top uk-margin-small-bottom"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
							<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
							<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
							<?php the_sub_field( 'text_5' ); ?>
							<div><a href="<?php dd_url( 'link_url' ); ?>" class="uk-button"><span uk-icon="icon: calendar"></span> &nbsp; <?php dd_text( 'text_6' ); ?></a></div>
						</div>
					</div>
				</div>
		</div>
		<p class="uk-align-center uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
