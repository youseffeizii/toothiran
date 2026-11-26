<?php
/**
 * Product loop item — used by WooCommerce shortcodes/blocks. Draws the theme card.
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;
echo '<li class="ti-li">' . ti_product_card( $product ) . '</li>'; // phpcs:ignore
