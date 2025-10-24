</php
add_action('woocommerce_after_add_to_cart_form', function () {
  if ( ! wc_coupons_enabled() ) return;

  global $product; if ( ! $product ) return;

  $q = new WP_Query([
    'post_type'      => 'shop_coupon',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'fields'         => 'ids'
  ]);
  if ( empty($q->posts) ) return;

  $now     = current_time('timestamp');
  $pid     = $product->get_id();
  $cat_ids = wp_get_post_terms($pid, 'product_cat', ['fields'=>'ids']);
  $price   = (float) wc_get_price_to_display($product);
  $list    = [];

  foreach ($q->posts as $cid) {
    $c = new WC_Coupon($cid);

    // Hạn và lượt
    $exp   = $c->get_date_expires();
    $limit = $c->get_usage_limit();
    if ( $exp && $exp->getTimestamp() < $now ) continue;
    if ( $limit && $c->get_usage_count() >= $limit ) continue;

    // Include / Exclude sản phẩm & danh mục
    $in_products = $c->get_product_ids();
    $ex_products = $c->get_excluded_product_ids();
    $in_terms    = $c->get_product_categories();
    $ex_terms    = $c->get_excluded_product_categories();

    if ( !empty($in_products) && !in_array($pid, $in_products, true) ) continue;
    if ( !empty($in_terms)    && count(array_intersect($cat_ids, $in_terms)) === 0 ) continue;
    if ( in_array($pid, $ex_products, true) ) continue;
    if ( !empty($ex_terms)    && count(array_intersect($cat_ids, $ex_terms)) > 0 ) continue;

    // Không áp cho sale
    if ( $c->get_exclude_sale_items() && $product->is_on_sale() ) continue;

    // Min/Max spend (tạm check theo giá SP)
    if ( $c->get_minimum_amount() && $price < $c->get_minimum_amount() ) continue;
    if ( $c->get_maximum_amount() && $price > $c->get_maximum_amount() ) continue;

    $list[] = $c;
  }

  if ( empty($list) ) return;

  echo '<div class="blv-coupons" style="margin:14px 0 18px;padding:12px 14px;background:#fff7f0;border:1px solid #ffd8b5;border-radius:8px">';
  echo '<strong>🎁 Mã khuyến mãi áp dụng:</strong><ul style="list-style:none;margin:6px 0 0;padding:0">';
  foreach ($list as $c) {
    $code = esc_html($c->get_code());
    $amt  = $c->get_amount();
    $lbl  = $c->get_discount_type()==='percent' ? $amt.'%' : wc_price($amt);
    echo '<li style="margin:6px 0"><code>'.$code.'</code> '.$lbl.'</li>';
  }
  echo '</ul></div>';
});