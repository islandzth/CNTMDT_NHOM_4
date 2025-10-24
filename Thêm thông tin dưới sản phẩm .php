<?php
// Thêm thông báo ngay sau tên sản phẩm trên trang single product
add_action('woocommerce_single_product_summary', 'blv_add_text_after_title', 6);

function blv_add_text_after_title() {
    echo '<div class="woocommerce-message">Trải nghiệm trực tiếp tại cửa hàng</div>';
}
