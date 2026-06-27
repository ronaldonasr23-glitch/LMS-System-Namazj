<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumoon
 */
$edumoon_categories_list = get_the_category_list( esc_html__( '  ', 'edumoon' ) );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="blog-item">
		<?php if(has_post_thumbnail()): ?>
		<div class="blog-image">
			<?php the_post_thumbnail('edumoon_blog_img');?>	
		</div>	
		<?php endif; ?>
		
		<div class="blog-content">
			<div class="bmeta">
				<span>
					<i class="bx bx-time-five"></i> <?php echo get_the_time('M d, Y');?>
				</span>	

				<span class="bcat">
					<?php echo edumoon_wp_kses($edumoon_categories_list);?> 
				</span>
			</div>
			
			<?php
				the_title(
				  sprintf( '<h3 class="post-title"><a href="%s" rel="bookmark">', esc_attr( esc_url( get_permalink() ) ) ),
				  '</a></h3>'
				);
			?>
			<p><?php the_excerpt();?></p>
			<a href="<?php the_permalink();?>" class="bbtn"><?php esc_html_e('Explore More' , 'edumoon');?></a>
			<?php
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'edumoon' ),
						'after'  => '</div>',
					)
				);
			?>
		</div>
	</div>	
</article>