<?php
/**
 * Section: People
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<ul class="uk-subnav uk-subnav-divider uk-flex-center people-tabs" uk-switcher="connect: #people-panes"><?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
		<ul class="uk-switcher" id="people-panes">
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-flex-center people-grid" uk-grid>
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="James M. Hooks"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
				</div>
			</li><?php endwhile; ?>
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-flex-center people-grid" uk-grid>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Jeffrey R. Collins"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
					</div>
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-position-cover" aria-label="Meghan V. Herwig"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text_2' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_4' ) ) : ?><a href="<?php dd_link_url( 'link_4' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_4' ); ?></a><?php endif; ?></div>
					</div>
					<?php while ( have_rows( 'sub_items_3' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'sub_items_4' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<?php endwhile; ?>
				</div>
			</li><?php endwhile; ?>
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-flex-center people-grid" uk-grid>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label_2' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link_4' ) ) : ?><a href="<?php dd_link_url( 'link_4' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_4' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text_2' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_5' ) ) : ?><a href="<?php dd_link_url( 'link_5' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_5' ); ?></a><?php endif; ?></div>
					</div>
				</div>
			</li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?><li>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-flex-center people-grid" uk-grid>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<div class="uk-position-center font8 w800 uk-text-uppercase"><?php dd_text( 'text' ); ?></div>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="John F. Stinneford"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text_2' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
				</div>
			</li><?php endwhile; ?>
			<?php while ( have_rows( 'items_6' ) ) : the_row(); ?><li>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2 uk-grid-small uk-flex-center people-grid" uk-grid>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Drayton Cullen"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
						<div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></div>
					</div>
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							<div class="uk-position-center"><span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span></div>
							<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
						</div>
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php dd_text( 'text' ); ?></div>
					</div>
					<?php endwhile; ?>
				</div>
			</li><?php endwhile; ?>
		</ul>
	</div>
</div>
