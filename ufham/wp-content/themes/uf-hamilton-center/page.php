<?php get_header(); ?>

<div class="uk-container">

<?php if (have_posts()): while (have_posts()) : the_post(); ?>

	<?php the_content(); ?>
	
	<?php edit_post_link(); ?>

<?php endwhile; endif; ?>

</div>

<?php if(!is_page(14)): ?>
<script>
jQuery(document).ready(function($) {
    sessionStorage.removeItem('selectedSwitcherValue');
});
</script>
<?php endif; ?>

<?php get_footer(); ?>