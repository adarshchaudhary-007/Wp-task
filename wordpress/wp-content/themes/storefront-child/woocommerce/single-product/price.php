<?php
/**
 * Single Product Price - Storefront Child
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

?>
<div class="custom-price-wrapper">
    <h4 class="price-label"><?php esc_html_e( 'Your Price:', 'storefront-child' ); ?></h4>
    <p class="price"><?php echo $product->get_price_html(); ?></p>
    
    <?php if ( $product->is_on_sale() ) : ?>
        <p class="savings-text">
            <?php
            $regular = $product->get_regular_price();
            $sale = $product->get_sale_price();
            if ( $regular && $sale ) {
                $savings = $regular - $sale;
                $percent = round( ( $savings / $regular ) * 100 );
                echo sprintf( esc_html__( 'You save: %s (%d%%)', 'storefront-child' ), 
                    wc_price( $savings ), $percent
                );
            }
            ?>
        </p>
    <?php endif; ?>
</div>