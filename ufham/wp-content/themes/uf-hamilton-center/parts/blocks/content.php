<?php
if(get_field('content_image_alignment')=='right'): $reverse = ' class="uk-flex-first@m"'; else: $reverse = ''; endif;	
$valign = get_field('content_vertical_alignment');
?>
<!-- Content 
================================================== -->
<div class="uk-section uk-section-large">
	<div class="uk-container uk-position-relative">
		
		<div class="uk-child-width-expand@s uk-text-left@s uk-text-center uk-flex-<?php echo $valign; ?>" uk-grid>
			<div>
				<div class="uk-position-relative">
					<?php if(get_field('content_image')): ?>
					<img src="<?php echo get_field('content_image')['url']; ?>" alt="<?php echo get_field('content_image')['alt']; ?>" style="z-index:2;" />
					<?php endif; ?>
					
					<?php if(get_field('content_image_overlay')): ?>
					<img src="<?php echo get_template_directory_uri(); ?>/images/home-img-1.5.png" class="img-up uk-visible@s" />
					<?php endif; ?>
				</div>
			</div>
			<div<?php echo $reverse; ?>>
				<?php if(get_field('content_title')): ?><h2 class="uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('content_title');?></h2><?php endif; ?>
				
				<?php if(get_field('content_text')): ?>
				<div class="uk-width-3-4@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000">
					<?php echo get_field('content_text');?>
				</div>
				<?php endif; ?>
				
				<?php 
				$link = get_field('content_button');
				if( $link ): 
				    $link_url = $link['url'];
				    $link_title = $link['title'];
				    $link_target = $link['target'] ? $link['target'] : '_self';
				    ?>
				    <p uk-scrollspy="cls: uk-animation-fade; delay: 1200"><a class="uk-button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></p>
				<?php endif; ?>
				
			</div>
		</div>
		
	</div>
</div>