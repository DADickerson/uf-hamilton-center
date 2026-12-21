<?php
/**
 * Section: Events
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<div uk-grid uk-filter="target: .js-filter">
			<div class="uk-width-1-4@m">
				<div class="uk-margin" uk-filter-control><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary uk-width-1-1"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
				<hr style="background-color:#ddd; margin:25px 0;">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-small"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<ul class="uk-nav uk-nav-default"><?php while ( have_rows( 'items' ) ) : the_row(); ?><li uk-filter-control="<?php dd_attr( 'uk_filter_control' ); ?>"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?><?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li uk-filter-control="[data-year='2023']"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
			</div>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-center title uk-h2"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
				<div class="js-filter events">
				<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<div class="uk-margin event" data-year="<?php dd_attr( 'data_year' ); ?>">
					<div class="uk-flex-middle" uk-grid>
						<div class="uk-width-1-4@s">
							<div class="uk-cover-container">
								<canvas width="350" height="450"></canvas>
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							</div>
						</div>
						<div class="uk-width-expand@s">
							<div class="w800"><?php dd_text( 'text' ); ?><span style="color:#b51;"> |</span> <?php dd_text( 'text_2' ); ?></div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove-top uk-margin-small-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
							<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
							<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
							<?php the_sub_field( 'text_5' ); ?>
							<div><a href="<?php dd_url( 'link_url' ); ?>" class="uk-button"><span uk-icon="icon: calendar"></span> &nbsp; <?php dd_text( 'text_6' ); ?></a></div>
						</div>
					</div>
				</div>
				<?php endwhile; ?>
				<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<div class="uk-margin event" data-year="<?php dd_attr( 'data_year' ); ?>">
					<div class="uk-flex-middle" uk-grid>
						<div class="uk-width-1-4@s">
							<div class="uk-cover-container">
								<canvas width="350" height="450"></canvas>
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							</div>
						</div>
						<div class="uk-width-expand@s">
							<div class="w800"><?php dd_text( 'text' ); ?><span style="color:#b51;"> |</span> <?php dd_text( 'text_2' ); ?></div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove-top uk-margin-small-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
							<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
							<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-remove font8 w600"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
							<?php the_sub_field( 'text_5' ); ?>
							<div><a href="<?php dd_url( 'link_url' ); ?>" class="uk-button"><span uk-icon="icon: calendar"></span> &nbsp; <?php dd_text( 'text_6' ); ?></a></div>
						</div>
					</div>
				</div>
				<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</div>
