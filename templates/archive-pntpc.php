<?php
/**
 * Unified archive template for PNTP Consórcios Públicos CPTs (Dim. 25 + 11.11).
 *
 * Uses canonical `wk-pntp-ds` primitives and `--pntp-*` tokens from `pntp-wp-plugin`.
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cpt    = (string) get_query_var( 'post_type' );
$config = WK_PNTPC_Public_Renderer::get_module_config( $cpt );
$visao  = isset( $_GET['visao'] ) ? sanitize_key( (string) wp_unslash( $_GET['visao'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ano    = isset( $_GET['ano'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['ano'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$busca  = isset( $_GET['busca'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['busca'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pagina = isset( $_GET['pagina'] ) ? max( 1, absint( $_GET['pagina'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$base_url = (string) get_post_type_archive_link( $cpt );
$hub_url  = home_url( '/' . wk_pntpc_get_url_prefix() . '/' );

$export_params = array_filter(
	array(
		'visao' => $visao,
		'ano'   => $ano,
		'busca' => $busca,
	)
);
$csv_url  = add_query_arg( array_merge( $export_params, array( 'wk_pntpc_export' => 'csv' ) ), $base_url );
$json_url = add_query_arg( array_merge( $export_params, array( 'wk_pntpc_export' => 'json' ) ), $base_url );

global $wp_query;
$posts = is_array( $wp_query->posts ) ? $wp_query->posts : array();
$total = (int) $wp_query->found_posts;

$sum_previsto  = 0.0;
$sum_realizado = 0.0;
$entes_ativos  = 0;
foreach ( $posts as $p ) {
	$pid = (int) $p->ID;
	if ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt ) {
		$sum_previsto  += (float) str_replace( ',', '.', (string) wk_pntpc_get_field( 'valor_previsto', $pid, 0 ) );
		$sum_realizado += (float) str_replace( ',', '.', (string) wk_pntpc_get_field( 'valor_realizado', $pid, 0 ) );
	} elseif ( WK_PNTPC_Post_Types::CPT_ENTES === $cpt ) {
		$sit = strtolower( (string) wk_pntpc_get_field( 'situacao', $pid, 'Ativo' ) );
		if ( 'ativo' === $sit || '' === $sit ) {
			++$entes_ativos;
		}
	}
}
?>
<main id="main" class="pntp-shell wk-pntpc-view" data-pntpc-region="archive">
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
			<li><a href="<?php echo esc_url( $hub_url . '#' . $config['anchor'] ); ?>">Consórcio Público</a></li>
			<li aria-hidden="true">/</li>
			<li aria-current="page"><?php echo esc_html( $config['title'] ); ?></li>
		</ol>
	</nav>

	<header class="pntp-page-head">
		<div class="pntp-page-head__main">
			<h1><?php echo esc_html( $config['title'] ); ?></h1>
			<p class="pntp-page-head__lead"><?php echo esc_html( $config['description'] ); ?></p>
		</div>
		<div class="pntp-page-head__actions">
			<a class="pntp-btn pntp-btn--primary pntp-btn--sm" href="<?php echo esc_url( $csv_url ); ?>" data-no-pjax="1">Exportar CSV</a>
			<a class="pntp-btn pntp-btn--secondary pntp-btn--sm" href="<?php echo esc_url( $json_url ); ?>" data-no-pjax="1">Exportar JSON</a>
		</div>
	</header>

	<?php if ( ! empty( $config['tabs'] ) ) : ?>
		<nav class="pntp-tabs" aria-label="Subseções do módulo">
			<?php foreach ( $config['tabs'] as $tab_key => $tab_label ) : ?>
				<?php
				$tab_url   = '' === $tab_key ? $base_url : add_query_arg( 'visao', $tab_key, $base_url );
				$is_active = ( $visao === $tab_key );
				?>
				<a class="pntp-tab<?php echo $is_active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tab_url ); ?>"<?php echo $is_active ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $tab_label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<form class="pntp-filters" method="get" action="<?php echo esc_url( $base_url ); ?>">
		<?php if ( str_contains( $base_url, 'post_type=' ) ) : ?>
			<input type="hidden" name="post_type" value="<?php echo esc_attr( $cpt ); ?>" />
		<?php endif; ?>
		<?php if ( '' !== $visao ) : ?>
			<input type="hidden" name="visao" value="<?php echo esc_attr( $visao ); ?>" />
		<?php endif; ?>
		<div class="pntp-filters__row wk-pntpc-filters-row<?php echo empty( $config['has_ano'] ) ? ' wk-pntpc-filters-row--compact' : ''; ?>">
			<div class="pntp-field">
				<label for="pntpc-busca">Pesquisar</label>
				<input id="pntpc-busca" type="search" name="busca" value="<?php echo esc_attr( $busca ); ?>" placeholder="Buscar por título, município, objeto ou número..." />
			</div>
			<?php if ( ! empty( $config['has_ano'] ) ) : ?>
				<div class="pntp-field">
					<label for="pntpc-ano">Exercício</label>
					<input id="pntpc-ano" type="number" name="ano" min="2000" max="2099" value="<?php echo esc_attr( $ano ); ?>" placeholder="Ex.: 2026" />
				</div>
			<?php endif; ?>
			<div class="pntp-filters__actions">
				<button type="submit" class="pntp-btn pntp-btn--primary">Filtrar</button>
				<?php if ( '' !== $busca || '' !== $ano ) : ?>
					<a class="pntp-btn pntp-btn--secondary" href="<?php echo esc_url( '' !== $visao ? add_query_arg( 'visao', $visao, $base_url ) : $base_url ); ?>">Limpar</a>
				<?php endif; ?>
			</div>
		</div>
	</form>

	<section class="pntp-kpi-strip" aria-label="Resumo quantitativo">
		<div class="pntp-kpi">
			<span class="pntp-kpi__label">Registros encontrados</span>
			<strong class="pntp-kpi__value"><?php echo esc_html( number_format_i18n( $total ) ); ?></strong>
		</div>
		<?php if ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt && $sum_previsto > 0 ) : ?>
			<div class="pntp-kpi">
				<span class="pntp-kpi__label"><?php echo 'orcamento' === $visao ? 'Receita estimada (página)' : 'Valor pactuado / previsto'; ?></span>
				<strong class="pntp-kpi__value"><?php echo esc_html( wk_pntpc_format_money( $sum_previsto ) ); ?></strong>
			</div>
		<?php endif; ?>
		<?php if ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt && $sum_realizado > 0 ) : ?>
			<div class="pntp-kpi">
				<span class="pntp-kpi__label"><?php echo 'orcamento' === $visao ? 'Despesa fixada (página)' : 'Valor repassado / fixado'; ?></span>
				<strong class="pntp-kpi__value"><?php echo esc_html( wk_pntpc_format_money( $sum_realizado ) ); ?></strong>
			</div>
		<?php endif; ?>
		<?php if ( WK_PNTPC_Post_Types::CPT_ENTES === $cpt ) : ?>
			<div class="pntp-kpi">
				<span class="pntp-kpi__label">Municípios ativos (página)</span>
				<strong class="pntp-kpi__value"><?php echo esc_html( number_format_i18n( $entes_ativos ) ); ?></strong>
			</div>
		<?php endif; ?>
		<div class="pntp-kpi">
			<span class="pntp-kpi__label">Referência PNTP</span>
			<strong class="pntp-kpi__value">ATRICON 2026</strong>
		</div>
	</section>

	<?php if ( empty( $posts ) ) : ?>
		<div class="pntp-empty" role="status">
			<strong>Nenhum registro encontrado para os critérios informados.</strong>
			<p>Ajuste os filtros ou consulte outra seção deste módulo.</p>
		</div>
	<?php else : ?>
		<div class="pntp-table-wrap">
			<table class="pntp-table">
				<thead>
					<tr>
						<?php if ( WK_PNTPC_Post_Types::CPT_GOVERNANCA === $cpt ) : ?>
							<th>Tipo</th>
							<th>Ato / Documento</th>
							<th>Número</th>
							<th>Exercício</th>
							<th>Publicação</th>
							<th>Documento</th>
						<?php elseif ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt ) : ?>
							<th>Tipo</th>
							<th>Instrumento / Objeto</th>
							<th>Ente / Abrangência</th>
							<th>Exercício</th>
							<th class="is-num">Previsto / Receita</th>
							<th class="is-num">Repassado / Despesa</th>
							<th>Documento</th>
						<?php else : ?>
							<th>Município / Ente</th>
							<th>UF</th>
							<th class="is-num">IBGE</th>
							<th>Representante legal</th>
							<th>Lei ratificadora</th>
							<th>Situação</th>
						<?php endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $posts as $post_item ) : ?>
						<?php
						$pid       = (int) $post_item->ID;
						$permalink = (string) get_permalink( $pid );
						$doc_url   = wk_pntpc_resolve_file_url( wk_pntpc_get_field( 'arquivo_documento', $pid ), (string) wk_pntpc_get_field( 'link_documento', $pid ) );
						?>
						<tr>
							<?php if ( WK_PNTPC_Post_Types::CPT_GOVERNANCA === $cpt ) : ?>
								<?php $tkey = (string) wk_pntpc_get_field( 'tipo_ato', $pid ); ?>
								<td data-label="Tipo"><span class="pntp-badge pntp-badge--neutral"><?php echo esc_html( $config['type_labels'][ $tkey ] ?? $tkey ); ?></span></td>
								<td data-label="Ato / Documento"><a href="<?php echo esc_url( $permalink ); ?>"><strong><?php echo esc_html( wk_pntpc_mask_cpf( get_the_title( $pid ) ) ); ?></strong></a></td>
								<td data-label="Número"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'numero_documento', $pid ) ?: '—' ) ); ?></td>
								<td data-label="Exercício"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'exercicio', $pid ) ?: '—' ) ); ?></td>
								<td data-label="Publicação"><?php echo esc_html( wk_pntpc_format_date( (string) wk_pntpc_get_field( 'data_publicacao', $pid ) ) ); ?></td>
								<td data-label="Documento">
									<?php if ( '' !== $doc_url ) : ?>
										<a class="wk-pntpc-doc-link" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer" data-no-pjax="1">Abrir PDF ↗</a>
									<?php else : ?>
										<a class="wk-pntpc-doc-link" href="<?php echo esc_url( $permalink ); ?>">Detalhes</a>
									<?php endif; ?>
								</td>
							<?php elseif ( WK_PNTPC_Post_Types::CPT_INSTRUMENTOS === $cpt ) : ?>
								<?php $tkey = (string) wk_pntpc_get_field( 'tipo_instrumento', $pid ); ?>
								<td data-label="Tipo"><span class="pntp-badge pntp-badge--neutral"><?php echo esc_html( $config['type_labels'][ $tkey ] ?? $tkey ); ?></span></td>
								<td data-label="Instrumento / Objeto">
									<a href="<?php echo esc_url( $permalink ); ?>"><strong><?php echo esc_html( wk_pntpc_mask_cpf( get_the_title( $pid ) ) ); ?></strong></a>
									<?php $num = (string) wk_pntpc_get_field( 'numero_instrumento', $pid ); ?>
									<?php if ( '' !== $num ) : ?>
										<span class="wk-pntpc-muted"><?php echo esc_html( $num ); ?></span>
									<?php endif; ?>
								</td>
								<td data-label="Ente / Abrangência"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'ente_participante', $pid ) ?: 'Consórcio' ) ); ?></td>
								<td data-label="Exercício"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'exercicio', $pid ) ?: '—' ) ); ?></td>
								<td data-label="Previsto / Receita" class="is-num"><?php echo esc_html( wk_pntpc_format_money( wk_pntpc_get_field( 'valor_previsto', $pid ) ) ); ?></td>
								<td data-label="Repassado / Despesa" class="is-num"><?php echo esc_html( wk_pntpc_format_money( wk_pntpc_get_field( 'valor_realizado', $pid ) ) ); ?></td>
								<td data-label="Documento">
									<?php if ( '' !== $doc_url ) : ?>
										<a class="wk-pntpc-doc-link" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer" data-no-pjax="1">Abrir PDF ↗</a>
									<?php else : ?>
										<a class="wk-pntpc-doc-link" href="<?php echo esc_url( $permalink ); ?>">Detalhes</a>
									<?php endif; ?>
								</td>
							<?php else : ?>
								<?php $situacao = (string) ( wk_pntpc_get_field( 'situacao', $pid ) ?: 'Ativo' ); ?>
								<td data-label="Município / Ente">
									<a href="<?php echo esc_url( $permalink ); ?>"><strong><?php echo esc_html( (string) ( wk_pntpc_get_field( 'municipio', $pid ) ?: get_the_title( $pid ) ) ); ?></strong></a>
									<?php $site = (string) wk_pntpc_get_field( 'site_oficial', $pid ); ?>
									<?php if ( '' !== $site ) : ?>
										<span class="wk-pntpc-muted"><a class="wk-pntpc-doc-link" href="<?php echo esc_url( $site ); ?>" target="_blank" rel="noopener noreferrer" data-no-pjax="1">Portal oficial ↗</a></span>
									<?php endif; ?>
								</td>
								<td data-label="UF"><?php echo esc_html( strtoupper( (string) ( wk_pntpc_get_field( 'uf', $pid ) ?: '—' ) ) ); ?></td>
								<td data-label="IBGE" class="is-num"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'codigo_ibge', $pid ) ?: '—' ) ); ?></td>
								<td data-label="Representante legal"><?php echo esc_html( wk_pntpc_mask_cpf( (string) ( wk_pntpc_get_field( 'representante', $pid ) ?: '—' ) ) ); ?></td>
								<td data-label="Lei ratificadora"><?php echo esc_html( (string) ( wk_pntpc_get_field( 'lei_ratificadora', $pid ) ?: '—' ) ); ?></td>
								<td data-label="Situação"><span class="<?php echo esc_attr( WK_PNTPC_Public_Renderer::get_status_badge_class( $situacao ) ); ?>"><?php echo esc_html( $situacao ); ?></span></td>
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php
		$max_pages = (int) $wp_query->max_num_pages;
		if ( $max_pages > 1 ) :
			?>
			<nav class="pntp-pagination" aria-label="Paginação">
				<?php for ( $i = 1; $i <= $max_pages; $i++ ) : ?>
					<?php $p_url = add_query_arg( array_merge( $export_params, array( 'pagina' => $i ) ), $base_url ); ?>
					<?php if ( $i === $pagina ) : ?>
						<span class="page-numbers current" aria-current="page"><?php echo esc_html( (string) $i ); ?></span>
					<?php else : ?>
						<a class="page-numbers" href="<?php echo esc_url( $p_url ); ?>"><?php echo esc_html( (string) $i ); ?></a>
					<?php endif; ?>
				<?php endfor; ?>
			</nav>
		<?php endif; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
