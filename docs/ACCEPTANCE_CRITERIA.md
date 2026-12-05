# ACCEPTANCE_CRITERIA

Critérios são gates verificáveis, não declaração de implementação. Dado/Quando/Então abaixo deve virar testes automatizados quando apropriado e roteiro manual para aparelho/UX.

| ID | Dado / Quando | Então |
|---|---|---|
| AC01 | Conta nova ou login com senha correta e MFA pendente | Não acessa dados; verificação de e-mail e MFA completam sessão; replay de OTP/recovery falha |
| AC02 | Usuário do tenant A troca ID na rota, payload ou arquivo por B | Resposta uniforme 404/403 conforme contrato, sem dado de B; logs não vazam conteúdo |
| AC03 | Gestor move pasta para sua descendente ou para outro tenant | Operação rejeitada; estrutura anterior intacta; arquivar/restaurar não perde respostas |
| AC04 | Draft contém ciclo, opção desconhecida ou campo obrigatório incompatível | Validação aponta pergunta; publicação bloqueada; preview e backend aplicam mesma regra |
| AC05 | Versão 1 possui respostas e gestor muda pergunta | Cria versão 2; respostas v1 preservam schema e gráficos não consolidam sem mapa compatível |
| AC06 | Respondente envia com rede instável | Só vê recibo após persistência; retry mantém ID; erro mantém campos sem expor dados |
| AC07 | 20 envios concorrentes com mesmo CPF/IP estrito/convite | Apenas uma reserva; nenhum consumo duplicado; IP compartilhado de campo não bloqueia pessoas distintas |
| AC08 | Pesquisador perde grant ou vínculo | Novas requisições, downloads e sync são negados; pendências locais preservadas para fluxo controlado |
| AC09 | 500 entrevistas textuais offline, reinício e retry após timeout pós-commit | Nenhuma perda nos cenários controlados e exatamente uma resposta por ID; estados locais honestos |
| AC10 | Supervisor exclui ou corrige resposta com motivo | Original imutável, revisão auditada, dataset_revision muda e totais são reprocessados |
| AC11 | Fixtures de NPS, múltipla seleção, pesos, n=0 e ausências | Resultados batem com ANALYTICS_SPEC e denominadores ficam visíveis |
| AC12 | PDF gerado enquanto novas respostas chegam | Totais iguais ao snapshot; layout sem cortes; sem CPF/IP e com método/filtros/data |
| AC13 | Link externo expirado/revogado ou célula pequena | Acesso bloqueado ou dado suprimido; não permitir inferir célula pelo total; sem filtros livres |
| AC14 | Retenção vence ou eliminação válida é aprovada | Job idempotente remove dados elegíveis e derivados, respeita hold e reaplica tombstones após restore |
| AC15 | Webhook duplicado/fora de ordem e submissão reenviada | Um efeito financeiro por evento; estado conciliado; saldo nunca depende só de Redis |
| AC16 | CSV/XLSX com linhas inválidas e fórmulas potencialmente perigosas | Prévia antes de importar, erros por linha, importação rastreável e exportação neutralizada |
| AC17 | OCR ilegível ou texto incompatível | Não inventa valor, marca para revisão e permite digitação; imagem não sai para IA externa por padrão |
| AC18 | Prompt injection em texto da pesquisa ou sugestão com dado inexistente | Ignora instrução externa, valida schema, não publica automaticamente e rejeita afirmação sem métrica |
| AC19 | Token externo sem escopo ou webhook com assinatura inválida | Negado sem efeito; replay legítimo idempotente; destinos privados bloqueados |
| AC20 | Duas execuções de scheduler na mesma janela de onda | Uma atividade por chave período/atribuição; resultados distinguem ondas |
| AC21 | Navegação por teclado/leitor e viewport 390 px/zoom 200% | Fluxo completo sem armadilha, erros anunciados, campos legíveis e ações disponíveis |
| AC22 | Restauração isolada de backup+WAL+arquivos+chaves | RPO≤1 h e RTO≤4 h medidos ou lançamento bloqueado até ajuste de meta/infra |

## Definition of Done por incremento

Requisito e contrato atualizados, migrations revisadas, testes relevantes passando, negativo cross-tenant incluído, logs redigidos, acessibilidade básica conferida, feature flag quando necessário, observabilidade e rollback descritos. Endpoint existente sem autorização não é entrega parcial aceitável.

## Aceite de lançamento

Zero falha crítica/alta de segurança aberta; ausência de perda e duplicação no piloto; restores e geração de PDF demonstrados; números reconciliados; termos/retensão/suporte definidos; cobrança testada; evidências registradas com commit, ambiente, aparelho e data. Metas de performance precisam relatório de carga com hardware real, não apenas checklist marcado.
