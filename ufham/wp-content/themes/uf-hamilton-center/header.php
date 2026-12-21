<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-NBLPMMNS');</script>
	<!-- End Google Tag Manager -->

	<!-- Basic Page Needs
	  ================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
	  ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">
	<link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">
	<link rel="apple-touch-icon" sizes="72x72" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">
	<link rel="apple-touch-icon" sizes="114x114" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">

	<!-- CSS & Scripts
	================================================== -->
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	
<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NBLPMMNS"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->


<!-- Header
================================================== -->
<div class="header">
	<div class="uk-container-alt">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto">
				<a href="<?php echo home_url(); ?>">
					<?php if(get_field('header', 'options')['logo']): ?>
					<img src="<?php echo get_field('header', 'options')['logo']['url']; ?>" alt="<?php echo get_field('header', 'options')['logo']['alt']; ?>" class="logo" width="250" uk-svg />
					<?php else: ?>
					<img src="<?php echo get_template_directory_uri(); ?>/images/logo-hamilton-center.svg" class="logo" width="250" uk-svg />
					<?php endif; ?>
				</a>
			</div>

			<div class="uk-width-expand">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<?php nav(); ?>
					</div>
				</nav>
			</div>
			
			<!-- Desktop Search -->
			<div class="uk-width-auto uk-visible@l" style="">
				<a href="#modal-search" uk-icon="icon: search" class="search-logo" style="color:#059;" uk-toggle></a>
			</div>
			<!-- Mobile Search -->
			<div class="uk-hidden@l search-logo-mobile tablet-logo head-align" style="">
				<div class="uk-child-width-1-2 uk-grid-small" uk-grid>
					<div>
						<div class="uk-card ">
							<a href="#" class="" uk-icon="icon: menu ; ratio: 1.5" uk-toggle="target: #offcanvas-overlay"></a>
						</div>
					</div>
					<div>
						<a href="#modal-search" uk-icon="icon: search" style="color:#059;" uk-toggle></a>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
	
	
<div id="modal-search" class="uk-flex-top" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

        <button class="uk-modal-close-default" type="button" uk-close></button>

		<form class="uk-search uk-search-default uk-width-1-1" method="get" action="<?php echo home_url(); ?>" role="search">
	        <span class="uk-search-icon-flip" uk-search-icon></span>
	        <input class="uk-search-input" type="search" name="s" placeholder="Search...">
	    </form>

    </div>
</div>

