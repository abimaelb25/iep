# Instituto EstudeJÁ de Pesquisa — IEP

Plataforma de pesquisa vinculada à **ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA**, CNPJ **23.156.084/0001-52**.

Destino: https://pesquisa.estudeja.com.br · VPS Hostinger · E-mail HostGator.

**Desenvolvimento iniciado. Não está pronto para produção.** Consulte [estado real do incremento](docs/IMPLEMENTATION_STATUS.md), [planejamento](docs/README.md) e [tarefas](docs/TASKS.md).

## Ambiente local

PHP 8.4 com pdo_pgsql/redis, Composer, Node compatível com Vite e PostgreSQL 18. Instalação de bibliotecas exige rede. Não há lockfiles nesta etapa; resolver, auditar e versionar antes de CI/release.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm install
npm run build
php artisan serve
```

A página inicial não consulta banco. Configurar banco e credenciais antes das migrations. Para migrar, usar credenciais exclusivas de migração em processo separado; depois voltar a iep_runtime e aplicar database/sql/runtime-grants.sql como administrador. Nunca usar role de migração no servidor web.

## Verificação

```powershell
php tests/foundation.php
composer validate --no-check-publish
composer test
npm run build
```

Teste de RLS independente de Laravel:

```powershell
$env:IEP_TEST_DSN='pgsql:host=127.0.0.1;port=5432;dbname=iep_test'
$env:IEP_TEST_USER='administrador_do_banco_descartavel'
$env:IEP_TEST_PASSWORD='senha_local'
$env:IEP_ALLOW_DATABASE_TESTS='yes'
php tests/Integration/rls.php
```

Usar banco **descartável**. O teste cria schema/role únicos em transação, usa fixtures sintéticas e reverte tudo ao final. Sem variáveis, sai com código 2 e informa não execução.

## Publicação futura

.env.production.example é referência incompleta, sem segredos. Não publicar antes dos gates do planejamento. Confirmar servidor SMTP, porta e remetente no painel HostGator; SPF/DKIM/DMARC são etapa de infraestrutura. Proxy/TLS, Redis, storage privado e backup ainda serão integrados.
