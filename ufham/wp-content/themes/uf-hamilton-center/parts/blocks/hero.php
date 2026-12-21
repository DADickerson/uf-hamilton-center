</div>
<style>
	@media only screen and (max-width: 479px) {
		.overlay-hero {
			background: rgba(255, 255, 255, 0.799); /* Black background with 50% opacity */
			position: absolute;
			top: 0;
			right: 0;
			bottom: 0;
			left: 0;
			z-index: 1; /* Ensures the overlay is above the image but below the text */
		}
	}
</style>
<!-- Hero
================================================== -->
<div class="hero uk-position-relative uk-visible-toggle uk-text-dark" tabindex="-1" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero_background_image')['url']; ?>" alt="<?php echo get_field('hero_background_image')['alt']; ?>" uk-cover>

			<div class="uk-position-cover overlay-hero "></div>

			<div class="uk-position-center-left uk-width-1-1" style="z-index: 2;"> <!-- Ensure the text is above the overlay -->
				<div class="uk-container-alt">
					<div class="uk-width-2-3@s uk-width-5-6">
						<?php if(get_field('hero_title')): ?>
						<h1 class="uk-margin-remove uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('hero_title'); ?></h1>
						<?php endif; ?>

						<?php if(get_field('hero_sub_title')): ?>
						<h2 class="uk-margin-small-top uk-text-italic uk-h2" uk-scrollspy="cls: uk-animation-fade; delay: 1000"><?php echo get_field('hero_sub_title'); ?></h2>
						<?php endif; ?>

						<div class="line-hero"></div>

						<?php if(get_field('hero_text')): ?>
						<div class="uk-width-3-4@m uk-margin-small-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 1500">
							<?php echo get_field('hero_text'); ?>
						</div>
						<?php endif; ?>

						<?php if(have_rows('hero_buttons')): ?>
						<div class="uk-child-width-auto@s uk-child-width-1-2 uk-grid-small" uk-scrollspy="cls: uk-animation-fade; delay: 2000" uk-grid>
							<?php while(have_rows('hero_buttons')): the_row(); ?>
							<div>
								<?php 
								$link = get_sub_field('button');
								if( $link ): 
									$link_url = $link['url'];
									$link_title = $link['title'];
									$link_target = $link['target'] ? $link['target'] : '_self';
									?>
									<a class="uk-button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
								<?php endif; ?>
							</div>
							<?php endwhile; ?>
						</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</li>
	</ul>
</div>
<div class="uk-container">