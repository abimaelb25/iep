# WIREFRAMES — estrutura de telas

Wireframes de baixa fidelidade descritos por regiões e comportamento. Não são screenshots do HashData nem interface implementada. Grade desktop de 12 colunas; mobile de 4 colunas. O design original usa cabeçalho horizontal e conteúdo centrado, com trilha de etapas e painel contextual, em vez de reproduzir a barra azul lateral do benchmark.

## W01 — página pública, desktop 1440 px

| Região | Posição / dimensão | Conteúdo |
|---|---|---|
| Cabeçalho | Topo, altura 72, conteúdo max 1200 | Marca Pesquisa EstudeJÁ; Como funciona; Recursos; Planos; Entrar; Criar conta |
| Hero editorial | Colunas 1–7; padding vertical 88 | Título “Pergunte melhor. Entenda o que importa.”, apoio curto e CTA criar pesquisa |
| Demonstração original | Colunas 8–12 | Cartão de pergunta e resultado sintético rotulado “Exemplo”, sem números de clientes inventados |
| Etapas | Abaixo, três cartões | Criar instrumento; Coletar com a equipe; Entregar resultados |
| Cenários | Grade de quatro cartões | Satisfação, mercado, acadêmica e opinião |
| Confiança | Faixa simples | Como protegemos dados, coleta em campo e limites do controle de duplicidade |
| Planos/FAQ | Conteúdo claro | Preços aprovados, franquia e cancelamento; sem “ilimitado” enganoso |
| Rodapé | Fundo escuro discreto | Contato, termos, privacidade e acessibilidade |

Mobile: hero empilha texto e exemplo, menu colapsa e CTA permanece no fluxo; sem barra que tape conteúdo.

## W02 — visão geral, desktop 1440 px

| Linha | Colunas 1–4 | Colunas 5–8 | Colunas 9–12 |
|---|---|---|---|
| Topo | Organização e marca | Navegação principal | Busca, ajuda, perfil |
| Título | Visão geral (ocupa 8) | — | Nova pesquisa |
| Indicadores | Pesquisas em coleta | Respostas aceitas | Pendências de campo |
| Principal | Lista de pesquisas recentes (ocupa 8) | — | Próximas ações |
| Rodapé contextual | Última atualização e estado dos serviços | — | Uso do plano |

Cartões de indicadores sempre abrem lista filtrada. Estado vazio substitui indicadores por roteiro inicial. Não usar gráfico decorativo sem base.

## W03 — biblioteca e pastas

Painel de pastas de 240 px à esquerda somente nesta tela; área restante com breadcrumb, busca, filtro por status/tag e alternância lista/cartões. Cada linha: título, tipo, estado, última atualização, aceitas/meta, ações. Menu contextual: abrir, duplicar estrutura, mover, arquivar. Duplicar não copia respostas, convites nem identificadores. Mobile: pastas em drawer, lista de cartões sem tabela horizontal obrigatória.

## W04 — editor, desktop ≥1200 px

| Região | Largura | Função |
|---|---|---|
| Cabeçalho fixo do editor | 100% | Título, versão draft, autosave, prévia, publicar |
| Estrutura | 240 px | Seções/perguntas, adicionar, mover por teclado, busca por chave |
| Canvas | Flexível, mínimo 480 | Pergunta selecionada, opções e explicação; escrita direta |
| Propriedades | 300 px | Obrigatoriedade, validação, regra, privacidade, cálculo |
| Faixa inferior | 100% quando houver erro | Resumo de problemas e links para perguntas |

Tablet: propriedades em drawer. Mobile: estrutura → edição → prévia em telas sucessivas, sem três colunas comprimidas. Confirmar antes de excluir pergunta com regra dependente. Arrastar nunca é único meio de reorganizar.

## W05 — publicação e canais

Tela central de 880 px com etapas Planejamento, Validação e Canais. Resumo da pesquisa à direita no desktop. Canais em cartões: Link público, Convites individuais, Equipe de campo. Dentro do público: janela, limite, política IP/CPF e aviso de limitações. Botão “Publicar versão 1” habilita só com checklist válido. Depois: link/QR, copiar e testar. Não abrir resultados publicamente por padrão.

## W06 — coleta, mobile 390 × 844

| Ordem vertical | Altura aproximada | Conteúdo |
|---|---|---|
| Topo | 56 | Voltar, título curto, ícone de conexão + texto |
| Contexto | 40 | Seção e progresso; versão disponível em detalhes |
| Pergunta | Auto | Rótulo em 20 px, ajuda em 16 px |
| Respostas | Auto | Alvos ≥44 px, opções em uma coluna, foco visível |
| Estado | 32 | “Salvo no aparelho” ou erro, anunciado com aria-live |
| Ações | 72 + safe area | Anterior / Próxima; no final “Finalizar entrevista” |

Teclado não cobre botão nem campo. Ações não encostam em recortes do aparelho. Foto/GPS pedidos apenas ao tocar no recurso. Em questionário público, não expor dados do coletor ou outras entrevistas.

## W07 — campo e sincronização

Cabeçalho com organização e usuário; banner de pacote válido/expirando; cartão principal “Nova entrevista”; cartões de pesquisas atribuídas; resumo “12 salvas no aparelho / 8 recebidas / 1 requer revisão”. Botão “Sincronizar agora” e detalhes por item com códigos compreensíveis. Cor nunca é único indicador. Sem ação “limpar tudo” ao lado de sincronizar.

## W08 — resultados, desktop

Título da pesquisa e revisão do dataset no topo. Barra de filtros (período, canal, versão e segmento), chip da base e botão limpar filtros. Abas Resumo, Perguntas, Cruzamentos, Qualidade. Grade de gráficos com tabela alternativa. Lateral sob demanda explica denominador e fórmula. CTA “Salvar análise e gerar PDF”; compartilhamento em ação separada. Mobile: um gráfico por linha e filtros em folha modal.

## W09 — revisão de resposta

Dois painéis desktop: original e motivos/decisão; mobile em abas. Mostrar coletor, versão, horário recebido e flags; identificadores mascarados e revelação só com permissão/reautenticação. Botões aceitar, rejeitar ou solicitar correção exigem motivo; correção mostra diff. Sem botão de edição destrutiva do original.

## W10 — relatório e equipe

Relatório: seleção de snapshot, capa/metodologia/seções, prévia paginada, gerar, fila e download. Equipe: lista de pessoas, papel, pesquisas atribuídas, status de convite, última atividade e revogação. Configuração de permissão usa nomes legíveis e resumo antes do convite. Financeiro separado de acesso às respostas.

## Verificação futura

Implementar protótipo navegável W01–W10 antes do refinamento visual; validar 390, 768 e 1440 px, zoom 200%, teclado e leitor de tela. Estes wireframes orientam construção e não substituem teste de usabilidade nem design final aprovado.
