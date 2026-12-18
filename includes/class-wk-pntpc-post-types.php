<?php
/**
 * Custom Post Types for PNTP Consórcios Públicos (Dimensão 25 + Critério 11.11).
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WK_PNTPC_Post_Types {

	public const CPT_GOVERNANCA   = 'pntpc_governanca';
	public const CPT_INSTRUMENTOS = 'pntpc_instrumentos';
	public const CPT_ENTES        = 'pntpc_entes';

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
		add_filter( 'wk_pntp_transparency_hub_sections', array( __CLASS__, 'register_hub_section' ) );
	}

	/**
	 * Return all CPT slugs managed by this plugin.
	 *
	 * @return array<int, string>
	 */
	public static function get_post_types(): array {
		return array(
			self::CPT_GOVERNANCA,
			self::CPT_INSTRUMENTOS,
			self::CPT_ENTES,
		);
	}

	public static function is_consorcios_query(): bool {
		foreach ( self::get_post_types() as $cpt ) {
			if ( is_post_type_archive( $cpt ) || is_singular( $cpt ) ) {
				return true;
			}
		}
		return false;
	}

	public static function register_post_types(): void {
		register_post_type(
			self::CPT_GOVERNANCA,
			array(
				'labels'             => array(
					'name'          => 'Governança do Consórcio',
					'singular_name' => 'Ato de Governança',
					'menu_name'     => 'PNTP Consórcio',
					'add_new_item'  => 'Adicionar Ato de Governança',
					'edit_item'     => 'Editar Ato de Governança',
				),
				'public'             => true,
				'has_archive'        => wk_pntpc_prefixed_slug( 'consorcio' ),
				'rewrite'            => array(
					'slug'       => wk_pntpc_prefixed_slug( 'consorcio' ),
					'with_front' => false,
				),
				'show_in_rest'       => true,
				'menu_icon'          => 'dashicons-networking',
				'menu_position'      => 29,
				'supports'           => array( 'title', 'editor', 'custom-fields' ),
			)
		);

		register_post_type(
			self::CPT_INSTRUMENTOS,
			array(
				'labels'             => array(
					'name'          => 'Rateio, Programa e Orçamento',
					'singular_name' => 'Instrumento do Consórcio',
					'menu_name'     => 'Rateio & Orçamento',
					'add_new_item'  => 'Adicionar Instrumento / Orçamento',
					'edit_item'     => 'Editar Instrumento / Orçamento',
				),
				'public'             => true,
				'has_archive'        => wk_pntpc_prefixed_slug( 'contratos-de-rateio-e-programa' ),
				'rewrite'            => array(
					'slug'       => wk_pntpc_prefixed_slug( 'contratos-de-rateio-e-programa' ),
					'with_front' => false,
				),
				'show_in_rest'       => true,
				'show_in_menu'       => 'edit.php?post_type=' . self::CPT_GOVERNANCA,
				'supports'           => array( 'title', 'editor', 'custom-fields' ),
			)
		);

		register_post_type(
			self::CPT_ENTES,
			array(
				'labels'             => array(
					'name'          => 'Entes Consorciados',
					'singular_name' => 'Ente Consorciado',
					'menu_name'     => 'Entes Consorciados',
					'add_new_item'  => 'Adicionar Ente Consorciado',
					'edit_item'     => 'Editar Ente Consorciado',
				),
				'public'             => true,
				'has_archive'        => wk_pntpc_prefixed_slug( 'entes-consorciados' ),
				'rewrite'            => array(
					'slug'       => wk_pntpc_prefixed_slug( 'entes-consorciados' ),
					'with_front' => false,
				),
				'show_in_rest'       => true,
				'show_in_menu'       => 'edit.php?post_type=' . self::CPT_GOVERNANCA,
				'supports'           => array( 'title', 'editor', 'custom-fields' ),
			)
		);
	}

	/**
	 * Append Consórcio Público section to the PNTP Transparency Hub when active.
	 *
	 * @param array<int, array<string, mixed>> $sections Hub sections.
	 * @return array<int, array<string, mixed>>
	 */
	public static function register_hub_section( array $sections ): array {
		$sections[] = array(
			'id'          => 'dimensao-25',
			'title'       => 'Consórcios Públicos (Dim. 25 e 11.11)',
			'description' => 'Atividades finalísticas dos consórcios públicos (Lei nº 11.107/2005): protocolo de intenções, estatuto, atas, contratos de rateio e programa, orçamento e entes consorciados.',
			'items'       => array(
				array(
					'title'       => 'Governança e Atos Constitutivos',
					'description' => 'Protocolo de intenções (25.1), estatuto (25.2), ata de eleição dos dirigentes (25.5) e atas da assembleia geral (25.6).',
					'url'         => get_post_type_archive_link( self::CPT_GOVERNANCA ),
				),
				array(
					'title'       => 'Contratos de Rateio, Programa e Orçamento',
					'description' => 'Contratos de rateio (25.3), contratos de programa (25.4) e orçamento do consórcio público (11.11).',
					'url'         => get_post_type_archive_link( self::CPT_INSTRUMENTOS ),
				),
				array(
					'title'       => 'Entes Consorciados',
					'description' => 'Relação dos municípios integrantes do consórcio público (25.7).',
					'url'         => get_post_type_archive_link( self::CPT_ENTES ),
				),
			),
		);
		return $sections;
	}
}
