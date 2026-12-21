<?php
if(get_field('courses_type')=='Restricted'):
	$courses = get_field('courses');
elseif(get_field('courses_type')=='Semester'):
	$courses = get_posts(array('post_type' => 'courses', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => 'semester', 'value' => get_field('semester')[0], 'compare' => 'LIKE' ), ), ));
else:
	$courses = get_posts(array('post_type' => 'courses', 'posts_per_page' => -1, 'fields' => 'ids'));
endif;

	
if($courses): ?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script>
$(document).ready( function () {
    $('#course-table').DataTable({
	    "pageLength": 15
    });
});
</script>

<!-- Courses
================================================== -->
<div class="uk-section">
	<div class="uk-container">
		
		<?php if(get_field('courses_title')): ?>
		<h2 class="uk-text-center uk-h2 title"><?php echo get_field('courses_title'); ?></h2>
		<?php endif; ?>
	
		<div id="courses" class="uk-overflow-auto">
			<table id="course-table" class="uk-table uk-table-striped">
				<thead>
					<tr class="table-primary">
						<th style="color:#fff;" width="70">Course ID</th>
						<th style="color:#fff;">Course Title</th>
						<th style="color:#fff;" width="60">Class #</th>
						<th style="color:#fff;">Instructor</th>
						<th style="color:#fff;">Location</th>
						<th style="color:#fff;">Weekday</th>
						<th style="color:#fff;" width="140">Time</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($courses as $course): ?>
					<tr data-semester="<?php foreach(get_field('semester', $course) as $sem): echo str_replace(' ', '-', $sem).' '; endforeach; ?>">
						<td><?php echo get_field('course_id', $course); ?></td>
						<td><?php if(get_field('link', $course)): echo '<a href="'.get_field('link', $course).'" target="outside">'; endif; echo get_field('course_title', $course); ?><?php if(get_field('link', $course)): echo '</a>'; endif; ?></td>
						<td><?php echo get_field('course_number', $course); ?></td>
						<td>
							<?php if(get_field('instructors', $course)): 
								foreach(get_field('instructors', $course) as $index => $person_id): 
									echo '<a href="'.get_permalink($person_id).'">'.get_field('name', $person_id).'</a>'; 
									if ($index < count(get_field('instructors', $course)) - 1) { echo ', '; }
								endforeach;
							else:
								echo get_field('instructor', $course); 
							endif; ?>
						</td>
						<td><?php echo get_field('location', $course); ?></td>
						<td><?php echo implode(', ', get_field('weekday', $course)); ?></td>
						<td><?php echo get_field('period', $course); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr>

					</tr>
				</tfoot>
			</table>
		</div>
		
	</div>
</div>
<?php endif; ?>