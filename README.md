# PNTP Consórcios Públicos — WordPress Plugin

Plugin WordPress modular complementar ao **[`pntp-wp-plugin`](https://github.com/SHJordan/pntp-wp-plugin)** para atendimento integral aos critérios exclusivos de **Consórcios Públicos** (Lei nº 11.107/2005) da **Cartilha PNTP 2026 (ATRICON)** — **Dimensão 25 (Atividades Finalísticas)** e **Critério 11.11 (Orçamento do Consórcio Público)**.

## Cobertura PNTP 2026

| Módulo / CPT | Rota padrão | Critérios ATRICON 2026 |
|---|---|---|
| **Governança e Atos Constitutivos** (`pntpc_governanca`) | `/transparencia/consorcio/` | **25.1** Protocolo de Intenções · **25.2** Estatuto do Consórcio · **25.5** Ata de Eleição dos Dirigentes · **25.6** Atas da Assembleia Geral |
| **Rateio, Programa e Orçamento** (`pntpc_instrumentos`) | `/transparencia/contratos-de-rateio-e-programa/` | **25.3** Contratos de Rateio · **25.4** Contratos de Programa · **11.11** Orçamento do Consórcio Público (Obrigatório) |
| **Entes Consorciados** (`pntpc_entes`) | `/transparencia/entes-consorciados/` | **25.7** Relação dos Municípios Integrantes |

## Recursos

- **Design System institucional unificado** herdando os tokens CSS (`--pntp-primary`, `--pntp-border`, alto contraste) do `pntp-wp-plugin`.
- **Navegação PJAX suave** (abas, filtros, busca instantânea com debounce e paginação sem recarregar a página).
- **Exportação CSV segura** (proteção contra *CSV Formula Injection* + mascaramento LGPD de CPFs formatados) e **JSON estruturado**.
- **Integração nativa** com o Mapa da Transparência (`wk_pntp_transparency_hub_sections`) e com o **[`pntp-importer-wp-plugin`](https://github.com/SHJordan/pntp-importer-wp-plugin)** (API REST, WP-CLI, Dados Abertos e Painel de Conformidade).

## Ecossistema PNTP 2026

- [`pntp-wp-plugin`](https://github.com/SHJordan/pntp-wp-plugin) — Base comum (Dimensões 1–15)
- [`pntp-legislativo-wp-plugin`](https://github.com/SHJordan/pntp-legislativo-wp-plugin) — Câmaras Municipais (Dimensão 20)
- [`pntp-executivo-wp-plugin`](https://github.com/SHJordan/pntp-executivo-wp-plugin) — Prefeituras (Dimensões 16, 18 e 19)
- [`pntp-consorcios-wp-plugin`](https://github.com/SHJordan/pntp-consorcios-wp-plugin) — Consórcios Públicos (Dimensão 25 + 11.11)
- [`pntp-importer-wp-plugin`](https://github.com/SHJordan/pntp-importer-wp-plugin) — Importador REST/WP-CLI, Dados Abertos e Ponte SIGA/TCM-BA
- [`procede-pntp-extractor`](https://github.com/SHJordan/procede-pntp-extractor) — Extrator CLI Python (Procede, Fator e SIGA/TCM-BA)

## Testes locais

```bash
composer install
composer test
```
