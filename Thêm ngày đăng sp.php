<?php
// Hiển thị ngày đăng của sản phẩm trên trang chi tiết sản phẩm
add_action( 'woocommerce_single_product_summary', 'show_product_published_date', 25 );

function show_product_published_date() {
    if ( ! is_product() ) {
        return;
    }

    global $post;
    $date = get_the_date( 'd/m/Y', $post->ID ); // định dạng: 07/10/2025

    echo '<p class="product-published-date" style="margin-top:10px; font-size:14px; color:#555;">
            <strong>Ngày đăng:</strong> ' . esc_html( $date ) . '
          </p>';
}