<?php
/*
    Logic
    mỗi tỉnh sẽ có một tọa độ được tạo sẵn
    khi hệ thống lấy được thông tin từ người đặt hàng
    sẽ tự động tính toán khoảng cách 2 tạo độ để tính ra khoảng cách và add công thức tính giá
    mức giá trn là 500000
*/
add_filter('woocommerce_package_rates', function($rates, $package){
    if (empty($rates)) return $rates;

    /* ===== 1) CẤU HÌNH ===== */
    $shop_lat = 10.7889989163677;
    $shop_lng = 106.68542430951962;
    $base_fee = 20000;            // phí cơ bản (VND)
    $per_km   = 5000;             // phí mỗi km (VND)
    $max_cost = 500000;           // *** TRẦN PHÍ VẬN CHUYỂN (VND) ***
    $flat_method_key_substr = 'flat_rate'; // id phương thức cần ghi đè

    $vn_centroids = [
        'ho chi minh' => [10.823099, 106.629664],
        'ha noi'      => [21.027764, 105.834160],
        'da nang'     => [16.054407, 108.202164],
        'hai phong'   => [20.844912, 106.688084],
        'can tho'     => [10.045162, 105.746857],
        'binh duong'  => [11.219639, 106.363936],
        'dong nai'    => [10.945273, 106.824139],
        'ba ria vung tau' => [10.541739, 107.242997],
        'long an'     => [10.695573, 106.243120],
        'tien giang'  => [10.449332, 106.342050],
        'vinh long'   => [10.239574, 105.957192],
        'ben tre'     => [10.241470, 106.375542],
        'tra vinh'    => [9.934350, 106.345154],
        'soc trang'   => [9.602521, 105.973904],
        'bac lieu'    => [9.294003, 105.727807],
        'ca mau'      => [9.152672, 105.196079],
        'kien giang'  => [10.012378, 105.080933],
        'an giang'    => [10.521583, 105.125901],
        'dong thap'   => [10.493799, 105.688178],
        'hau giang'   => [9.784140, 105.641252],
        'tay ninh'    => [11.322983, 106.125702],
        'binh phuoc'  => [11.751189, 106.723464],
        'lam dong'    => [11.940419, 108.458313],
        'dak lak'     => [12.710012, 108.237751],
        'dak nong'    => [12.255088, 107.609806],
        'gia lai'     => [13.807894, 108.109375],
        'kon tum'     => [14.354290, 108.007596],
        'khanh hoa'   => [12.258509, 109.052607],
        'ninh thuan'  => [11.673876, 108.999382],
        'binh thuan'  => [11.090370, 108.072079],
        'phu yen'     => [13.088186, 109.092876],
        'binh dinh'   => [14.166532, 108.902683],
        'quang ngai'  => [15.121387, 108.804855],
        'quang nam'   => [15.539353, 108.019104],
        'quang tri'   => [16.794347, 106.963410],
        'thua thien hue' => [16.467397, 107.590532],
        'quang binh'  => [17.468770, 106.622261],
        'nghe an'     => [19.234249, 104.920036],
        'ha tinh'     => [18.342536, 105.905695],
        'thanh hoa'   => [19.806692, 105.777170],
        'ninh binh'   => [20.250611, 105.974998],
        'nam dinh'    => [20.434710, 106.177292],
        'thai binh'   => [20.446346, 106.336582],
        'hai duong'   => [20.937341, 106.314554],
        'hung yen'    => [20.852571, 106.016998],
        'bac ninh'    => [21.121444, 106.111050],
        'bac giang'   => [21.281992, 106.197476],
        'lang son'    => [21.856378, 106.629131],
        'quang ninh'  => [21.006382, 107.292514],
        'phu tho'     => [21.322739, 105.133512],
        'vinh phuc'   => [21.352157, 105.547437],
        'hoa binh'    => [20.686126, 105.313118],
        'yen bai'     => [21.716769, 104.898587],
        'lao cai'     => [22.338086, 104.148705],
        'son la'      => [21.102228, 104.026676],
        'dien bien'   => [21.804230, 103.107652],
        'lai chau'    => [22.386223, 103.470263],
        'tuyen quang' => [21.776724, 105.228019],
        'thai nguyen' => [21.567155, 105.825203],
        'bac kan'     => [22.303292, 105.876004],
        'cao bang'    => [22.665272, 106.260597],
        'ha giang'    => [22.802558, 104.978447],
        'vinh long'   => [10.239574, 105.957192], 
    ];

    /* ===== 3) LẤY TỈNH/TP KHÁCH NHẬP & CHUẨN HOÁ ===== */
    $dest_state = trim($package['destination']['state'] ?? '');
    $dest_city  = trim($package['destination']['city'] ?? '');
    $key_raw    = $dest_state ?: $dest_city;
    if (!$key_raw) return $rates;

    $key = blv_normalize_vn($key_raw);
    if (!isset($vn_centroids[$key])) return $rates;

    list($to_lat, $to_lng) = $vn_centroids[$key];

    /* ===== 4) TÍNH KHOẢNG CÁCH (km) & PHÍ ===== */
    $distance_km = (int) ceil( blv_haversine_km($shop_lat, $shop_lng, $to_lat, $to_lng) );
    if ($distance_km < 1) $distance_km = 1;

    $shipping_cost = (float) $base_fee + ($per_km * $distance_km);

    // ÁP TRẦN SỐ TIỀN
    $capped = false;
    if ($max_cost && $shipping_cost > $max_cost) {
        $shipping_cost = (float) $max_cost;
        $capped = true;
    }

    /* ===== 5) GHI ĐÈ GIÁ CHO PHƯƠNG THỨC FLAT RATE ===== */
    foreach ($rates as $rate_id => $rate) {
        if (strpos($rate_id, $flat_method_key_substr) !== false) {
            // dùng setter để WooCommerce hiển thị giá
            if (method_exists($rate, 'set_cost'))  { $rate->set_cost($shipping_cost); }
            if (method_exists($rate, 'set_label')) {
                $label = $capped ? sprintf('Giao hàng ~%d km (áp trần)', $distance_km)
                                 : sprintf('Giao hàng ~%d km', $distance_km);
                $rate->set_label($label);
            }
            // thuế ship (nếu phương thức là taxable)
            if (method_exists($rate, 'get_tax_status') && 'taxable' === $rate->get_tax_status()) {
                $taxes = WC_Tax::calc_shipping_tax($shipping_cost, WC_Tax::get_shipping_tax_rates());
                if (method_exists($rate, 'set_taxes')) { $rate->set_taxes($taxes); }
            } else {
                if (method_exists($rate, 'set_taxes')) { $rate->set_taxes([]); }
            }
            $rates[$rate_id] = $rate; // gán lại phòng trường hợp filter cần reference
        }
    }

    return $rates;
}, 20, 2);

