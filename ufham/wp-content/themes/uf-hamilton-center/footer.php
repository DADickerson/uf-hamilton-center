<?php if(get_field('call_to_action', 'options')['image']): ?>
<!-- Call to Action
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-contrast uk-position-relative"  style="background-image:url('<?php echo get_field('call_to_action', 'options')['image']['url']; ?>');">
	<div class="uk-position-cover overlay"></div>
	
	<div class="uk-container uk-position-relative uk-text-center">
		<?php if(get_field('call_to_action', 'options')['title']): ?>
        <h2 class="uk-text-center uk-text-contrast uk-h1 title" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('call_to_action', 'option')['title']; ?></h2>
        <?php endif; ?>
        <?php if(get_field('call_to_action', 'options')['text']): ?>
		<p class="uk-width-1-2@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000"><?php echo get_field('call_to_action', 'option')['text']; ?></p>
        <?php endif; ?>
        <?php 
        $link = get_field('call_to_action', 'options')['button'];
        if( $link ): 
            $link_url = $link['url'];
            $link_title = $link['title'];
            $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
            <p uk-scrollspy="cls: uk-animation-fade; delay: 1200"><a class="uk-button uk-button-secondary" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></p>
        <?php endif; ?>
	</div>
</div>
<?php endif; ?>

<!-- Footer
================================================== -->
<div class="footer uk-section uk-section-primary uk-section-small">
    <div class="uk-container-alt uk-position-relative">

        <div class="uk-flex-middle" uk-grid>
            <div class="uk-width-1-4@m uk-text-center">
                <?php if(get_field('footer', 'options')['logo']): ?>
                <a href="https://www.ufl.edu/" target="outside"><img src="<?php echo get_field('footer', 'options')['logo']['url']; ?>" width="175" alt="University of Florida" /></a>
                <?php endif; ?>
                
                <?php if(get_field('footer', 'options')['social_media']): ?>
                <div class="uk-child-width-auto uk-grid-small uk-flex-center uk-flex-middle uk-margin-top" uk-grid>
                    <?php foreach(get_field('footer', 'options')['social_media'] as $item): ?>
				    <div><a href="<?php echo $item['link']; ?>" class="uk-icon-button" uk-icon="<?php echo $item['icon']; ?>" target="outside"></a></div>
                    <?php endforeach; ?>
				</div>
                <?php endif; ?>
            </div>
            
            <div class="uk-width-expand@m">
                <div class="uk-child-width-expand@m uk-child-width-1-2@s uk-text-left@m uk-text-center" uk-grid>
                    <?php
                    $columns = get_field('footer', 'options')['columns'];
                    if( $columns ):
                        foreach( $columns as $column ):
                    ?>
                    <div>
                        <?php if( $column['acf_fc_layout'] == 'links' ): ?>
                        <ul class="uk-list uk-list-collapse uk-text-uppercase">
                            <li class="uk-text-contrast"><strong><?php echo $column['title']; ?></strong></li>
                            <?php if($column['links']): foreach($column['links'] as $item): ?>
                                    <?php 
                                    $link = $item['link'];
                                    if( $link ): 
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <li><a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></li>
                                    <?php endif; ?>
                            <?php endforeach; endif; ?>
                        </ul>
                
                        <?php  elseif( $column['acf_fc_layout'] == 'text' ): ?>
                        <div class="uk-text-contrast">
                            <?php echo $column['text']; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                    
                    
                </div>
            </div>
        </div>
                    
    </div>
</div>

<div id="offcanvas-overlay" uk-offcanvas="overlay: true">
    <div class="uk-offcanvas-bar uk-flex uk-flex-column" style="background: #059;">

        <button class="uk-offcanvas-close" type="button" uk-close></button>

        <ul class="uk-nav uk-nav-primary uk-nav-center uk-margin-auto-vertical">
            <?php mobile_nav(); ?>
        </ul>
        
    </div>
</div>

<?php wp_footer(); ?>


</body>
</html>