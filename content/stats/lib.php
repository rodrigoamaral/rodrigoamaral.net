<?php
// Contador de acessos: funções compartilhadas por hit.php e index.php.
//
// Os dados ficam FORA da pasta pública, em ../stats-dados/ (ao lado de
// public_html), para não serem acessíveis pela web nem apagados no deploy.
// Guarda apenas dia, página e total. Não guarda IP nem usa cookies.

declare(strict_types=1);

function pasta_dados(): string
{
    return dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/')) . '/stats-dados';
}

function banco(): PDO
{
    $pasta = pasta_dados();
    if (!is_dir($pasta)) {
        mkdir($pasta, 0700, true);
    }
    $db = new PDO('sqlite:' . $pasta . '/acessos.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA busy_timeout = 2000');
    $db->exec(
        'CREATE TABLE IF NOT EXISTS acessos (
            dia TEXT NOT NULL,
            pagina TEXT NOT NULL,
            total INTEGER NOT NULL DEFAULT 0,
            PRIMARY KEY (dia, pagina)
        )'
    );
    return $db;
}
