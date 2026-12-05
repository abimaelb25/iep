<?php
declare(strict_types=1);
// Prévia independente de dependências. Bind somente em 127.0.0.1.
// Não é fallback de produção e não lê .env, usuários ou pesquisas reais.
if (PHP_SAPI !== 'cli-server') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
$assets = [
 '/assets/iep.css' => ['public/assets/iep.css','text/css; charset=UTF-8'],
 '/assets/institution.js' => ['public/assets/institution.js','text/javascript; charset=UTF-8'],
 '/assets/workspace.css' => ['public/assets/workspace.css','text/css; charset=UTF-8'],
 '/assets/workspace-preview.js' => ['public/assets/workspace-preview.js','text/javascript; charset=UTF-8'],
];
if (isset($assets[$path])) {
    header('Content-Type: '.$assets[$path][1]);
    readfile($root.'/'.$assets[$path][0]); return;
}
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) { http_response_code(405); header('Allow: GET, HEAD'); exit; }
if ($path === '/favicon.ico') { http_response_code(204); exit; }
if ($path === '/up') { header('Content-Type: application/json'); echo '{"preview":true,"status":"ok"}'; return; }
if (!in_array($path, ['/', '/preview/painel'], true)) { http_response_code(404); echo 'Página não encontrada.'; return; }
header('Content-Type: text/html; charset=UTF-8');
$institution = require $root.'/config/institution.php';
$developmentPreview = true;
require $root.'/resources/views/pages/'.($path === '/' ? 'institution.php' : 'workspace-preview.php');
