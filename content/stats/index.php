<?php
// Página privada com os totais de acesso.
//
// A senha NÃO fica no repositório. Crie-a uma vez no servidor, por SSH:
//   php -r 'echo password_hash("SUA-SENHA", PASSWORD_DEFAULT);' > ~/domains/rodrigoamaral.net/stats-dados/senha.hash
// (o caminho é a pasta stats-dados/ ao lado de public_html)

declare(strict_types=1);

require __DIR__ . '/lib.php';

session_set_cookie_params(['path' => '/stats/', 'secure' => true, 'httponly' => true, 'samesite' => 'Strict']);
session_start();

$arquivo_senha = pasta_dados() . '/senha.hash';
$hash = is_file($arquivo_senha) ? trim((string) file_get_contents($arquivo_senha)) : '';
$erro = '';

if (isset($_POST['sair'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: /stats/');
    exit;
}
if ($hash !== '' && isset($_POST['senha'])) {
    if (password_verify((string) $_POST['senha'], $hash)) {
        session_regenerate_id(true);
        $_SESSION['ok'] = true;
        header('Location: /stats/');
        exit;
    }
    sleep(2);
    $erro = 'Senha incorreta.';
}
$logado = $hash !== '' && !empty($_SESSION['ok']);

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function tabela(string $titulo, array $linhas, string $coluna): void
{
    echo '<h2>' . e($titulo) . '</h2>';
    if (!$linhas) {
        echo '<p>Sem dados ainda.</p>';
        return;
    }
    echo '<table><tr><th>' . e($coluna) . '</th><th class="n">Acessos</th></tr>';
    foreach ($linhas as $l) {
        echo '<tr><td>' . e((string) $l[0]) . '</td><td class="n">' . (int) $l[1] . '</td></tr>';
    }
    echo '</table>';
}

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Acessos</title>
<style>
:root { color-scheme: light dark; }
body { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 14px; line-height: 1.5; max-width: 42rem; margin: 2rem auto; padding: 0 1rem; }
h1 { font-size: 1.2rem; } h2 { font-size: 1rem; margin-top: 2rem; }
table { border-collapse: collapse; width: 100%; }
th, td { text-align: left; padding: 0.2rem 0.5rem; border-bottom: 1px solid color-mix(in srgb, currentColor 20%, transparent); word-break: break-all; }
.n { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
</style>
</head>
<body>
<h1>Acessos</h1>
<?php if ($hash === ''): ?>
<p>Contador sem senha configurada. Crie o arquivo <code>stats-dados/senha.hash</code> no servidor (instruções no início de <code>index.php</code>).</p>
<?php elseif (!$logado): ?>
<form method="post">
<?php if ($erro !== ''): ?><p><?= e($erro) ?></p><?php endif; ?>
<p><label>Senha <input type="password" name="senha" autofocus required></label> <button>Entrar</button></p>
</form>
<?php else:
    $db = banco();
    $total = (int) $db->query('SELECT COALESCE(SUM(total), 0) FROM acessos')->fetchColumn();
    echo '<p>Total registrado: ' . $total . '. Robôs conhecidos são ignorados; os números são aproximados.</p>';
    tabela('Últimos 30 dias', $db->query("SELECT dia, SUM(total) FROM acessos WHERE dia >= date('now', '-30 days') GROUP BY dia ORDER BY dia DESC")->fetchAll(PDO::FETCH_NUM), 'Dia');
    tabela('Por mês', $db->query('SELECT substr(dia, 1, 7), SUM(total) FROM acessos GROUP BY 1 ORDER BY 1 DESC')->fetchAll(PDO::FETCH_NUM), 'Mês');
    tabela('Por página (últimos 30 dias)', $db->query("SELECT pagina, SUM(total) FROM acessos WHERE dia >= date('now', '-30 days') GROUP BY pagina ORDER BY 2 DESC, 1")->fetchAll(PDO::FETCH_NUM), 'Página');
    tabela('Por página (desde o início)', $db->query('SELECT pagina, SUM(total) FROM acessos GROUP BY pagina ORDER BY 2 DESC, 1')->fetchAll(PDO::FETCH_NUM), 'Página');
?>
<form method="post"><p><button name="sair" value="1">Sair</button></p></form>
<?php endif; ?>
</body>
</html>
