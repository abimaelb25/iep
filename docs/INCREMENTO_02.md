# Incremento 02 — fundação e prévia local

## Resultado

- Página institucional renderizada pelo servidor, reutilizada pela prévia independente de Composer/Vite.
- CSS compartilhado em public/assets/iep.css; abas com navegação por teclado.
- Painel de testes visuais com dados fictícios: busca por título, filtros de situação, estado vazio e modal para rascunho apenas em memória.
- Serviço interno de criação atômica de organização, owner e auditoria.
- Serviço interno de criação de projeto com papel autorizado, transação e auditoria.
- Verificação de conta ativa/verificada, de vínculo e de organização antes do contexto de tenant.
- Guarda que rejeita role de runtime com superuser, BYPASSRLS ou propriedade herdada das tabelas.
- Auditoria com FK composta, RLS e trigger de imutabilidade.
- Testes de SQL usando PostgreSQL embarcado PGlite 0.4.1 obtido do cache npm existente.

## Validação executada

- 22 verificações de domínio: papéis, UUID e entrada de organização.
- 22 verificações SQL/RLS: contexto ausente, leitura e escrita cruzadas, grants reais de locks, FKs, owner único, auditoria imutável e rollback.
- Verificação sintática PHP e JavaScript.
- Testes de renderização PHP: escape, headings, vínculos das abas e identificação de demonstração.

PGlite executa PostgreSQL real compilado para WASM, mas **não substitui PostgreSQL 18 de homologação, concorrência ou integração PDO/Laravel**.
O teste usa banco em memória e fecha a instância ao terminar. Nenhum dado real foi usado.

## Visualização

- Servidor local: scripts/start-preview.ps1 (porta 8018).
- Página institucional: http://127.0.0.1:8018/
- Painel: http://127.0.0.1:8018/preview/painel
- Sem servidor/rede: executar php scripts/export-preview.php e abrir artifacts/preview/index.html ou painel.html.

O painel de demonstração não está registrado nas rotas Laravel de produção.
Os rascunhos da prévia desaparecem ao recarregar a aba; não há coleta nem publicação.

## Bloqueios ainda presentes

Composer/npm e conexões locais por socket continuam sujeitos à restrição de rede do executor.
Docker Desktop nega acesso à API. O navegador integrado e o Chrome não alcançaram a porta local; abertura automática por file: foi rejeitada pela política do navegador. Nenhuma proteção foi desativada.
A inspeção visual em navegador e os testes interativos permanecem pendentes de abertura pelo usuário.
Laravel ainda não foi instalado/bootado, e os novos serviços ainda precisam de testes integrados com vendor e PostgreSQL nativo.

## Próximas tarefas

Concluir resolução de dependências e lockfiles, executar integração real dos serviços, finalizar DEV01 e implementar identidade/MFA antes de ativar rotas de negócio. O incremento não conclui DEV02 ou o fluxo de pesquisa.

## Decisão arquitetural

Vue/TypeScript permanece previsto para a área interativa autenticada. A página pública usa SSR/Blade e JavaScript progressivo, sem depender de Vue para apresentar o conteúdo institucional. Fonte única em resources/views/pages/institution.php.

## Reproduzir os testes sem Docker

Instalar @electric-sql/pglite@0.4.1 em .local-tools via scripts/install-embedded-test.ps1. Em ambiente offline, o pacote já deve estar disponível localmente. O diretório .local-tools não faz parte da aplicação nem da entrega de produção.
