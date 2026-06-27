<?php
/**
Template Name: Page Builder Template
 */

get_header();

$edumoon_rev_alias =  get_post_meta(get_the_ID(),'_edumoon_rev_slider_alias',true); 

if($edumoon_rev_alias){
 if (class_exists('RevSlider')) putRevSlider($edumoon_rev_alias);
}

$edumoon_hide_banner = get_post_meta(get_the_ID(), '_edumoon_hide_banner', true);

if($edumoon_hide_banner == true){
	
}else{
	edumoon_single_banner();
}
?>

<div class="page-builder-template">
	<?php
	while ( have_posts() ) :
		the_post();

		the_content();

	endwhile; // End of the loop. ?>
						
</div>

<?php

get_footer();