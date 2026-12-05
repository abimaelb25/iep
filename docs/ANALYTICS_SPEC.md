# Tabulação, metodologia e apresentação

Fonte de verdade: respostas aceitas mais a última revisão aprovada, na revisão do dataset capturada. Submetidas, quarentena, rejeitadas, excluídas e rascunhos ficam fora da base padrão. Relatórios de qualidade podem contá-las separadamente. Cada gráfico informa pergunta, base, ausências, versão e filtros.

## Denominadores e métricas

| Tipo | Cálculo | Exibição |
|---|---|---|
| Seleção única | contagem da opção / respostas elegíveis válidas | n e %; recusas/não sabe separados conforme política visível |
| Múltipla seleção | pessoas que marcaram opção / respondentes válidos | Aviso de soma superior a 100%; opção alternativa por total de menções deve ser nomeada |
| Número | média, mediana, min/max, desvio padrão amostral | n, unidade e ausência; n<2 sem desvio amostral |
| Likert | frequência por categoria; score apenas se configurado | Ordem ordinal preservada; média não presume escala intervalar universal |
| NPS | 100 × (promotores 9–10 − detratores 0–6) / n válido | −100 a 100; passivos 7–8; n=0 sem resultado |
| CSAT | 100 × satisfeitos conforme categorias configuradas / n válido | Definir corte explicitamente, não usar um corte oculto |
| Escala 1–5 para 0–100 | 100 × (média − 1) / 4 | Testar extremos 1→0 e 5→100 |
| Ranking | frequência por posição e posição média | Informar itens não ranqueados; não tratá-los como último automaticamente |
| Texto livre | lista redigida e codificação temática revisada | IA não cria frequência sem rótulos auditados |

Questões ocultadas por lógica não entram no denominador. `missing_reason` distingue skipped, refused, dont_know, not_applicable. Exibir taxa de resposta por pergunta sobre elegíveis. Arredondar só na apresentação (1 casa para percentuais por padrão); não alterar categorias para “forçar 100%”. Explicar discrepâncias de arredondamento.

## Desenho amostral

Enquete aberta/conveniência: descrição da amostra obtida; sem margem de erro probabilística automática, extrapolação eleitoral ou “representa a cidade”. Cotas controlam composição mas não tornam a seleção probabilística. Amostragem aleatória/estratificada exige descrever quadro, seleção, estratos, cobertura, não resposta e ponderação.

Calculadora opcional para planejamento de amostra aleatória simples: `n0=z²·p·(1−p)/e²`; população finita `n=n0/(1+(n0−1)/N)`. É estimativa sob hipóteses, não validação da coleta. `e` é proporção, não número percentual inteiro. Ajustes de desenho/não resposta são parâmetros explícitos revisados por responsável metodológico. Não oferecer inferência complexa no núcleo sem validação especializada.

Pesos: positivos, finitos, versão e fonte registradas; média ponderada `Σ(w·x)/Σw`, percentual `Σw_opção/Σw_base`. Exibir n bruto e base ponderada separadamente. `n_eff=(Σw)²/Σ(w²)` como diagnóstico, não substituto universal de desenho. Trim de pesos só por decisão registrada; relatório inclui limites e efeito. Painel/ondas exige pseudônimo específico e autorização; não correlacionar CPF entre pesquisas silenciosamente.

## Filtros e cruzamentos

Filtros por intervalo, canal, versão, status de qualidade, região agregada e respostas autorizadas. No máximo duas dimensões cruzadas no M4; cardinalidade até 50 por dimensão e tempo limitado. Nunca oferecer CPF/IP como dimensão analítica. Base e filtros refletem a mesma revisão. Comparar versões somente com chaves semanticamente compatíveis e mapa explícito.

Compartilhamento externo suprime células n<5 por padrão e exige supressão complementar quando totais permitirem dedução. Limite é política proposta, não garantia de anonimização. Público não recebe filtros arbitrários sobre microdados: recebe snapshot curado e fixo; combinações de relatórios também precisam revisão. Comentários livres são redigidos/revisados antes de publicação. GPS individual não aparece em mapas públicos.

## Pipeline reproduzível

Evento aceito/excluído altera dataset_revision em transação. Worker atualiza projeções idempotentes. Snapshot executa consulta consistente com revisão registrada, filtros normalizados, versão de cálculo, mapeamento, pesos e denominadores. PDF e dashboard de entrega leem o mesmo snapshot. Resultado ao vivo informa último processamento e quantidade pendente. Exportação CSV identificada é separada dos agregados.

Reprocessamento completo reconcilia projeções com respostas e ledger de eventos; divergência bloqueia publicação do snapshot. Não aplicar incremento duplicado se evento for reenviado. Correção e exclusão invalidam caches atuais, preservando snapshots históricos autorizados, salvo eliminação de privacidade.

## Fixtures numéricas obrigatórias

- NPS: 6 promotores, 2 passivos, 2 detratores → 40; nenhum válido → “Sem base”.
- Seleção única: 3 A e 1 B → 75%/25%; 1 recusa exibida separadamente e política de exclusão declarada.
- Múltipla: 4 respondentes, A marcado por 3 e B por 2 → 75% e 50%, soma 125%.
- Score: valores 1,3,5 → média 3 → 50; todos 1→0, todos 5→100.
- Peso: A com peso 2 e B com peso 1 → A=66,7%, B=33,3%, n bruto=2, base ponderada=3.
- Exclusão: remover 1 promotor do primeiro exemplo → NPS=33,3 com n=9; snapshot anterior não muda silenciosamente.
