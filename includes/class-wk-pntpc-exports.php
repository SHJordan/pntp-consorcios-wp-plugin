<?php
/**
 * CSV (Formula-Injection-safe + LGPD CPF masking) and JSON exports for PNTP Consórcios Públicos.
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WK_PNTPC_Exports {

	public static function init(): void {
		add_action( 'template_redirect', array( __CLASS__, 'maybe_export' ), 5 );
	}

	public static function maybe_export(): void {
		if ( ! isset( $_GET['wk_pntpc_export'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$format = sanitize_key( (string) wp_unslash( $_GET['wk_pntpc_export'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $format, array( 'csv', 'json' ), true ) ) {
			return;
		}

		$cpt = self::resolve_current_cpt();
		if ( '' === $cpt ) {
			return;
		}

		$visao = isset( $_GET['visao'] ) ? sanitize_key( (string) wp_unslash( $_GET['visao'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ano   = isset( $_GET['ano'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['ano'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$busca = isset( $_GET['busca'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['busca'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$posts = self::query_posts_for_export( $cpt, $visao, $ano, $busca );
		$rows  = self::build_rows( $cpt, $posts );

		$filename = $cpt . ( '' !== $visao ? '-' . $visao : '' ) . '-' . gmdate( 'Ymd' );
		if ( 'json' === $format ) {
			nocache_headers();
			header( 'Content-Type: application/json; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename="' . $filename . '.json"' );
			echo wp_json_encode(
				array(
					'plugin'    => 'pntp-consorcios-wp-plugin',
					'post_type' => $cpt,
					'visao'     => $visao,
					'gerado_em' => gmdate( 'c' ),
					'total'     => count( $rows ),
					'itens'     => $rows,
				),
				JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
			);
			exit;
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '.csv"' );
		$out = fopen( 'php://output', 'w' );
		if ( false !== $out ) {
			fwrite( $out, "\xEF\xBB\xBF" );
			if ( ! empty( $rows ) ) {
				fputcsv( $out, array_keys( $rows[0] ), ';' );
				foreach ( $rows as $row ) {
					fputcsv( $out, array_map( 'wk_pntpc_csv_safe_value', array_values( $row ) ), ';' );
				}
			}
			fclose( $out );
		}
		exit;
	}

	private static function resolve_current_cpt(): string {
		foreach ( WK_PNTPC_Post_Types::get_post_types() as $cpt ) {
			if ( is_post_type_archive( $cpt ) ) {
				return $cpt;
			}
		}
		return '';
	}

	/**
	 * Query matching posts for export.
	 *
	 * @return array<int, WP_Post>
	 */
	private static function query_posts_for_export( string $cpt, string $visao, string $ano, string $busca ): array {
		$args = array(
			'post_type'      => $cpt,
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		$meta_query = array();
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
			$args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		}
		if ( '' !== $busca ) {
			$args['s'] = $busca;
		}

		$query = new WP_Query( $args );
		return is_array( $query->posts ) ? $query->posts : array();
	}

	/**
	 * Build normalized associative rows per CPT.
	 *
	 * @param string              $cpt   CPT slug.
	 * @param array<int, WP_Post> $posts Posts.
	 * @return array<int, array<string, string>>
	 */
	public static function build_rows( string $cpt, array $posts ): array {
		$rows = array();
		foreach ( $posts as $post ) {
			$id = (int) $post->ID;
			if ( WK_PNTPC_Post_Types::CPT_GOVERNANCA === $cpt ) {
				$rows[] = array(
					'titulo'          => wk_pntpc_mask_cpf( get_the_title( $id ) ),
					'tipo_ato'        => (string) wk_pntpc_get_field( 'tipo_ato', $id ),
					'exercicio'       => (string) wk_pntpc_get_field( 'exercicio', $id ),
					'numero'          => (string) wk_pntpc_get_field( 'numero_documento', $id ),
					'data_publicacao' => (string) wk_pntpc_get_field( 'data_publicacao', $id ),
					'dirigentes'      => wk_pntpc_mask_cpf( (string) wk_pntpc_get_field( 'dirigentes', $id ) ),
					'vigencia'        => (string) wk_pntpc_get_field( 'vigencia', $id ),
					'documento_url'   => wk_pntpc_resolve_file_url( wk_pntpc_get_field( 'arquivo_documento', $id ), (string) wk_pntpc_get_field( 'link_documento', $id ) ),
					'permalink'       => (string) get_permalink( $id ),
				);
			} elseif ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt ) {
				$rows[] = array(
					'titulo'            => wk_pntpc_mask_cpf( get_the_title( $id ) ),
					'tipo_instrumento'  => (string) wk_pntpc_get_field( 'tipo_instrumento', $id ),
					'exercicio'         => (string) wk_pntpc_get_field( 'exercicio', $id ),
					'numero'            => (string) wk_pntpc_get_field( 'numero_instrumento', $id ),
					'ente_participante' => (string) wk_pntpc_get_field( 'ente_participante', $id ),
					'valor_previsto'    => (string) wk_pntpc_get_field( 'valor_previsto', $id ),
					'valor_realizado'   => (string) wk_pntpc_get_field( 'valor_realizado', $id ),
					'vigencia'          => (string) wk_pntpc_get_field( 'vigencia', $id ),
					'situacao'          => (string) wk_pntpc_get_field( 'situacao', $id ),
					'documento_url'     => wk_pntpc_resolve_file_url( wk_pntpc_get_field( 'arquivo_documento', $id ), (string) wk_pntpc_get_field( 'link_documento', $id ) ),
					'permalink'         => (string) get_permalink( $id ),
				);
			} else {
				$rows[] = array(
					'municipio'        => (string) ( wk_pntpc_get_field( 'municipio', $id ) ?: get_the_title( $id ) ),
					'uf'               => (string) wk_pntpc_get_field( 'uf', $id ),
					'codigo_ibge'      => (string) wk_pntpc_get_field( 'codigo_ibge', $id ),
					'cnpj'             => (string) wk_pntpc_get_field( 'cnpj', $id ),
					'representante'    => wk_pntpc_mask_cpf( (string) wk_pntpc_get_field( 'representante', $id ) ),
					'data_adesao'      => (string) wk_pntpc_get_field( 'data_adesao', $id ),
					'lei_ratificadora' => (string) wk_pntpc_get_field( 'lei_ratificadora', $id ),
					'situacao'         => (string) wk_pntpc_get_field( 'situacao', $id ),
					'site_oficial'     => (string) wk_pntpc_get_field( 'site_oficial', $id ),
					'permalink'        => (string) get_permalink( $id ),
				);
			}
		}
		return $rows;
	}
}
