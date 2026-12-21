<?php get_header(); ?>

<!-- Page Title
================================================== -->
<div class="page-title uk-section uk-section-small uk-section-primary">
	<div class="uk-container-alt">
		
		<h1>Page Not Found</h1>
		
	</div><!-- container -->
</div>



<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container">

			<div class="uk-width-3-4@s uk-align-center uk-text-center">

		        <h2 class="uk-text-primary uk-margin-remove"><?php _e( 'Sorry!', 'html5blank' ); ?></h2>
		        <h3 class="uk-margin-small-top"><?php _e( 'The page you were trying to reach does not exist.', 'html5blank' ); ?></h3>
				<p>
					<a href="<?php echo home_url(); ?>" class="uk-button uk-button-primary"><?php _e( 'Return home?', 'html5blank' ); ?></a>
				</p>


			</div>

	</div><!-- container -->
</div>


<?php get_footer(); ?>
