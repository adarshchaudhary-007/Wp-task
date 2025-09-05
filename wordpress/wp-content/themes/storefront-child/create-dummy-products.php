<?php
/**
 * Dummy Product Generator for WooCommerce
 * 
 * Creates sample products for testing WooCommerce functionality.
 * Run once via admin panel to populate store with demo data.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate dummy WooCommerce products with sample data
 * Prevents duplicate creation by checking existing products
 */
function create_dummy_woocommerce_products() {
    if (!function_exists('wc_get_product_object_type')) {
        return 0; // WooCommerce not active
    }
    
    $products_created = 0;
    $products = [
        ['name' => 'Premium Cotton T-Shirt', 'price' => 29.99, 'sale_price' => 24.99, 'category' => 'Clothing', 'tags' => ['cotton', 't-shirt', 'organic']],
        ['name' => 'Wireless Bluetooth Headphones', 'price' => 149.99, 'sale_price' => 129.99, 'category' => 'Electronics', 'tags' => ['wireless', 'bluetooth', 'audio']],
        ['name' => 'Leather Crossbody Bag', 'price' => 89.99, 'sale_price' => 79.99, 'category' => 'Accessories', 'tags' => ['leather', 'bag', 'crossbody']],
        ['name' => 'Ceramic Coffee Mug Set', 'price' => 34.99, 'sale_price' => 29.99, 'category' => 'Home & Kitchen', 'tags' => ['ceramic', 'mugs', 'coffee']],
        ['name' => 'Organic Green Tea', 'price' => 19.99, 'sale_price' => 16.99, 'category' => 'Food & Beverage', 'tags' => ['green tea', 'organic', 'healthy']],
        ['name' => 'Stainless Steel Water Bottle', 'price' => 39.99, 'sale_price' => 34.99, 'category' => 'Sports & Outdoors', 'tags' => ['water bottle', 'stainless steel', 'eco-friendly']],
        ['name' => 'Minimalist Desk Lamp', 'price' => 59.99, 'sale_price' => 49.99, 'category' => 'Home & Kitchen', 'tags' => ['desk lamp', 'LED', 'minimalist']],
        ['name' => 'Yoga Mat Premium', 'price' => 49.99, 'sale_price' => 42.99, 'category' => 'Sports & Outdoors', 'tags' => ['yoga mat', 'non-slip', 'eco-friendly']],
        ['name' => 'Wireless Charging Pad', 'price' => 44.99, 'sale_price' => 37.99, 'category' => 'Electronics', 'tags' => ['wireless charging', 'Qi', 'fast charging']],
        ['name' => 'Canvas Tote Bag', 'price' => 24.99, 'sale_price' => 19.99, 'category' => 'Accessories', 'tags' => ['tote bag', 'canvas', 'eco-friendly']],
        ['name' => 'Aromatherapy Essential Oils Set', 'price' => 54.99, 'sale_price' => 47.99, 'category' => 'Health & Beauty', 'tags' => ['essential oils', 'aromatherapy', 'natural']],
        ['name' => 'Smartphone Tripod Stand', 'price' => 32.99, 'sale_price' => 27.99, 'category' => 'Electronics', 'tags' => ['tripod', 'smartphone', 'photography']],
        ['name' => 'Bamboo Cutting Board Set', 'price' => 29.99, 'sale_price' => 24.99, 'category' => 'Home & Kitchen', 'tags' => ['cutting board', 'bamboo', 'eco-friendly']],
        ['name' => 'Running Shoes', 'price' => 79.99, 'sale_price' => 69.99, 'category' => 'Sports & Outdoors', 'tags' => ['running shoes', 'athletic', 'breathable']],
        ['name' => 'Cotton Bath Towel Set', 'price' => 49.99, 'sale_price' => 39.99, 'category' => 'Home & Kitchen', 'tags' => ['bath towels', 'cotton', 'soft']]
    ];
    
    foreach ($products as $data) {
        if (get_page_by_title($data['name'], OBJECT, 'product')) {
            continue;
        }

        $product = new WC_Product_Simple();
        $product->set_props([
            'name'              => $data['name'],
            'description'       => 'High-quality product with excellent features and value.',
            'short_description' => 'Premium quality product.',
            'regular_price'     => $data['price'],
            'sale_price'        => $data['sale_price'] ?: null,
            'status'            => 'publish',
            'catalog_visibility'=> 'visible',
            'stock_status'      => 'instock',
            'manage_stock'      => true,
            'stock_quantity'    => 100,
            'sold_individually' => false
        ]);

        $product_id = $product->save();

        if ($data['category']) {
            $term = term_exists($data['category'], 'product_cat') ?: wp_insert_term($data['category'], 'product_cat');
            if (!is_wp_error($term)) {
                wp_set_object_terms($product_id, $term['term_id'], 'product_cat');
            }
        }

        if ($data['tags']) {
            wp_set_object_terms($product_id, $data['tags'], 'product_tag');
        }

        $products_created++;
    }
    
    // Set a flag to indicate products have been created
    update_option('dummy_products_created', 'yes');
}

/**
 * Add an admin notice to run the script
 */
function dummy_products_admin_notice() {
    // Check if products have already been created
    if (get_option('dummy_products_created') === 'yes') {
        return;
    }
    
    ?>
    <div class="notice notice-info">
        <p><?php _e('Click the button below to create 15 dummy WooCommerce products.', 'storefront-child'); ?></p>
        <p>
            <a href="<?php echo esc_url(add_query_arg('create_dummy_products', 'yes')); ?>" class="button button-primary">
                <?php _e('Create Dummy Products', 'storefront-child'); ?>
            </a>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'dummy_products_admin_notice');

/**
 * Handle the creation of dummy products
 */
function handle_dummy_products_creation() {
    if (isset($_GET['create_dummy_products']) && $_GET['create_dummy_products'] === 'yes') {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-error">
                    <p><?php _e('WooCommerce must be installed and activated to create dummy products.', 'storefront-child'); ?></p>
                </div>
                <?php
            });
            return;
        }
        
        // Create the products
        create_dummy_woocommerce_products();
        
        // Redirect to remove the query string
        wp_redirect(remove_query_arg('create_dummy_products'));
        exit;
    }
}
add_action('admin_init', 'handle_dummy_products_creation');