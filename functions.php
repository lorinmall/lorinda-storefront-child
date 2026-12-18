<?php
/**
 * Lorinda Ama Storefront Child Theme functions.
 */

add_action( 'wp_enqueue_scripts', 'lorinda_ama_enqueue_styles', 20 );
function lorinda_ama_enqueue_styles() {
    wp_enqueue_style(
        'lorinda-ama-child-style',
        get_stylesheet_uri(),
        array( 'storefront-style' ),
        wp_get_theme()->get( 'Version' )
    );
}

/**
 * Add a mobile bottom navigation bar.
 * Links use standard WooCommerce pages where available.
 */
add_action( 'wp_footer', 'lorinda_ama_mobile_bottom_navigation', 30 );
function lorinda_ama_mobile_bottom_navigation() {
    if ( is_admin() ) {
        return;
    }

    $shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
    $cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
    $account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
    ?>
    <nav class="la-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile store navigation', 'lorinda-storefront-child' ); ?>">
        <a href="<?php echo esc_url( $shop_url ); ?>"><span aria-hidden="true">⌂</span><small><?php esc_html_e( 'Shop', 'lorinda-storefront-child' ); ?></small></a>
        <a href="<?php echo esc_url( $shop_url ); ?>"><span aria-hidden="true">♡</span><small><?php esc_html_e( 'Wishlist', 'lorinda-storefront-child' ); ?></small></a>
        <a href="<?php echo esc_url( $cart_url ); ?>"><span aria-hidden="true">🛒</span><small><?php esc_html_e( 'Cart', 'lorinda-storefront-child' ); ?></small></a>
        <a href="<?php echo esc_url( $account_url ); ?>"><span aria-hidden="true">♙</span><small><?php esc_html_e( 'Account', 'lorinda-storefront-child' ); ?></small></a>
    </nav>
    <?php
}
