<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/../' );
}
if ( ! defined( 'WK_PNTPC_VERSION' ) ) {
	define( 'WK_PNTPC_VERSION', '1.0.1' );
}
if ( ! defined( 'WK_PNTPC_PATH' ) ) {
	define( 'WK_PNTPC_PATH', dirname( __DIR__ ) . '/' );
}
if ( ! defined( 'WK_PNTPC_URL' ) ) {
	define( 'WK_PNTPC_URL', 'https://example.org/wp-content/plugins/pntp-consorcios-wp-plugin/' );
}

if ( ! class_exists( 'WP_Post', false ) ) {
	class WP_Post {
		public int $ID              = 0;
		public string $post_type    = '';
		public string $post_title   = '';
		public string $post_content = '';
		public string $post_status  = 'publish';

		/**
		 * @param array<string, mixed> $props Initial properties.
		 */
		public function __construct( array $props = array() ) {
			foreach ( $props as $k => $v ) {
				$this->$k = $v;
			}
		}
	}
}

if ( ! class_exists( 'WP_Query', false ) ) {
	class WP_Query {
		/** @var array<int, WP_Post> */
		public array $posts       = array();
		public int $found_posts   = 0;
		public int $max_num_pages = 1;
		/** @var array<string, mixed> */
		public array $query_vars  = array();
		public bool $main_query   = true;

		/**
		 * @param array<string, mixed> $args Optional query args.
		 */
		public function __construct( array $args = array() ) {
			$this->query_vars = $args;
		}

		public function is_main_query(): bool {
			return $this->main_query;
		}

		public function is_post_type_archive( string $cpt = '' ): bool {
			return '' !== WK_PNTPC_Test_State::$archive_cpt && ( '' === $cpt || WK_PNTPC_Test_State::$archive_cpt === $cpt );
		}

		public function get( string $var, $default = '' ) {
			return $this->query_vars[ $var ] ?? $default;
		}

		public function set( string $var, $value ): void {
			$this->query_vars[ $var ] = $value;
		}
	}
}

final class WK_PNTPC_Test_State {
	/** @var string[] */
	public static array $registered_styles = array();
	/** @var array<string, array{src: string, deps: string[], ver: string}> */
	public static array $enqueued_styles = array();
	/** @var array<string, array{src: string, deps: string[], ver: string, in_footer: bool}> */
	public static array $enqueued_scripts = array();
	public static string $archive_cpt      = '';
	public static string $singular_cpt     = '';
	public static int $current_post_id     = 0;
	public static int $loop_index          = 0;
	/** @var array<int, WP_Post> */
	public static array $posts = array();
	/** @var array<int, array<string, array<int, mixed>>> */
	public static array $post_meta = array();
	/** @var array<string, callable> */
	public static array $action_callbacks = array();

	public static function reset(): void {
		self::$registered_styles = array();
		self::$enqueued_styles   = array();
		self::$enqueued_scripts  = array();
		self::$archive_cpt       = '';
		self::$singular_cpt      = '';
		self::$current_post_id   = 0;
		self::$loop_index        = 0;
		self::$posts             = array();
		self::$post_meta         = array();
		self::$action_callbacks  = array();
	}

	/**
	 * @param array<string, mixed> $meta Key/value post meta.
	 */
	public static function add_post( int $id, string $post_type, string $title, array $meta = array(), string $content = '' ): WP_Post {
		$post                   = new WP_Post(
			array(
				'ID'           => $id,
				'post_type'    => $post_type,
				'post_title'   => $title,
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);
		self::$posts[ $id ]     = $post;
		self::$post_meta[ $id ] = array();
		foreach ( $meta as $k => $v ) {
			self::$post_meta[ $id ][ $k ] = array( $v );
		}
		return $post;
	}
}

if ( ! function_exists( 'get_option' ) ) {
	function get_option( string $key, $default = false ) {
		return $default;
	}
}
if ( ! function_exists( 'sanitize_title' ) ) {
	function sanitize_title( string $title ): string {
		return strtolower( trim( preg_replace( '/[^a-zA-Z0-9_-]+/', '-', $title ) ?? '', '-' ) );
	}
}
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( string $key ): string {
		return (string) preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( string $str ): string {
		return trim( strip_tags( $str ) );
	}
}
if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) {
		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}
