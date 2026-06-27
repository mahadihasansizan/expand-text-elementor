<?php
/**
 * Plugin Name:       Expand Text for Elementor
 * Plugin URI:        https://www.mahadihasansizan.xyz/
 * Description:       Elementor widget for expandable text with word or character limits by Mahadi Hasan Sizan.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Mahadi Hasan Sizan
 * Author URI:        https://www.mahadihasansizan.xyz/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       expand-text-elementor
 * Domain Path:       /languages
 * Requires Plugins:  elementor
 *
 * @package Expand_Text_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Expand_Text_Elementor_Plugin {

	const VERSION = '1.0.1';
	const SLUG    = 'expand-text-elementor';

	public function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return;
		}

		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	public function load_textdomain() {
		load_plugin_textdomain(
			self::SLUG,
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	public function admin_notice_missing_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning is-dismissible"><p>';
		echo esc_html__( 'Expand Text for Elementor requires Elementor to be installed and activated.', self::SLUG );
		echo '</p></div>';
	}

	public function register_assets() {
		$base = plugin_dir_url( __FILE__ );

		wp_register_style(
			self::SLUG,
			$base . 'assets/css/expand-text.css',
			array(),
			self::VERSION
		);

		wp_register_script(
			self::SLUG,
			$base . 'assets/js/expand-text.js',
			array(),
			self::VERSION,
			true
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once __DIR__ . '/includes/class-expand-text-widget.php';
		$widgets_manager->register( new \Expand_Text_Elementor_Widget() );
	}
}

new Expand_Text_Elementor_Plugin();
