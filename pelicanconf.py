from datetime import date

AUTHOR = "Rodrigo Amaral"
SITENAME = "Rodrigo Amaral"
SITEURL = ""

PATH = "content"
STATIC_PATHS = ["images", "pdf", "extra", "stats"]
EXTRA_PATH_METADATA = {
    "extra/favicon.ico": {"path": "favicon.ico"},
    "extra/robots.txt": {"path": "robots.txt"},
    "extra/htaccess": {"path": ".htaccess"},
}

TIMEZONE = "America/Recife"
DEFAULT_LANG = "pt-br"

THEME = "tema"
ANO = date.today().year
MASTODON = "https://mastodon.social/@ramaral"
DEFAULT_DATE_FORMAT = "%d/%m/%Y"

# O endereço de um texto vem do nome do arquivo: meu-texto.md -> /txt/meu-texto/
SLUGIFY_SOURCE = "basename"

# Contador de acessos (content/stats/): só é chamado no site publicado.
CONTADOR = False

# Páginas avulsas do tema: lista de textos, arquivo, 404 e sitemap.
# Não há "index": a página inicial é content/pages/sobre.md.
DIRECT_TEMPLATES = ["textos", "arquivo", "erro404", "sitemap"]
TEXTOS_SAVE_AS = "txt/index.html"
ARQUIVO_SAVE_AS = "arquivo/index.html"
ERRO404_SAVE_AS = "404.html"
SITEMAP_SAVE_AS = "sitemap.xml"
PAGINATED_TEMPLATES = {}

# Textos novos ficam em /txt/<slug>/. Os posts antigos trazem :url: e
# :save_as: no próprio arquivo, por isso continuam nas URLs datadas.
ARTICLE_URL = "txt/{slug}/"
ARTICLE_SAVE_AS = "txt/{slug}/index.html"
PAGE_URL = "{slug}/"
PAGE_SAVE_AS = "{slug}/index.html"

# A pasta define a seção (article.secao): content/arquivo/ são os posts
# antigos, content/txt/ são os textos novos. Não usamos as categorias do
# Pelican, que ficam desligadas junto com as páginas de categoria.
PATH_METADATA = r"(?P<secao>arquivo|txt)/"

# Sem páginas automáticas de autor, categoria e tag.
AUTHOR_SAVE_AS = ""
AUTHORS_SAVE_AS = ""
CATEGORY_SAVE_AS = ""
CATEGORIES_SAVE_AS = ""
TAG_SAVE_AS = ""
TAGS_SAVE_AS = ""

# Feeds só são gerados na publicação (publishconf.py).
FEED_ALL_ATOM = None
FEED_ALL_RSS = None
CATEGORY_FEED_ATOM = None
TRANSLATION_FEED_ATOM = None
AUTHOR_FEED_ATOM = None
AUTHOR_FEED_RSS = None

DEFAULT_PAGINATION = False
