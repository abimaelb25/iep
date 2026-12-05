<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$destination = $root.'/artifacts/preview';
if (!is_dir($destination.'/assets')) mkdir($destination.'/assets', 0777, true);
$institution = require $root.'/config/institution.php';
$developmentPreview = true;
foreach (['index.html'=>'institution.php','painel.html'=>'workspace-preview.php'] as $out=>$view) {
    ob_start();
    require $root.'/resources/views/pages/'.$view;
    $html = ob_get_clean();
    $html = str_replace(['href="/assets/', 'src="/assets/', 'href="/preview/painel"', 'href="/"'], ['href="assets/', 'src="assets/', 'href="painel.html"', 'href="index.html"'], $html);
    file_put_contents($destination.'/'.$out, $html);
}
foreach (glob($root.'/public/assets/*') as $asset) copy($asset, $destination.'/assets/'.basename($asset));
echo "Prévia exportada para artifacts/preview/index.html e painel.html\n";
