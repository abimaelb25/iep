<?php
$escape = static fn ($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$developmentPreview = $developmentPreview ?? false;
$stages = [
 ['Planejar', 'Boas respostas começam com boas perguntas.', 'Objetivos claros, instrumentos organizados e uma metodologia que acompanha cada pesquisa.', ['Projetos e questionários','Revisão e versionamento','Definição da metodologia']],
 ['Coletar', 'Mais perto das pessoas. Mais contexto para os dados.', 'Coleta online e trabalho de campo integram o planejamento da plataforma, com acompanhamento por equipe.', ['Formulários online','Equipes e atribuições','Coleta offline planejada']],
 ['Compreender', 'Transformar respostas em conhecimento.', 'Resultados com bases explícitas, controle de qualidade e relatórios vinculados à metodologia.', ['Análises e cruzamentos','Revisão de qualidade','Relatórios de resultados']],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="description" content="Instituto EstudeJÁ de Pesquisa — IEP. Pesquisa, conhecimento e decisões com propósito.">
<title><?= $escape($institution['name']) ?> — IEP</title>
<link rel="stylesheet" href="/assets/iep.css"><script src="/assets/institution.js" defer></script>
</head>
<body>
<a class="skip" href="#conteudo">Ir para o conteúdo</a>
<header class="header wrap">
 <a class="brand" href="/" aria-label="IEP — página inicial"><span class="monogram">iep<span>•</span></span><span>Instituto EstudeJÁ<br><strong>de Pesquisa</strong></span></a>
 <nav aria-label="Navegação principal"><a href="#instituto">O instituto</a><a href="#plataforma">A plataforma</a><?php if ($developmentPreview): ?><a class="preview-link" href="/preview/painel">Testar o painel ↗</a><?php else: ?><span class="status">Em desenvolvimento</span><?php endif; ?></nav>
</header>
<main id="conteudo">
<section class="hero wrap" id="instituto">
 <div><p class="eyebrow">PESQUISA COM PROPÓSITO</p><h1>Conhecer a realidade.<br><em>Ampliar possibilidades.</em></h1><p class="intro"><?= $escape($institution['name']) ?> — IEP. Um espaço para conectar perguntas, pessoas e conhecimento.</p><a class="button" href="#plataforma">Conheça a plataforma <span aria-hidden="true">↗</span></a><p class="caption">Tecnologia e método a serviço da pesquisa.</p></div>
 <aside class="editorial" aria-label="Princípios do instituto"><span class="edition">IEP / ESTUDEJÁ</span><div class="orb" aria-hidden="true"></div><p>Uma pergunta.<br>Muitas perspectivas.<br><strong>Novos caminhos.</strong></p><div class="editorial-foot"><span>Escuta · Método · Conhecimento</span><span aria-hidden="true">↗</span></div></aside>
</section>
<section class="platform wrap" id="plataforma">
 <div class="section-heading"><div><p class="eyebrow">DA PERGUNTA AO CONHECIMENTO</p><h2>Uma jornada de pesquisa integrada.</h2></div><p>Estamos construindo as ferramentas para acompanhar cada etapa.</p></div>
 <div class="journey">
  <div class="stage-nav" role="tablist" aria-label="Etapas previstas">
   <?php foreach ($stages as $i => $stage): ?><button id="tab-<?= $i ?>" role="tab" aria-controls="stage-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-stage="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"><span>0<?= $i + 1 ?></span><?= $escape($stage[0]) ?><span aria-hidden="true">↗</span></button><?php endforeach; ?>
  </div>
  <div>
   <?php foreach ($stages as $i => $stage): ?><article class="stage-content" id="stage-<?= $i ?>" role="tabpanel" aria-labelledby="tab-<?= $i ?>" tabindex="0" <?= $i !== 0 ? 'hidden' : '' ?>><span class="label">RECURSOS PREVISTOS</span><h3><?= $escape($stage[1]) ?></h3><p><?= $escape($stage[2]) ?></p><ul><?php foreach ($stage[3] as $item): ?><li><?= $escape($item) ?></li><?php endforeach; ?></ul></article><?php endforeach; ?>
  </div>
 </div>
</section>
<section class="notice wrap"><span class="notice-mark" aria-hidden="true">i</span><div><h2>Estamos preparando este espaço.</h2><p>A plataforma está em desenvolvimento. Cadastro, acesso da equipe e participação em pesquisas serão disponibilizados após a validação dos primeiros módulos.</p></div></section>
</main>
<footer class="wrap"><div><strong><?= $escape($institution['name']) ?> — IEP</strong><p>Vinculado à <?= $escape($institution['legal_name']) ?><br>CNPJ <?= $escape($institution['cnpj_formatted']) ?></p></div><span>Educação, pesquisa e conhecimento.</span></footer>
</body></html>
