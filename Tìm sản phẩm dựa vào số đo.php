<?php

/*
người dùng nhập chiều cao sẽ ra các mẫu khung phù hợp kích thước
*/

if (!defined('ABSPATH')) {
    exit;
}

// Add shortcode for height-based product finder
add_shortcode('height_product_finder', 'height_product_finder_shortcode');

function height_product_finder_shortcode($atts) {
    ob_start();
    ?>
    <div class="height-product-finder-page" style="
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    ">
        <div class="height-form-section" style="
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        ">
            <h2 style="text-align: center; color: #333; margin-bottom: 20px;">
                Tìm Xe Đạp Phù Hợp Với Chiều Cao
            </h2>
            
            <form id="height-finder-form" style="
                display: flex;
                gap: 15px;
                align-items: center;
                justify-content: center;
                flex-wrap: wrap;
                margin-bottom: 20px;
            ">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label for="user-height" style="font-weight: 500; color: #555; font-size: 16px;">
                        Chiều cao của bạn:
                    </label>
                    <input type="number" id="user-height" name="height" min="120" max="220" 
                           placeholder="Ví dụ: 170" style="
                        padding: 12px 15px;
                        border: 2px solid #ddd;
                        border-radius: 6px;
                        width: 150px;
                        font-size: 16px;
                    ">
                    <span style="color: #666;">cm</span>
                </div>
                
                <button type="submit" style="
                    background: #007cba;
                    color: white;
                    border: none;
                    padding: 12px 25px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 500;
                    font-size: 16px;
                    transition: all 0.3s ease;
                ">Tìm Xe Phù Hợp</button>
                
                <button type="button" id="clear-height-filter" style="
                    background: #6c757d;
                    color: white;
                    border: none;
                    padding: 12px 25px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 500;
                    font-size: 16px;
                    transition: all 0.3s ease;
                ">Xóa Bộ Lọc</button>
            </form>
            
            <div id="height-results" style="margin-top: 20px;"></div>
        </div>
        
        <div class="products-section" style="
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        ">
            <h3 style="color: #333; margin-bottom: 20px;">Sản Phẩm Xe Đạp</h3>
            <div id="products-container">
                <?php
                // Get bicycle products
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'slug',
                            'terms'    => array('xe-dap-dia-hinh', 'xe-dap-dua', 'bicycles'),
                            'operator' => 'IN',
                        ),
                    ),
                );
                
                $products = get_posts($args);
                
                if ($products) {
                    echo '<div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">';
                    
                    foreach ($products as $product) {
                        $product_obj = wc_get_product($product->ID);
                        $image = wp_get_attachment_image_src(get_post_thumbnail_id($product->ID), 'medium');
                        $price = $product_obj->get_price_html();
                        $attributes = $product_obj->get_attributes();
                        
                        // Get frame size from attributes or title
                        $frame_size = '';
                        foreach ($attributes as $attribute) {
                            if (strpos(strtolower($attribute->get_name()), 'size') !== false || 
                                strpos(strtolower($attribute->get_name()), 'khung') !== false) {
                                $frame_size = wc_get_product_terms($product->ID, $attribute->get_name(), array('fields' => 'names'));
                                $frame_size = implode(', ', $frame_size);
                                break;
                            }
                        }
                        
                        // Extract frame size from title if not found in attributes
                        if (empty($frame_size)) {
                            $title = strtoupper($product->post_title);
                            $sizes = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'XXXXL'];
                            foreach ($sizes as $size) {
                                if (strpos($title, $size) !== false) {
                                    $frame_size = $size;
                                    break;
                                }
                            }
                        }
                        
                        echo '<div class="product-item" data-frame-size="' . esc_attr($frame_size) . '" style="
                            border: 1px solid #ddd;
                            border-radius: 8px;
                            padding: 15px;
                            background: white;
                            transition: all 0.3s ease;
                        ">';
                        
                        if ($image) {
                            echo '<img src="' . esc_url($image[0]) . '" alt="' . esc_attr($product->post_title) . '" style="
                                width: 100%;
                                height: 200px;
                                object-fit: cover;
                                border-radius: 6px;
                                margin-bottom: 10px;
                            ">';
                        }
                        
                        echo '<h4 style="margin: 0 0 10px 0; color: #333; font-size: 16px;">' . esc_html($product->post_title) . '</h4>';
                        
                        if ($frame_size) {
                            echo '<p style="margin: 0 0 10px 0; color: #666; font-size: 14px;"><strong>Kích thước khung:</strong> ' . esc_html($frame_size) . '</p>';
                        }
                        
                        echo '<p style="margin: 0 0 15px 0; color: #007cba; font-weight: bold; font-size: 18px;">' . $price . '</p>';
                        
                        echo '<a href="' . get_permalink($product->ID) . '" style="
                            display: inline-block;
                            background: #007cba;
                            color: white;
                            padding: 8px 16px;
                            text-decoration: none;
                            border-radius: 4px;
                            font-size: 14px;
                            transition: all 0.3s ease;
                        ">Xem Chi Tiết</a>';
                        
                        echo '</div>';
                    }
                    
                    echo '</div>';
                } else {
                    echo '<p>Không tìm thấy sản phẩm xe đạp nào.</p>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <style>
    .height-product-finder-page input:focus {
        outline: none;
        border-color: #007cba;
        box-shadow: 0 0 0 3px rgba(0, 124, 186, 0.2);
    }
    
    .height-product-finder-page button:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .product-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .product-item.hidden {
        display: none !important;
    }
    
    .product-item.matched {
        border-color: #28a745;
        background: #f8fff9;
    }
    
    @media (max-width: 768px) {
        .height-product-finder-page form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .height-product-finder-page input,
        .height-product-finder-page button {
            width: 100%;
            margin-bottom: 10px;
        }
        
        .products-grid {
            grid-template-columns: 1fr !important;
        }
    }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        // Height to frame size mapping
        const heightToFrameSize = {
            120: ['XS', 'XXS'],
            130: ['XS', 'XXS'],
            140: ['XS', 'S'],
            150: ['S', 'M'],
            160: ['M', 'L'],
            170: ['L', 'XL'],
            180: ['XL', 'XXL'],
            190: ['XXL', 'XXXL'],
            200: ['XXXL', 'XXXXL'],
            210: ['XXXXL'],
            220: ['XXXXL']
        };

        // Get frame size for height
        function getFrameSizeForHeight(height) {
            const roundedHeight = Math.round(height / 10) * 10;
            return heightToFrameSize[roundedHeight] || [];
        }

        // Filter products based on height
        function filterProductsByHeight(height) {
            const frameSizes = getFrameSizeForHeight(height);
            let visibleCount = 0;
            let totalCount = 0;

            $('.product-item').each(function() {
                totalCount++;
                const $product = $(this);
                const productFrameSize = $product.data('frame-size') || '';
                let isVisible = false;

                // Check if product frame size matches
                frameSizes.forEach(size => {
                    if (productFrameSize.toLowerCase().includes(size.toLowerCase())) {
                        isVisible = true;
                    }
                });

                if (isVisible) {
                    $product.removeClass('hidden').addClass('matched');
                    visibleCount++;
                } else {
                    $product.addClass('hidden').removeClass('matched');
                }
            });

            return { visibleCount, totalCount };
        }

        // Show all products
        function showAllProducts() {
            $('.product-item').removeClass('hidden matched');
            $('#height-results').html('');
        }

        // Handle form submission
        $('#height-finder-form').on('submit', function(e) {
            e.preventDefault();
            const height = parseInt($('#user-height').val());
            
            if (height < 120 || height > 220) {
                alert('Vui lòng nhập chiều cao từ 120cm đến 220cm');
                return;
            }

            const result = filterProductsByHeight(height);
            const frameSizes = getFrameSizeForHeight(height);
            
            let resultHtml = `
                <div style="
                    background: #d4edda;
                    border: 1px solid #c3e6cb;
                    color: #155724;
                    padding: 15px;
                    border-radius: 6px;
                    margin-bottom: 20px;
                ">
                    <strong>Tìm thấy ${result.visibleCount} sản phẩm phù hợp</strong> với chiều cao ${height}cm
                    <br>Kích thước khung phù hợp: ${frameSizes.join(', ')}
                </div>
            `;

            if (result.visibleCount === 0) {
                resultHtml = `
                    <div style="
                        background: #f8d7da;
                        border: 1px solid #f5c6cb;
                        color: #721c24;
                        padding: 15px;
                        border-radius: 6px;
                        margin-bottom: 20px;
                    ">
                        <strong>Không tìm thấy sản phẩm phù hợp</strong> với chiều cao ${height}cm
                        <br>Vui lòng thử chiều cao khác hoặc liên hệ để được tư vấn
                    </div>
                `;
            }

            $('#height-results').html(resultHtml);
            
            // Smooth scroll to results
            $('html, body').animate({
                scrollTop: $('#height-results').offset().top - 100
            }, 500);
        });

        // Handle clear filter
        $('#clear-height-filter').on('click', function() {
            showAllProducts();
            $('#user-height').val('');
        });
    });
    </script>
    <?php
    return ob_get_clean();
}

