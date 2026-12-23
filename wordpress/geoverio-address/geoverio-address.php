<?php
/**
 * Plugin Name: GeoVerio Address Preview
 * Description: Staff-only US address lookup under Tools and a WooCommerce order shortcut.
 * Version: 0.1.1
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

function gv_preview_capability(): string {
    return current_user_can('manage_options') ? 'manage_options' : 'manage_woocommerce';
}

add_action('admin_menu', static function () {
    add_management_page('Address preview', 'Address preview', gv_preview_capability(),
        'geoverio-preview', 'gv_preview_render');
});

add_action('woocommerce_admin_order_data_after_shipping_address', static function ($order) {
    if (!current_user_can(gv_preview_capability())) return;
    echo '<p><a href="' . esc_url(admin_url('tools.php?page=geoverio-preview')) .
        '">Check an address in GeoVerio</a></p>';
});

function gv_preview_lookup(string $query): array {
    $key = trim((string) getenv('GEOVERIO_API_KEY'));
    if (!$key) throw new RuntimeException('Missing configuration');
    $url = 'https://autocomplete.geoverio.com/v1/autocomplete?' .
        http_build_query(['q' => $query, 'limit' => 5]);
    $response = wp_remote_get($url, ['timeout' => 8, 'redirection' => 0,
        'headers' => ['Authorization' => 'Bearer ' . $key]]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200)
        throw new RuntimeException('Service unavailable');
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data['suggestions'] ?? null)) throw new RuntimeException('Invalid response');
    return array_slice(array_filter(array_column($data['suggestions'], 'label'), 'is_string'), 0, 5);
}

function gv_preview_render(): void {
    if (!current_user_can(gv_preview_capability())) wp_die('Permission denied.');
    echo '<div class="wrap"><h1>Check a US address</h1><form method="post">';
    wp_nonce_field('gv_preview');
    echo '<label>Street or ZIP <input name="q" required minlength="3" maxlength="200"></label>';
    submit_button('Search');
    echo '</form></div>';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    check_admin_referer('gv_preview');
    $q = sanitize_text_field(wp_unslash($_POST['q'] ?? ''));
    if (strlen($q) < 3 || strlen($q) > 200) return;
    try {
        $labels = gv_preview_lookup($q);
        if (!$labels) echo '<p>No matches found.</p>';
        foreach ($labels as $label) echo '<p>' . esc_html($label) . '</p>';
    } catch (RuntimeException $e) {
        echo '<p>Address lookup unavailable. Check the server configuration or try later.</p>';
    }
}
