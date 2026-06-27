<?php function edumoon_mini_cart(){ 
	$edumon_product_count = WC()->cart->cart_contents_count;
	
?>
	<div id="mini_cart" class="min_cart_wrapper">
		<div class="cart_drawer">
			<div class="cart_top">
				<a href="#" class="cart_close"><i class='bx bx-x'></i></a>
				<h3 class="title"><?php esc_html_e('Courses List' , 'edumoon');?></h3>
				<span class="cart_number">
					<?php echo esc_html($edumon_product_count); ?>
				</span>
			</div>
			
			<?php woocommerce_mini_cart();?>												
		</div>
	</div>
	
<?php } 


function edumoon_header_add_to_cart_fragment($fragments) {

    ob_start();

    ?>
        <span class="pnumber">
            <?php echo sprintf('%d', WC()->cart->cart_contents_count); ?>
        </span>

    <?php

    $fragments['#navigation .pnumber'] = ob_get_clean();

    return $fragments;
}

add_filter('woocommerce_add_to_cart_fragments', 'edumoon_header_add_to_cart_fragment');