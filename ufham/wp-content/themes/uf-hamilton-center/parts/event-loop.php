<?php 
$date = DateTime::createFromFormat('Ymd', get_field('date', $event));
$filter_date = $date->format('Ym');
$check_date = $date->format('Ymd');
$formatted_date = $date->format('F j, Y');
?>
<div class="uk-margin event" data-date="<?php echo $filter_date; ?>" data-year="<?php echo $date->format('Y'); ?>">
	<div class="uk-flex-middle" uk-grid>
		<div class="uk-width-1-4@s">
			<div class="uk-cover-container">
				<canvas width="350" height="450"></canvas>
				<?php if(get_field('featured_image', $event)): ?><img src="<?php echo get_field('featured_image', $event)['url']; ?>" alt="<?php echo get_field('featured_image', $event)['alt']; ?>" uk-cover /><?php endif; ?>
			</div>
		</div>
		<div class="uk-width-expand@s">
			<div class="w800"><?php echo $formatted_date; ?><span style="color:#b51;"> |</span> <?php echo get_field('start_time', $event); ?> - <?php echo get_field('end_time', $event); ?></div>
			<h3 class="uk-margin-remove-top uk-margin-small-bottom"><?php echo get_field('event_title', $event); ?></h3>
			<?php if(get_field('speaker', $event)): ?>
			<p class="uk-margin-remove font8 w600">Speaker: <span class="w300"><?php echo get_field('speaker', $event); ?></span></p>
			<?php endif; ?>
			<?php if(get_field('location', $event)): ?>
			<p class="uk-margin-remove font8 w600">Location: <span class="uk-text-italic w300"><?php echo get_field('location', $event); ?></span></p>
			<?php endif; ?>
			<?php 
			$description = get_field('description', $event);
			if ( $description ):
				if ( strlen( $description ) > 200 ):
					$short_description = mb_substr( $description, 0, 200 ) . '...';
				else:
					$short_description = $description;
				endif;
			
				echo '<p>'.$short_description.'</p>';
				
				echo '<a href="'.get_permalink($event).'">Read More</a>';
			endif;
			?>
			
			<div>
				<?php if($check_date >= $current_date): ?>
				<button class="uk-button addEventButton" data-title="<?php echo esc_attr(get_field('event_title', $event)); ?>" data-date="<?php echo esc_attr($formatted_date); ?>" data-start-time="<?php echo esc_attr(get_field('start_time', $event)); ?>" data-end-time="<?php echo esc_attr(get_field('start_time', $event)); ?>" data-location="<?php echo esc_attr(get_field('location', $event)); ?>"><span uk-icon="icon: calendar"></span> &nbsp; Add To My Calendar</button>
				<?php endif; ?>
				
				<?php if(get_field('video', $event)): ?>
				<span uk-lightbox><a href="<?php echo $youtube_video_url = get_field('video', $event, false, false); ?>" class="uk-button uk-button-primary"><span uk-icon="icon: video-camera"></span> &nbsp; Watch Now</a></span>
				<?php endif; ?>
			</div>
			
		</div>
	</div>
</div>