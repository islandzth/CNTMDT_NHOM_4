<?php


/*
Tạo một trang so sánh sản phẩm
logic
lấy ra các thôn số sản phẩm và hiện thị trên cùng 1 trang để khách tiện so sánh
*/

if (!defined('ABSPATH')) { exit; }

if (!function_exists('snippet_compare_button_render')) {
    function snippet_compare_button_render() {
        if (!is_product()) { return; }
        global $product; if (!$product instanceof WC_Product) { return; }
        echo '<button id="open-compare-popup" type="button" style="margin-top:10px;background:#007cba;color:#fff;border:none;padding:10px 16px;border-radius:4px;cursor:pointer;">So sánh</button>';
    }
    add_action('woocommerce_single_product_summary', 'snippet_compare_button_render', 35);
}

if (!function_exists('snippet_compare_popup_render')) {
    function snippet_compare_popup_render() {
        if (!is_product()) { return; }
        global $product; if (!$product instanceof WC_Product) { return; }

        $current_id = $product->get_id();
        $cat_slugs = wp_get_post_terms($current_id, 'product_cat', array('fields' => 'slugs'));

        $query_args = array(
            'post_type'      => 'product',
            'posts_per_page' => 300,
            'post_status'    => array('publish'),
            'post__not_in'   => array($current_id),
            'orderby'        => 'title',
            'order'          => 'ASC',
        );
        if (!empty($cat_slugs)) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $cat_slugs,
                    'operator' => 'IN',
                ),
            );
        }
        $products = get_posts($query_args);

        $compare_page_url = home_url('/');
        $page_q = new WP_Query(array('post_type' => 'page', 'posts_per_page' => 1, 's' => '[bike_compare]'));
        if ($page_q->have_posts()) { $page_q->the_post(); $compare_page_url = get_permalink(get_the_ID()); wp_reset_postdata(); }
        elseif ($p = get_page_by_path('so-sanh-xe-dap')) { $compare_page_url = get_permalink($p->ID); }
        ?>
        <div id="compare-popup-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9998;"></div>
        <div id="compare-popup" style="display:none;position:fixed;left:50%;top:50%;transform:translate(-50%,-50%);width:90%;max-width:900px;background:#fff;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,.25);z-index:9999;">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #eee;">
                <strong>Chọn thêm sản phẩm để so sánh (tối đa 3)</strong>
                <button id="close-compare-popup" type="button" style="background:transparent;border:none;font-size:20px;cursor:pointer;">×</button>
            </div>
            <div style="padding:12px 16px;">
                <div style="margin-bottom:10px;display:flex;gap:8px;align-items:center;">
                    <input id="compare-search" type="text" placeholder="Tìm sản phẩm..." style="flex:1;padding:8px 10px;border:1px solid #ddd;border-radius:6px;">
                    <span style="color:#666;font-size:13px;">Đang chọn <span id="compare-count">0</span>/3</span>
                </div>
                <div id="compare-list" style="max-height:360px;overflow:auto;border:1px solid #eee;border-radius:6px;">
                    <?php foreach ($products as $p): $img = get_the_post_thumbnail($p->ID, 'thumbnail', array('style'=>'width:40px;height:40px;object-fit:contain;background:#fff;border:1px solid #eee;border-radius:4px;')); ?>
                        <label class="cmp-item" data-title="<?php echo esc_attr(mb_strtolower($p->post_title)); ?>" style="display:flex;gap:10px;align-items:center;padding:8px 10px;border-bottom:1px solid #f5f5f5;">
                            <input type="checkbox" value="<?php echo esc_attr($p->ID); ?>" style="margin:0;">
                            <span><?php echo $img ?: ''; ?></span>
                            <span style="flex:1;">&nbsp;<?php echo esc_html($p->post_title); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                    <button id="compare-cancel" type="button" style="background:#9aa0a6;color:#fff;border:none;padding:10px 16px;border-radius:4px;cursor:pointer;">Hủy</button>
                    <button id="compare-go" type="button" style="background:#007cba;color:#fff;border:none;padding:10px 16px;border-radius:4px;cursor:pointer;">So sánh ngay</button>
                </div>
            </div>
        </div>
        <script>
        jQuery(function($){
            const maxSel = 3;
            const currentId = <?php echo (int)$current_id; ?>;
            const comparePage = <?php echo json_encode(esc_url_raw($compare_page_url)); ?>;
            function openPopup(){ $('#compare-popup, #compare-popup-overlay').fadeIn(120); updateCount(); }
            function closePopup(){ $('#compare-popup, #compare-popup-overlay').fadeOut(120); }
            function updateCount(){ const c = $('#compare-list input:checked').length; $('#compare-count').text(c); if(c>maxSel){ $('#compare-list input:checked').last().prop('checked', false); $('#compare-count').text(maxSel); } }
            $('#open-compare-popup').on('click', openPopup);
            $('#close-compare-popup, #compare-cancel, #compare-popup-overlay').on('click', closePopup);
            $('#compare-list').on('change','input[type=checkbox]', updateCount);
            $('#compare-search').on('input', function(){ const q = $(this).val().toString().trim().toLowerCase(); $('.cmp-item').each(function(){ const ok = !q || $(this).data('title').includes(q); $(this).toggle(ok); }); });
            $('#compare-go').on('click', function(){
                const ids = [currentId];
                $('#compare-list input:checked').each(function(){ if(ids.length<4){ ids.push(parseInt($(this).val(),10)); } });
                const url = new URL(comparePage, window.location.origin);
                url.searchParams.set('compare_ids', ids.join(','));
                window.location.href = url.toString();
            });
        });
        </script>
        <?php
    }
    add_action('wp_footer', 'snippet_compare_popup_render', 99);
}


