<?php
/**
 * Plugin Name: WordPress Dictionary
 * Description: Double-click any word in content to see its definition in a popup.
 * Version: 1.0.0
 * Author: Rakibul Islam
 * Text Domain: wp-dictionary
 */

if ( ! defined( 'ABSPATH' ) ) exit;

final class WP_Dictionary {

    private static $instance = null;

    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Hooks
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'rest_api_init', [ $this, 'register_rest_routes' ] );
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'wp-dictionary-style',
            plugin_dir_url( __FILE__ ) . 'assets/css/style.css',
            [],
            '1.0.0'
        );

        wp_enqueue_script(
            'wp-dictionary-script',
            plugin_dir_url( __FILE__ ) . 'assets/js/script.js',
            [ 'jquery' ],
            '1.0.0',
            true
        );

        // Localize REST API endpoint
        wp_localize_script( 'wp-dictionary-script', 'wpDict', [
            'restUrl' => esc_url_raw( rest_url( 'wp-dictionary/v1/define' ) ),
            'nonce'   => wp_create_nonce( 'wp_rest' ),
        ] );
    }

    public function register_rest_routes() {
        register_rest_route( 'wp-dictionary/v1', '/define', [
            'methods'  => 'GET',
            'callback' => [ $this, 'get_definition' ],
            'permission_callback' => '__return_true',
            'args'     => [
                'word' => [
                    'required' => true,
                ],
            ],
        ] );
    }

    public function get_definition( $request ) {
        $word = sanitize_text_field( $request['word'] );

        // Example: static response (later connect API)
        return [
            'word' => $word,
            'definition' => "Definition of '{$word}' will appear here. (Connect API later)",
        ];
    }
}

WP_Dictionary::get_instance();
