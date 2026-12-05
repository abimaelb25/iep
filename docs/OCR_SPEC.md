# OCR_SPEC — extração assistida

Escopo M6, opcional e sem bloquear criação/coleta manual. A referência HashData documenta OCR local no aplicativo móvel; isso não comprova equivalência em PWA. O EstudeJÁ terá duas funções distintas, com pilotos separados.

## Modos

| Modo | Entrada → saída | Execução |
|---|---|---|
| Campo | Foto recortada → sugestões para campos permitidos | Preferência por OCR local WASM/worker, modelo baixado previamente; fallback manual |
| Importar instrumento | PDF/imagem → rascunho estruturado de perguntas/opções | Texto digital primeiro; OCR server-side isolado para páginas rasterizadas; revisão obrigatória |

Não confundir OCR com OMR. Leitura de bolhas/marcações de respostas em papel exige motor e validação específicos, fora desta especificação. OCR não certifica documento, identidade ou autenticidade. Não usar foto de documento como padrão antifraude.

## Pipeline de campo

Abrir câmera mediante ação → recortar região → corrigir rotação/contraste → OCR em worker → normalizar texto → mapear destinos compatíveis → mostrar comparação com imagem/texto → usuário confirma → aplicar ao rascunho. Imagem descartada por padrão após extração; anexá-la exige finalidade própria e configuração de retenção. Modelo deve estar disponível antes de entrar offline; se faltar, informar e oferecer digitação.

Destinos: texto, número, data e opção existente por correspondência não ambígua. Nunca preencher consentimento, assinatura, cálculo, GPS ou decisão de qualidade. Não substituir resposta manual sem confirmação. CPF detectado continua exigindo validação estrutural e tratamento privado; OCR não comprova titularidade.

## Transformações seguras

Operações permitidas: trim, normalização Unicode, maiúsculas/minúsculas, captura por padrões predefinidos, parse numérico pt-BR e datas por formato explícito. Regex arbitrária somente se engine/limites eliminarem ReDoS; no núcleo do OCR usar catálogo de padrões testados. `1.234,56` vira decimal 1234.56; data ambígua não é adivinhada. Preservar sinal de número negativo; não remover todos caracteres indiscriminadamente.

Resultado por campo: `raw_text`, `normalized_value`, `confidence`, `source_bbox`, `warnings`, `confirmed_by`. Confidence é sinal do engine, não probabilidade universal. Limiar inicial de revisão 0,90 é hipótese a calibrar por corpus; mesmo acima disso usuário confirma campos sensíveis. Campo ilegível fica null com motivo.

## Importação de questionário

Upload privado → scan/limites → extrair texto digital → OCR páginas necessárias → segmentar blocos → propor perguntas/opções → validar schema → tela lado a lado → salvar draft por confirmação. Nunca publicar diretamente. Preservar origem página/coordenadas e registrar ajustes; não extrair respostas reais para treinar modelos.

Limites iniciais: 20 MiB, 50 páginas, 20 megapixels por imagem, timeout por job 120 s e worker concorrência 1; ajustar após benchmark. PDF com senha é rejeitado com orientação; sem tentativa de quebrar proteção. Converter/rasterizar em sandbox sem rede, limites CPU/RAM e limpeza de temporários.

## Privacidade e providers

Padrão sem envio a provedor externo de IA/OCR. Caso futuro use nuvem, exigir configuração explícita do tenant, análise de contrato/região/retenção, aviso e minimização; não enviar CPF, documentos ou respostas por conveniência. Segredos somente no servidor. Telemetria guarda duração, modelo e código de erro, não texto reconhecido.

## Validação

Corpus sintético com acentos, baixa luz, inclinação, colunas, datas, cifras e CPF fictício. Medir CER, acerto exato por campo, taxa de revisão e latência em aparelhos alvo. Metas experimentais: ≥95% de acerto exato em impressos nítidos do corpus e nenhum preenchimento automático não confirmado; não vender suporte a manuscrito antes de teste específico. Testar offline sem modelo, cancelamento, câmera negada, input malicioso e limite de memória. Critério de saída: benefício medido sobre digitação e revisão confiável.
