				<div class="uk-card uk-card-body uk-card-border uk-text-center">
					<?php if(get_the_post_thumbnail()): ?>
					<div class="uk-cover-container uk-margin-bottom">
					    <canvas width="600" height="375"></canvas>
					    <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="" uk-cover>
					</div>
					<?php endif; ?>

					<h3 class="uk-text-primary uk-margin-small uk-text-capitalize w800"><?php the_title(); ?></h3>
				    
				    <?php alt_wp_excerpt('short_excerpt'); ?>

				    <?php /*<p><a href="<?php the_permalink(); ?>" class="uk-button uk-button-text">Read More</a></p>*/ ?>

				</div>