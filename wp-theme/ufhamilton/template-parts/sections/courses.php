<?php
/**
 * Section: Courses
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-h2 title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div id="courses" class="uk-overflow-auto">
			<table id="course-table" class="uk-table uk-table-striped">
				<thead>
					<?php while ( have_rows( 'rows' ) ) : the_row(); ?><tr class="table-primary">
						<th style="color:#fff;" width="70"><?php dd_text( 'column' ); ?></th>
						<th style="color:#fff;"><?php dd_text( 'column_2' ); ?></th>
						<th style="color:#fff;" width="60"><?php dd_text( 'column_3' ); ?></th>
						<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<th style="color:#fff;"><?php dd_text( 'column' ); ?></th>
						<?php endwhile; ?>
						<th style="color:#fff;" width="140"><?php dd_text( 'column_4' ); ?></th>
					</tr><?php endwhile; ?>
				</thead>
				<tbody>
					<?php while ( have_rows( 'rows_2' ) ) : the_row(); ?>
<tr><?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><td><?php dd_text( 'cell' ); ?></td><?php endwhile; ?><td><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></td><?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?><td><?php dd_text( 'cell' ); ?></td><?php endwhile; ?></tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
