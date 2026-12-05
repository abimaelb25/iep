# Segurança e privacidade

Requisitos de engenharia e governança, não garantia de invulnerabilidade nem parecer jurídico conclusivo. Fontes primárias em SOURCES. A plataforma deverá reduzir superfície, detectar abuso e conseguir recuperar-se. Operador e produtor precisam definir responsabilidades contratuais antes de tratar dados reais.

## Modelo de ameaças

| Ameaça | Controle preventivo | Evidência de validação |
|---|---|---|
| Produtor acessa outra organização | RLS, FKs compostas, policies, storage privado, escopo em jobs/cache | TEST_PLAN T01–T03 |
| Pesquisador acessa base completa | Grant por pesquisa e permissão de coleta separada | T02, T06 |
| Credential stuffing e recuperação abusiva | Rate limit por conta/IP, respostas genéricas, MFA e tokens únicos | T04 |
| XSS/CSRF e conteúdo hostil | Escape/sanitização, CSP, cookies host-only, CSRF e sem HTML livre | T05 |
| Respostas duplicadas concorrentes | Índice único, HMAC e transação com idempotência | T07 |
| Dispositivo perdido | Lease curta, dados mínimos, cache local protegido, revogação no servidor | T09 |
| Exfiltração em PDF/OCR | Renderer sem rede, uploads em quarentena, sem URL remota | T13–T14 |
| Cobrança fraudulenta | Assinatura de webhook, ledger imutável e conciliação | T16 |
| Admin interno curioso | Sem acesso habitual, acesso excepcional auditado e temporário | T03 |
| Vazamento em gráficos | Supressão de células pequenas e cruzamentos controlados | T12 |
| Ransomware/erro operacional | Backup externo cifrado e restore ensaiado | T15 |

## Autenticação

Senha mínima proposta de 12 caracteres, máximo pelo menos 64; aceitar gerenciadores e colagem. Verificar senhas comuns/comprometidas sem enviar a senha em texto claro. Hash Argon2id com custo calibrado; sem perguntas de segurança ou troca periódica arbitrária. Login limita tentativas por conta e IP com atraso progressivo; não criar bloqueio permanente explorável por terceiros.

MFA TOTP obrigatório para membros antes de acessar dados reais; passkeys futuras. Enrollment só confirmado após código correto. Segredo TOTP cifrado; recuperação em códigos de uso único com hash. Bloquear reutilização do mesmo passo TOTP. Reset de senha não desativa MFA. Reset de MFA sem códigos segue processo assistido com verificação, espera e aviso, sem atalho por simples e-mail. Reautenticação recente (≤10 min) em exportação identificada, mudança de e-mail/MFA, compartilhamento público e owner.

Turnstile no cadastro, recuperação, login conforme política e envio público; validar no servidor success, hostname, action e duração/uso. Nunca confiar no widget. Limitar chamadas e apresentar retry com novo token. Em indisponibilidade, falhar fechado no público, preservar rascunho; equipe autenticada não recebe CAPTCHA por entrevista offline. 2FA é da equipe; não tornar questionário público dependente de conta.

Sessão proposta de 12 h absolutas e 30 min inativa no painel; lease de campo até 24 h após login+MFA, renovação online. Tokens de recuperação 30 min e convites 7 dias; configurable com limites. Cookies host-only evitam exposição a outros subdomínios. Revogar sessões após reset, remoção de vínculo e incidente. Não registrar senhas, OTP, tokens ou conteúdo de resposta em logs.

## Deduplicação: comportamento explícito

| Modo | Uso | Limitações e implementação |
|---|---|---|
| Nenhum identificador obrigatório | Enquete aberta de baixo risco | Rate limit, token da sessão e heurísticas; sem promessa de unicidade pessoal |
| IP estrito | Uma participação por IP na pesquisa/canal público | NAT bloqueia pessoas diferentes; VPN/mudança de IP contorna; UI exige ciência do produtor |
| CPF | Uma participação por CPF normalizado na pesquisa | Validar 11 dígitos e verificadores; não prova titularidade; HMAC por pesquisa |
| Convite individual | Base recrutada | Token aleatório de uso único; pode ser repassado; verificação adicional se necessária |
| Combinado | Contexto de risco definido | Política declara quais sinais bloqueiam e quais só alertam |

