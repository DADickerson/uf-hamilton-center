<?php if(have_rows('people_tab')): ?>
<!-- People
================================================== -->
<div class="uk-section uk-section-default">
	
	<div class="uk-container">
		
		<ul id="js-tab-switcher" class="uk-subnav uk-subnav-divider uk-flex-center" uk-switcher>
			<?php $i=0; while(have_rows('people_tab')): the_row(); ?>
			<li>
				<a href="#tab-<?php echo $i; ?>" data-value="<?php echo $i; ?>"><?php echo get_sub_field('title'); ?><?php if(get_sub_field('type')=='Sub Sections' AND get_sub_field('sub_sections')): ?> <span class="uk-text-secondary" uk-icon="triangle-down"></span><?php endif; ?></a>
				<?php if(get_sub_field('type')=='Sub Sections' AND get_sub_field('sub_sections')): ?>
				<div id="dropdown-<?php echo $i; ?>" uk-dropdown>
				    <ul class="uk-nav uk-dropdown-nav">
				    	<?php foreach(get_sub_field('sub_sections') as $j => $item): ?>
				        <li><a href="#tab-<?php echo $i; ?>-sub-<?php echo $j; ?>" data-value="<?php echo $i; ?>" class="dropdown-link"><?php echo $item['title']; ?></a></li>
				        <?php endforeach; ?>
				    </ul>
				</div>
				<?php endif; ?>
			</li>
			<?php $i++; endwhile; ?>
		</ul>
		
		<ul class="uk-switcher">
			
			<?php $i=0; while(have_rows('people_tab')): the_row(); ?>
			<li id="tab-<?php echo $i; ?>">
				
				<?php if(get_sub_field('people') AND get_sub_field('type')=='Default'): ?>
				<h2 class="uk-text-primary uk-text-center"><?php echo get_sub_field('title'); ?></h2>
				
				<?php echo get_sub_field('text'); ?>
				
				<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2@s uk-flex-center" uk-grid>
					<?php foreach(get_sub_field('people') as $people): ?>
					<div>
						<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
							<canvas width="400" height="550"></canvas>
							<?php if(get_field('photo', $people)): ?>
							<img src="<?php echo get_field('photo', $people)['url']; ?>" alt="" uk-cover />
							<?php else: ?>
							<div class="uk-position-center font8 w800 uk-text-uppercase">Photo Coming Soon</div>
							<?php endif; ?>
							
							<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
							
							<div class="uk-position-center">
				                <span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span>
				            </div>
            
							<a href="<?php echo get_permalink($people); ?>" class="uk-position-cover"></a>
						</div>
						
						<h3 class="uk-text-primary title small uk-margin-small-top"><?php echo get_field('name', $people); ?></h3>
						<div class="uk-text-italic uk-margin-small-bottom"><?php echo get_field('title', $people); ?></div>

						<?php if(get_field('email', $people)): ?>
						<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <a href="mailto:<?php echo get_field('email', $people); ?>" class="uk-link-reset"><?php echo get_field('email', $people); ?></a></div>
						<?php endif; ?>
							
						<?php if(get_field('phone', $people)): ?>
						<div><span class="uk-text-secondary" uk-icon="icon: receiver"></span> &nbsp; <a href="tel:<?php echo get_field('phone', $people); ?>" class="uk-link-reset"><?php echo get_field('phone', $people); ?></a></div>
						<?php  endif; ?>
						
						<?php if(get_field('office_location', $people)): ?>
						<div><span class="uk-text-secondary" uk-icon="icon: location"></span> &nbsp; <?php echo get_field('office_location', $people); ?></div>
						<?php endif; ?>
						
						<?php if(get_field('website', $people)): ?><div><span class="uk-text-secondary" uk-icon="world"></span> &nbsp; <a href="<?php echo get_field('website', $people); ?>" class="uk-link-reset" target="outside">Website</a></div><?php endif; ?>
						
						<?php if(get_field('cv', $people)): ?><div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <a href="<?php echo get_field('cv', $people)['url']; ?>" class="uk-link-reset" target="outside">Download CV</a></div><?php endif; ?>
					</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
					
					
				<?php if(get_sub_field('list') AND get_sub_field('type')=='List'): ?>
					<h2 class="uk-text-primary uk-text-center"><?php echo get_sub_field('title'); ?></h2>
					
					<?php echo get_sub_field('text'); ?>
					
					<?php foreach(get_sub_field('list') as $item): ?>
					<div class="uk-margin-large-bottom uk-width-4-5@m uk-align-center">
						<div class="uk-flex-middle uk-flex-center" uk-grid>
							<?php if($item['image']): ?>
							<div class="uk-width-1-3@m">
								<div class="uk-cover-container">
									<canvas width="400" height="375"></canvas>
									<img src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
								</div>
							</div>
							<?php endif; ?>
							
							<div class="uk-width-2-3@m">
								<h2 class="uk-text-secondary uk-text-capitalize uk-margin-remove-bottom"><?php echo $item['content']['name']; ?></h2>
								<div class="uk-text-italic"><?php echo $item['content']['title']; ?></div>
								
								<?php if($item['content']['text']): ?><p><?php echo $item['content']['text']; ?></p><?php endif; ?>
								
								<?php if($item['content']['link']): ?>
								<p><a href="<?php echo $item['content']['link']['url']; ?>" target="outside" class="uk-text-link"><?php echo $item['content']['link']['title']; ?></a></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				<?php endif; ?>
					
					
				<?php if(get_sub_field('sub_sections') AND get_sub_field('type')=='Sub Sections'): ?>
				<?php foreach(get_sub_field('sub_sections') as $j => $item): ?>
				<div id="tab-<?php echo $i; ?>-sub-<?php echo $j; ?>" class="sub-tab" <?php if($j>0): echo 'style="display:none;"'; endif; ?>>
					<h2 class="uk-text-center uk-text-primary"><?php echo $item['title']; ?></h2>
					
					<?php echo $item['text']; ?>
					
					<?php if($item['people'] AND $item['type']=='Default'): ?>
					<div class="uk-child-width-1-4@xl uk-child-width-1-3@m uk-child-width-1-2@s uk-flex-center" uk-grid>
						<?php foreach($item['people'] as $people): ?>
						<div>
							<div class="uk-cover-container uk-background-muted uk-transition-toggle" tabindex="0">
								<canvas width="400" height="550"></canvas>
								<?php if(get_field('photo', $people)): ?>
								<img src="<?php echo get_field('photo', $people)['url']; ?>" alt="" uk-cover />
								<?php else: ?>
								<div class="uk-position-center font8 w800 uk-text-uppercase">Photo Coming Soon</div>
								<?php endif; ?>
								
								<div class="uk-position-cover uk-overlay-primary uk-transition-fade"></div>
								
								<div class="uk-position-center">
					                <span class="uk-transition-fade uk-text-contrast" uk-icon="icon: user; ratio: 2"></span>
					            </div>
	            
								<a href="<?php echo get_permalink($people); ?>" class="uk-position-cover"></a>
							</div>
							
							<h3 class="uk-text-primary title small uk-margin-small-top"><?php echo get_field('name', $people); ?></h3>
							<div class="uk-text-italic uk-margin-small-bottom"><?php echo get_field('title', $people); ?></div>
	
							<?php if(get_field('email', $people)): ?>
							<div><span class="uk-text-secondary" uk-icon="icon: mail"></span> &nbsp; <a href="mailto:<?php echo get_field('email', $people); ?>" class="uk-link-reset"><?php echo get_field('email', $people); ?></a></div>
							<?php endif; ?>
								
							<?php if(get_field('phone', $people)): ?>
							<div><span class="uk-text-secondary" uk-icon="icon: receiver"></span> &nbsp; <a href="tel:<?php echo get_field('phone', $people); ?>" class="uk-link-reset"><?php echo get_field('phone', $people); ?></a></div>
							<?php  endif; ?>
							
							<?php if(get_field('office_location', $people)): ?>
							<div><span class="uk-text-secondary" uk-icon="icon: location"></span> &nbsp; <?php echo get_field('office_location', $people); ?></div>
							<?php  endif; ?>
							
							<?php if(get_field('website', $people)): ?><div><span class="uk-text-secondary" uk-icon="world"></span> &nbsp; <a href="<?php echo get_field('website', $people); ?>" class="uk-link-reset" target="outside">Website</a></div><?php endif; ?>
						
							<?php if(get_field('cv', $people)): ?><div><span class="uk-text-secondary" uk-icon="file-pdf"></span> &nbsp; <a href="<?php echo get_field('cv', $people)['url']; ?>" class="uk-link-reset" target="outside">Download CV</a></div><?php endif; ?>
						</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					
					
					<?php if($item['list'] AND $item['type']=='List'): foreach($item['list'] as $item): ?>
					<div class="uk-margin-large-bottom uk-width-4-5@m uk-align-center">
						<div class="uk-flex-middle uk-flex-center" uk-grid>
							<?php if($item['image']): ?>
							<div class="uk-width-1-3@m">
								<div class="uk-cover-container">
									<canvas width="400" height="375"></canvas>
									<img src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
								</div>
							</div>
							<?php endif; ?>
							
							<div class="uk-width-2-3@m">
								<h2 class="uk-text-secondary uk-text-capitalize uk-margin-remove-bottom"><?php echo $item['content']['name']; ?></h2>
								<div class="uk-text-italic"><?php echo $item['content']['title']; ?></div>
								
								<?php if($item['content']['text']): ?><p><?php echo $item['content']['text']; ?></p><?php endif; ?>
								
								<?php if($item['content']['link']): ?>
								<p><a href="<?php echo $item['content']['link']['url']; ?>" target="outside" class="uk-text-link"><?php echo $item['content']['link']['title']; ?></a></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<?php endforeach; endif; ?>
				</div>
				<?php endforeach; ?>
				<?php endif; ?>
				
				
			</li>
			<?php $i++; endwhile; ?>
			
		</ul>
	</div>
