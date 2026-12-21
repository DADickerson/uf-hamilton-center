<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-position-relative uk-text-dark" uk-slideshow="min-height: 550; max-height: 650; animation: fade">
	<ul class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-cover overlay-hero"></div>
			<div class="uk-position-center-left uk-width-1-1" style="z-index: 2;">
				<div class="uk-container-alt">
					<div class="uk-width-2-3@s uk-width-5-6">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-remove uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 200"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-margin-small-top uk-text-italic uk-h2" uk-scrollspy="cls: uk-animation-fade; delay: 400"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
						<div class="line-hero"></div>
						<div class="uk-width-3-4@m uk-margin-small-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 600"><?php the_sub_field( 'text' ); ?></div>
					</div>
				</div>
			</div>
		</li><?php endwhile; ?>
	</ul>
</div>
