<?php
/**
 * Section: Faq
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-h2 title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-width-2-3@xl uk-width-3-4@m uk-align-center">
			<ul uk-accordion>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
					<?php if ( get_sub_field( 'link' ) ) : ?><a class="uk-accordion-title" href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<div class="uk-accordion-content"><?php the_sub_field( 'text' ); ?></div>
				</li>
				<?php endwhile; ?>
			</ul>
		</div>
	</div>
</div>
