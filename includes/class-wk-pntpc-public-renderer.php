<?php
/**
 * Template loader & metadata registry for PNTP Consórcios Públicos (Dimensão 25 + Critério 11.11).
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WK_PNTPC_Public_Renderer {

	public const PUBLIC_STYLE_HANDLE  = 'wk-pntpc-public';
	public const PUBLIC_SCRIPT_HANDLE = 'wk-pntpc-public';

	public static function init(): void {
		add_filter( 'template_include', array( __CLASS__, 'route_templates' ), 50 );
		add_action( 'pre_get_posts', array( __CLASS__, 'filter_archive_query' ) );
	}

	/**
	 * Resolve public stylesheet dependencies, declaring `wk-pntp-ds` when registered by Core.
	 *
	 * @return string[]
	 */
	public static function get_style_dependencies(): array {
		return ( function_exists( 'wp_style_is' ) && wp_style_is( 'wk-pntp-ds', 'registered' ) )
			? array( 'wk-pntp-ds' )
			: array();
	}

	/**
	 * Enqueue frontend stylesheet (with conditional `wk-pntp-ds` dependency) and PJAX script.
	 */
	public static function enqueue_assets(): void {
		if ( ! WK_PNTPC_Post_Types::is_consorcios_query() ) {
			return;
		}
		wp_enqueue_style(
			self::PUBLIC_STYLE_HANDLE,
			WK_PNTPC_URL . 'assets/css/public.css',
			self::get_style_dependencies(),
			WK_PNTPC_VERSION
		);
		wp_enqueue_script(
			self::PUBLIC_SCRIPT_HANDLE,
			WK_PNTPC_URL . 'assets/js/public.js',
			array(),
			WK_PNTPC_VERSION,
			true
		);
	}

	/**
	 * Map semantic status strings to canonical `.pntp-badge` modifier classes (4px radius, no pills).
	 */
	public static function get_status_badge_class( string $status ): string {
		$norm = strtolower( trim( function_exists( 'remove_accents' ) ? remove_accents( $status ) : $status ) );
		if ( '' === $norm || '—' === $norm || '-' === $norm ) {
			return 'pntp-badge pntp-badge--neutral';
		}
		foreach ( array( 'inativ', 'irreg', 'desativ', 'cancel', 'encerrad', 'desligad', 'retirad' ) as $danger ) {
			if ( str_contains( $norm, $danger ) ) {
				return 'pntp-badge pntp-badge--danger';
			}
		}
		foreach ( array( 'suspens', 'pendente', 'andamento', 'analise', 'aguard' ) as $warn ) {
			if ( str_contains( $norm, $warn ) ) {
				return 'pntp-badge pntp-badge--warn';
			}
		}
		foreach ( array( 'ativo', 'ativa', 'vigente', 'regular', 'publicad' ) as $ok ) {
			if ( str_contains( $norm, $ok ) ) {
				return 'pntp-badge pntp-badge--ok';
			}
		}
		return 'pntp-badge pntp-badge--neutral';
	}

	public static function route_templates( string $template ): string {
		foreach ( WK_PNTPC_Post_Types::get_post_types() as $cpt ) {
			if ( is_post_type_archive( $cpt ) ) {
				return WK_PNTPC_PATH . 'templates/archive-pntpc.php';
			}
			if ( is_singular( $cpt ) ) {
				return WK_PNTPC_PATH . 'templates/single-pntpc.php';
			}
		}
		return $template;
	}

	public static function filter_archive_query( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		$cpt = self::resolve_query_cpt( $query );
		if ( '' === $cpt ) {
			return;
		}

		$query->set( 'posts_per_page', 15 );
		$pagina = isset( $_GET['pagina'] ) ? max( 1, absint( $_GET['pagina'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$query->set( 'paged', $pagina );

		$meta_query = array();
		$visao      = isset( $_GET['visao'] ) ? sanitize_key( (string) wp_unslash( $_GET['visao'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ano        = isset( $_GET['ano'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['ano'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$busca      = isset( $_GET['busca'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['busca'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( '' !== $visao ) {
			if ( WK_PNTPC_Post_Types::CPT_GOVERNANCA === $cpt ) {
				$meta_query[] = array(
					'key'   => 'tipo_ato',
					'value' => $visao,
				);
			} elseif ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt ) {
				$meta_query[] = array(
					'key'   => 'tipo_instrumento',
					'value' => $visao,
				);
			}
		}
		if ( '' !== $ano && preg_match( '/^\d{4}$/', $ano ) ) {
			$meta_query[] = array(
				'key'   => 'exercicio',
				'value' => $ano,
			);
		}
		if ( ! empty( $meta_query ) ) {
			$query->set( 'meta_query', $meta_query );
		}
		if ( '' !== $busca ) {
			$query->set( 's', $busca );
		}
	}

	private static function resolve_query_cpt( WP_Query $query ): string {
		foreach ( WK_PNTPC_Post_Types::get_post_types() as $cpt ) {
			if ( $query->is_post_type_archive( $cpt ) ) {
				return $cpt;
			}
		}
		return '';
	}

	/**
	 * Dimension configuration (kicker, title, description, tabs, columns).
	 *
	 * @param string $cpt CPT slug.
	 * @return array<string, mixed>
	 */
	public static function get_module_config( string $cpt ): array {
		$configs = array(
			WK_PNTPC_Post_Types::CPT_GOVERNANCA   => array(
				'kicker'      => 'Dimensão 25 · Atividades Finalísticas (Lei nº 11.107/2005)',
				'title'       => 'Governança e Atos Constitutivos do Consórcio',
				'description' => 'Protocolo de intenções (25.1), estatuto do consórcio (25.2), ata de eleição dos atuais dirigentes (25.5) e atas da assembleia geral (25.6).',
				'anchor'      => 'dimensao-25',
				'has_ano'     => true,
				'tabs'        => array(
					''            => 'Todos os Atos',
					'protocolo'   => '25.1 Protocolo de Intenções',
					'estatuto'    => '25.2 Estatuto do Consórcio',
					'eleicao'     => '25.5 Ata de Eleição',
					'assembleias' => '25.6 Atas da Assembleia Geral',
				),
				'type_labels' => array(
					'protocolo'   => 'Protocolo de Intenções',
					'estatuto'    => 'Estatuto',
					'eleicao'     => 'Ata de Eleição',
					'assembleias' => 'Assembleia Geral',
				),
			),
			WK_PNTPC_Post_Types::CPT_INSTRUMENTOS => array(
				'kicker'      => 'Dimensão 25 e Critério 11.11 · Rateio, Programa e Orçamento',
				'title'       => 'Contratos de Rateio, Programa e Orçamento',
				'description' => 'Contratos de rateio (25.3), contratos de programa (25.4) e orçamento do consórcio público com estimativa de receita e fixação de despesa (11.11).',
				'anchor'      => 'dimensao-25',
				'has_ano'     => true,
				'tabs'        => array(
					''          => 'Todos os Instrumentos',
					'rateio'    => '25.3 Contratos de Rateio',
					'programa'  => '25.4 Contratos de Programa',
					'orcamento' => '11.11 Orçamento do Consórcio',
				),
				'type_labels' => array(
					'rateio'    => 'Contrato de Rateio',
					'programa'  => 'Contrato de Programa',
					'orcamento' => 'Orçamento do Consórcio',
				),
			),
			WK_PNTPC_Post_Types::CPT_ENTES        => array(
				'kicker'      => 'Dimensão 25 · Critério 25.7',
				'title'       => 'Entes Consorciados',
				'description' => 'Relação dos municípios integrantes do consórcio público, com representantes legais, leis ratificadoras e situação cadastral.',
				'anchor'      => 'dimensao-25',
				'has_ano'     => false,
				'tabs'        => array(),
				'type_labels' => array(),
			),
		);

		return $configs[ $cpt ] ?? $configs[ WK_PNTPC_Post_Types::CPT_GOVERNANCA ];
	}
}