Unicidade é por pesquisa, compartilhada entre canais quando usa CPF/convite. IP estrito aplica apenas ao público: coletas de equipe usam IP de transporte para segurança, nunca como identidade de respondente. Modo padrão recomendado: convite individual para listas conhecidas; enquete aberta com aviso de limites; CPF só quando necessário e proporcional.

IP confiável vem do socket/proxy conhecido. Remover cabeçalhos X-Forwarded-For não confiáveis; se Cloudflare estiver na frente, aceitar cabeçalhos somente das faixas autorizadas. Normalizar IPv4/IPv6; não agrupar /64 automaticamente como uma pessoa. Guardar HMAC para comparação e, se justificado, IP bruto cifrado por retenção curta. Nunca publicar IP ou CPF.

HMAC por pesquisa impede correlação simples entre bases. É pseudonimização, não anonimização. Sem segredo no navegador; para CPF offline, cifrar valor para chave pública de ingestão do servidor, persistir só ciphertext no pacote e apagar entrada visível após finalizar. Servidor decifra, normaliza, deduplica e descarta bruto por padrão. Revisão manual de duplicidade não transfere automaticamente voto de uma pessoa para outra.

## Dados e bases de tratamento

O produtor tende a ser controlador das pesquisas; EstudeJÁ tende a ser operador dessas respostas e controlador de cadastro/cobrança. Confirmar por contrato e operação real. Opinião política vinculada a pessoa é dado sensível. Não aplicar automaticamente legítimo interesse a dados sensíveis nem presumir que empresa de pesquisa comercial seja órgão de pesquisa para todas as hipóteses legais. Registrar finalidade, categoria, base aplicável e justificativa por pesquisa, com revisão especializada quando necessário.

Privacidade por padrão: não exigir CPF/nome/GPS/áudio; coleta sensível opt-in de configuração; aviso claro; coleta de menores fora do piloto até fluxo próprio aprovado. Se consentimento for a base, registrar manifestação específica e versão do aviso, retirada e consequência. Ciência do aviso não é automaticamente consentimento.

Retenção inicial proposta, sujeita ao contrato/base: respostas 12 meses após fechamento; mídia 90 dias; IP bruto 7 dias; logs de segurança 90 dias; auditoria de negócio 12 meses; backups 30 dias. São parâmetros operacionais, não prazos legais universais. HMAC de deduplicação dura enquanto a pesquisa puder receber respostas e até o fim da janela de contestação definida, nunca indefinidamente. Hold legal precisa motivo, escopo e revisão.

Solicitações do titular: validar identidade proporcionalmente, localizar apenas no tenant correto, exportar com canal seguro, registrar correção/restrição/eliminação e propagar a arquivos, caches, snapshots e provedores. Pesquisa realmente anônima pode não permitir localizar uma resposta; explicar antes da coleta. Reaplicar tombstones após restauração de backup.

## Upload, relatório e operação

Allowlist MIME+assinatura real, limite de bytes/pixels/páginas, nomes opacos, sem executáveis ou SVG ativo, antivírus e quarentena. Remover EXIF salvo justificativa de evidência. Armazenamento privado cifrado com credenciais diferentes por ambiente. PDF sem acesso à rede/sistema, caminhos internos ou scripts do usuário. CSV neutraliza células que iniciem fórmulas. CSP restritiva com permissões mínimas para Turnstile; HSTS somente após validação de TLS e sem impor includeSubDomains ao domínio inteiro sem controle.

Banco/Redis sem porta pública, firewall, SSH por chave, usuário de runtime sem root, segredos fora do git e imagens, patching e varredura de dependências. Logs estruturados contêm request_id, tenant técnico, resultado e latência, nunca corpo do formulário. Alertas para picos de 403, exportações volumosas, falha de backup, fila parada, disco e suspeita de vazamento.

Incidente: conter acessos → preservar evidências mínimas → avaliar impacto e titulares → comunicar responsáveis → cumprir obrigações aplicáveis → recuperar → revisar causa. Não fixar prazo legal de comunicação sem revalidar norma vigente. Testar plano e atribuir responsável antes do lançamento.