</div>

<script>
jQuery(document).ready(function($) {
    $('.dropdown-link').click(function(e) {
        e.preventDefault();
        var tabValue = $(this).data('value');
        var subSectionId = $(this).attr('href');
        
        UIkit.switcher('#js-tab-switcher').show(tabValue);
        $('#tab-' + tabValue + ' .sub-tab').hide();
        $(subSectionId).show();
        
    });
});
    
// Function to handle click event of UIKIT switcher links
function handleSwitcherClick(event) {
    var selectedValue = event.target.getAttribute('data-value');
    sessionStorage.setItem('selectedSwitcherValue', selectedValue);
    console.log(selectedValue);
}

// Retrieve selected value from sessionStorage and set UIKIT switcher
function setSelectedSwitcherValue() {
    var selectedValue = sessionStorage.getItem('selectedSwitcherValue');
    if (selectedValue) {
        var switcherElement = document.getElementById('js-tab-switcher');
        UIkit.switcher(switcherElement).show(selectedValue);
    }
}

// Add event listener to UIKIT switcher links for click event
document.addEventListener('DOMContentLoaded', function() {
    var switcherLinks = document.querySelectorAll('#js-tab-switcher li a');
    switcherLinks.forEach(function(link) {
        link.addEventListener('click', handleSwitcherClick);
    });

    // Set selected value on page load
    setSelectedSwitcherValue();
    
    var selectedValue = sessionStorage.getItem('selectedSwitcherValue');
    //console.log(selectedValue);
});
</script>
<?php endif; ?>