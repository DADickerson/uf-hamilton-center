<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<div class="header">
	<div class="uk-container-alt">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto">
				<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="250" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			</div>
			<div class="uk-width-expand">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<ul class="uk-navbar-nav uk-visible@l"><?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
					</div>
				</nav>
			</div>
			<div class="uk-width-auto uk-hidden@l">
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="menu-toggle" uk-icon="icon: menu; ratio: 1.5" uk-toggle="target: #offcanvas-overlay" aria-label="Open menu"></a>
			</div>
		</div>
	</div>
</div>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
