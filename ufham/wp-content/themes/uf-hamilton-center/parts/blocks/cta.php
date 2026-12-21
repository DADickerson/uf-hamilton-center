</div>

<!-- CTA Block
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-contrast uk-position-relative"  style="background-image:url('<?php echo get_field('cta_background_image')['url']; ?>');">
	<div class="uk-position-cover overlay"></div>
	
	<div class="uk-container uk-position-relative uk-text-center">
		<?php if(get_field('cta_title')): ?>
		<h2 class="uk-text-center uk-text-contrast uk-h1 title" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('cta_title'); ?></h2>
		<?php endif; ?>
		
		<?php if(get_field('cta_text')): ?>
		<div class="uk-width-1-2@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000">
			<?php echo get_field('cta_text'); ?>
		</div>
		<?php endif; ?>
		
		<?php 
		$link = get_field('cta_button');
		if( $link ): 
		    $link_url = $link['url'];
		    $link_title = $link['title'];
		    $link_target = $link['target'] ? $link['target'] : '_self';
		    ?>
		    <p uk-scrollspy="cls: uk-animation-fade; delay: 1200"><a class="uk-button uk-button-secondary" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></p>
		<?php endif; ?>
	</div>
</div>

<div class="uk-container">