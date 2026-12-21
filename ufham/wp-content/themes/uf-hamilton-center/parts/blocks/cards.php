<?php 
$columns = get_field('cards_columns');
$alignment = get_field('cards_alignment');
?>
</div>

<!-- Cards
================================================== -->
<div class="uk-section uk-section-default" <?php if( !empty($block['anchor']) ) { echo 'id="'.$block['anchor'].'"'; } ?>>
	<div class="uk-container uk-container-small uk-position-relative">
		
		<?php if(have_rows('cards')): ?>
		<div class="uk-child-width-<?php echo $columns; ?>@m uk-flex-<?php echo $alignment; ?> uk-grid-small uk-visible@m" uk-grid>
			<?php while(have_rows('cards')): the_row(); $num = rand ( 10000 , 99999 ); ?>
			<div>
				<div class="uk-position-relative">
					<div class="uk-cover-container">
						<?php if($columns == '1-1'): ?>
						<canvas width="600" height="600"></canvas>
						<?php else: ?>
						<canvas width="300" height="400"></canvas>
						<?php endif; ?>
						<img src="<?php echo get_sub_field('image')['sizes']['large']; ?>" alt="<?php echo get_sub_field('image')['alt']; ?>" uk-cover />
					</div>
					<div class="custom-card" id="card<?php echo $num; ?>">
						<div class="custom-card-overlay top">
							<div class="uk-text-center"><a href="#" class="custom-card-btn" uk-toggle="target: #card<?php echo $num; ?>; cls: active"></a></div>
							<div class="custom-card-title"><?php echo get_sub_field('title'); ?></div>
						</div>
						<div class="custom-card-overlay bottom">
							<div class="custom-card-text">
								<?php echo get_sub_field('text'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		
		<div class="uk-hidden@m">
			<?php while(have_rows('cards')): the_row(); $num = rand ( 10000 , 99999 ); ?>
			<div class="uk-margin">
				<div class="uk-cover-container">
					<canvas width="300" height="150"></canvas>
					<img src="<?php echo get_sub_field('image')['sizes']['large']; ?>" alt="<?php echo get_sub_field('image')['alt']; ?>" uk-cover />
					
					<div class="custom-card" id="card<?php echo $num; ?>">
						<div class="custom-card-overlay uk-position-cover">
							<div class="uk-position-center">
								<div class="custom-card-title"><?php echo get_sub_field('title'); ?></div>
								<div class="uk-text-center"><a href="#" class="custom-card-btn" uk-toggle="target: .blah<?php echo $num; ?>; animation: uk-animation-fade"></a></div>
							</div>
						</div>
					</div>
				</div>
				<div  class="blah<?php echo $num; ?> uk-background-muted uk-padding-small" hidden><?php echo get_sub_field('text'); ?></div>
			</div>
			<?php endwhile; ?>
		</div>
		<?php endif; ?>
		
	</div>
</div>

<div class="uk-container">