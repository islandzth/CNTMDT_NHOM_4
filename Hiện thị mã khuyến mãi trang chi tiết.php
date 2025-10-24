
<?php
/*
Điều kiện hiện thị mã
-còn hạn
-phải là sản phẩm đc add mã km
*/

if (!defined('ABSPATH')) {
    exit;
}

add_action('woocommerce_cart_actions', function() {
    if (is_cart()) {
        // Get all available coupons
        $coupons = get_posts(array(
            'post_type' => 'shop_coupon',
            'post_status' => 'publish',
            'numberposts' => -1,
            'meta_query' => array(
                array(
                    'key' => 'discount_type',
                    'compare' => 'EXISTS'
                )
            )
        ));
        
        if (!empty($coupons)) {
            ?>
            <div class="coupon-display-section" style="
                margin: 10px 0;
                text-align: left !important;
                padding-left: 0 !important;
                margin-left: 0 !important;
                width: 100% !important;
                display: block !important;
                float: left !important;
                clear: both !important;
            ">
                <div style="
                    font-weight: 500;
                    color: #333;
                    font-size: 14px;
                    text-align: left !important;
                    margin-left: 0 !important;
                    padding-left: 0 !important;
                    width: 100% !important;
                    display: block !important;
                    float: left !important;
                ">
                    Mã khuyến mãi áp dụng:
                    <?php foreach ($coupons as $coupon): 
                        $coupon_obj = new WC_Coupon($coupon->post_title);
                        $discount_type = $coupon_obj->get_discount_type();
                        $amount = $coupon_obj->get_amount();
                        $description = $coupon->post_content;
                        $excerpt = $coupon->post_excerpt;
                        
                        // Try different ways to get description
                        if (empty($description)) {
                            $description = $excerpt;
                        }
                        if (empty($description)) {
                            $description = get_post_meta($coupon->ID, 'description', true);
                        }
                        
                        // Format display text based on discount type
                        if ($discount_type === 'percent') {
                            $display_text = $coupon->post_title . ' ' . $amount . '%';
                        } else {
                            $display_text = $coupon->post_title . ' ' . wc_price($amount);
                        }
                    ?>
                        <div style="
                            margin: 5px 0;
                            display: block !important;
                            width: 100% !important;
                            clear: both !important;
                        ">
                            <span class="coupon-code" data-coupon="<?php echo esc_attr($coupon->post_title); ?>" style="
                                font-weight: bold;
                                color: #d32f2f;
                                cursor: pointer;
                                background: #f8f8f8;
                                padding: 2px 6px;
                                border-radius: 3px;
                                border: 1px solid #ddd;
                                transition: all 0.3s ease;
                                display: inline-block !important;
                                width: auto !important;
                                margin-right: 10px;
                            "><?php echo esc_html($display_text); ?></span>
                            <?php if (!empty($description)): ?>
                                <span style="
                                    color: #666;
                                    font-size: 12px;
                                    font-style: italic;
                                "><?php echo esc_html($description); ?></span>
                            <?php else: ?>
                                <span style="
                                    color: #999;
                                    font-size: 11px;
                                    font-style: italic;
                                ">(Không có mô tả)</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
        }
    }
}, 25);

add_action('wp_head', function() {
    if (is_cart()) {
        ?>
        <style>
        .coupon-display-section {
            animation: fadeInUp 0.5s ease-out;
            text-align: left !important;
            margin-left: 0 !important;
            padding-left: 0 !important;
            float: left !important;
            clear: both !important;
            width: 100% !important;
        }
        .coupon-display-section div {
            text-align: left !important;
            margin-left: 0 !important;
            padding-left: 0 !important;
            float: left !important;
            width: 100% !important;
        }
        .coupon-display-section div div {
            display: block !important;
            width: 100% !important;
            clear: both !important;
            margin: 5px 0 !important;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .coupon-display-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .coupon-content .coupon-code {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .coupon-content .coupon-code:hover {
            background: #e8e8e8 !important;
            border-color: #d32f2f !important;
            transform: scale(1.05);
        }
        </style>
        <?php
    }
});

add_action('wp_footer', function() {
    if (is_cart()) {
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Force left alignment immediately and continuously
            function forceLeftAlignment() {
                $('.coupon-display-section').css({
                    'text-align': 'left !important',
                    'margin-left': '0 !important',
                    'padding-left': '0 !important',
                    'float': 'left !important',
                    'clear': 'both !important',
                    'width': '100% !important'
                });
                $('.coupon-display-section div').css({
                    'text-align': 'left !important',
                    'margin-left': '0 !important',
                    'padding-left': '0 !important',
                    'float': 'left !important',
                    'width': 'auto !important'
                });
            }
            
            // Apply immediately
            forceLeftAlignment();
            
            // Apply after a short delay to override any other scripts
            setTimeout(forceLeftAlignment, 100);
            setTimeout(forceLeftAlignment, 500);
            setTimeout(forceLeftAlignment, 1000);
            
            // Add click to copy functionality
            $('.coupon-code').on('click', function() {
                const couponCode = $(this).data('coupon');
                const $this = $(this);
                
                // Copy to clipboard
                navigator.clipboard.writeText(couponCode).then(function() {
                    // Show success message
                    const originalText = $this.text();
                    const originalBg = $this.css('background');
                    const originalColor = $this.css('color');
                    
                    $this.text('Đã copy!');
                    $this.css({
                        'background': '#4caf50',
                        'color': '#fff',
                        'border-color': '#4caf50'
                    });
                    
                    setTimeout(() => {
                        $this.text(originalText);
                        $this.css({
                            'background': originalBg,
                            'color': originalColor,
                            'border-color': '#ddd'
                        });
                    }, 2000);
                }).catch(function(err) {
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = couponCode;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    
                    // Show success message
                    const originalText = $this.text();
                    $this.text('Đã copy!');
                    $this.css('background', '#4caf50');
                    
                    setTimeout(() => {
                        $this.text(originalText);
                        $this.css('background', '#f8f8f8');
                    }, 2000);
                });
            });
            
            // Add hover effects
            $('.coupon-code').hover(
                function() {
                    $(this).css({
                        'background': '#e8e8e8',
                        'border-color': '#d32f2f',
                        'transform': 'scale(1.05)'
                    });
                },
                function() {
                    $(this).css({
                        'background': '#f8f8f8',
                        'border-color': '#ddd',
                        'transform': 'scale(1)'
                    });
                }
            );
            
            // Also force alignment on any DOM changes
            $(document).on('DOMNodeInserted', function() {
                forceLeftAlignment();
            });
        });
        </script>
        <?php
    }
});
