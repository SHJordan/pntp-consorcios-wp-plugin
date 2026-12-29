<?php
/**
 * Unified single view for PNTP Consórcios Públicos CPTs.
 *
 * Uses canonical `wk-pntp-ds` primitives and `--pntp-*` tokens from `pntp-wp-plugin`.
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$pid          = (int) get_the_ID();
	$cpt          = (string) get_post_type( $pid );
	$config       = WK_PNTPC_Public_Renderer::get_module_config( $cpt );
	$base_url     = (string) get_post_type_archive_link( $cpt );
	$hub_url      = home_url( '/' . wk_pntpc_get_url_prefix() . '/' );
	$doc_url      = wk_pntpc_resolve_file_url( wk_pntpc_get_field( 'arquivo_documento', $pid ), (string) wk_pntpc_get_field( 'link_documento', $pid ) );
	$masked_title = wk_pntpc_mask_cpf( get_the_title( $pid ) );

	$meta_fields = array(
		'Exercício'                => (string) wk_pntpc_get_field( 'exercicio', $pid ),
		'Número / Identificação'   => (string) ( wk_pntpc_get_field( 'numero_documento', $pid ) ?: wk_pntpc_get_field( 'numero_instrumento', $pid ) ),
		'Ente / Município'         => (string) ( wk_pntpc_get_field( 'ente_participante', $pid ) ?: wk_pntpc_get_field( 'municipio', $pid ) ),
		'UF'                       => strtoupper( (string) wk_pntpc_get_field( 'uf', $pid ) ),
		'Código IBGE'              => (string) wk_pntpc_get_field( 'codigo_ibge', $pid ),
		'CNPJ'                     => (string) wk_pntpc_get_field( 'cnpj', $pid ),
		'Dirigentes / Repres.'     => wk_pntpc_mask_cpf( (string) ( wk_pntpc_get_field( 'dirigentes', $pid ) ?: wk_pntpc_get_field( 'representante', $pid ) ) ),
		'Lei ratificadora'         => (string) wk_pntpc_get_field( 'lei_ratificadora', $pid ),
		'Data de publicação'       => wk_pntpc_format_date( (string) wk_pntpc_get_field( 'data_publicacao', $pid ) ),
		'Data de adesão'           => wk_pntpc_format_date( (string) wk_pntpc_get_field( 'data_adesao', $pid ) ),
		'Vigência / Mandato'       => (string) wk_pntpc_get_field( 'vigencia', $pid ),
		'Valor previsto / receita' => '' !== (string) wk_pntpc_get_field( 'valor_previsto', $pid ) ? wk_pntpc_format_money( wk_pntpc_get_field( 'valor_previsto', $pid ) ) : '',
		'Valor repassado / desp.'  => '' !== (string) wk_pntpc_get_field( 'valor_realizado', $pid ) ? wk_pntpc_format_money( wk_pntpc_get_field( 'valor_realizado', $pid ) ) : '',
		'Situação'                 => (string) wk_pntpc_get_field( 'situacao', $pid ),
	);
	$money_labels = array( 'Valor previsto / receita', 'Valor repassado / desp.' );
	$site_oficial = (string) wk_pntpc_get_field( 'site_oficial', $pid );
	$resumo       = (string) ( wk_pntpc_get_field( 'resumo', $pid ) ?: wk_pntpc_get_field( 'objeto', $pid ) );
	$raw_content  = function_exists( 'get_the_content' ) ? trim( (string) get_the_content() ) : '';
	$rendered_meta = array_filter(
		$meta_fields,
		static fn ( string $val ): bool => '' !== $val && '—' !== $val
	);
	?>
	<main id="main" class="pntp-shell pntp-shell--detail wk-pntpc-view">
		<?php
		if ( function_exists( 'do_action' ) ) {
			do_action( 'pntp_importer_render_quickjump' );
		}
		?>
		<nav class="pntp-breadcrumb" aria-label="Caminho de navegação">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a></li>
				<li aria-hidden="true">/</li>
				<li><a href="<?php echo esc_url( $hub_url ); ?>">Transparência</a></li>
				<li aria-hidden="true">/</li>
				<li><a href="<?php echo esc_url( $base_url ); ?>"><?php echo esc_html( $config['title'] ); ?></a></li>
				<li aria-hidden="true">/</li>
				<li aria-current="page"><?php echo esc_html( $masked_title ); ?></li>
			</ol>
		</nav>

		<header class="pntp-page-head">
			<div class="pntp-page-head__main">
				<h1><?php echo esc_html( $masked_title ); ?></h1>
				<p class="pntp-page-head__lead"><?php echo esc_html( $config['title'] ); ?></p>
			</div>
			<?php if ( '' !== $doc_url || '' !== $site_oficial ) : ?>
				<div class="pntp-page-head__actions">
					<?php if ( '' !== $doc_url ) : ?>
						<a class="pntp-btn pntp-btn--primary" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer">Baixar / Abrir documento ↗</a>
					<?php endif; ?>
					<?php if ( '' !== $site_oficial ) : ?>
						<a class="pntp-btn pntp-btn--secondary" href="<?php echo esc_url( $site_oficial ); ?>" target="_blank" rel="noopener noreferrer">Portal oficial ↗</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</header>

		<article class="pntp-detail-sheet">
			<?php if ( '' !== $resumo || '' !== $raw_content ) : ?>
				<section class="pntp-detail-section">
					<h2>Descrição</h2>
					<?php if ( '' !== $resumo ) : ?>
						<p class="wk-pntpc-detail-summary"><?php echo esc_html( wk_pntpc_mask_cpf( $resumo ) ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $raw_content ) : ?>
						<div class="wk-pntpc-detail-content"><?php the_content(); ?></div>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $rendered_meta ) ) : ?>
				<section class="pntp-detail-section">
					<h2>Detalhamento do registro</h2>
					<dl class="pntp-dl">
						<?php foreach ( $rendered_meta as $label => $val ) : ?>
							<div class="pntp-dl__item">
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd<?php echo in_array( $label, $money_labels, true ) ? ' class="pntp-money"' : ''; ?>><?php echo esc_html( $val ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</section>
			<?php endif; ?>

			<div class="pntp-detail-actions">
				<?php if ( '' !== $doc_url ) : ?>
					<a class="pntp-btn pntp-btn--primary" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer">Baixar / Abrir documento ↗</a>
				<?php endif; ?>
				<a class="pntp-btn pntp-btn--secondary pntp-btn--back" href="<?php echo esc_url( $base_url ); ?>">← Voltar à listagem</a>
			</div>
		</article>
	</main>
<?php
endwhile;
get_footer();
