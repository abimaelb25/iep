> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# DESIGN_SYSTEM — identidade original

Direção: editorial, organizada e acolhedora. Nome de trabalho Pesquisa EstudeJÁ; textos em português brasileiro. Fundo quente, verde profundo e acento violeta diferenciam o produto do azul/ciano predominante no benchmark. A marca definitiva do ecossistema EstudeJÁ deve ser fornecida/validada posteriormente; não inventar logotipo oficial.

## Tokens propostos

| Token | Valor | Uso |
|---|---|---|
| canvas | #F7F6F2 | Fundo principal |
| surface | #FFFFFF | Cartões, editor e formulário |
| ink | #172B2A | Texto principal |
| muted | #536461 | Texto secundário |
| primary | #166354 | Botão principal, link e seleção |
| primary-hover | #104B40 | Hover/pressed |
| accent | #6D3CC4 | Destaque editorial e série secundária |
| border | #D7E0DC | Divisores; reforçar borda dos inputs para contraste |
| input-border | #72857E | Contorno de controles |
| danger | #B42318 | Erro, texto e ícone |
| warning-ink | #754900 | Aviso sobre fundo #FFF1C2 |
| success | #166354 | Estado confirmado, sempre com rótulo |
| focus | #6D3CC4 | Outline de 3 px com offset 2 px |

Contraste de cada combinação deve ser calculado no pipeline e validado em tela; tabela de tokens não é certificação WCAG. Texto branco em primary; não usar texto branco em cores claras de gráfico. Tema escuro é posterior ao núcleo, com tokens semânticos próprios.

Tipografia: sistema local `Inter, system-ui, sans-serif`, com Inter hospedada localmente se licenciada e incluída; sem requisição a fonte externa necessária. Body 16/24, small 14/20, label 14/20 semibold, h1 36/42 desktop e 28/34 mobile, h2 26/32. Números tabulares em métricas. Evitar texto operacional abaixo de 14 px.

Espaçamento: 4,8,12,16,24,32,48,64; raio 12 em cartões, 8 em inputs, 999 só em chips; sombra discreta. Conteúdo max 1200 px; formulários de respondente max 680 px. Breakpoints de trabalho 640/768/1024/1280; decidir layout por espaço real, não detecção de aparelho.

## Componentes

Button primary/secondary/ghost/danger com loading que preserva largura; Input/Select/Textarea com label real, ajuda e erro; QuestionCard; OptionRow; SectionProgress; TenantSwitcher; SurveyStatus; SyncStatus; QuotaMeter; DataTable; ChartCard; EmptyState; Modal/Drawer; Toast; AuditTimeline; ReportPreview.

Estados obrigatórios: default, hover, focus-visible, disabled, loading, error, success. Disabled deve explicar motivo quando impedir tarefa relevante. Modal mantém foco, fecha por Escape quando seguro e devolve foco ao gatilho. Toast não é único local de erro ou recibo importante. Skeleton respeita reduced-motion.

## Padrões de acessibilidade

Alvo WCAG 2.2 AA: contraste de texto 4,5:1 (3:1 para grande), controles distinguíveis, teclado completo, headings coerentes, skip link e landmarks. Toque ≥44 px proposto; erro textual, resumo focável, aria-describedby. Gráficos têm tabela equivalente e padrões/rótulos além de cor. Matriz se transforma em perguntas individuais em mobile. Data aceita digitação e calendário. Máscaras não impedem colar CPF/telefone.

## Gráficos e linguagem

Preferir barras horizontais para categorias, linhas para série temporal e distribuição empilhada para Likert; pizza só com poucas categorias e propósito claro. Eixo deve começar em zero para barras de contagem; mudanças de escala explícitas. Legenda informa base e filtros. Sem 3D, sombras pesadas ou animações que alterem leitura.

Microcopy: “Criar pesquisa”, “Salvar no aparelho”, “Recebida pelo servidor”, “Requer revisão”, “Gerar PDF”. Evitar “dados sincronizados” para item apenas enfileirado e “voto garantido” para dedup por CPF. Explicar siglas no primeiro uso. Datas dd/mm/aaaa, horário local com fuso em relatórios e valores monetários em BRL.

## Originalidade e governança

Não reutilizar CSS, imagens, ícones de marca, capturas, textos comerciais ou modelos integrais do HashData. Ícones de biblioteca licenciada, uniformes e com texto nos comandos importantes. Tokens viram variáveis CSS e componentes documentados; alterações exigem teste de contraste, responsividade e regressão visual. Biblioteca visual deverá conter exemplos de erro, vazio, offline e grandes volumes, não só telas ideais.
