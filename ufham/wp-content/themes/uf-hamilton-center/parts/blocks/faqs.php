<!-- FAQ
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<?php if(get_field('faqs_title')): ?>
		<h2 class="uk-text-center uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php echo get_field('faqs_title'); ?></h2>
		<?php endif; ?>
		
		<?php if(have_rows('faqs')): ?>
			<?php 
			$faqs = [];
			while(have_rows('faqs')): the_row();
				$faqs[] = [
					'question' => get_sub_field('question'),
					'answer' => get_sub_field('answer')
				];
			endwhile;
			$total_faqs = count($faqs);
			?>
			<?php if($total_faqs > 10): ?>
				<div uk-grid uk-scrollspy="cls: uk-animation-slide-top-small; delay: 750">
					<div class="uk-width-1-2@m">
						<ul uk-accordion>
							<?php for($i = 0; $i < ceil($total_faqs / 2); $i++): ?>
							<li>
								<a class="uk-accordion-title" href="#"><?php echo $faqs[$i]['question']; ?></a>
								<div class="uk-accordion-content">
									<?php echo $faqs[$i]['answer']; ?>
								</div>
							</li>
							<?php endfor; ?>
						</ul>
					</div>
					<div class="uk-width-1-2@m">
						<ul uk-accordion>
							<?php for($i = ceil($total_faqs / 2); $i < $total_faqs; $i++): ?>
							<li>
								<a class="uk-accordion-title" href="#"><?php echo $faqs[$i]['question']; ?></a>
								<div class="uk-accordion-content">
									<?php echo $faqs[$i]['answer']; ?>
								</div>
							</li>
							<?php endfor; ?>
						</ul>
					</div>
				</div>
			<?php else: ?>
				<div class="uk-width-2-3@xl uk-width-3-4@m uk-align-center">
					<ul uk-accordion>
						<?php foreach($faqs as $faq): ?>
						<li>
							<a class="uk-accordion-title" href="#"><?php echo $faq['question']; ?></a>
							<div class="uk-accordion-content">
								<?php echo $faq['answer']; ?>
							</div>
						</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		
	</div>
</div>