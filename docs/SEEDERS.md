# SEEDERS — dados iniciais e fixtures

Especificação de seeders futuros. Dados sintéticos e reproduzíveis; nenhuma pessoa real, CPF real, chave ou senha padrão em produção. Executar fixtures somente em local/test/homologação. Comando deve abortar em production salvo catálogo explícito não sensível.

## Ordem e escopo

| Seeder | Conteúdo | Ambiente |
|---|---|---|
| PermissionCatalogSeeder | Capacidades e papéis versionados da matriz | Todos, idempotente |
| PlanCatalogSeeder | Planos propostos desativados até preços aprovados | Local/staging; produção via configuração validada |
| TemplateCatalogSeeder | Modelos originais sem dados pessoais | Todos após revisão |
| TenantIsolationFixtureSeeder | Organizações Alfa e Beta, usuários e grants | Teste/local |
| SurveyFixtureSeeder | Pesquisa de satisfação, opinião e mercado, v1/v2 | Teste/local |
| AnalyticsGoldenSeeder | Bases com resultados matemáticos conhecidos | Teste |
| OfflineFixtureSeeder | Atribuições, pacotes expirados e lotes/replays | Teste |
| BillingFixtureSeeder | Eventos fictícios, duplicados e fora de ordem | Teste |
| PrivacyFixtureSeeder | Retenção vencida/hold e tombstones | Teste |

## Usuários e isolamento

Alfa tem owner, admin, gestor, supervisor, pesquisador, analista, leitor e financeiro em endereços `example.test`. Beta tem owner/pesquisador. Um usuário participa de Alfa e Beta com papéis diferentes. IDs determinísticos por namespace para comparar; memberships distintos. Senhas geradas no ambiente, não commitadas. MFA fixtures usam segredo exclusivamente de teste, flag e domínio de teste; configuração rejeitada em produção.

Criar arquivos privados A/B de conteúdo sintético e uma pesquisa com mesmo título em ambos para descobrir vazamento de busca/cache. Um pesquisador atribuído à pesquisa A1 não acessa A2, mesmo dentro do mesmo tenant. Um vínculo revogado permanece no histórico mas não autoriza.

## Modelos originais

Satisfação de atendimento: canal, avaliação 1–5, NPS, motivo opcional e comentário. Mercado: frequência de compra, categorias, critérios de escolha, faixa de gasto e intenção declarada. Diagnóstico comunitário: bairro agregado, serviços prioritários e avaliação. Acadêmico: apresentação, elegibilidade e instrumento vazio orientado. Não copiar integralmente modelo municipal do HashData.

Modelos incluem metodologia em branco/rascunho, aviso de revisão, dados mínimos e opção “não se aplica”. Não pré-marcar consentimento nem impor CPF. Categoria eleitoral futura fica desabilitada até revisão própria.

## Golden datasets

G01 NPS: 10 respostas (6 promotores/2 passivos/2 detratores), esperado 40.
G02 múltipla: 4 respostas, A=3 e B=2, percentuais 75/50.
G03 Likert: 1,3,5, média 3 e score 50.
G04 pesos: A com peso 2 e B com peso 1, base ponderada 3.
G05 sem base: zero accepted e 3 quarantined, indicador “Sem base”.
G06 versões: chave semanticamente alterada em v2 não soma automaticamente.
G07 privacidade: célula n=4 e total que permitiria dedução; exigir supressão complementar.
G08 exclusão: excluir um promotor de G01 e esperar 33,3 no novo snapshot.

Valores esperados vivem em fixture independente, não calculados pela própria função sob teste. Datas fixas com injeção de clock; sem depender de “hoje”. Seeds não disparam e-mails, webhooks externos ou cobranças.

## CPF e concorrência

Para unitários, gerar identificadores exclusivamente no processo de teste e impedir saída externa; não documentar CPF plausível de pessoa. Testar verificadores válidos/inválidos, normalização e HMAC com segredo de teste. Unique constraints devem ser exercidas com conexões concorrentes reais, não mock de `exists`.

Seeders usam upsert com chaves naturais/versionadas; repetição não duplica papéis/modelos. Catálogo atualizado não altera versão publicada existente. Limpeza de fixtures restringe-se ao banco de teste identificado e não usa truncation em produção.
