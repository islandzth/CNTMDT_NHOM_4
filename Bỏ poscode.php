<?php
add_filter( 'woocommerce_checkout_fields' ,'abc_remove_billing_postcode_checkout' );
/*
Hàm này được gọi khi trang thanh toán của Woocommerce được hiển thị. 
Nó sẽ loại bỏ trường mã bưu điện khỏi các trường thanh toán.
Hàm này nhận một tham số đầu vào:
$fields: Một mảng chứa thông tin về các trường thanh toán.
*/
function abc_remove_billing_postcode_checkout( $fields ) {
//Hàm này sử dụng hai lệnh unset để loại bỏ trường mã bưu điện khỏi các trường thanh toán(hóa đơn, vận chuyển) của khách hàng. 
unset($fields['billing']['billing_postcode']);
unset($fields['shipping']['shipping_postcode']);
//Sau đó, hàm trả về mảng $fields đã được chỉnh sửa.
return $fields;
}
