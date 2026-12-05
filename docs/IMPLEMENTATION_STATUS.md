# IEP — primeiro incremento (05/12/2026)

> Continuação implementada: [Incremento 02 — fundação e prévia local](INCREMENTO_02.md). O texto abaixo é o registro histórico do primeiro incremento; o documento do incremento 02 descreve a situação posterior.

Nome definido pelo responsável: **Instituto EstudeJÁ de Pesquisa — IEP**.
Vinculado à **ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA**, CNPJ **23.156.084/0001-52**.
Domínio previsto: https://pesquisa.estudeja.com.br. VPS: Hostinger. E-mail: HostGator.
Esta decisão substitui o nome de trabalho e a indefinição do provedor de e-mail nos documentos originais. Os demais requisitos permanecem.

## Código escrito

- Bootstrap Laravel com requisito 13.x / PHP 8.4 e manifests Composer/npm.
- Página institucional Vue 3/TypeScript, responsiva, com tokens do DESIGN_SYSTEM; apresenta recursos como previstos.
- Configuração institucional centralizada e endpoint público sem dados pessoais.
- Identidade base com UUID; migrations PostgreSQL de organizações, vínculos e projetos; FKs compostas, RLS forçada e owner único ativo.
- Serviço interno de contexto transacional: consulta vínculo ativo do ator, verifica organização e estabelece contexto local à transação.
- Capacidade inicial de criação de projeto para owner/admin/gestor, demais papéis negados.
- Configuração de e-mail SMTP para HostGator sem credenciais ou servidor inventados.
- Headers de segurança, contratos do incremento, testes de domínio/HTTP/isolamento.

## Evidências e limites

DEV00 e DEV01 estão **em andamento**, não concluídas. DEV02–DEV27 continuam pendentes.
O esqueleto inicial foi obtido do pacote oficial Laravel 12 em cache local, adaptado para requisito Laravel 13. Não é uma instalação Laravel 13 validada.
Composer não conseguiu acessar repo.packagist.org (DNS). A instalação offline também não resolveu os pacotes.
Não há composer.lock ou package-lock.json validado; compatibilidade e versões finais ainda dependem de resolução, auditoria e build.
O npm também falhou por DNS (registry.npmjs.org). Não foi possível compilar Vue/TypeScript.
Passaram 14 verificações de domínio, validação do composer.json e análise sintática dos arquivos PHP. Testes HTTP não executados por falta de vendor; testes PostgreSQL não executados por falta de banco acessível.
Docker Desktop negou acesso à API. Não foi feita alteração na VPS, DNS ou e-mail.
O script PostgreSQL precisa ser executado em banco descartável com role restrita; lint PHP e testes de domínio não comprovam RLS.
A interface Vue ainda depende de build e inspeção visual. Nenhuma tela autenticada ou coleta foi liberada.
Não há login, cadastro, MFA, Turnstile, convites, gestão de projetos via HTTP, uploads, questionários, respostas, offline ou relatórios neste incremento.
O endpoint /up só verifica o processo; não é readiness de banco/Redis.

## Continuação

1. Resolver dependências, travar versões e executar auditorias, testes HTTP e build.
2. Preparar PostgreSQL descartável e executar tests/Integration/rls.php; ampliar com testes do TenantTransaction (revogação, suspensão, rollback e jobs).
3. Concluir DEV01, incluindo criação atômica de organização + owner e seed de integração. O índice atual garante no máximo um owner, não sua existência.
4. Implementar DEV02 (sessão, verificação de e-mail, MFA e Turnstile) antes de expor endpoints de negócio.
5. Implementar DEV03/04, conectar shell autenticado e seguir DEV06–DEV10 para primeira pesquisa ponta a ponta.
6. Inventariar VPS e proxy de forma separada, definir storage privado, validar SMTP HostGator e DNS de envio antes de deploy.

## Segurança operacional

Migração usa identidade separada de runtime. Runtime nunca pode ser owner, superuser ou BYPASSRLS e não herda a role de migração.
O contexto de ator vem exclusivamente da sessão validada pelo futuro módulo de identidade. Não há rota que receba actorId do cliente.
As políticas de memberships permitem ler os próprios vínculos antes de escolher organização; demais leituras usam tenant.
RLS é isolamento, não RBAC completo. O serviço interno não substitui MFA, status de usuário, sessão, policies e grants de pesquisa.
SQL de grants é para banco novo; revisar privilégios herdados/existentes antes de produção.
A configuração SMTP propõe SMTPS/465, a confirmar com os dados da conta HostGator; não se presume hostname nem remetente.
Sem envio de e-mail real neste incremento. Não configurar MAIL_MAILER=log em produção.
