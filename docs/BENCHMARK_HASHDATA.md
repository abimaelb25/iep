# Análise funcional do HashData

Inspeção em 16/11/2026, navegador Chrome conectado, site público e sessão autenticada disponibilizada pelo usuário. Nenhum formulário, convite, integração ou rotina foi salvo; não foram feitas respostas fictícias, alterações de permissão ou testes de invasão.

## Método e grau de evidência

**O** = observado diretamente na interface; **D** = descrito na documentação pública lida; **A** = anunciado no site; **P** = proposta para o EstudeJÁ. Presença de um botão não comprova funcionamento de ponta a ponta. Não foi acessado código, banco, API privada, armazenamento interno ou infraestrutura do concorrente.

| Superfície | Evidência encontrada | Grau | Consequência para o novo produto |
|---|---|---|---|
| Página pública | Coleta, análise, planos de ação e automação como quatro frentes; seção específica de pesquisas de opinião | O/A | Concentrar navegação em pesquisa, campo e resultados; automação operacional posterior |
| Início autenticado | Comparativo de respostas entre mês atual/anterior, favoritos e formulários recentes; estados vazios | O | Indicadores úteis desde o primeiro uso e orientação para criar pesquisa |
| Formulários | Árvore de pastas, pasta inicial vazia, modal com nome e pasta | O | Organização hierárquica, busca, tags e projetos com contexto metodológico |
| Modelos | Categorias de auditoria/checklist e pesquisa eleitoral; módulos sociodemográficos e gestão pública | O | Galeria própria com modelos comerciais, satisfação, acadêmicos e opinião |
| Prévia de modelo municipal | Objetivo, público, coleta CAPI/CATI/CAWI, blocos temáticos, Likert e scores | O | Modelo deve registrar método e fórmulas explícitas, sem sugerir validade estatística automática |
| Colaboradores | Árvore de grupos, lista, convidar, conta de dispositivo e exportar | O | Equipes, atribuição por pesquisa e identidade individual do coletor |
| Convite | E-mails, grupo, validade limitada a 60 dias e permissões granulares | O | Convite com token único, expiração e escopo mínimo; prazo próprio proposto de 7 dias |
| Permissões | Coletar, visualizar/gerenciar dados, formulários, colaborações, logs, segurança por resposta, rotinas e integrações | O | RBAC e atribuição por pesquisa aplicados no servidor |
| Importação | Fluxo formulário → upload → configuração → execução; Excel para formulário existente, novo ou só estrutura | O | Importação com prévia, mapeamento, validação e relatório de erros |
| Integrações | API REST desabilitada na conta; botões para relatórios, IA/MCP, Slack, Teams, Sheets, Excel, Drive e OneDrive | O | API versionada primeiro; conectores somente quando houver necessidade comprovada |
| Rotinas | Listagem vazia, monitoramento, modal nome e início | O | Campanhas/ondas e metas por período; recorrência posterior |
| Tabelas auxiliares | Busca, nova tabela e estado vazio | O | Catálogos versionados de locais, produtos e unidades |
| Editor | Tipos, atributos, lógica, agrupamento, clonagem e campos calculados | D | Editor próprio com regras declarativas e sem executar scripts arbitrários |
| Resultados | Dados filtráveis, CSV/XLSX/PDF, gráficos, exportação Word e fotos | D | Tabelas, gráficos e PDF de resultados em pipeline próprio |
| OCR | Captura móvel e processamento local, destinos múltiplos e transformações | D | OCR local opcional; importação documental separada; revisão humana obrigatória |
| Offline e evidências | Coleta offline, sincronização, GPS, áudio, foto e assinatura | A/D | PWA com limitações explicitadas e piloto em Android/iOS |
| BI, automações e 5W2H | Painéis configuráveis, filtros, compartilhamento, notificações e workflows | A | Expansão, sem diluir o núcleo de pesquisas |

## Organização e jornada reconstruídas

Área de trabalho contém pastas/formulários e grupos/colaboradores. O proprietário gerencia licença e acessos. A documentação admite a mesma pessoa em várias áreas, além de contas de dispositivo restritas à coleta. O fluxo documentado é construir → atribuir acesso → publicar → coletar → analisar. A interface usa navegação lateral azul com muitos módulos e barra superior de área de trabalho, busca e perfil. O site público utiliza predominância azul/ciano, hero central e grandes seções promocionais.

O EstudeJÁ adotará estrutura própria: organização → projetos/pastas → pesquisas → versões → canais → respostas → análises/relatórios. Uma pesquisa conterá objetivo e metodologia; formulário é seu instrumento, não todo o projeto. Navegação superior por áreas e menu contextual reduzem a densidade. Cores, textos, componentes, ilustrações e modelos serão originais.

## Editor e dados documentados

Campos documentados incluem texto curto/longo/e-mail/máscara, inteiro/decimal, seleção única/múltipla, listas auxiliares, datas/horas, avaliações, arquivos, GPS, cálculo, ordenação, fotos, assinatura e OCR. Elementos de exibição incluem texto e imagem. Os atributos abrangem obrigatoriedade, comentários, limites, opções, nomes de campo, tags, evidências e apresentação. A documentação descreve condicionais e navegação por resposta.

Resultados documentados distinguem tempo total e tempo útil de preenchimento, oferecem tabela de respostas e gráficos, além de exportações. O mecanismo interno de armazenamento, cálculo, autorização, retenção e processamento não é público nem foi inferido como fato.

## Observações críticas

1. A prévia municipal apresenta escala anunciada de 0–100, mas também informa média de valores 1–5 multiplicada por 20, cujo intervalo efetivo é 20–100. O EstudeJÁ usará fórmula explícita `(média − 1) / 4 × 100` quando o objetivo for mapear 1 a 0 e 5 a 100. Não copiar a ambiguidade.
2. A prévia sugere intervalo de amostra e erro sem apresentar todas as hipóteses do desenho. O novo produto não exibirá margem de erro inferencial automaticamente em enquete aberta ou amostra de conveniência.
3. A página de entrada da documentação usa linguagem de recursos ilimitados; a página comercial anuncia franquias. São contextos potencialmente diferentes, não prova de franquia ilimitada. Planos do EstudeJÁ terão limites explícitos.
4. CPF formatado é diferente de CPF validado por dígitos; ambos são diferentes de identidade comprovada. A documentação de máscara não comprova antifraude.
5. Declarações comerciais de segurança, retorno financeiro e ausência de perda não equivalem a auditoria técnica. Não foram verificadas.

## Limitações e cobertura pendente

A conta estava sem coletas, colaboradores e rotinas. Não foi possível validar resultados reais, exportação, desempenho, execução de workflows, aplicativo offline ou comportamento do editor publicado sem criar dados. O editor foi analisado pela documentação oficial. Não foram verificados limites efetivos do plano, recuperação de conta, 2FA nativo, pagamentos, entrega de e-mail ou políticas internas de IP/CPF. Essas funcionalidades constam como requisitos próprios quando solicitadas pelo usuário, não como capacidades comprovadas do HashData.

URLs consultadas e referências estão em SOURCES.md. A análise é funcional e de UX; não é teste de segurança nem engenharia reversa da implementação.
