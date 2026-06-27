<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumoon
 */

get_header();
edumoon_single_banner();

?>

<!-- Start Blog -->
<section class="blog section-padding">
	<div class="container">
		<div class="row">
			<div class="col-xl-8 col-lg-8 col-md-12 col-12 wow fadeIn">
							
			<?php
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'page' );
					
					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile; // End of the loop.
			?>		

			</div><!-- End Col -->

			<div class="col-xl-4 col-lg-4 col-12 sidebar">
				<?php get_sidebar();?>								
			</div><!-- End Col -->
		</div>
	</div>
</section>
<!-- End Blog -->


<?php
get_footer();
