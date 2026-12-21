<?php
/**
 * Section: News
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="news">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-grid-small" uk-grid>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>">
					<div class="uk-cover-container uk-background-primary">
						<canvas width="<?php dd_attr( 'width' ); ?>" height="370"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<div class="uk-position-bottom overlay-card uk-padding">
							<div class="uk-width-1-1@m">
								<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>"><?php dd_text( 'text' ); ?></div>
								<?php endwhile; ?>
							</div>
						</div>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Read story"></a>
					</div>
				</div>
				<?php endwhile; ?>
				<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>">
					<div class="uk-cover-container uk-background-primary">
						<canvas width="<?php dd_attr( 'width' ); ?>" height="370"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<div class="uk-position-bottom overlay-card uk-padding">
							<div class="uk-width-1-1@m">
								<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>"><?php dd_text( 'text' ); ?></div>
								<?php endwhile; ?>
							</div>
						</div>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Read story"></a>
					</div>
				</div>
				<?php endwhile; ?>
		</div>
		<p class="uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
