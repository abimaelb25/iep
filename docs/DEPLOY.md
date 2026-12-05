> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# DEPLOY — publicação na VPS

Runbook proposto; não executado. Destino é o subdomínio pesquisa.estudeja.com.br. Não substituir configurações dos sites existentes. Antes do deploy, inventariar proxy, redes, volumes, portas, recursos, backup e mecanismo de certificados.

## Topologia de produção

Projeto Compose exclusivo `pesquisa`: web/proxy, app PHP-FPM, worker de coleta/eventos, worker de exportações, scheduler singleton, PostgreSQL, Redis e renderizador isolado. S3 externo preferível para arquivos e backup; opção local exige volume cifrado e cópia externa. Banco e Redis só em rede privada. Proxy existente encaminha hostname ao serviço novo. Não publicar 5432/6379/renderer na internet.

## Pipeline de release

1. CI executa lint, typecheck, testes unitários/contrato/integração com PostgreSQL e RLS, build frontend, análise de dependências e segredos.
2. Gerar imagem imutável com SHA do commit, usuário não root e dependências travadas. Imagem não contém .env, dumps ou dados de teste.
3. Homologar migrations, publicação, coleta, sync e PDF. Registrar versão e resultados. Aprovação de release baseada nos gates do TEST_PLAN.
4. Em produção, backup/PITR verificado e espaço livre. Baixar imagem pronta; nada de build pesado junto ao tráfego real.
5. Executar migration expand com usuário específico; adicionar campos/índices compatíveis antes de mudar leitura. Migrações contract destrutivas em release posterior.
6. Atualizar app e workers; drenar jobs em execução. Restart gracioso para workers usarem código novo; scheduler único.
7. Verificar liveness/readiness, cookie, TLS, login, criação de pesquisa sintética de smoke isolada, submissão, replay, PDF e download privado.
8. Monitorar erro/latência/filas/disco e consumo por 30 min; escalar gradualmente. Manter imagem anterior e plano de rollback.

## DNS, TLS e proxy

Criar registro do subdomínio para IP confirmado da VPS; não usar IP de memória como fato atual. Ativar certificado válido e renovação monitorada. Redirecionar HTTP para HTTPS. Se houver CDN, TLS estrito até origem e proteção contra bypass da origem conforme inventário. Configurar trusted proxies para IP real sem aceitar cabeçalho arbitrário. Limitar body/timeouts coerentemente com API; uploads não devem bloquear workers de resposta.

Headers: CSP com domínios necessários, frame-ancestors conforme política (padrão none), nosniff, referrer-policy restritiva, permissions-policy para câmera/GPS somente no fluxo que precisa. HTML/API autenticados e relatórios no-store; assets com hash podem usar cache longo. Formulário público não serve token de um visitante para outro via cache de CDN.

## Backup e recuperação

Meta proposta RPO ≤1 h, RTO ≤4 h. Backup diário de banco + arquivamento contínuo de WAL para PITR, anexos versionados e backup externo cifrado. Se WAL não for configurado, não declarar RPO de 1 h com dump diário. Retenção proposta 30 dias; verificar sucesso, integridade e disponibilidade da chave. Guardar configuração, manifests de versão e chaves cifradas separadamente.

Restore mensal em ambiente isolado: banco, roles/RLS, chaves, arquivos e versão de app compatível; aplicar tombstones de privacidade; comparar contagens e amostras sintéticas; medir tempos. Recuperação de um tenant restaura backup em ambiente separado e extrai somente aquele tenant, sem sobrescrever os demais. Testar anexos e recibos, não apenas `pg_restore` com exit code 0.

## Rollback

Falha de código: suspender nova release, drenar workers e voltar à imagem anterior compatível com schema expandido. Não executar down migration destrutiva por padrão. Corrupção de dados exige incidente, preservação do estado e recuperação seletiva/PITR com análise de respostas recebidas desde o backup. Identificar perda possível e reconciliar recibos antes de reabrir. Desligar flag de OCR/IA não interrompe coleta.

## Observabilidade e operação

Liveness só comprova processo; readiness testa dependências com timeout sem revelar segredos. Métricas: p95/5xx, filas/idade do job, atraso de agregados, falha PDF, sync por código, rejeição dedup, armazenamento, expiração TLS e backup. Alertas críticos com responsável e canal definidos antes do lançamento. Logs redigidos com correlação; retenção configurada. Admin interno separado de painel do produtor e MFA obrigatório.

Janela de manutenção informa usuários de campo; pacote offline continua válido conforme lease, mas novas sincronizações aguardam. Página de status não divulga detalhes de banco. Atualizações de service worker não descartam IndexedDB: migração versionada, teste com filas pendentes e rollback do shell.

## Checklist de liberação

- [ ] Inventário da VPS e domínio confirmado; nenhum conflito com outros serviços.
- [ ] Segurança/isolamento/MFA e dedup concorrente passaram.
- [ ] Android/iOS e recuperação de pendências passaram.
- [ ] Totais de PDF e dashboard iguais no mesmo snapshot.
- [ ] Backup restaurado com chaves e anexos; RPO/RTO medidos.
- [ ] Termos, aviso, política de retenção e suporte definidos.
- [ ] Cobrança sandbox reconciliada; produção sem chaves de teste.
- [ ] Rollback ensaiado e responsáveis designados.
