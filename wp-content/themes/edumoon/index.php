<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumoon
 */

get_header();
edumoon_blog_banner();

?>

<!-- Start Blog -->
<section class="blog section-padding">
	<div class="container">
		<div class="row">
			<div class="col-xl-8 col-lg-8 col-md-12 col-12 wow fadeIn">
							
				<?php
				
				if ( have_posts() ) :
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();

						/*
						 * Include the Post-Type-specific template for the content.
						 * If you want to override this in a child theme, then include a file
						 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
						 */
						get_template_part( 'template-parts/content', get_post_type() );

					endwhile; ?>

					<div class="post_pagination text-center fix">							

						<?php the_posts_pagination( array(
							'mid_size'  => 2,
							'prev_text' => '<i class="fa-solid fa-arrow-left-long"></i>',
							'next_text' => '<i class="fa-solid fa-arrow-right-long"></i>',
						) ); ?>
														
					</div><!-- End post-pagination -->	
				<?php
				else :

					get_template_part( 'template-parts/content', 'none' );

				endif;
				
				?>		

			</div><!-- End Col -->

			<div class="col-xl-4 col-lg-4 col-12 sidebar">
				<?php get_sidebar();?>								
			</div><!-- End Col -->
		</div>
	</div>
</section>
<!-- End Blog -->
		
<?php get_footer();