// Add admin menu to create the page
add_action('admin_menu', 'height_product_finder_admin_menu');

function height_product_finder_admin_menu() {
    add_options_page(
        'Height Product Finder',
        'Height Product Finder',
        'manage_options',
        'height-product-finder',
        'height_product_finder_admin_page'
    );
}

function height_product_finder_admin_page() {
    if (isset($_POST['create_page'])) {
        $page_data = array(
            'post_title'    => 'Tìm Xe Đạp Theo Chiều Cao',
            'post_content'  => '[height_product_finder]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_author'   => get_current_user_id(),
            'post_name'     => 'tim-xe-dap-theo-chieu-cao'
        );

        $page_id = wp_insert_post($page_data);

        if ($page_id) {
            echo '<div class="notice notice-success"><p>Trang đã được tạo thành công! <a href="' . get_permalink($page_id) . '" target="_blank">Xem trang</a></p></div>';
        } else {
            echo '<div class="notice notice-error"><p>Lỗi khi tạo trang!</p></div>';
        }
    }
    ?>
		/*
    <div class="wrap">
        <h1>Height Product Finder</h1>
        <p>Tạo trang với form nhập chiều cao và hiển thị sản phẩm phù hợp.</p>
        
        <form method="post">
            <p>
                <input type="submit" name="create_page" class="button button-primary" value="Tạo Trang Tìm Kiếm Theo Chiều Cao">
            </p>
        </form>
        
        <h3>Shortcode:</h3>
        <p>Bạn cũng có thể sử dụng shortcode <code>[height_product_finder]</code> trong bất kỳ trang nào.</p>
    </div>*/
    <?php
}
