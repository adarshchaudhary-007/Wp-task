<?php
/**
 * WooCommerce Product Loop Template
 * Customized for Storefront Child theme
 */
defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'storefront-child-product-card', $product ); ?>>
	<?php
	do_action( 'woocommerce_before_shop_loop_item' );
	do_action( 'woocommerce_before_shop_loop_item_title' );
	do_action( 'woocommerce_shop_loop_item_title' );
	do_action( 'woocommerce_after_shop_loop_item_title' );

	if ( $product->get_short_description() ) :
		?>
		<div class="storefront-child-product-excerpt">
			<?php echo wp_trim_words( $product->get_short_description(), 10, '...' ); ?>
		</div>
		<?php
	endif;

	do_action( 'woocommerce_after_shop_loop_item' );
	?>
</li>