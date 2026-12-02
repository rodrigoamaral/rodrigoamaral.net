# rodrigoamaral.net

Site pessoal de Rodrigo Amaral, gerado com [Pelican](https://getpelican.com).

## Uso

Requer apenas o [uv](https://docs.astral.sh/uv/), que instala o Python e as dependências.

    uv sync
    uv run pelican -lr          # pré-visualização em http://localhost:8000

## Escrever

- Texto novo: um arquivo Markdown em `content/txt/`. O nome do arquivo vira o endereço: `meu-texto.md` sai em `/txt/meu-texto/`. Cabeçalho mínimo:

        Title: Título do texto
        Date: 2026-11-16

- A página inicial é `content/pages/sobre.md`.
- `content/arquivo/` guarda os posts antigos. Cada um traz `:url:` e `:save_as:` fixos, para manter os endereços datados originais.

## Estrutura

- `tema/`: tema próprio (templates Jinja e um CSS, sem JavaScript).
- `content/extra/htaccess`: redirecionamentos das URLs antigas e página 404.
- `content/stats/`: contador de acessos em PHP (ver abaixo).

## Publicação

Todo push gera o site no GitHub Actions; um push na `master` também o envia para a Hostinger por rsync via SSH (`.github/workflows/publicar.yml`). Segredos necessários no repositório:

| Segredo | Conteúdo |
|---|---|
| `SSH_HOST`, `SSH_PORT`, `SSH_USER` | Dados de acesso SSH do hPanel |
| `SSH_TARGET_DIR` | Caminho de `public_html` no servidor |
| `SSH_KEY` | Chave privada usada só para o deploy |
| `SSH_KNOWN_HOSTS` | Saída de `ssh-keyscan -p <porta> <host>` |

O rsync usa `--delete`: o que não existir no site gerado é apagado de `public_html`, exceto `.well-known/`, `sitio/` e `public_html_sitio/`, que não são deste site e ficam excluídas no workflow.

## Contador de acessos

`/stats/hit.php` é chamado por uma imagem de 1 pixel em cada página do site publicado e grava dia, página e total num SQLite em `stats-dados/`, ao lado de `public_html` (fora do alcance da web e do deploy). Não usa cookies nem guarda IP.

`/stats/` mostra os totais e pede senha. Para criá-la, uma única vez, no servidor:

    php -r 'echo password_hash("SUA-SENHA", PASSWORD_DEFAULT);' > stats-dados/senha.hash
