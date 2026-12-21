<?php
/**
 * Section: Cards 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container uk-container-small uk-position-relative">
		<div class="uk-child-width-1-3@m uk-flex-center uk-grid-small uk-visible@m" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="uk-position-relative">
					<div class="uk-cover-container">
						<canvas width="300" height="400"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
					<div class="custom-card" id="<?php dd_attr( 'element_id' ); ?>">
						<div class="custom-card-overlay top">
							<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
						</div>
						<div class="custom-card-overlay bottom">
							<div class="custom-card-text"><?php the_sub_field( 'text_2' ); ?></div>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
				<div class="uk-position-relative">
					<div class="uk-cover-container">
						<canvas width="300" height="400"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
					<div class="custom-card" id="<?php dd_attr( 'element_id' ); ?>">
						<div class="custom-card-overlay top">
							<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
						</div>
						<div class="custom-card-overlay bottom">
							<div class="custom-card-text"><?php the_sub_field( 'text_2' ); ?></div>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<div>
				<div class="uk-position-relative">
					<div class="uk-cover-container">
						<canvas width="300" height="400"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
					<div class="custom-card" id="<?php dd_attr( 'element_id' ); ?>">
						<div class="custom-card-overlay top">
							<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
						</div>
						<div class="custom-card-overlay bottom">
							<div class="custom-card-text"><?php the_sub_field( 'text_2' ); ?></div>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		<div class="uk-hidden@m">
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<div class="uk-margin">
				<div class="uk-cover-container">
					<canvas width="300" height="150"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					<div class="custom-card">
						<div class="custom-card-overlay uk-position-cover">
							<div class="uk-position-center">
								<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
								<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="<?php dd_attr( 'css_class' ); ?>" hidden><?php the_sub_field( 'text_2' ); ?></div>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?>
<div class="uk-margin">
				<div class="uk-cover-container">
					<canvas width="300" height="150"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					<div class="custom-card">
						<div class="custom-card-overlay uk-position-cover">
							<div class="uk-position-center">
								<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
								<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="<?php dd_attr( 'css_class' ); ?>" hidden><?php the_sub_field( 'text_2' ); ?></div>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_6' ) ) : the_row(); ?>
<div class="uk-margin">
				<div class="uk-cover-container">
					<canvas width="300" height="150"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					<div class="custom-card">
						<div class="custom-card-overlay uk-position-cover">
							<div class="uk-position-center">
								<div class="custom-card-title"><?php dd_text( 'text' ); ?></div>
								<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="custom-card-btn" uk-toggle="<?php dd_attr( 'uk_toggle' ); ?>" aria-label="Show details"></a></div>
							</div>
						</div>
					</div>
				</div>
				<div class="<?php dd_attr( 'css_class' ); ?>" hidden><?php the_sub_field( 'text_2' ); ?></div>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
