<?php
/**
 * Plugin Name: Simple UPI Payments
 * Description: Accept UPI payments via QR code + deep link. Provides shortcode [upi_pay]. No automatic verification.
 * Version: 1.0.0
 * Author: ChatGPT
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) exit;

class Simple_UPI_Payments {
    const OPTION_KEY = 'sup_settings';

    public function __construct() {
        if (!get_option(self::OPTION_KEY)) {
            add_option(self::OPTION_KEY, [
                'vpa' => '',
                'name' => '',
                'default_note' => 'Payment',
            ]);
        }
        add_action('admin_menu', [$this, 'settings_page']);
        add_shortcode('upi_pay', [$this, 'shortcode']);        
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets() {
        wp_register_script('sup-frontend', plugins_url('assets/sup-frontend.js', __FILE__), [], '1.0', true);
        wp_enqueue_script('sup-frontend');
        wp_register_style('sup-style', false);
        wp_enqueue_style('sup-style');
        wp_add_inline_style('sup-style', '.sup-box{border:1px solid #ddd;padding:10px;border-radius:10px;max-width:400px;margin:10px auto} .sup-qr{margin:10px 0;} .sup-btn{padding:8px 12px;border:1px solid #000;border-radius:6px;display:inline-block;text-decoration:none;}');
    }

    public function settings_page() {
        add_options_page('UPI Payments', 'UPI Payments', 'manage_options', 'sup-settings', [$this,'settings_html']);
    }

    public function settings_html() {
        if (!current_user_can('manage_options')) return;
        if (isset($_POST['sup_vpa'])) {
            update_option(self::OPTION_KEY, [
                'vpa' => sanitize_text_field($_POST['sup_vpa']),
                'name' => sanitize_text_field($_POST['sup_name']),
                'default_note' => sanitize_text_field($_POST['sup_note']),
            ]);
            echo '<div class="updated"><p>Saved</p></div>';
        }
        $opts = get_option(self::OPTION_KEY);
        echo '<div class="wrap"><h1>Simple UPI Payments</h1>';
        echo '<form method="post">';
        echo '<p><label>UPI ID: <input type="text" name="sup_vpa" value="'.esc_attr($opts['vpa']).'"></label></p>';
        echo '<p><label>Name: <input type="text" name="sup_name" value="'.esc_attr($opts['name']).'"></label></p>';
        echo '<p><label>Default Note: <input type="text" name="sup_note" value
