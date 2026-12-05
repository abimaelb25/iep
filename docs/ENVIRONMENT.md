> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# ENVIRONMENT — ambientes e configuração

Nenhum segredo está neste documento. Workspace de planejamento: `C:\sistemas\estudeja_pesquisas`. Produção prevista: `https://pesquisa.estudeja.com.br`. VPS existente não inspecionada; não assumir CPU, RAM, Docker, proxy ou portas livres a partir de outros projetos.

## Ambientes

| Ambiente | Finalidade | Dados e isolamento |
|---|---|---|
| Local | Desenvolvimento | Dados sintéticos, e-mail local, gateway/Turnstile de teste |
| CI | Testes efêmeros | Banco PostgreSQL real com RLS e role runtime restrita |
| Homologação | Piloto e carga | Domínio separado a definir, credenciais próprias, sem cópia de dados reais |
| Produção | Clientes | Segredos próprios, storage privado, backups externos e observabilidade |

Base proposta: PHP 8.4 com patch suportado, Laravel 13, PostgreSQL 18, Redis suportado, Node LTS compatível com Vite apenas para build, Vue 3/TypeScript. Fixar versões, digests e lockfiles na tarefa T00; não usar `latest` em produção. Provar renderização PDF na imagem selecionada.

## Configuração mínima (nomes contratuais)

| Variável | Exemplo sem segredo / regra |
|---|---|
| APP_NAME / APP_ENV / APP_DEBUG | Pesquisa EstudeJÁ / production / false |
| APP_URL / APP_TIMEZONE | https://pesquisa.estudeja.com.br / UTC |
| DEFAULT_TENANT_TIMEZONE | America/Bahia |
| APP_KEY | Gerada uma vez por ambiente, guardada e incluída no plano de recuperação |
| DB_CONNECTION / DB_HOST / DB_PORT | pgsql / nome interno / 5432 |
| DB_DATABASE / DB_USERNAME / DB_PASSWORD | Banco exclusivo / runtime sem BYPASSRLS / segredo |
| MIGRATION_DB_USERNAME / MIGRATION_DB_PASSWORD | Identidade só do pipeline; ausente no runtime |
| REDIS_HOST / REDIS_PASSWORD | Rede privada / segredo |
| SESSION_DRIVER / QUEUE_CONNECTION / CACHE_STORE | redis / redis / redis |
| SESSION_COOKIE / SESSION_DOMAIN | __Host-pesquisa_session / vazio (host-only) |
| SESSION_SECURE_COOKIE / SESSION_SAME_SITE | true / lax |
| TRUSTED_PROXIES | Lista explícita do proxy autorizado, nunca `*` sem análise |
| TURNSTILE_SITE_KEY / TURNSTILE_SECRET_KEY | Pública no frontend / segredo no backend |
| TURNSTILE_EXPECTED_HOST | pesquisa.estudeja.com.br |
| MAIL_MAILER / MAIL_HOST / MAIL_PORT | smtp / provedor aprovado / porta TLS |
| MAIL_USERNAME / MAIL_PASSWORD / MAIL_FROM_ADDRESS | Segredos e remetente verificado |
| FILESYSTEM_DISK / S3_ENDPOINT / S3_BUCKET | s3-private / endpoint aprovado / bucket exclusivo |
| S3_ACCESS_KEY_ID / S3_SECRET_ACCESS_KEY | Credenciais limitadas, nunca VITE_* |
| DEDUP_MASTER_KEY / IDENTITY_ENCRYPTION_KEY | Segredos separados, versionados e recuperáveis |
| OFFLINE_SIGNING_KEY / INGESTION_PRIVATE_KEY | Segredos backend; só chave pública de ingestão no cliente |
| PDF_RENDERER_ENDPOINT | Serviço interno sem egress; sem URL fornecida pelo usuário |
| BILLING_PROVIDER / BILLING_WEBHOOK_SECRET | Adaptador aprovado / segredo por ambiente |
| OCR_ENABLED / AI_ENABLED | false até M6 aprovado |
| RETENTION_DEFAULT_DAYS / RAW_IP_RETENTION_DAYS | 365 / 7, sujeitos à política |
| LOG_LEVEL / ERROR_REPORTING_DSN | warning em produção / destino com redaction |
| BACKUP_TARGET / BACKUP_ENCRYPTION_KEY | Destino externo / segredo separado |

Variáveis próprias exigem implementação em config e validação no boot; não presumir que Laravel as reconhece automaticamente. `.env.example` futuro contém apenas placeholders. Segredos via secret manager ou arquivos montados com permissão 0400/0600; nunca commit, log, screenshot ou bundle Vite. `VITE_*` é público. Alterar segredos demanda procedimento de rotação com compatibilidade dos dados existentes.

## Recursos e orçamento técnico

Ponto inicial para benchmark: 4 vCPU/8 GiB RAM e disco SSD com folga, não capacidade garantida nem necessidade comprovada. Em VPS compartilhada, reservar limites por container e medir concorrência com outros sites. PDF e OCR podem consumir muita RAM; fila 1 por worker e quotas evitam afetar coleta. Banco e backups precisam projeção de crescimento por respostas+anexos; mídia domina custo.

Pré-requisitos de saída: DNS controlado, certificado, SMTP validado (SPF/DKIM/DMARC), destino privado de arquivos, restore das chaves testado, portas e proxy inventariados, homologação funcional. Falha de configuração crítica impede boot; nenhuma chave “de exemplo” aceita em production.
