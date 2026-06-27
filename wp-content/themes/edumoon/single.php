<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package edumoon
 */

get_header();
edumoon_single_banner();

?>

<!-- START Blog Grid -->
<section class="blog-details section-padding">			
	<div class="container">	
		<div class="row">
			<div class="col-xl-8 col-lg-8 col-md-12 col-12 wow fadeIn">
			<?php
			
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'single' );

					the_post_navigation(
						array(
							'prev_text' => 'Preview Posts' ,
							'next_text' => 'Next Post' ,
						)
					);

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile; // End of the loop.
			
			?>				
			
			</div><!-- END Col -->	
			
			<div class="col-xl-4 col-lg-4 col-12 sidebar">
				<?php get_sidebar();?>
			</div><!-- End Col -->			
		</div>
	</div>			
</section>
<!-- END Blog Details -->
						

<?php

get_footer();
