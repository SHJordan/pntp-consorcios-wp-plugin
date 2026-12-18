<?php
/**
 * Unified single view for PNTP Consórcios Públicos CPTs.
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$pid      = (int) get_the_ID();
	$cpt      = (string) get_post_type( $pid );
	$config   = WK_PNTPC_Public_Renderer::get_module_config( $cpt );
	$base_url = (string) get_post_type_archive_link( $cpt );
	$hub_url  = home_url( '/' . wk_pntpc_get_url_prefix() . '/' );
	$doc_url  = wk_pntpc_resolve_file_url( wk_pntpc_get_field( 'arquivo_documento', $pid ), (string) wk_pntpc_get_field( 'link_documento', $pid ) );

	$meta_fields = array(
		'Exercício'               => (string) wk_pntpc_get_field( 'exercicio', $pid ),
		'Número / Identificação'  => (string) ( wk_pntpc_get_field( 'numero_documento', $pid ) ?: wk_pntpc_get_field( 'numero_instrumento', $pid ) ),
		'Ente / Município'        => (string) ( wk_pntpc_get_field( 'ente_participante', $pid ) ?: wk_pntpc_get_field( 'municipio', $pid ) ),
		'UF'                      => strtoupper( (string) wk_pntpc_get_field( 'uf', $pid ) ),
		'Código IBGE'             => (string) wk_pntpc_get_field( 'codigo_ibge', $pid ),
		'CNPJ'                    => (string) wk_pntpc_get_field( 'cnpj', $pid ),
		'Dirigentes / Repres.'    => wk_pntpc_mask_cpf( (string) ( wk_pntpc_get_field( 'dirigentes', $pid ) ?: wk_pntpc_get_field( 'representante', $pid ) ) ),
		'Lei Ratificadora'        => (string) wk_pntpc_get_field( 'lei_ratificadora', $pid ),
		'Data de Publicação'      => wk_pntpc_format_date( (string) wk_pntpc_get_field( 'data_publicacao', $pid ) ),
		'Data de Adesão'          => wk_pntpc_format_date( (string) wk_pntpc_get_field( 'data_adesao', $pid ) ),
		'Vigência / Mandato'      => (string) wk_pntpc_get_field( 'vigencia', $pid ),
		'Valor Previsto / Receita' => '' !== (string) wk_pntpc_get_field( 'valor_previsto', $pid ) ? wk_pntpc_format_money( wk_pntpc_get_field( 'valor_previsto', $pid ) ) : '',
		'Valor Repassado / Desp.' => '' !== (string) wk_pntpc_get_field( 'valor_realizado', $pid ) ? wk_pntpc_format_money( wk_pntpc_get_field( 'valor_realizado', $pid ) ) : '',
		'Situação'                => (string) wk_pntpc_get_field( 'situacao', $pid ),
	);
	$site_oficial = (string) wk_pntpc_get_field( 'site_oficial', $pid );
	$resumo       = (string) ( wk_pntpc_get_field( 'resumo', $pid ) ?: wk_pntpc_get_field( 'objeto', $pid ) );
	?>
	<main id="main" class="wk-pntpc-shell wk-pntpc-shell--narrow">
		<nav class="wk-pntpc-breadcrumbs" aria-label="Caminho de navegação">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a></li>
				<li class="wk-pntpc-sep" aria-hidden="true">»</li>
				<li><a href="<?php echo esc_url( $hub_url ); ?>">Transparência</a></li>
				<li class="wk-pntpc-sep" aria-hidden="true">»</li>
				<li><a href="<?php echo esc_url( $base_url ); ?>"><?php echo esc_html( $config['title'] ); ?></a></li>
				<li class="wk-pntpc-sep" aria-hidden="true">»</li>
				<li aria-current="page"><?php echo esc_html( wk_pntpc_mask_cpf( get_the_title( $pid ) ) ); ?></li>
			</ol>
		</nav>

		<header class="wk-pntpc-hero">
			<div class="wk-pntpc-hero__text">
				<p class="wk-pntpc-kicker"><?php echo esc_html( $config['kicker'] ); ?></p>
				<h1><?php echo esc_html( wk_pntpc_mask_cpf( get_the_title( $pid ) ) ); ?></h1>
			</div>
			<div class="wk-pntpc-hero__actions">
				<?php if ( '' !== $doc_url ) : ?>
					<a class="wk-pntpc-btn wk-pntpc-btn--light" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer">Baixar / Abrir Documento ↗</a>
				<?php endif; ?>
				<?php if ( '' !== $site_oficial ) : ?>
					<a class="wk-pntpc-btn wk-pntpc-btn--light" href="<?php echo esc_url( $site_oficial ); ?>" target="_blank" rel="noopener noreferrer">Portal Oficial ↗</a>
				<?php endif; ?>
				<a class="wk-pntpc-btn wk-pntpc-btn--ghost" href="<?php echo esc_url( $base_url ); ?>">← Voltar à listagem</a>
			</div>
		</header>

		<article class="wk-pntpc-detail-card">
			<?php if ( '' !== $resumo ) : ?>
				<p class="wk-pntpc-detail-summary"><?php echo esc_html( wk_pntpc_mask_cpf( $resumo ) ); ?></p>
			<?php endif; ?>
			<div class="wk-pntpc-detail-content"><?php the_content(); ?></div>

			<dl class="wk-pntpc-dl">
				<?php foreach ( $meta_fields as $label => $val ) : ?>
					<?php if ( '' !== $val && '—' !== $val ) : ?>
						<div class="wk-pntpc-dl__row">
							<dt><?php echo esc_html( $label ); ?></dt>
							<dd><?php echo esc_html( $val ); ?></dd>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</dl>
		</article>
	</main>
<?php
endwhile;
get_footer();
