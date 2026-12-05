# USER_STORIES

Histórias propostas; não implementadas. IDs US vinculam requisitos RF e testes T. Critérios executáveis detalhados em ACCEPTANCE_CRITERIA e TEST_PLAN.

| ID | História | RF | Aceite / teste |
|---|---|---|---|
| US01 | Como produtor, quero criar minha conta e ativar 2FA para acessar o serviço sem intervenção do ChatGPT | RF01 | AC01 / T04 |
| US02 | Como usuário de duas organizações, quero alternar entre elas sem misturar pesquisas e equipes | RF02 | AC02 / T01–T03 |
| US03 | Como produtor, quero organizar pesquisas em projetos e pastas para localizar trabalhos por cliente | RF03 | AC03 / T06 |
| US04 | Como gestor, quero montar perguntas e regras com prévia para conferir a entrevista antes de publicar | RF04 | AC04 / T06 |
| US05 | Como gestor, quero publicar versões para preservar o significado das respostas já coletadas | RF05 | AC05 / T06 |
| US06 | Como respondente, quero preencher pelo celular sem criar conta e receber confirmação confiável | RF06 | AC06 / T08 |
| US07 | Como produtor, quero escolher IP, CPF ou convite como critério de duplicidade e entender suas limitações | RF07 | AC07 / T07 |
| US08 | Como supervisor, quero atribuir pesquisas aos entrevistadores e revogar acesso quando necessário | RF08 | AC08 / T02,T09 |
| US09 | Como pesquisador, quero trabalhar sem sinal e saber o que ainda está apenas no aparelho | RF09 | AC09 / T09 |
| US10 | Como supervisor, quero revisar duplicatas e entrevistas suspeitas sem apagar o original | RF10 | AC10 / T10 |
| US11 | Como analista, quero filtrar resultados com denominadores explícitos para evitar interpretações erradas | RF11 | AC11 / T11–T12 |
| US12 | Como produtor, quero baixar PDF profissional coerente com os resultados que selecionei | RF12 | AC12 / T13 |
| US13 | Como cliente, quero consultar só o relatório compartilhado comigo e sem dados pessoais desnecessários | RF13 | AC13 / T12 |
| US14 | Como responsável pela organização, quero gerir retenção e solicitações dos titulares | RF14 | AC14 / T15,T17 |
| US15 | Como produtor, quero acompanhar consumo e receber cobrança previsível sem pagar por reenvios técnicos | RF15 | AC15 / T16 |
| US16 | Como gestor, quero começar por modelo e importar planilha com prévia dos erros | RF16 | AC16 / T18 |
| US17 | Como pesquisador, quero extrair texto de uma foto e revisar antes de usar | RF17 | AC17 / T14 |
| US18 | Como produtor, quero sugestões de perguntas e resumo de dados que eu possa revisar | RF18 | AC18 / T19 |
| US19 | Como integrador, quero API com escopos e eventos assinados para conectar sistemas autorizados | RF19 | AC19 / T20 |
| US20 | Como supervisor, quero organizar ondas e atividades periódicas sem misturar resultados | RF20 | AC20 / T21 |
| US21 | Como pessoa com deficiência, quero usar teclado/leitor de tela e compreender erros de preenchimento | RNF05 | AC21 / T22 |
| US22 | Como operador, quero restaurar serviço e dados após falha com perda e prazo medidos | RNF06 | AC22 / T15 |

## Cenários detalhados prioritários

US07: produtor ativa CPF, publica e recebe dois envios simultâneos com o mesmo CPF. Apenas uma participação válida é reservada; a outra não aparece nos totais. O sistema não revela a identidade do primeiro participante. No campo, entrevistas de pessoas diferentes no mesmo Wi-Fi continuam possíveis.

US09: entrevistador baixa pacote, perde conexão, conclui 20 entrevistas e fecha o navegador. Ao reabrir e desbloquear, reencontra pendências. Na sincronização, a conexão cai depois do commit de uma entrevista. Reenvio obtém o mesmo recibo sem duplicar dados/consumo.

US12: analista filtra período e canal, salva snapshot e gera PDF. Enquanto o job roda, chegam novas respostas. PDF mantém o snapshot escolhido e informa seu horário/revisão; dashboard ao vivo pode mostrar base posterior, claramente identificada.

US14: uma solicitação verificada exige eliminar material identificável. O responsável acompanha remoção do cofre, anexos e derivados pertinentes; o processo registra tombstone para impedir reintrodução por restore. Não enviar dados de outro tenant em resposta à solicitação.
