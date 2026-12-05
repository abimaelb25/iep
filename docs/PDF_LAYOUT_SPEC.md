# PDF_LAYOUT_SPEC — relatórios reproduzíveis

RF12/M4. PDF é uma representação de snapshot autorizado, não uma consulta paralela ao banco. Planejamento de layout; nenhum relatório de cliente foi gerado nesta entrega.

## Tipos de documento

1. Executivo: capa, resumo, ficha metodológica, indicadores e conclusões revisadas.
2. Completo: executivo + perguntas, tabelas, cruzamentos, qualidade e apêndice do instrumento.
3. Individual: recibo/entrevista com campos selecionados e permissões específicas; nunca compartilha identificadores por padrão.
4. Instrumento em branco: versão, perguntas/opções e instruções para revisão; não inclui respostas.

## Contrato de renderização

Entrada: snapshot_id, dataset_revision, survey_version_map, filters, metrics com bases, template_version, locale, timezone e branding aprovado. Worker recebe IDs e revalida tenant/solicitante; carrega snapshot imutável. Fontes/imagens são locais, previamente autorizadas e sanitizadas. Sem URL arbitrária, JS do usuário ou rede no renderer.

Saída: PDF privado, sha256, tamanho, número de páginas, snapshot_id, template_version, generated_at e expiração. Renderizador headless isolado com versão fixa, memória/CPU/timeout; fila distinta da coleta. PDF não contém links de storage assinados, credenciais, CPF/IP ou EXIF indevido. Link de download autenticado expira; job failed mostra código recuperável sem stack.

## Página e estilo

A4 retrato 210×297 mm; margens 18 mm laterais, 20 mm superior/inferior; cabeçalho/rodapé em áreas reservadas. Fonte local com acentos, corpo 10,5–11 pt, títulos 18–24 pt; tabela mínimo 9 pt. Paisagem somente em páginas de tabela larga, com identificação clara. Não reduzir tudo até ficar ilegível.

Cores usam tokens da marca original e funcionam em impressão monocromática. Gráficos em SVG sanitizado ou vetor gerado pela aplicação; imagens raster ≥150 dpi na dimensão final. Não usar captura de tela do dashboard como relatório. Logotipo de tenant é upload tratado e opcional, nunca requisito para gerar.

## Estrutura editorial

| Seção | Conteúdo obrigatório | Quebra |
|---|---|---|
| Capa | Título, produtor, período, classificação privado/público e data | Página própria |
| Sumário | Seções e páginas em relatórios longos | Gerado após paginação |
| Resumo | Indicadores com n e notas; texto humano/IA aprovado identificado internamente | Evitar afirmações sem base |
| Metodologia | Objetivo, população, método, canais, coleta, amostra obtida, pesos e limitações | Antes de gráficos |
| Resultados | Pergunta, gráfico, tabela, denominador, ausências e filtros | Não separar título da figura |
| Cruzamentos | Dimensões, n por célula, supressões e base | Cabeçalho repetido |
| Qualidade | Recebidas/aceitas/excluídas/pendentes e critérios | Sem expor entrevistados |
| Apêndice | Questionário/versões e glossário de métricas | Opcional |

Rodapé: pesquisa abreviada, snapshot/revisão curta, página X de Y e confidencialidade. Datas mostram fuso; arquivo `pesquisa-slug_relatorio_YYYY-MM-DD_snapshot-curto.pdf`, sem nome de respondente.

## Regras de paginação

`break-inside: avoid` em cards curtos e legendas; tabelas longas quebram com thead repetido. Pergunta muito longa pode ocupar página própria; lista de 50 opções vira tabela paginada com gráfico resumido declarado. Não cortar linha por altura fixa. Gráficos mantêm proporção e rótulos legíveis; não sobrepor rodapé. Relatório sem base exibe “Sem respostas aceitas para este recorte”, não gráfico de zeros enganoso.

## Consistência e segurança

PDF e CSV agregado partem do mesmo snapshot. Nova resposta durante job não altera resultado. Correção posterior gera novo snapshot/arquivo, mantendo histórico conforme retenção; eliminação por privacidade revoga derivados quando necessário. Compartilhamento externo aplica a mesma supressão de células do portal. Exportação individual exige capacidade específica e reautenticação quando identificada.

Acessibilidade: texto selecionável, idioma pt-BR, ordem de leitura, títulos e descrição de gráficos quando engine suportar. PDF/UA só será declarado após validação específica; não presumir conformidade pela escolha do renderer.

## QA e aceite

Renderizar e inspecionar páginas para 1, 10 e 100 páginas; fontes/acentos; tabelas largas; títulos extensos; opção “Outro”; ausência de dados; n pequeno; marca com dimensões extremas. Comparar números por extração textual e dataset; imagens por regressão visual com tolerância definida. PDF falha se faltar tabela, se cortar conteúdo ou divergir do snapshot. Limite inicial: 100 páginas ou 120 s por job; relatório maior deve segmentar seções e informar usuário.
