<!-- Resource Library
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php if(get_field('title')): ?><h2 class="uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('title');?></h2><?php endif; ?>
		<?php if(have_rows('resource_library')): ?>
			<?php $i=1; while(have_rows('resource_library')): the_row(); ?>
			<div class="uk-margin">
				<?php 
				$is_protected = get_sub_field('password_protect');
				$password = get_sub_field('password');
				$type = get_sub_field('type');
				$title = get_sub_field('title');
				
				if($type == 'File'):
					$document = get_sub_field('file');
					$button_text = 'Download Document';
				elseif($type == 'Link'):
					$document = get_sub_field('link');
					$button_text = 'Visit Link';
				endif;
				?>
				
				<?php if ($is_protected && !empty($password)) : ?>
					<?php
					echo '<h3 class="uk-text-primary uk-margin-remove-bottom">' . esc_html($title) . '</h3>';
					// Handle password submission
					if (isset($_POST['submit_password']) && $_POST['submit_password'] == 'form-submit-'.$i) {
						$entered_password = sanitize_text_field($_POST['doc_password']);
				
						// Check if the entered password matches
						if ($entered_password === $password) {
							// Password matches, provide the download link
							echo '<a href="' . esc_url($document['url']) . '" target="_blank" class="uk-button uk-button-primary">' . $button_text . '</a>';
						} else {
							echo '<p class="error">Incorrect password. Please try again.</p>';
						}
					} else { ?>
					<form method="post">
						<div class="uk-flex uk-flex-middle">
							<input type="password" name="doc_password" class="uk-input uk-form-width-medium uk-margin-right" id="doc_password_<?php echo $i; ?>" placeholder="Enter Password" />
							<button type="submit" name="submit_password" class="uk-button uk-button-primary" value="form-submit-<?php echo $i; ?>">Submit</button>
						</div>
					</form>
					<?php } ?>
				<?php else : ?>
					<!-- Unprotected Download -->
					<h3 class="uk-text-primary uk-margin-remove-bottom"><?php echo esc_html($title); ?></h3>
					<a href="<?php echo esc_url($document['url']); ?>" target="_blank" class="uk-button uk-button-primary"><?php echo $button_text; ?></a>
				<?php endif; ?>
			</div>
			<?php $i++; endwhile ?>
		<?php endif; ?>
		
	</div>
</div>