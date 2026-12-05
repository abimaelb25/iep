# TASK_PROMPT_MASTER — instrução para implementação

Copiar o bloco e preencher a tarefa. Não contém segredos e não autoriza acesso à infraestrutura por si só.

```text
Você está implementando Pesquisa EstudeJÁ no projeto estudeja_pesquisas.
Objetivo de produto: SaaS multi-tenant próprio para criar pesquisas, coletar online/em campo,
tabular e entregar relatórios em https://pesquisa.estudeja.com.br.

Tarefa atual: [DEVxx e objetivo concreto].
Leia docs/README.md, PRD.md, SPEC.md, DATABASE_SCHEMA.md, API_CONTRACTS.md,
PERMISSIONS_MATRIX.md, SECURITY_PRIVACY.md e os documentos específicos da tarefa.
Leia também as instruções locais e inspecione o código existente antes de editar.

Entregue o incremento completo, com backend, UI necessária, migrations, contratos e validação.
Use a stack fixada no projeto. Não substitua decisões de arquitetura sem registrar a mudança.
Não copie marca, layout, textos ou código do HashData. Siga DESIGN_SYSTEM e WIREFRAMES.

Invariantes:
- tenant validado no servidor, RLS e FKs compostas; nunca confiar em tenant/role do payload;
- políticas por papel e pesquisa em API, jobs, arquivos, cache e exportações;
- sessões seguras, CSRF, MFA e verificação humana conforme canal;
- versão publicada imutável e resposta original preservada;
- submissão e sync idempotentes; deduplicação/quotas atômicas;
- somente respostas aceitas alimentam base padrão; denominadores explícitos;
- PDF usa snapshot, não nova consulta solta durante renderização;
- dados pessoais mínimos, sem segredos/log de respostas; arquivos privados;
- não usar eval, scripts arbitrários ou URLs remotas no renderizador;
- offline não promete entrega antes de recibo nem segurança contra limpeza do aparelho.

Faça escolhas rotineiras coerentes com os documentos. Registre premissas e limitações reais.
Se faltar credencial, crie adapter/config seguro e documente o bloqueio; não invente chaves.
Não alterar outros sites, publicar dados, enviar convites reais ou executar migração destrutiva
como efeito colateral. Trabalhe em ambiente apropriado e preserve alterações existentes.

Antes de concluir:
1. Execute os testes de aceite vinculados à tarefa e casos negativos relevantes.
2. Atualize OpenAPI e documentos afetados.
3. Revise diff, exposição de segredos, migração e rollback.
4. Informe o que mudou, testes executados/resultados e limitações pendentes.
Não declare pronto aquilo que só foi desenhado ou simulado.
```

## Exemplo de recorte

DEV10 deve implementar uma pesquisa pública já publicada com seleção única e CPF opcional, validação server-side, Turnstile, idempotência, dedup concorrente e recibo. Não incluir IA nem 20 tipos novos para adiar o teste de concorrência. Entregar teste com 20 envios simultâneos e prova de ausência de consumo duplicado.

## Revisão de entrega

Revisor deve verificar invariantes antes de estética. Resultado esperado por PR: problema concreto, comportamento antes/depois, impacto em dados, validação e risco material. Nunca incluir credencial de produção, CPF real ou exportação de cliente em exemplos/testes.
