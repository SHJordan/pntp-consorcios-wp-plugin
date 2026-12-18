<?php
/**
 * Plugin Name:       PNTP Consórcios Públicos (Dimensão 25 + Critério 11.11)
 * Plugin URI:        https://github.com/SHJordan/pntp-consorcios-wp-plugin
 * Description:       Módulos para Consórcios Públicos na Cartilha PNTP 2026 (ATRICON / Lei nº 11.107/2005): Atividades Finalísticas (Dim. 25: Protocolo de Intenções, Estatuto, Contratos de Rateio e Programa, Atas, Entes Consorciados) e Orçamento do Consórcio (11.11).
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            SHJordan
 * License:           GPL-2.0-or-later
 * Text Domain:       pntp-consorcios
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WK_PNTPC_VERSION', '1.0.1' );
define( 'WK_PNTPC_PATH', plugin_dir_path( __FILE__ ) );
define( 'WK_PNTPC_URL', plugin_dir_url( __FILE__ ) );

require_once WK_PNTPC_PATH . 'includes/helpers.php';
require_once WK_PNTPC_PATH . 'includes/class-wk-pntpc-post-types.php';
require_once WK_PNTPC_PATH . 'includes/class-wk-pntpc-acf-fields.php';
require_once WK_PNTPC_PATH . 'includes/class-wk-pntpc-exports.php';
require_once WK_PNTPC_PATH . 'includes/class-wk-pntpc-public-renderer.php';

register_activation_hook(
	__FILE__,
	static function (): void {
		WK_PNTPC_Post_Types::register_post_types();
		flush_rewrite_rules();
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		WK_PNTPC_Post_Types::init();
		WK_PNTPC_ACF_Fields::init();
		WK_PNTPC_Exports::init();
		WK_PNTPC_Public_Renderer::init();
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! WK_PNTPC_Post_Types::is_consorcios_query() ) {
			return;
		}
		wp_enqueue_style(
			'wk-pntpc-public',
			WK_PNTPC_URL . 'assets/css/public.css',
			array(),
			WK_PNTPC_VERSION
		);
		wp_enqueue_script(
			'wk-pntpc-public',
			WK_PNTPC_URL . 'assets/js/public.js',
			array(),
			WK_PNTPC_VERSION,
			true
		);
	}
);