/* ===== Helpers giữ nguyên ===== */
if (!function_exists('blv_haversine_km')) {
    function blv_haversine_km($lat1,$lon1,$lat2,$lon2){
        $R=6371; $dLat=deg2rad($lat2-$lat1); $dLon=deg2rad($lon2-$lon1);
        $a=sin($dLat/2)**2 + cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLon/2)**2;
        return 2*$R*atan2(sqrt($a),sqrt(1-$a));
    }
}
if (!function_exists('blv_normalize_vn')) {
    function blv_normalize_vn($str){
        $str = mb_strtolower(trim($str),'UTF-8');
        $replacements = [
            '/[áàảãạăắằẳẵặâấầẩẫậ]/u' => 'a',
            '/[éèẻẽẹêếềểễệ]/u'        => 'e',
            '/[íìỉĩị]/u'              => 'i',
            '/[óòỏõọôốồổỗộơớờởỡợ]/u' => 'o',
            '/[úùủũụưứừửữự]/u'        => 'u',
            '/[ýỳỷỹỵ]/u'              => 'y',
            '/đ/u'                     => 'd',
        ];
        foreach($replacements as $regex=>$r){ $str = preg_replace($regex,$r,$str); }
        $str = preg_replace('/\s+/',' ',$str);
        return $str;
    }
}