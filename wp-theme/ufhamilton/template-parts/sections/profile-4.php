<?php
/**
 * Section: Profile 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php the_sub_field( 'text' ); ?>
		<div uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-cover-container uk-background-muted">
					<canvas width="300" height="500"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-text-italic font-secondary font15 uk-margin-bottom"><?php dd_text( 'text_2' ); ?></div>
				<div class="line-title"></div>
				<div class="uk-margin uk-flex-middle uk-child-width-auto@m" uk-grid><div><span uk-icon="mail"></span> <?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div><div><span uk-icon="file-pdf"></span> <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" target="_blank" rel="noopener"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div></div>

				<?php the_sub_field( 'text_3' ); ?>

				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-secondary"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<ul class="uk-list ul-list-primary uk-list-square">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
				</ul>
				<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 class="uk-text-secondary"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
				<div class="uk-child-width-1-4@m uk-child-width-1-2" uk-grid>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container">
							<canvas width="200" height="300"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						</div>
					</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</div>
