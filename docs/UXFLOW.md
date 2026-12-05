# UXFLOW — jornadas e estados

Interface pt-BR, responsiva, orientada a tarefas. Áreas principais: Visão geral, Pesquisas, Campo, Resultados e Organização. Configurações avançadas ficam no contexto da pesquisa. Seleção de organização sempre visível, com troca explícita e limpeza do estado anterior.

## Produtor: do cadastro ao relatório

```mermaid
flowchart TD
  A[Cadastro e verificação] --> B[Ativar 2FA]
  B --> C[Criar organização]
  C --> D[Definir objetivo e método]
  D --> E[Montar e testar instrumento]
  E --> F{Validação completa?}
  F -->|Não| E
  F -->|Sim| G[Publicar versão e canal]
  G --> H[Coletar e revisar]
  H --> I[Criar snapshot]
  I --> J[Gerar PDF]
  I --> K[Compartilhar resultado curado]
```

Onboarding com três tarefas concretas: criar pesquisa, testar formulário e receber primeira resposta. Não exibir dezenas de módulos vazios. Primeiro login mostra exemplo sintético claramente identificado e opção de iniciar em branco, sem misturar demo com dados reais.

## Construção do questionário

Pesquisa abre em abas: Planejamento, Questionário, Coleta, Respostas, Resultados e Configurações. Planejamento coleta objetivo, público, método, período e responsável. Questionário permite inserir bloco por menu, mover por teclado ou arrastar, editar rótulos e pré-visualizar celular. Autosave mostra “Salvando”, “Salvo às…” ou “Não foi possível salvar”. Conflito entre abas oferece comparar e recarregar, nunca sobrescreve silenciosamente.

Publicação abre checklist: perguntas válidas, regras sem ciclos, aviso, método, janela, modo antifraude, responsáveis e limite de consumo. A confirmação apresenta resumo da versão e que alterações posteriores exigem nova versão. Prévia utiliza dados de teste descartáveis; não consome quota nem entra nos resultados.

## Respondente online

Link/QR → apresentação breve com finalidade, duração estimada e privacidade → informação/consentimento quando aplicável → elegibilidade → perguntas → revisão → verificação humana → envio → recibo genérico. Barra de progresso adapta-se a ramificações sem prometer contagem impossível; etapas longas podem mostrar seção atual em vez de percentual.

CPF só aparece em pesquisa configurada para isso, com explicação antes de digitar. Campo de CPF não informa se alguém já respondeu durante digitação. Recusa de consentimento necessário encerra com mensagem respeitosa. Link expirado/pausado mostra estado e contato do produtor. Duplicidade mostra impossibilidade de registrar nova participação, sem identificar primeira resposta. Timeout mantém rascunho e permite retry com mesmo ID.

## Equipe e campo

Convite → conta própria verificada → MFA → pesquisa atribuída → baixar pacote → verificar prontidão → nova entrevista → salvar no aparelho → fila → sincronizar → recibo. Tela inicial móvel mostra atribuições, pendências e expiração do pacote; botão de nova entrevista é o destaque. Dados de entrevistas anteriores não aparecem ao próximo respondente. Modo apresentação oculta nome da equipe quando adequado.

```mermaid
flowchart TD
  A[Finalizar entrevista] --> B{Conexão disponível?}
  B -->|Não| C[Salvar no aparelho]
  B -->|Sim| D[Enviar com mesmo ID]
  C --> D
  D --> E{Resultado por item}
  E -->|Recebido| F[Guardar recibo]
  E -->|Timeout| C
  E -->|Conflito| G[Revisão do supervisor]
```

Fechar tela ou sair com pendências exige mensagem objetiva; desbloquear não equivale a apagar. Expiração de lease impede nova coleta e orienta reconexão. O supervisor vê motivos e decide com rastreabilidade; não aprova todas as suspeitas sem examinar.

## Resultados e compartilhamento

Selecionar pesquisa → escolher base/filtros → visualizar tabelas e gráficos → conferir n/ausências → salvar snapshot → gerar PDF. Preview do relatório mostra os mesmos dados. Download indisponível enquanto job está em fila; status acessível e botão de tentar novamente em falha recuperável.

Compartilhar exige escolha entre cliente autenticado e link externo de snapshot; privado é padrão. Antes de criar link, exibir conteúdo e prazo e verificar supressão/redação. Revogar desativa imediatamente. Nunca publicar base individual como efeito colateral de exportar PDF.

## Estados transversais

| Estado | Conteúdo e ação |
|---|---|
| Vazio | Explicação específica e próximo passo, não só “Sem dados” |
| Carregando | Skeleton sem mudar foco; aria-busy |
| Permissão negada | Contexto suficiente e opção voltar; sem dados do recurso oculto |
| Erro de validação | Resumo focável no topo e erro ao lado do campo |
| Sessão expirada | Preservar rascunho seguro, autenticar novamente, sem enviar para outro tenant |
| Quota atingida | Explicar bloqueio de nova coleta e acesso a resultados existentes |
| Rede indisponível | Distinguir leitura em cache, salvamento local e envio ao servidor |
| Exclusão/arquivo | Diferenciar arquivar, excluir recuperável e eliminar por privacidade |

Testar jornadas com produtor sem experiência técnica e pesquisador em ambiente externo. Meta de usabilidade: publicar pesquisa simples sem assistência em até 15 min no piloto; não é prazo garantido para qualquer questionário.
