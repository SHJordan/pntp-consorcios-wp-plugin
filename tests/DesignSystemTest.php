<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DesignSystemTest extends TestCase {

	protected function setUp(): void {
		WK_PNTPC_Test_State::reset();
		$_GET = array();
	}

	protected function tearDown(): void {
		$_GET = array();
	}

	public function test_enqueue_assets_uses_conditional_wk_pntp_ds_dependency_and_scopes_to_consorcios(): void {
		// Unrelated page -> does not enqueue.
		WK_PNTPC_Public_Renderer::enqueue_assets();
		$this->assertArrayNotHasKey( WK_PNTPC_Public_Renderer::PUBLIC_STYLE_HANDLE, WK_PNTPC_Test_State::$enqueued_styles );

		// Consórcios archive without wk-pntp-ds registered -> standalone empty deps.
		WK_PNTPC_Test_State::$archive_cpt = WK_PNTPC_Post_Types::CPT_GOVERNANCA;
		WK_PNTPC_Public_Renderer::enqueue_assets();
		$this->assertSame(
			array(),
			WK_PNTPC_Test_State::$enqueued_styles[ WK_PNTPC_Public_Renderer::PUBLIC_STYLE_HANDLE ]['deps']
		);

		// Consórcios archive WITH wk-pntp-ds registered -> declares wk-pntp-ds dependency.
		WK_PNTPC_Test_State::reset();
		WK_PNTPC_Test_State::$archive_cpt         = WK_PNTPC_Post_Types::CPT_INSTRUMENTOS;
		WK_PNTPC_Test_State::$registered_styles[] = 'wk-pntp-ds';
		WK_PNTPC_Public_Renderer::enqueue_assets();
		$this->assertSame(
			array( 'wk-pntp-ds' ),
			WK_PNTPC_Test_State::$enqueued_styles[ WK_PNTPC_Public_Renderer::PUBLIC_STYLE_HANDLE ]['deps']
		);
		$this->assertArrayHasKey( WK_PNTPC_Public_Renderer::PUBLIC_SCRIPT_HANDLE, WK_PNTPC_Test_State::$enqueued_scripts );

		// Plugin bootstrap hooks wp_enqueue_scripts at priority 20 (after Core priority 10).
		$bootstrap_src = (string) file_get_contents( dirname( __DIR__ ) . '/pntp-consorcios.php' );
		$this->assertStringContainsString( "array( 'WK_PNTPC_Public_Renderer', 'enqueue_assets' )", $bootstrap_src );
		$this->assertMatchesRegularExpression( '/wp_enqueue_scripts[\s\S]*20\s*\)/', $bootstrap_src );
	}

	public function test_public_css_eliminates_duplication_and_covers_focus_hc_mobile_and_print(): void {
		$css_path = dirname( __DIR__ ) . '/assets/css/public.css';
		$this->assertFileExists( $css_path );
		$css   = (string) file_get_contents( $css_path );
		$lines = count( file( $css_path ) ?: array() );

		// Drastically smaller than legacy 7,885 B / 397-line duplicated stylesheet.
		$this->assertLessThan( 4800, strlen( $css ) );
		$this->assertLessThan( 80, $lines );

		// Standalone fallback preserves overflow-x: auto and semantic badge colors without wk-pntp-ds.
		$this->assertStringContainsString( '.pntp-table-wrap) { width: 100%; overflow-x: auto;', $css );
		$this->assertMatchesRegularExpression( '/\.pntp-badge--danger\)\s*\{[^}]*background\s*:[^}]*color\s*:/', $css );
		$this->assertMatchesRegularExpression( '/\.pntp-badge--warn\)\s*\{[^}]*background\s*:[^}]*color\s*:/', $css );
		$this->assertMatchesRegularExpression( '/\.pntp-badge--ok\)\s*\{[^}]*background\s*:[^}]*color\s*:/', $css );

		// Never redeclares Core institutional primary token; zero 999px pills; zero uppercase micro-labels.
		$this->assertDoesNotMatchRegularExpression( '/--pntp-primary\s*:/', $css );
		$this->assertDoesNotMatchRegularExpression( '/border-radius\s*:\s*999px/', $css );
		$this->assertDoesNotMatchRegularExpression( '/text-transform\s*:\s*uppercase/i', $css );

		// Minimal :where(...) standalone fallback & table link button-contrast guard.
		$this->assertStringContainsString( ':where(.wk-pntpc-view', $css );
		$this->assertStringContainsString( '.pntp-table a:not(.pntp-btn)', $css );

		// Previously missing accessibility/responsive/print gaps are now covered.
		$this->assertStringContainsString( ':focus-visible', $css );
		$this->assertStringContainsString( 'html.wk-pntp-high-contrast', $css );
		$this->assertMatchesRegularExpression( '/html\.wk-pntp-high-contrast[^{]*\.pntp-breadcrumb\s+\[aria-current="page"\][^{]*\{[^}]*color\s*:\s*#ffffff/i', $css );
		$this->assertMatchesRegularExpression( '/html\.wk-pntp-high-contrast[^{]*td\[data-label\]::before[^{]*\{[^}]*color\s*:\s*#ffff00/i', $css );
		$this->assertStringContainsString( '@media (prefers-reduced-motion: reduce)', $css );
		$this->assertStringContainsString( '@media (max-width: 640px)', $css );

		$print_pos = strpos( $css, '@media print' );
		$this->assertNotFalse( $print_pos );
		$print_block = substr( $css, $print_pos );
		foreach ( array( '.wk-pntpc-progress-bar', '.pntp-quickjump-bar', '.pntp-tabs', '.pntp-filters', '.pntp-page-head__actions', '.pntp-pagination', 'display: none !important;' ) as $needle ) {
			$this->assertStringContainsString( $needle, $print_block );
		}
	}

	public function test_archive_template_renders_editorial_ds_for_all_three_cpts(): void {
		WK_PNTPC_Test_State::$action_callbacks['pntp_importer_render_quickjump'] = static function (): void {
			echo '<div class="pntp-quickjump-bar pntp-quickjump-bar--inline"></div>';
		};

		// 1. Governança (Dim. 25.1, 25.2, 25.5, 25.6).
		$gov_post = WK_PNTPC_Test_State::add_post(
			101,
			WK_PNTPC_Post_Types::CPT_GOVERNANCA,
			'Protocolo de Intenções do Consórcio',
			array(
				'tipo_ato'         => 'protocolo',
				'numero_documento' => 'PI 01/2025',
				'exercicio'        => '2026',
				'data_publicacao'  => '2026-01-15',
				'link_documento'   => 'https://example.org/docs/protocolo.pdf',
			)
		);
		$gov_html = $this->renderArchiveTemplate( WK_PNTPC_Post_Types::CPT_GOVERNANCA, array( $gov_post ), 1, 1 );
		$this->assertArchiveEditorialContract( $gov_html, true );
		$this->assertStringContainsString( 'class="pntp-badge pntp-badge--neutral"', $gov_html );

		// 2. Instrumentos (Dim. 25.3, 25.4 + 11.11) with pagination and currency is-num.
		$inst_post = WK_PNTPC_Test_State::add_post(
			201,
			WK_PNTPC_Post_Types::CPT_INSTRUMENTOS,
			'Contrato de Rateio nº 04/2026',
			array(
				'tipo_instrumento'   => 'rateio',
				'numero_instrumento' => 'CR-04/2026',
				'ente_participante'  => 'Município Exemplo',
				'exercicio'          => '2026',
				'valor_previsto'     => '500000.00',
				'valor_realizado'    => '250000.00',
				'link_documento'     => 'https://example.org/docs/rateio.pdf',
			)
		);
		$inst_html = $this->renderArchiveTemplate( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS, array( $inst_post ), 25, 2 );
		$this->assertArchiveEditorialContract( $inst_html, true );
		$this->assertStringContainsString( 'class="pntp-pagination"', $inst_html );
		$this->assertStringContainsString( 'class="page-numbers current"', $inst_html );
		$this->assertStringContainsString( 'data-label="Previsto / Receita" class="is-num"', $inst_html );
		$this->assertStringContainsString( 'data-label="Repassado / Despesa" class="is-num"', $inst_html );

		// 3. Entes Consorciados (Dim. 25.7) with semantic status badge and IBGE is-num.
		$ente_post = WK_PNTPC_Test_State::add_post(
			301,
			WK_PNTPC_Post_Types::CPT_ENTES,
			'Município Alfa',
			array(
				'municipio'        => 'Município Alfa',
				'uf'               => 'ba',
				'codigo_ibge'      => '2927408',
				'representante'    => 'Prefeita Ana 123.456.789-01',
				'lei_ratificadora' => 'Lei nº 987/2024',
				'situacao'         => 'Ativo',
				'site_oficial'     => 'https://alfa.ba.gov.br',
			)
		);
		$ente_html = $this->renderArchiveTemplate( WK_PNTPC_Post_Types::CPT_ENTES, array( $ente_post ), 1, 1 );
		$this->assertArchiveEditorialContract( $ente_html, false );
		$this->assertStringContainsString( 'class="pntp-badge pntp-badge--ok"', $ente_html );
		$this->assertStringContainsString( 'data-label="IBGE" class="is-num"', $ente_html );
		$this->assertStringContainsString( '***.456.789-**', $ente_html );
		$this->assertStringNotContainsString( '123.456.789-01', $ente_html );
	}

	public function test_archive_template_empty_state_uses_canonical_pntp_empty(): void {
		$html = $this->renderArchiveTemplate( WK_PNTPC_Post_Types::CPT_GOVERNANCA, array(), 0, 1 );
		$this->assertStringContainsString( 'class="pntp-empty"', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-empty', $html );
	}

	public function test_single_template_renders_detail_sheet_dl_quickjump_and_masks_cpf(): void {
		WK_PNTPC_Test_State::add_post(
			401,
			WK_PNTPC_Post_Types::CPT_INSTRUMENTOS,
			'Orçamento Consórcio 2026 — CPF 123.456.789-01',
			array(
				'exercicio'          => '2026',
				'numero_instrumento' => 'RES-12/2026',
				'ente_participante'  => 'Consórcio Regional',
				'valor_previsto'     => '1250000.50',
				'valor_realizado'    => '980000.00',
				'situacao'           => 'Vigente',
				'resumo'             => 'Aprovado pelo representante 123.456.789-01.',
				'link_documento'     => 'https://example.org/docs/orcamento.pdf',
			),
			'Texto complementar do orçamento anual.'
		);
		WK_PNTPC_Test_State::$singular_cpt    = WK_PNTPC_Post_Types::CPT_INSTRUMENTOS;
		WK_PNTPC_Test_State::$current_post_id = 401;
		WK_PNTPC_Test_State::$loop_index      = 0;
		WK_PNTPC_Test_State::$action_callbacks['pntp_importer_render_quickjump'] = static function (): void {
			echo '<div class="pntp-quickjump-bar pntp-quickjump-bar--inline"></div>';
		};

		ob_start();
		include dirname( __DIR__ ) . '/templates/single-pntpc.php';
		$html = (string) ob_get_clean();

		$this->assertStringContainsString( 'class="pntp-shell pntp-shell--detail wk-pntpc-view"', $html );
		$this->assertStringContainsString( 'class="pntp-breadcrumb"', $html );
		$this->assertStringContainsString( 'class="pntp-page-head"', $html );
		$this->assertStringContainsString( 'class="pntp-detail-sheet"', $html );
		$this->assertStringContainsString( 'class="pntp-detail-section"', $html );
		$this->assertStringContainsString( 'class="pntp-dl"', $html );
		$this->assertStringContainsString( 'class="pntp-dl__item"', $html );
		$this->assertStringContainsString( 'class="pntp-money"', $html );
		$this->assertStringContainsString( 'class="pntp-detail-actions"', $html );
		$this->assertStringContainsString( 'pntp-btn--back', $html );
		$this->assertLessThan( strpos( $html, 'class="pntp-breadcrumb"' ), strpos( $html, 'pntp-quickjump-bar--inline' ) );
		$this->assertStringContainsString( '***.456.789-**', $html );
		$this->assertStringNotContainsString( '123.456.789-01', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-hero', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-kicker', $html );
		$this->assertDoesNotMatchRegularExpression( '/\bstyle\s*=/i', $html );
	}

	public function test_status_badge_class_prioritizes_negative_prefixes_over_positive_substrings(): void {
		$this->assertSame( 'pntp-badge pntp-badge--ok', WK_PNTPC_Public_Renderer::get_status_badge_class( 'Ativo' ) );
		$this->assertSame( 'pntp-badge pntp-badge--danger', WK_PNTPC_Public_Renderer::get_status_badge_class( 'Inativo' ) );
		$this->assertSame( 'pntp-badge pntp-badge--danger', WK_PNTPC_Public_Renderer::get_status_badge_class( 'Irregular' ) );
		$this->assertSame( 'pntp-badge pntp-badge--danger', WK_PNTPC_Public_Renderer::get_status_badge_class( 'Retirado' ) );
		$this->assertSame( 'pntp-badge pntp-badge--warn', WK_PNTPC_Public_Renderer::get_status_badge_class( 'Suspenso' ) );
		$this->assertSame( 'pntp-badge pntp-badge--neutral', WK_PNTPC_Public_Renderer::get_status_badge_class( '—' ) );
	}

	public function test_pjax_js_supports_canonical_ds_selectors(): void {
		$js = (string) file_get_contents( dirname( __DIR__ ) . '/assets/js/public.js' );
		$this->assertStringContainsString( '[data-pntpc-region="archive"]', $js );
		$this->assertStringContainsString( '.pntp-tabs', $js );
		$this->assertStringContainsString( '.pntp-pagination', $js );
		$this->assertStringContainsString( '.pntp-filters', $js );
	}

	/**
	 * @param array<int, WP_Post> $posts Posts on current page.
	 */
	private function renderArchiveTemplate( string $cpt, array $posts, int $found_posts, int $max_pages ): string {
		global $wp_query;
		WK_PNTPC_Test_State::$archive_cpt = $cpt;
		$wp_query                         = new WP_Query();
		$wp_query->posts                  = $posts;
		$wp_query->found_posts            = $found_posts;
		$wp_query->max_num_pages          = $max_pages;

		ob_start();
		include dirname( __DIR__ ) . '/templates/archive-pntpc.php';
		return (string) ob_get_clean();
	}

	private function assertArchiveEditorialContract( string $html, bool $expect_tabs ): void {
		$this->assertStringContainsString( 'class="pntp-shell wk-pntpc-view" data-pntpc-region="archive"', $html );
		$this->assertStringContainsString( 'class="pntp-breadcrumb"', $html );
		$this->assertStringContainsString( 'class="pntp-page-head"', $html );
		$this->assertStringContainsString( 'class="pntp-page-head__lead"', $html );
		$this->assertStringContainsString( 'class="pntp-page-head__actions"', $html );
		$this->assertStringContainsString( 'class="pntp-filters"', $html );
		$this->assertStringContainsString( 'class="pntp-kpi-strip"', $html );
		$this->assertStringContainsString( 'class="pntp-kpi"', $html );
		$this->assertStringContainsString( 'class="pntp-table-wrap"', $html );
		$this->assertStringContainsString( 'class="pntp-table"', $html );
		$this->assertStringContainsString( 'data-no-pjax="1"', $html );

		if ( $expect_tabs ) {
			$this->assertStringContainsString( 'class="pntp-tabs"', $html );
			$this->assertStringContainsString( 'class="pntp-tab is-active"', $html );
		}

		// Quick-jump hook renders right above breadcrumb.
		$qj_pos = strpos( $html, 'pntp-quickjump-bar--inline' );
		$bc_pos = strpos( $html, 'class="pntp-breadcrumb"' );
		$this->assertNotFalse( $qj_pos );
		$this->assertNotFalse( $bc_pos );
		$this->assertLessThan( $bc_pos, $qj_pos );

		// Every <td> must carry a non-empty data-label for mobile card reflow.
		preg_match_all( '/<td\b[^>]*>/', $html, $tds );
		$this->assertNotEmpty( $tds[0] );
		foreach ( $tds[0] as $td_tag ) {
			$this->assertMatchesRegularExpression( '/data-label="[^"]+"/', $td_tag );
		}

		// Zero legacy blue hero, ALL CAPS kicker, legacy badge pills, or inline styles.
		$this->assertStringNotContainsString( 'wk-pntpc-hero', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-kicker', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-kpi-bar', $html );
		$this->assertStringNotContainsString( 'wk-pntpc-badge', $html );
		$this->assertDoesNotMatchRegularExpression( '/\bstyle\s*=/i', $html );
	}
}
