<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ConsorciosHelpersTest extends TestCase {

	public function test_prefixed_slug_uses_transparencia_default(): void {
		$this->assertSame( 'transparencia/consorcio', wk_pntpc_prefixed_slug( 'consorcio' ) );
		$this->assertSame( 'transparencia/contratos-de-rateio-e-programa', wk_pntpc_prefixed_slug( 'contratos-de-rateio-e-programa' ) );
		$this->assertSame( 'transparencia/entes-consorciados', wk_pntpc_prefixed_slug( 'entes-consorciados' ) );
	}

	public function test_mask_cpf_preserves_cnpj_and_protocols(): void {
		$this->assertSame( 'Prefeito ***.456.789-**', wk_pntpc_mask_cpf( 'Prefeito 123.456.789-01' ) );
		$this->assertSame( 'CNPJ 12.345.678/0001-99', wk_pntpc_mask_cpf( 'CNPJ 12.345.678/0001-99' ) );
		$this->assertSame( 'Contrato 20260001234', wk_pntpc_mask_cpf( 'Contrato 20260001234' ) );
	}

	public function test_csv_safe_value_prevents_formula_injection(): void {
		$this->assertSame( "'=CMD|' /C calc'!A0", wk_pntpc_csv_safe_value( "=CMD|' /C calc'!A0" ) );
		$this->assertSame( "'+SUM(A1:A2)", wk_pntpc_csv_safe_value( '+SUM(A1:A2)' ) );
		$this->assertSame( '-1250.50', wk_pntpc_csv_safe_value( '-1250.50' ) );
		$this->assertSame( 'Consórcio Intermunicipal', wk_pntpc_csv_safe_value( 'Consórcio Intermunicipal' ) );
	}

	public function test_format_money_and_date(): void {
		$this->assertSame( 'R$ 1.250.000,50', wk_pntpc_format_money( 1250000.5 ) );
		$this->assertSame( '—', wk_pntpc_format_money( '' ) );
		$this->assertSame( '15/03/2026', wk_pntpc_format_date( '2026-03-15' ) );
		$this->assertSame( '15/03/2026', wk_pntpc_format_date( '20260315' ) );
	}

	public function test_module_configs_cover_all_cpts(): void {
		$cpts = WK_PNTPC_Post_Types::get_post_types();
		$this->assertCount( 3, $cpts );
		foreach ( $cpts as $cpt ) {
			$cfg = WK_PNTPC_Public_Renderer::get_module_config( $cpt );
			$this->assertNotEmpty( $cfg['title'] );
			$this->assertNotEmpty( $cfg['kicker'] );
		}
		$gov  = WK_PNTPC_Public_Renderer::get_module_config( WK_PNTPC_Post_Types::CPT_GOVERNANCA );
		$inst = WK_PNTPC_Public_Renderer::get_module_config( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS );
		$this->assertArrayHasKey( 'protocolo', $gov['tabs'] );
		$this->assertArrayHasKey( 'estatuto', $gov['tabs'] );
		$this->assertArrayHasKey( 'eleicao', $gov['tabs'] );
		$this->assertArrayHasKey( 'assembleias', $gov['tabs'] );
		$this->assertArrayHasKey( 'rateio', $inst['tabs'] );
		$this->assertArrayHasKey( 'programa', $inst['tabs'] );
		$this->assertArrayHasKey( 'orcamento', $inst['tabs'] );
	}
}
