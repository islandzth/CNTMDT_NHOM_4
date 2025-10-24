<?php
/**
 * sản phẩm lieen ket sẽ được hiện thị một dòng chữ là sản phẩm liên kết trang chủ và trang chi tiet
 * mục đích tránh để kh nhầm lan
 */
add_action('wp_head', function(){ ?>
  <style>
    .ast-on-card-button.ast-onsale-card.ast-affiliate-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 9;
    }
    .woocommerce ul.products li.product {
      position: relative;
    }
    .single-product div.product {
      position: relative;
    }
  </style>
<?php });

/* Ẩn "Giảm giá!" với sản phẩm liên kết */
add_filter('woocommerce_sale_flash', function($html, $post, $product){
    if ($product instanceof WC_Product && $product->is_type('external')) {
        return ''; // không hiển thị Giảm giá!
    }
    return $html;
}, 10, 3);

/* === 1. Hiển thị badge trong LOOP (Shop, Category, Trang chủ, Flash Sale) === */
function sv_affiliate_badge_loop() {
    global $product;
    if ($product instanceof WC_Product && $product->is_type('external')) {
        echo '<span class="ast-on-card-button ast-onsale-card ast-affiliate-badge">Sản phẩm liên kết</span>';
    }
}

add_action('woocommerce_before_shop_loop_item_title', 'sv_affiliate_badge_loop', 9);
add_action('woocommerce_before_shop_loop_item', 'sv_affiliate_badge_loop', 9);
add_action('woocommerce_before_template_part', function($template_name, $template_path, $located, $args){
    if (strpos($template_name, 'content-product') !== false) sv_affiliate_badge_loop();
}, 10, 4);

function sv_affiliate_badge_single() {
    global $product;
    if ($product instanceof WC_Product && $product->is_type('external')) {
        echo '<span class="ast-on-card-button ast-onsale-card ast-affiliate-badge">Sản phẩm liên kết</span>';
    }
}
add_action('woocommerce_before_single_product_summary', 'sv_affiliate_badge_single', 5);
