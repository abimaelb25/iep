# MONETIZATION — proposta comercial e medição

Valores abaixo são hipóteses próprias para validação, não preços aprovados nem estimativa financeira auditada. O HashData público anuncia Basic R$250/mês (500 coletas), Pro R$500/mês (1.000 coletas) e pesquisa de opinião por consumo; isso é referência observada em 16/11/2026, não comparação de recursos equivalentes.

## Modelo proposto

Assinatura por organização com franquia de respostas e assentos de equipe; pacotes adicionais explícitos. Alternativa avulsa para projetos pontuais após validar custos. Segurança, 2FA, isolamento, direitos dos titulares e exportação básica não são extras premium.

| Plano de hipótese | Preço mensal proposto | Respostas/mês | Equipe ativa | Armazenamento | Escopo |
|---|---:|---:|---:|---:|---|
| Teste por 14 dias | R$0 | 50 no período | 1 produtor + 1 pesquisador | 100 MiB | Dados de piloto; sem cartão obrigatório |
| Essencial | R$79 | 1.000 | 1 produtor + 2 pesquisadores | 1 GiB | Online, campo, PDF e relatórios básicos |
| Equipe | R$199 | 5.000 | 3 gestores + 10 pesquisadores | 5 GiB | Supervisão, cruzamentos e compartilhamento |
| Instituto | R$499 | 20.000 | 10 gestores + 30 pesquisadores | 20 GiB | Mais capacidade, suporte e API quando disponível |

Recursos ainda não lançados não podem constar como disponíveis no checkout. Nenhum plano promete usuários/armazenamento ilimitados. Capacidade de surveys ativos proposta 5/20/100 nos planos pagos; rascunhos 50/200/1.000. Testar necessidade real antes de fixar limites comerciais.

## Unidade faturável e limites

Uma unidade de consumo = primeira submissão tecnicamente válida persistida, por client_submission_id, no período. Rascunho, preview, tentativa inválida, duplicidade rejeitada e replay técnico não consomem. Posterior exclusão analítica não devolve automaticamente unidade, pois armazenamento/processamento ocorreram; regra precisa aparecer no contrato. Falha atribuível ao serviço pode gerar lançamento compensatório.

Quarentena por suspeita de qualidade após persistência pode consumir unidade; duplicidade detectada antes de aceitação de transporte não consome. Campo offline não recebe cobrança em duplicidade no reenvio. Metering transacional é único por tenant/event_key; conciliar com submissions diariamente. Uso de mídia e OCR/IA possui medidores separados.

Franquia esgotada: público recebe mensagem clara e não aceita nova resposta; painel mantém dados/exportação. Pendências de campo já coletadas com pacote válido têm janela de ingestão de segurança proposta de até 10% da franquia por período, uma vez, contabilizada no saldo; acima disso ficam preservadas localmente com negociação operacional, sem apagar. Esse orçamento de tolerância deve ser reservado ao emitir pacotes, não calculado só no frontend. Nenhum excedente é cobrado automaticamente sem adesão explícita.

Proposta de pacote adicional: 1.000 respostas por R$29; preço sujeito a custo/margem. Áudio e OCR/IA podem exigir franquia específica; não lançar sem orçamento/limite. Pesquisa com 100 perguntas e fotos custa mais que enquete curta; medir antes de precificar “coleta” genericamente.

## Fluxo financeiro

Selecionar plano → resumo de preço/franquia/recorrência → checkout hospedado no gateway → webhook assinado → conciliação → ativar direitos. Não confiar no retorno do navegador como pagamento. Cartão não passa pelo backend EstudeJÁ. Adapter de gateway é obrigatório; Mercado Pago é candidato, não contratação confirmada. Revisar documentação oficial do gateway quando selecionado.

Upgrade: imediato só após confirmação de pagamento, com regra de proporcionalidade apresentada. Downgrade: próximo ciclo e aviso de limites; dados existentes não são apagados para caber no plano. Falha de renovação: aviso e carência proposta de 7 dias; depois bloquear nova coleta, manter consulta/exportação por janela proposta de 30 dias e informar política final de retenção. Cancelamento impede próxima renovação e mantém acesso até fim do período pago. Estorno/chargeback seguem conciliação e análise, sem apagar respostas.

## Economia unitária

`margem_contribuição = receita líquida − gateway − infraestrutura variável − storage/egress − e-mail − OCR/IA − suporte variável`. `custo_resposta = custo variável atribuível / respostas faturáveis`; acompanhar também custo por GiB e PDF. Distribuir custo fixo VPS proporcional ao uso e separar custo de desenvolvimento. Tributos/preços finais precisam apuração contábil; nenhuma alíquota presumida.

Instrumentar: conversão de teste, ativação, ARPA, churn, receita recorrente, custo por tenant, suporte por cliente, uso de franquia e inadimplência. Só aumentar franquia após dados reais; preço baixo sem controle de mídia pode gerar prejuízo.

## Abuso e transparência

Rate limits e quotas por tenant, limite de criação de contas, escopos de API e detecção de automação. Não vender bases de respostas nem usar dados para anúncios. Planos exibem retenção, assentos, quantidade, excedentes, cancelamento e limites offline. Preços propostos precisam decisão do responsável antes de checkout público.
