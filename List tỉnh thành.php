<?php
/**
 * dựa vào list tọa độ đã làm từ phần tính phí ship
 * khi thanh toán hệ thống sẽ cho người dùng dropdown list tỉnh thành để chọn cho chính xác
 * tránh trường hợp gõ sai tên tỉnh thành -> không tính được phí ship
 */

if (!defined('ABSPATH')) { exit; }

if (!function_exists('vnpd_get_vietnam_provinces')) {
	function vnpd_get_vietnam_provinces(): array {
	return array(
		'An Giang' => 'An Giang',
		'Bà Rịa - Vũng Tàu' => 'Bà Rịa - Vũng Tàu',
		'Bắc Giang' => 'Bắc Giang',
		'Bắc Kạn' => 'Bắc Kạn',
		'Bạc Liêu' => 'Bạc Liêu',
		'Bắc Ninh' => 'Bắc Ninh',
		'Bến Tre' => 'Bến Tre',
		'Bình Định' => 'Bình Định',
		'Bình Dương' => 'Bình Dương',
		'Bình Phước' => 'Bình Phước',
		'Bình Thuận' => 'Bình Thuận',
		'Cà Mau' => 'Cà Mau',
		'Cần Thơ' => 'Cần Thơ',
		'Cao Bằng' => 'Cao Bằng',
		'Đà Nẵng' => 'Đà Nẵng',
		'Đắk Lắk' => 'Đắk Lắk',
		'Đắk Nông' => 'Đắk Nông',
		'Điện Biên' => 'Điện Biên',
		'Đồng Nai' => 'Đồng Nai',
		'Đồng Tháp' => 'Đồng Tháp',
		'Gia Lai' => 'Gia Lai',
		'Hà Giang' => 'Hà Giang',
		'Hà Nam' => 'Hà Nam',
		'Hà Nội' => 'Hà Nội',
		'Hà Tĩnh' => 'Hà Tĩnh',
		'Hải Dương' => 'Hải Dương',
		'Hải Phòng' => 'Hải Phòng',
		'Hậu Giang' => 'Hậu Giang',
		'Hòa Bình' => 'Hòa Bình',
		'Hưng Yên' => 'Hưng Yên',
		'Khánh Hòa' => 'Khánh Hòa',
		'Kiên Giang' => 'Kiên Giang',
		'Kon Tum' => 'Kon Tum',
		'Lai Châu' => 'Lai Châu',
		'Lâm Đồng' => 'Lâm Đồng',
		'Lạng Sơn' => 'Lạng Sơn',
		'Lào Cai' => 'Lào Cai',
		'Long An' => 'Long An',
		'Nam Định' => 'Nam Định',
		'Nghệ An' => 'Nghệ An',
		'Ninh Bình' => 'Ninh Bình',
		'Ninh Thuận' => 'Ninh Thuận',
		'Phú Thọ' => 'Phú Thọ',
		'Phú Yên' => 'Phú Yên',
		'Quảng Bình' => 'Quảng Bình',
		'Quảng Nam' => 'Quảng Nam',
		'Quảng Ngãi' => 'Quảng Ngãi',
		'Quảng Ninh' => 'Quảng Ninh',
		'Quảng Trị' => 'Quảng Trị',
		'Sóc Trăng' => 'Sóc Trăng',
		'Sơn La' => 'Sơn La',
		'Tây Ninh' => 'Tây Ninh',
		'Thái Bình' => 'Thái Bình',
		'Thái Nguyên' => 'Thái Nguyên',
		'Thanh Hóa' => 'Thanh Hóa',
		'Thừa Thiên Huế' => 'Thừa Thiên Huế',
		'Tiền Giang' => 'Tiền Giang',
		'TP. Hồ Chí Minh' => 'TP. Hồ Chí Minh',
		'Trà Vinh' => 'Trà Vinh',
		'Tuyên Quang' => 'Tuyên Quang',
		'Vĩnh Long' => 'Vĩnh Long',
		'Vĩnh Phúc' => 'Vĩnh Phúc',
		'Yên Bái' => 'Yên Bái',
	);
	}
}

add_filter('woocommerce_checkout_fields', function(array $fields): array {
    $provinces = vnpd_get_vietnam_provinces();
    foreach (array('billing','shipping') as $section) {
        if (isset($fields[$section][''.$section.'_city'])) {
            $key = $section.'_city';
            $fields[$section][$key]['type'] = 'select';
            $fields[$section][$key]['placeholder'] = __('Nhấn chọn tỉnh/thành','woocommerce');
            $fields[$section][$key]['options'] = array('' => __('Nhấn chọn tỉnh/thành','woocommerce')) + $provinces;
            $fields[$section][$key]['label'] = __('Tỉnh/Thành phố','woocommerce');
            $fields[$section][$key]['default'] = '';
            $fields[$section][$key]['input_class'][] = 'select2';
        }
    }
    return $fields;
});

// CSS để ẩn label cũ và hiển thị label mới
add_action('wp_head', function() {
    echo '<style>
    .woocommerce-billing-fields label[for="billing_city"],
    .woocommerce-shipping-fields label[for="shipping_city"] {
        display: none !important;
    }
    .woocommerce-billing-fields #billing_city_field::before,
    .woocommerce-shipping-fields #shipping_city_field::before {
        content: "Tỉnh/Thành phố";
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    </style>';
});

add_filter('woocommerce_customer_meta_fields', function(array $fields): array {
    $provinces = vnpd_get_vietnam_provinces();
    if (isset($fields['billing']['fields']['billing_city'])) {
        $fields['billing']['fields']['billing_city']['type'] = 'select';
        $fields['billing']['fields']['billing_city']['placeholder'] = __('Nhấn chọn tỉnh/thành','woocommerce');
        $fields['billing']['fields']['billing_city']['options'] = array('' => __('Nhấn chọn tỉnh/thành','woocommerce')) + $provinces;
        $fields['billing']['fields']['billing_city']['label'] = __('Tỉnh/Thành phố','woocommerce');
        $fields['billing']['fields']['billing_city']['default'] = '';
    }
    if (isset($fields['shipping']['fields']['shipping_city'])) {
        $fields['shipping']['fields']['shipping_city']['type'] = 'select';
        $fields['shipping']['fields']['shipping_city']['placeholder'] = __('Nhấn chọn tỉnh/thành','woocommerce');
        $fields['shipping']['fields']['shipping_city']['options'] = array('' => __('Nhấn chọn tỉnh/thành','woocommerce')) + $provinces;
        $fields['shipping']['fields']['shipping_city']['label'] = __('Tỉnh/Thành phố','woocommerce');
        $fields['shipping']['fields']['shipping_city']['default'] = '';
    }
    return $fields;
});

// CSS để ẩn label cũ và hiển thị label mới
add_action('wp_head', function() {
    echo '<style>
    .woocommerce-billing-fields label[for="billing_city"],
    .woocommerce-shipping-fields label[for="shipping_city"] {
        display: none !important;
    }
    .woocommerce-billing-fields #billing_city_field::before,
    .woocommerce-shipping-fields #shipping_city_field::before {
        content: "Tỉnh/Thành phố";
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    </style>';
});


