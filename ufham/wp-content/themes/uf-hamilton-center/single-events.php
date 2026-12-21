<?php get_header(); $current_date = date('Ymd'); ?>

<!-- Featured
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<?php 
		$date = DateTime::createFromFormat('Ymd', get_field('date'));
		$check_date = $date->format('Ymd');
		$formatted_date = $date->format('F j, Y');
		?>
		
		<p><a href="<?php echo get_permalink(16); ?>">&laquo; Return to Events</a></p>
		
		<div class="uk-margin">
			<div class="uk-child-width-1-2@m" uk-grid>
				<div>
					<?php if(get_field('video')): ?>
					<div class="embed-container">
						<?php the_field('video'); ?>
					</div>
					<?php else: ?>
					<div class="uk-cover-container">
						<canvas width="800" height="500"></canvas>
						<img src="<?php echo get_field('featured_image')['url']; ?>" alt="<?php echo get_field('featured_image')['alt']; ?>" uk-cover />
					</div>
					<?php endif; ?>
				</div>
				<div>
					<h2 class="title"><?php echo get_field('event_title'); ?></h2>
					
					<p class="uk-margin-small"><strong>Date:</strong> <?php echo $formatted_date; ?></p>
					<p class="uk-margin-small"><strong>Time:</strong> <?php echo get_field('start_time'); ?> - <?php echo get_field('end_time'); ?></p>
					<?php if(get_field('speaker')): ?>
					<p class="uk-margin-small"><strong>Speaker:</strong> <?php echo get_field('speaker'); ?></p>
					<?php endif; ?>
					<?php if(get_field('location')): ?>
					<p class="uk-margin-small"><strong>Location:</strong> <?php echo get_field('location'); ?></p>
					<?php endif; ?>
					
					<p><?php echo get_field('description'); ?></p>
					
					<?php if($check_date >= $current_date): ?>
					<p><button class="uk-button addEventButton" data-title="<?php echo esc_attr(get_field('event_title')); ?>" data-date="<?php echo esc_attr($formatted_date); ?>" data-start-time="<?php echo esc_attr(get_field('start_time')); ?>" data-end-time="<?php echo esc_attr(get_field('start_time')); ?>" data-location="<?php echo esc_attr(get_field('location')); ?>">Add To My Calendar</button></p>
					<?php endif; ?>
				</div>
			</div>
		</div>

		
	</div>
</div>


<?php get_footer(); ?>