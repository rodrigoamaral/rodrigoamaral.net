<?php
// Registra um acesso e devolve uma imagem transparente de 1 pixel.
// Chamado por <img src="/stats/hit.php?p=/caminho/da/pagina/">.

declare(strict_types=1);

require __DIR__ . '/lib.php';

function pagina_valida(string $p): bool
{
    if ($p === '' || $p[0] !== '/' || strlen($p) > 300 || str_contains($p, '..')) {
        return false;
    }
    // Só conta páginas que existem de fato no site.
    $raiz = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
    $arquivo = str_ends_with($p, '/') ? $raiz . $p . 'index.html' : $raiz . $p;
    return str_ends_with($arquivo, '.html') && is_file($arquivo);
}

function parece_robo(string $agente): bool
{
    return $agente === ''
        || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|scrapy|headless|http/i', $agente) === 1;
}

$pagina = (string) ($_GET['p'] ?? '');
$agente = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');

if (pagina_valida($pagina) && !parece_robo($agente)) {
    try {
        date_default_timezone_set('America/Recife');
        $sql = 'INSERT INTO acessos (dia, pagina, total) VALUES (:dia, :pagina, 1)
                ON CONFLICT (dia, pagina) DO UPDATE SET total = total + 1';
        banco()->prepare($sql)->execute([':dia' => date('Y-m-d'), ':pagina' => $pagina]);
    } catch (Throwable $e) {
        // Uma falha no contador nunca deve atrapalhar a página.
    }
}

header('Content-Type: image/gif');
header('Cache-Control: no-store');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
