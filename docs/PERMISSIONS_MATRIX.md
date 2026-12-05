# PERMISSIONS_MATRIX — autorização

Negar por padrão. Papel é por membership, nunca global no usuário. Acesso efetivo = vínculo ativo + capacidade do papel + grant da pesquisa/equipe + estado do recurso + direito do plano. Plano não pode conceder permissão inexistente. Grants não elevam capacidade acima do papel. Owner/admin têm escopo do tenant; demais requerem atribuição explícita.

Legenda: T = todo o tenant; A = pesquisas atribuídas; P = próprios dados de coleta/recibos; C = capacidade adicional explícita; — = negado. Cliente leitor só acessa snapshots compartilhados, não a base individual. Admin de plataforma é separado.

| Ação | Owner | Admin tenant | Gestor | Supervisor | Pesquisador | Analista | Cliente leitor | Financeiro |
|---|---|---|---|---|---|---|---|---|
| Configurar organização | T | T (exceto owner) | — | — | — | — | — | — |
| Plano/pagamento | T | C | — | — | — | — | — | T |
| Transferir owner/eliminar tenant | T + reauth | — | — | — | — | — | — | — |
| Convidar/gerir membros | T | T | C/A | — | — | — | — | — |
| Criar projeto/pesquisa | T | T | T | — | — | — | — | — |
| Editar draft/publicar | T | T | A | — | — | — | — | — |
| Atribuir campo | T | T | A | A | — | — | — | — |
| Coletar | T | T | A | A | A | — | — | — |
| Ver recibos próprios | P | P | P | P | P | — | — | — |
| Ver respostas redigidas | T | T | A | A | — | A | — | — |
| Ver identificadores brutos | C/T | C/T | C/A | C/A | — | — | — | — |
| Revisar qualidade | T | T | A | A | — | — | — | — |
| Corrigir rascunho local | P | P | P | P | P | — | — | — |
| Tabular/gerar PDF agregado | T | T | A | A | — | A | — | — |
| Exportar microdados redigidos | T | T | A | C/A | — | C/A | — | — |
| Exportar identificadores | C/T + reauth | C/T + reauth | C/A + reauth | — | — | — | — | — |
| Compartilhar resultado externo | T + reauth | T + reauth | A + reauth | — | — | — | — | — |
| Ler snapshot compartilhado | T | T | A | A | — | A | A | — |
| Consultar auditoria | T | T | A | A | — | — | — | — |
| Gerir retenção/titular | T | C/T | — | — | — | — | — | — |
| Tokens/API/integrações | T + reauth | C/T + reauth | — | — | — | — | — | — |

Owner e admin não recebem leitura de CPF bruto só por conveniência: campo pode nem existir. A capacidade adicional `identity.read` exige finalidade e auditoria. Recuperação de MFA e alteração de senha de terceiros não são permissões do produtor; usar fluxo de recuperação de identidade.

## Escopo e revogação

- Gestão de membros por gestor só permite convidar pesquisador/supervisor para pesquisas sob seu escopo; nunca conceder admin, financeiro ou owner.
- Supervisor não aprova alteração metodológica/publicação; pode operar campo e qualidade atribuídos.
- Revogar membership invalida sessões naquele tenant, tokens, grants, leases e downloads. Job em fila revalida antes de produzir/entregar resultado.
- Trocar organização exige contexto novo; cache do frontend e conexões em tempo real não carregam dados anteriores.
- Compartilhamento público é token para snapshot curado com expiração; não é membership nem herda acesso a novas respostas.
- Admin da plataforma vê faturamento operacional, saúde e metadados mínimos. Suporte com acesso a conteúdo exige concessão temporária, motivo, auditoria e notificação; não existir impersonação invisível.

## Testes obrigatórios

Para cada endpoint/recurso: permitido no próprio escopo, negado fora da pesquisa, negado em outro tenant e negado após revogação. Repetir em arquivo, exportação, busca, cache, fila, canal público e sync. Mudanças de papel nunca devem alterar permissões de outros tenants do mesmo usuário.
