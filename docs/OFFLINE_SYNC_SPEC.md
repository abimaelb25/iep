# Coleta em campo e sincronização

Escopo M3: PWA instalada ou aberta no navegador móvel; sem app nativo obrigatório. Android/Chrome e iOS/Safari precisam testes físicos. Não prometer sincronização em segundo plano em todo navegador. Tela “Sincronizar agora” funciona em primeiro plano e mostra progresso.

## Preparação online

Pesquisador entra com MFA, registra dispositivo e baixa atribuições. Servidor autoriza membro/pesquisa e emite pacote com schema imutável, catálogos mínimos, hash, assinatura, versão, política e lease de até 24 h. Service worker cacheia apenas shell e recursos estáticos versionados; páginas autenticadas, endpoints, respostas e PDFs não entram no cache HTTP. IndexedDB separada por tenant+usuário; mudança de organização nunca mistura filas.

Teste de prontidão mostra espaço disponível estimado, versão instalada, quantidade de formulários baixados e expiração. Pedir persistência de armazenamento quando suportada; não afirmar que elimina limpeza automática. Negar início de entrevista se não puder persistir rascunho. Mídias têm teto próprio e upload separado.

## Persistência local

Salvar cada alteração com debounce curto e confirmar transação IndexedDB antes de mostrar “salvo no aparelho”. UUID client_submission_id criado ao iniciar e preservado em todos os reenvios. Filas guardam estado, tentativas, próximo retry, hash e assets. Não excluir antes de recibo durável do servidor e registro local desse recibo. Limpeza automática de conteúdo confirmado após 24 h; recibos mínimos por 7 dias.

Dados locais cifrados com chave por sessão/dispositivo protegida por segredo de desbloqueio não armazenado em texto simples. Isso reduz leitura casual, não protege de XSS, aparelho comprometido ou usuário com sessão aberta. Exigir bloqueio de tela do aparelho; desaconselhar dispositivos compartilhados. Pacote de CPF usa cifragem para chave pública do servidor; não distribuir chave de HMAC. Não armazenar áudio/identificadores se desnecessários.

Logout com pendências avisa que os dados precisam sincronizar; permite bloquear acesso mantendo fila cifrada. “Apagar dados deste aparelho” exige ação explícita e informa perda. Remoção de conta não presume que o aparelho offline possa ser apagado remotamente. Na reconexão, revogação bloqueia novos envios normais; recuperação excepcional exige supervisor, evidência e trilha, sem aceitar automaticamente material de membro revogado.

## Protocolo

1. Reautenticar se necessário; validar device e lease no servidor.
2. Enviar anexos em upload retomável ou por partes; completar e aguardar estado clean.
3. Enviar lote de até 50 respostas/2 MiB com batch_id. Itens independentes e transacionais.
4. Servidor deduplica por client_submission_id/body_hash, depois critérios pessoais e quotas. Checa versão e atribuição.
5. Receber resultado por item. Persistir recibo local. Se timeout após commit, reenviar mesmos IDs e receber replay sem duplicação.
6. Retry exponencial com jitter (2 s até 5 min), respeitando Retry-After; botão manual. Falha 422 exige correção/novo fluxo, não loop infinito.

Lease não é licença ilimitada de consumo. Emissão de pacotes reserva orçamento de ingestão por dispositivo conforme saldo/plano e tolerância de MONETIZATION. O total de reservas ativas é atômico; liberar reserva por expiração ou consumo, sem multiplicar tolerância por aparelho. Se acabar o orçamento local conhecido, impedir novas entrevistas e pedir reconexão. O servidor continua sendo a autoridade de cobrança; recuperação excepcional de pendências não implica cobrança não autorizada.

```mermaid
stateDiagram-v2
  [*] --> Rascunho
  Rascunho --> NaFila: Finalizar e persistir
  NaFila --> Sincronizando: Conexão e autorização
  Sincronizando --> NaFila: Timeout recuperável
  Sincronizando --> Recebida: Recibo persistido
  Sincronizando --> Revisar: Conflito ou validação
  Revisar --> NaFila: Correção autorizada
  Recebida --> [*]: Limpeza após retenção local
```

## Conflitos e autoridade

| Situação | Decisão |
|---|---|
| Versão nova publicada durante campo | Aceitar versão antiga dentro da atribuição/janela; nunca converter respostas silenciosamente |
| Pesquisa fechada antes do sync | Janela de graça proposta de 24 h para pacote válido; entrar em quarentena para revisão, sem contar automaticamente |
| Relógio local alterado | Data local é indício; servidor usa received_at e lease. Flag de inconsistência, sem assumir autenticidade |
| Mesma entrevista reenviada | Mesmo ID/hash retorna recibo; mesmo ID/outro hash dá conflito |
| CPF repetido em dois aparelhos | Primeira reserva efetivada prevalece tecnicamente; segunda em quarentena, supervisor decide com evidência |
| Meta/cota esgotada | Offline usa meta indicativa; excesso em quarentena; não prometer cota dura offline |
| Aparelho sem espaço | Bloquear novas entrevistas, manter existentes e orientar sincronização |
| Token/lease expirado | Bloquear nova coleta; preservar dados e solicitar conexão; supervisor revisa pendências |
| Membro revogado | Servidor recusa novas coletas; recuperação controlada de pendências, sem reabrir acesso geral |

Revisão nunca altera entrevista original; gera versão de correção com motivo. Coletor pode corrigir rascunho; resposta já recebida exige permissão do supervisor. Cotas duras, se futuramente necessárias, exigem alocação prévia de tickets por dispositivo e expiração; fora do M3.

## Qualidade e evidências

Registrar duração total/útil como telemetria indicativa, canal, coletor, dispositivo, versão e datas. GPS optativo com accuracy e permissão; não garantir presença física só pelo sensor. Áudio é M6, com aviso e finalidade, sem gravação oculta. Flags de velocidade/rota/repetição orientam revisão, nunca produzem descarte automático definitivo.

Aceite: 500 entrevistas textuais em aparelho de referência, fechamento forçado, reinício, perda de rede em cada etapa, reenvio repetido e mídia interrompida sem perda/duplicação nos testes. Limpeza de dados do navegador ou perda física do aparelho antes do sync é risco residual informado.
