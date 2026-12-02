# Configuração de publicação: uv run pelican -s publishconf.py
import os
import sys

sys.path.append(os.curdir)
from pelicanconf import *  # noqa: E402, F403

SITEURL = "https://rodrigoamaral.net"
RELATIVE_URLS = False

FEED_ALL_RSS = "feeds/rss.xml"
FEED_ALL_ATOM = "feeds/all.atom.xml"

DELETE_OUTPUT_DIRECTORY = True

CONTADOR = True
