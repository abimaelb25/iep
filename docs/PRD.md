> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# PRD — Pesquisa EstudeJÁ

Versão 1.0 • Responsável de produto proposto: Abimael Borges • Status: planejamento.

## Problema, público e proposta

Pequenos institutos, consultores, empresas, professores e associações precisam criar instrumentos, organizar equipes e apresentar resultados sem combinar planilhas, formulários dispersos e diagramadores. O produto concentra planejamento, coleta online/presencial, controle de qualidade, tabulação e relatório em uma área isolada por organização.

Personas: produtor proprietário (contrata e governa), gestor (monta pesquisas), supervisor (distribui campo/revisa), pesquisador (entrevista), analista (interpreta), cliente leitor (recebe resultados) e respondente (participa sem conta quando permitido). Administrador da plataforma opera infraestrutura e planos sem acesso habitual às respostas.

Proposta: “Da pergunta ao relatório, com sua equipe em campo e seus dados organizados.” Marca e interface próprias; acesso em https://pesquisa.estudeja.com.br, sem cadastro mediado pelo ChatGPT.

## Escopo funcional rastreável

| ID | Requisito | Entrega |
|---|---|---|
| RF01 | Cadastro próprio, verificação de e-mail, login, recuperação, Turnstile, TOTP e recuperação segura | M1 |
| RF02 | Organizações isoladas, múltiplos vínculos, papéis e convites com expiração | M1 |
| RF03 | Projetos, pastas até 5 níveis, tags, busca, favoritos, arquivo e restauração | M2 |
| RF04 | Editor de perguntas/seções, regras, prévia, autosave e controle de concorrência | M2 |
| RF05 | Publicação imutável, versões, janelas de coleta, pausa/fechamento e canais | M2 |
| RF06 | Formulário público responsivo, link/QR e retomada opcional | M2 |
| RF07 | Duplicidade por IP/CPF/convite, transação atômica e revisão de suspeitas | M2 |
| RF08 | Equipes, atribuições, metas, coleta mobile autenticada e revogação | M3 |
| RF09 | PWA offline, fila durável, sincronização idempotente e resolução de conflitos | M3 |
| RF10 | Triagem de respostas, inconsistências, exclusão lógica e trilha de revisão | M3 |
| RF11 | Frequências, cruzamentos, NPS/CSAT, filtros, bases e snapshots | M4 |
| RF12 | PDF de resultados e individual, CSV/XLSX, arquivos privados e expiração | M4 |
| RF13 | Portal de resultados publicado conscientemente, leitura autorizada e revogação | M4 |
| RF14 | Retenção, minimização, exportação do titular, eliminação e auditoria | M1–M4 |
| RF15 | Planos, cotas, consumo, pagamentos e webhooks idempotentes | M5 |
| RF16 | Modelos próprios, catálogos auxiliares e importação estruturada | M5 |
| RF17 | OCR opcional para campos e importação de instrumento com revisão | M6 |
| RF18 | Assistência de IA para perguntas e interpretação vinculada a métricas | M6 |
| RF19 | API externa e webhooks assinados, escopos e limites | M6 |
| RF20 | Ondas/rotinas e alertas; automações limitadas e auditáveis | M6 |

## Instrumentos e métodos

Categorias iniciais: satisfação (NPS/CSAT/CES), opinião pública, mercado/consumo, reconhecimento de marca, acadêmica, clima organizacional e diagnóstico comunitário. Pesquisa eleitoral será categoria especializada futura, condicionada a revisão normativa específica; enquete não será apresentada como pesquisa representativa.

Modos: CAWI online autoadministrada; CAPI presencial em celular/tablet; CATI entrevista telefônica registrada pelo operador, sem discador/gravação automática no núcleo; misto com identificação de canal. Desenhos: conveniência, cotas, aleatório simples, estratificado e painel/ondas. Campos metodológicos registram universo, população, recrutamento, cobertura, período, metas, fonte amostral, pesos e limitações. Cadastro de método não certifica sua execução.

