<?php get_header(); ?>

<!-- Featured
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<div uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-cover-container">
					<canvas width="300" height="500"></canvas>
					<img src="<?php echo get_field('photo')['sizes']['large']; ?>" alt="<?php echo get_field('photo')['alt']; ?>" uk-cover />
				</div>
			</div>
			<div class="uk-width-expand@m">
				<h2 class="uk-margin-remove-bottom"><strong><?php the_field('name'); ?></strong></h2>
				<div class="uk-text-italic font-secondary font15 uk-margin-bottom"><?php the_field('title');?></div>
				
				<div class="line-title"></div>
				
				
				<div class="uk-margin uk-flex-middle uk-child-width-auto@m" uk-grid>
					<?php if(get_field('email')): ?><div><span uk-icon="mail"></span> <a href="mailto:<?php echo get_field('email'); ?>"><?php echo get_field('email'); ?></a></div><?php endif; ?>
					<?php if(get_field('phone')): ?><div><span uk-icon="receiver"></span> <a href="tel:<?php echo get_field('phone'); ?>"><?php echo get_field('phone'); ?></a></div><?php endif; ?>
					<?php if(get_field('website')): ?><div><span uk-icon="world"></span> <a href="<?php echo get_field('website'); ?>" target="outside">Website</a></div><?php endif; ?>
					<?php if(get_field('cv')): ?><div><span uk-icon="file-pdf"></span> <a href="<?php echo get_field('cv')['url']; ?>" target="outside">Download CV</a></div><?php endif; ?>
				</div>
				
				<div class="uk-margin uk-flex-middle" uk-grid>
					<?php if(get_field('office_location')): ?><div class="uk-width-auto@m"><span uk-icon="location"></span> <?php echo get_field('office_location'); ?></div><?php endif; ?>
					<?php if(get_field('office_hours')): ?><div class="uk-width-expand@m"><span uk-icon="clock"></span> <?php echo get_field('office_hours'); ?></div><?php endif; ?>
				</div>
				
				
				<?php the_field('profile'); ?>
				
				
				<?php if(get_field('current_project')): ?>
				<h3 class="uk-text-secondary">Current Project</h3>
				
				<?php the_field('current_project'); ?>
				<?php endif; ?>
				
				
				<?php if(get_field('courses')): ?>
				<h3 class="uk-text-secondary">Courses</h3>
				
				<ul class="uk-list ul-list-primary uk-list-square">
					<?php foreach(get_field('courses') as $course): ?>
					<li>
						<a href="<?php echo home_url(); ?>/courses/"><?php echo get_field('course_title', $course->ID); ?></a>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
				
				<?php if(have_rows('education')): ?>
				<h3 class="uk-text-secondary">Education</h3>
				
				<ul class="uk-list ul-list-primary uk-list-square">
					<?php while(have_rows('education')): the_row(); ?>
					<li>
						<?php the_sub_field('text'); ?>
					</li>
					<?php endwhile; ?>
				</ul>
				<?php endif; ?>
				
				<?php if(get_field('publications_books') OR get_field('books_list')): ?>
				<h3 class="uk-text-secondary">Publications - Books</h3>
				
				<?php if(have_rows('books_list')): ?>
				<div class="uk-child-width-1-4@m" uk-grid>
					<?php while(have_rows('books_list')): the_row(); ?>
					<div>
						<div class="uk-cover-container">
							<canvas width="200" height="300"></canvas>
							<img src="<?php echo get_sub_field('book_cover')['sizes']['medium']; ?>" alt="<?php echo get_sub_field('book_cover')['alt']; ?>" uk-cover />
							<a href="<?php echo get_sub_field('link'); ?>" target="outside" class="uk-position-cover"></a>
						</div>
						<a href="<?php echo get_sub_field('link'); ?>" target="outside" class="uk-text-italic"><?php echo get_sub_field('title'); ?></a>
					</div>
					<?php endwhile; ?>
				</div>
				<?php endif; ?>
				
				<?php the_field('publications_books'); ?>
				<?php endif; ?>
				
				<?php if(get_field('publications_articles')): ?>
				<h3 class="uk-text-secondary">Publications - Articles</h3>
				
				<?php the_field('publications_articles'); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
	
</div>



<?php get_footer(); ?>