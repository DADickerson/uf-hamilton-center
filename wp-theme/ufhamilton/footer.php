<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer uk-section uk-section-primary uk-section-small">
	<div class="uk-container-alt uk-position-relative">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-4@m uk-text-center">
				<a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="175" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-child-width-expand@m uk-child-width-1-2@s uk-text-left@m uk-text-center" uk-grid>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
						<ul class="uk-list uk-list-collapse uk-text-uppercase">
							<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><li class="uk-text-contrast"><?php dd_text( 'item' ); ?></li><?php endwhile; ?>
							<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
						</ul>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-text-contrast">
							<?php the_sub_field( 'text' ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<p class="uk-text-center uk-text-small uk-margin-medium-top uk-margin-remove-bottom" style="opacity:.8;">&copy; <span data-current-year><?php dd_text( 'text_2' ); ?></span> <?php dd_text( 'text_3' ); ?></p>
	</div>
</div>

<div id="offcanvas-overlay" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar uk-flex uk-flex-column" style="background: #059;">
		<button class="uk-offcanvas-close" type="button" uk-close></button>
		<ul class="uk-nav uk-nav-primary uk-nav-center uk-margin-auto-vertical"><?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