Tipos M2: texto curto/longo, seleção única/múltipla, número inteiro/decimal, data, e-mail, telefone, CPF dedicado, Likert, NPS, consentimento/informativo e seções. M3: foto/arquivo/GPS opcional. M5: ranking, matriz com alternativa móvel, catálogos e fórmulas permitidas. M6: OCR, áudio opcional, assinatura desenhada (sem alegar assinatura qualificada).

## Regras de produto

1. Pesquisa possui objetivo, responsável, método, política de privacidade e configuração de duplicidade antes de publicar.
2. Nova versão não reinterpreta respostas antigas. Alteração de significado de pergunta cria nova chave; consolidação entre versões exige mapeamento aprovado.
3. Convites de equipe não concedem administração por padrão. Pesquisador vê somente atribuições e recibos próprios, não a base completa.
4. Participação pública não exige CPF por padrão; modos identificados explicam finalidade e retenção. Identificadores nunca aparecem nos gráficos públicos.
5. IP estrito é opção consciente para canal público; campo autenticado não bloqueia todas as entrevistas por compartilharem rede. O IP de sincronização não é o IP de cada entrevistado.
6. Resposta validada tecnicamente entra em `submitted`; a aprovação automática ou humana a torna `accepted`. Só `accepted` compõe resultados padrão. Duplicatas e suspeitas permanecem em quarentena com motivos.
7. A coleta não pode mostrar “enviada” enquanto existir apenas no aparelho. Rótulos distintos: salva no aparelho, pendente, recebida, aceita ou requer revisão.
8. PDF exibe versão, período, filtros, base, método, horário e limitações. Nenhuma conclusão inventa causalidade ou representatividade.
9. Cancelamento de plano não impede exportação durante janela contratual proposta; não cobrar duplicatas técnicas ou tentativas inválidas.

## Requisitos não funcionais

| ID | Meta de aceite proposta |
|---|---|
| RNF01 | Nenhum acesso cruzado entre organizações em API, filas, busca, cache, arquivo ou exportação nos testes negativos |
| RNF02 | 2FA para todos os membros antes de acesso a dados reais; reautenticação em exportações identificadas e alterações críticas |
| RNF03 | Na carga de referência, submissão online p95 ≤ 800 ms no servidor, excluindo upload/provedor externo; erro 5xx < 1% |
| RNF04 | Dashboard agregado p95 ≤ 2 s com 100 mil respostas/pesquisa; resultados com atraso alvo ≤ 60 s, visível ao usuário |
| RNF05 | WCAG 2.2 AA como alvo verificável, teclado, leitor de tela, contraste e controles de 44 px |
| RNF06 | RPO proposto ≤ 1 h e RTO ≤ 4 h, demonstrados em restauração; disponibilidade alvo 99,5% mensal, sem SLA contratado nesta fase |
| RNF07 | Retenção configurada, logs sem respostas/CPF, arquivos privados, restauração e eliminação verificáveis |
| RNF08 | 500 entrevistas textuais offline por aparelho de teste, sem perda nos cenários definidos; sem garantia contra limpeza de dados do navegador |

## Métricas e lançamento

Funil: cadastro verificado → primeira publicação → primeira resposta aceita → primeiro PDF. Medir tempo até primeira publicação, conclusão do formulário, falhas de sincronização, rejeições por duplicidade, custo por resposta e tempo de geração. Metas de piloto: 80% dos produtores de teste publicam sem ajuda; 95% dos pacotes sincronizam na primeira tentativa com conexão estável; zero perda nos testes controlados; 100% dos PDFs reconciliados com os snapshots.

Fora da primeira entrega: marketplace de entrevistados, compra de bases, disparos em massa, painel eleitoral certificado, biometria, app nativo, BI genérico, scripts livres, integrações com dezenas de serviços e editor 5W2H. Aprovação comercial depende de M1–M5, testes de isolamento, restauração e piloto offline.
