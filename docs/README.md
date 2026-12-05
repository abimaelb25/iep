> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# Pesquisa EstudeJÁ — documentação de produto e engenharia

Versão 1.0 • 16/11/2026 • Destino: https://pesquisa.estudeja.com.br

Planejamento para implementação; nenhuma funcionalidade descrita aqui foi implantada ou testada em produção. O diretório estava vazio no início do trabalho. A VPS, o DNS e os recursos disponíveis não foram inspecionados.

## Leitura e autoridade

Começar pelo PRD, seguir SPEC e DATABASE_SCHEMA, implementar pelas TASKS e validar pelo TEST_PLAN. Requisitos identificados por RF e RNF são rastreáveis entre documentos. Em conflito: segurança e privacidade → invariantes de SPEC → contratos e esquema → UX. Mudanças devem atualizar os documentos relacionados na mesma revisão.

| Área | Documentos |
|---|---|
| Evidências | [Análise do HashData](BENCHMARK_HASHDATA.md), [Fontes](SOURCES.md) |
| Produto | [PRD](PRD.md), [Roadmap](ROADMAP.md), [Monetização](MONETIZATION.md) |
| Arquitetura | [SPEC](SPEC.md), [Banco](DATABASE_SCHEMA.md), [API](API_CONTRACTS.md), [Deploy](DEPLOY.md), [Ambiente](ENVIRONMENT.md) |
| UX/UI | [Fluxos](UXFLOW.md), [Wireframes](WIREFRAMES.md), [Design system](DESIGN_SYSTEM.md) |
| Desenvolvimento | [Tarefas](TASKS.md), [Prompt mestre](TASK_PROMPT_MASTER.md) |
| Validação | [Histórias](USER_STORIES.md), [Aceite](ACCEPTANCE_CRITERIA.md), [Permissões](PERMISSIONS_MATRIX.md), [Testes](TEST_PLAN.md) |
| Motores | [OCR](OCR_SPEC.md), [PDF](PDF_LAYOUT_SPEC.md), [Prompts](PROMPTS_LIBRARY.md), [Seeders](SEEDERS.md) |
| Especificações complementares | [Segurança](SECURITY_PRIVACY.md), [Sincronização](OFFLINE_SYNC_SPEC.md), [Estatística](ANALYTICS_SPEC.md) |

## Decisões centrais

- Marca de trabalho: Pesquisa EstudeJÁ. Interface original, clara e em português brasileiro.
- SaaS multi-tenant: organização é o limite de dados e cobrança; usuário pode participar de mais de uma organização.
- Monólito modular Laravel, Vue/TypeScript e PWA; PostgreSQL com RLS; Redis; arquivos privados compatíveis com S3; filas separadas para relatórios e OCR.
- Coleta pública online e coleta autenticada em campo. Modo offline entra na entrega comercial inicial, depois de piloto em aparelhos reais.
- Controle de duplicidade configurável por pesquisa: IP, CPF, convite individual ou combinação. Sem prometer identidade ou antifraude absolutos.
- Resultados derivados de respostas aceitas; questionários publicados são imutáveis; PDF usa snapshot auditável.
- Autenticação própria, e-mail verificado, verificação humana e 2FA obrigatório para equipe. Não depender do ChatGPT para cadastro ou acesso.
- OCR/IA não são dependências para criar, coletar, tabular ou exportar pesquisas.

## Premissas a confirmar na implementação

Dimensionamento da VPS; provedor de e-mail e armazenamento; política contratual de retenção; gateway de pagamento; responsável por privacidade; versões exatas das dependências; orçamento operacional. Foram adotados padrões propostos nos documentos, sem inventar credenciais ou considerar contratações concluídas.

Todos os 21 documentos solicitados, inclusive ENVIRONMENT, TEST_PLAN e MONETIZATION, estão incluídos. Os demais aprofundam lacunas de segurança, metodologia e evidência.