if ( ! function_exists( 'absint' ) ) {
	function absint( $val ): int {
		return abs( (int) $val );
	}
}
if ( ! function_exists( 'wp_get_attachment_url' ) ) {
	function wp_get_attachment_url( int $id ): string {
		return 'https://example.org/wp-content/uploads/doc-' . $id . '.pdf';
	}
}
if ( ! function_exists( 'is_post_type_archive' ) ) {
	function is_post_type_archive( string $cpt = '' ): bool {
		return '' !== WK_PNTPC_Test_State::$archive_cpt && ( '' === $cpt || WK_PNTPC_Test_State::$archive_cpt === $cpt );
	}
}
if ( ! function_exists( 'is_singular' ) ) {
	function is_singular( string $cpt = '' ): bool {
		return '' !== WK_PNTPC_Test_State::$singular_cpt && ( '' === $cpt || WK_PNTPC_Test_State::$singular_cpt === $cpt );
	}
}
if ( ! function_exists( 'wp_style_is' ) ) {
	function wp_style_is( string $handle, string $list = 'enqueued' ): bool {
		if ( 'registered' === $list ) {
			return in_array( $handle, WK_PNTPC_Test_State::$registered_styles, true );
		}
		return isset( WK_PNTPC_Test_State::$enqueued_styles[ $handle ] );
	}
}
if ( ! function_exists( 'wp_enqueue_style' ) ) {
	/**
	 * @param string[] $deps Dependencies.
	 */
	function wp_enqueue_style( string $handle, string $src = '', array $deps = array(), $ver = false ): void {
		WK_PNTPC_Test_State::$enqueued_styles[ $handle ] = array(
			'src'  => $src,
			'deps' => $deps,
			'ver'  => (string) $ver,
		);
	}
}
if ( ! function_exists( 'wp_enqueue_script' ) ) {
	/**
	 * @param string[] $deps Dependencies.
	 */
	function wp_enqueue_script( string $handle, string $src = '', array $deps = array(), $ver = false, bool $in_footer = false ): void {
		WK_PNTPC_Test_State::$enqueued_scripts[ $handle ] = array(
			'src'       => $src,
			'deps'      => $deps,
			'ver'       => (string) $ver,
			'in_footer' => $in_footer,
		);
	}
}
if ( ! function_exists( 'do_action' ) ) {
	function do_action( string $hook_name ): void {
		if ( isset( WK_PNTPC_Test_State::$action_callbacks[ $hook_name ] ) ) {
			call_user_func( WK_PNTPC_Test_State::$action_callbacks[ $hook_name ] );
		}
	}
}
if ( ! function_exists( 'get_header' ) ) {
	function get_header(): void {}
}
if ( ! function_exists( 'get_footer' ) ) {
	function get_footer(): void {}
}
if ( ! function_exists( 'get_query_var' ) ) {
	function get_query_var( string $var, $default = '' ) {
		if ( 'post_type' === $var ) {
			return '' !== WK_PNTPC_Test_State::$archive_cpt ? WK_PNTPC_Test_State::$archive_cpt : WK_PNTPC_Test_State::$singular_cpt;
		}
		return $default;
	}
}
if ( ! function_exists( 'have_posts' ) ) {
	function have_posts(): bool {
		return 0 === WK_PNTPC_Test_State::$loop_index && isset( WK_PNTPC_Test_State::$posts[ WK_PNTPC_Test_State::$current_post_id ] );
	}
}
if ( ! function_exists( 'the_post' ) ) {
	function the_post(): void {
		WK_PNTPC_Test_State::$loop_index++;
	}
}
if ( ! function_exists( 'get_the_ID' ) ) {
	function get_the_ID(): int {
		return WK_PNTPC_Test_State::$current_post_id;
	}
}
if ( ! function_exists( 'get_post_type' ) ) {
	function get_post_type( int $post_id ): string {
		return WK_PNTPC_Test_State::$posts[ $post_id ]->post_type ?? '';
	}
}
if ( ! function_exists( 'get_the_title' ) ) {
	function get_the_title( int $post_id ): string {
		return WK_PNTPC_Test_State::$posts[ $post_id ]->post_title ?? '';
	}
}
if ( ! function_exists( 'get_the_content' ) ) {
	function get_the_content(): string {
		$id = WK_PNTPC_Test_State::$current_post_id;
		return WK_PNTPC_Test_State::$posts[ $id ]->post_content ?? '';
	}
}
if ( ! function_exists( 'the_content' ) ) {
	function the_content(): void {
		echo '<p>' . htmlspecialchars( get_the_content(), ENT_QUOTES, 'UTF-8' ) . '</p>';
	}
}
if ( ! function_exists( 'get_post_type_archive_link' ) ) {
	function get_post_type_archive_link( string $cpt ): string {
		$slugs = array(
			'pntpc_governanca'   => 'consorcio',
			'pntpc_instrumentos' => 'contratos-de-rateio-e-programa',
			'pntpc_entes'        => 'entes-consorciados',
		);
		return home_url( '/transparencia/' . ( $slugs[ $cpt ] ?? $cpt ) . '/' );
	}
}
if ( ! function_exists( 'get_permalink' ) ) {
	function get_permalink( int $post_id ): string {
		$cpt = WK_PNTPC_Test_State::$posts[ $post_id ]->post_type ?? 'pntpc_governanca';
		return get_post_type_archive_link( $cpt ) . 'item-' . $post_id . '/';
	}
}
if ( ! function_exists( 'get_post_meta' ) ) {
	function get_post_meta( int $post_id, string $key = '', bool $single = false ) {
		$all = WK_PNTPC_Test_State::$post_meta[ $post_id ] ?? array();
		if ( '' === $key ) {
			return $all;
		}
		if ( ! isset( $all[ $key ] ) ) {
			return $single ? '' : array();
		}
		return $single ? ( $all[ $key ][0] ?? '' ) : $all[ $key ];
	}
}
if ( ! function_exists( 'home_url' ) ) {
	function home_url( string $path = '' ): string {
		return 'https://example.org' . ( '' !== $path && '/' !== $path[0] ? '/' . $path : $path );
	}
}
if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( string $url ): string {
		$url = trim( $url );
		if ( '' === $url || 1 === preg_match( '/^(?:javascript|data|vbscript):/i', $url ) ) {
			return '';
		}
		return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
	}
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}
if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}
if ( ! function_exists( 'number_format_i18n' ) ) {
	function number_format_i18n( $number, int $decimals = 0 ): string {
		return number_format( (float) $number, $decimals, ',', '.' );
	}
}
if ( ! function_exists( 'add_query_arg' ) ) {
	/**
	 * @param string|array<string, mixed> $key Query key or assoc array.
	 * @param mixed                       $val Query value or URL.
	 */
	function add_query_arg( $key, $val = '', string $url = '' ): string {
		if ( is_array( $key ) ) {
			$target = (string) $val;
			$params = $key;
		} else {
			$target = $url;
			$params = array( (string) $key => $val );
		}
		$parts = parse_url( $target );
		$query = array();
		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
		}
		foreach ( $params as $k => $v ) {
			if ( null === $v ) {
				unset( $query[ $k ] );
			} else {
				$query[ $k ] = $v;
			}
		}
		$base = explode( '?', $target, 2 )[0];
		return empty( $query ) ? $base : $base . '?' . http_build_query( $query );
	}
}
if ( ! function_exists( 'remove_accents' ) ) {
	function remove_accents( string $string ): string {
		$map = array(
			'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a',
			'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
			'ú' => 'u', 'ç' => 'c',
			'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A',
			'É' => 'E', 'Ê' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O',
			'Ú' => 'U', 'Ç' => 'C',
		);
		return strtr( $string, $map );
	}
}

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/class-wk-pntpc-post-types.php';
require_once __DIR__ . '/../includes/class-wk-pntpc-public-renderer.php';
