<?php
/**
 * ACF / SCF Field Groups for PNTP Consórcios Públicos (Dim. 25 + 11.11).
 *
 * @package PNTP_Consorcios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WK_PNTPC_ACF_Fields {

	public static function init(): void {
		add_action( 'acf/init', array( __CLASS__, 'register_field_groups' ) );
	}

	public static function register_field_groups(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_pntpc_governanca',
				'title'    => 'Dados do Ato de Governança (Dim. 25)',
				'fields'   => array(
					array(
						'key'      => 'field_pntpc_gov_tipo',
						'label'    => 'Tipo de Ato / Documento',
						'name'     => 'tipo_ato',
						'type'     => 'select',
						'required' => 1,
						'choices'  => array(
							'protocolo'   => 'Protocolo de Intenções (25.1)',
							'estatuto'    => 'Estatuto do Consórcio (25.2)',
							'eleicao'     => 'Ata de Eleição dos Dirigentes (25.5)',
							'assembleias' => 'Ata da Assembleia Geral (25.6)',
						),
					),
					array(
						'key'   => 'field_pntpc_gov_exercicio',
						'label' => 'Exercício (Ano)',
						'name'  => 'exercicio',
						'type'  => 'number',
					),
					array(
						'key'   => 'field_pntpc_gov_numero',
						'label' => 'Número / Identificação',
						'name'  => 'numero_documento',
						'type'  => 'text',
					),
					array(
						'key'           => 'field_pntpc_gov_data',
						'label'         => 'Data de Publicação / Aprovação',
						'name'          => 'data_publicacao',
						'type'          => 'date_picker',
						'return_format' => 'Y-m-d',
					),
					array(
						'key'   => 'field_pntpc_gov_dirigentes',
						'label' => 'Dirigentes / Signatários',
						'name'  => 'dirigentes',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_gov_vigencia',
						'label' => 'Vigência / Mandato',
						'name'  => 'vigencia',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_gov_resumo',
						'label' => 'Ementa / Resumo',
						'name'  => 'resumo',
						'type'  => 'textarea',
					),
					array(
						'key'           => 'field_pntpc_gov_arquivo',
						'label'         => 'Documento (PDF)',
						'name'          => 'arquivo_documento',
						'type'          => 'file',
						'return_format' => 'array',
					),
					array(
						'key'   => 'field_pntpc_gov_link',
						'label' => 'Link Externo do Documento',
						'name'  => 'link_documento',
						'type'  => 'url',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => WK_PNTPC_Post_Types::CPT_GOVERNANCA,
						),
					),
				),
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_pntpc_instrumentos',
				'title'    => 'Dados do Instrumento / Orçamento (Dim. 25.3, 25.4 e 11.11)',
				'fields'   => array(
					array(
						'key'      => 'field_pntpc_inst_tipo',
						'label'    => 'Tipo de Instrumento',
						'name'     => 'tipo_instrumento',
						'type'     => 'select',
						'required' => 1,
						'choices'  => array(
							'rateio'    => 'Contrato de Rateio (25.3)',
							'programa'  => 'Contrato de Programa (25.4)',
							'orcamento' => 'Orçamento do Consórcio (11.11)',
						),
					),
					array(
						'key'   => 'field_pntpc_inst_exercicio',
						'label' => 'Exercício (Ano)',
						'name'  => 'exercicio',
						'type'  => 'number',
					),
					array(
						'key'   => 'field_pntpc_inst_numero',
						'label' => 'Número do Contrato / Resolução Orçamentária',
						'name'  => 'numero_instrumento',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_inst_ente',
						'label' => 'Ente Consorciado / Contratante',
						'name'  => 'ente_participante',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_inst_objeto',
						'label' => 'Objeto / Descrição',
						'name'  => 'objeto',
						'type'  => 'textarea',
					),
					array(
						'key'   => 'field_pntpc_inst_valor_previsto',
						'label' => 'Valor Pactuado / Receita Estimada (R$)',
						'name'  => 'valor_previsto',
						'type'  => 'number',
					),
					array(
						'key'   => 'field_pntpc_inst_valor_realizado',
						'label' => 'Valor Repassado / Despesa Fixada (R$)',
						'name'  => 'valor_realizado',
						'type'  => 'number',
					),
					array(
						'key'   => 'field_pntpc_inst_vigencia',
						'label' => 'Vigência',
						'name'  => 'vigencia',
						'type'  => 'text',
					),
					array(
						'key'           => 'field_pntpc_inst_data',
						'label'         => 'Data de Assinatura / Publicação',
						'name'          => 'data_publicacao',
						'type'          => 'date_picker',
						'return_format' => 'Y-m-d',
					),
					array(
						'key'   => 'field_pntpc_inst_situacao',
						'label' => 'Situação',
						'name'  => 'situacao',
						'type'  => 'text',
					),
					array(
						'key'           => 'field_pntpc_inst_arquivo',
						'label'         => 'Íntegra do Documento (PDF)',
						'name'          => 'arquivo_documento',
						'type'          => 'file',
						'return_format' => 'array',
					),
					array(
						'key'   => 'field_pntpc_inst_link',
						'label' => 'Link Externo do Documento',
						'name'  => 'link_documento',
						'type'  => 'url',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => WK_PNTPC_Post_Types::CPT_INSTRUMENTOS,
						),
					),
				),
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_pntpc_entes',
				'title'    => 'Dados do Ente Consorciado (Dim. 25.7)',
				'fields'   => array(
					array(
						'key'   => 'field_pntpc_ente_municipio',
						'label' => 'Município / Ente Federado',
						'name'  => 'municipio',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_ente_uf',
						'label' => 'UF',
						'name'  => 'uf',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_ente_ibge',
						'label' => 'Código IBGE',
						'name'  => 'codigo_ibge',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_ente_cnpj',
						'label' => 'CNPJ do Ente',
						'name'  => 'cnpj',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_ente_representante',
						'label' => 'Prefeito / Representante Legal',
						'name'  => 'representante',
						'type'  => 'text',
					),
					array(
						'key'           => 'field_pntpc_ente_adesao',
						'label'         => 'Data de Adesão / Ratificação',
						'name'          => 'data_adesao',
						'type'          => 'date_picker',
						'return_format' => 'Y-m-d',
					),
					array(
						'key'   => 'field_pntpc_ente_lei',
						'label' => 'Lei Municipal Ratificadora',
						'name'  => 'lei_ratificadora',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pntpc_ente_situacao',
						'label' => 'Situação',
						'name'  => 'situacao',
						'type'  => 'select',
						'choices' => array(
							'Ativo'    => 'Ativo',
							'Suspenso' => 'Suspenso',
							'Retirado' => 'Retirado',
						),
					),
					array(
						'key'   => 'field_pntpc_ente_site',
						'label' => 'Site Oficial do Ente',
						'name'  => 'site_oficial',
						'type'  => 'url',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => WK_PNTPC_Post_Types::CPT_ENTES,
						),
					),
				),
			)
		);
	}
}
