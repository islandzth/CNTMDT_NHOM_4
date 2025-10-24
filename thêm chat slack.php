<?php
/**
 * khi đặt hàng thanh công thay vì chỉ gửi email cho khách hàng
 * hệ thống sẽ tự động gửi đơn hàng này vào slack để nhaan viên tien theo dõi
 */
if (!defined('SLACK_WEBHOOK_URL')) {
    define('SLACK_WEBHOOK_URL', 'https://hooks.slack.com/services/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');
}

if (!function_exists('w2s_post_to_slack')) {
    function w2s_post_to_slack(string $text, array $blocks = []): void {
        $webhook = defined('SLACK_WEBHOOK_URL') ? SLACK_WEBHOOK_URL : '';
        if (!$webhook) { return; }
        $args = [
            'headers' => ['Content-Type' => 'application/json; charset=utf-8'],
            'body'    => wp_json_encode($blocks ? ['blocks' => $blocks] : ['text' => $text]),
            'timeout' => 10,
        ];
        $res = wp_remote_post($webhook, $args);
        if (is_wp_error($res)) {
            error_log('[Woo→Slack] HTTP error: ' . $res->get_error_message());
        } else {
            $code = wp_remote_retrieve_response_code($res);
            if ($code < 200 || $code >= 300) {
                error_log('[Woo→Slack] Non-2xx response: ' . $code . ' body=' . wp_remote_retrieve_body($res));
            }
        }
    }
}

if (!function_exists('w2s_format_money')) {
    function w2s_format_money($amount, $currency): string {
        if (function_exists('wc_price')) { return html_entity_decode(strip_tags(wc_price($amount, ['currency' => $currency]))); }
        return number_format((float)$amount, 2) . ' ' . $currency;
    }
}

if (!function_exists('w2s_slack_notify_new_order')) {
    function w2s_slack_notify_new_order($order_id): void {
        if (!$order_id || !function_exists('wc_get_order')) { return; }
        $order = wc_get_order($order_id);
        if (!$order) { return; }

        $site = parse_url(site_url(), PHP_URL_HOST);
        $currency = $order->get_currency();
        $total = w2s_format_money($order->get_total(), $currency);
        $name = trim($order->get_formatted_billing_full_name());
        $phone = $order->get_billing_phone();
        $email = $order->get_billing_email();
        $address = trim(preg_replace('/\s+/', ' ', $order->get_formatted_billing_address()));

        $items_lines = [];
        foreach ($order->get_items() as $item) {
            $product_name = $item->get_name();
            $qty = $item->get_quantity();
            $line_total = w2s_format_money($item->get_total(), $currency);
            $items_lines[] = "• {$product_name} × {$qty} — {$line_total}";
        }
        $items_text = implode("\n", $items_lines);

        $url = admin_url('post.php?post=' . $order->get_id() . '&action=edit');
        $title = "Đơn hàng mới #" . $order->get_order_number() . " (" . $total . ")";

        $blocks = [
            [
                'type' => 'section',
                'text' => ['type' => 'mrkdwn', 'text' => "*{$title}* — {$site}\n<{$url}|Mở trong WP Admin>"],
            ],
            [ 'type' => 'divider' ],
            [
                'type' => 'section',
                'fields' => [
                    ['type' => 'mrkdwn', 'text' => "*Khách hàng*\n{$name}"],
                    ['type' => 'mrkdwn', 'text' => "*Điện thoại*\n{$phone}"],
                    ['type' => 'mrkdwn', 'text' => "*Email*\n{$email}"],
                    ['type' => 'mrkdwn', 'text' => "*Địa chỉ*\n{$address}"],
                ],
            ],
            [ 'type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => "*Sản phẩm*\n{$items_text}"] ],
        ];

        w2s_post_to_slack('', $blocks);
    }

    // Gửi khi đơn được tạo (thankyou/checkout processed) và khi chuyển trạng thái (any → processing/on-hold/completed)
    add_action('woocommerce_thankyou', 'w2s_slack_notify_new_order', 20, 1);
    add_action('woocommerce_checkout_order_processed', 'w2s_slack_notify_new_order', 20, 1);
    add_action('woocommerce_order_status_processing', 'w2s_slack_notify_new_order', 20, 1);
    add_action('woocommerce_order_status_on-hold', 'w2s_slack_notify_new_order', 20, 1);
    add_action('woocommerce_order_status_completed', 'w2s_slack_notify_new_order', 20, 1);
}
