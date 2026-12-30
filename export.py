#!/usr/bin/env python3
"""Exporta el WordPress local (http://localhost:8080) a docs/ como web estática.

Uso: ./setup.sh && python3 export.py
Los enlaces son relativos: funciona en cualquier subcarpeta y abriendo docs/index.html.
"""
import html, os, posixpath, re, shutil, sys, urllib.request
from pathlib import Path
from urllib.parse import unquote, urldefrag, urlsplit

BASE = 'http://localhost:8080'
OUT = Path(__file__).resolve().parent / 'docs'
TMP = OUT.with_name('docs.tmp')

# Partes que solo tienen sentido con WordPress detrás.
STRIP = [
    r'<link rel="alternate"[^>]*>', r'<link rel="https://api\.w\.org/"[^>]*>', r'<link rel="EditURI"[^>]*>',
    r'''<link rel=["'](?:canonical|shortlink)["'][^>]*>''', r'<meta name="generator"[^>]*>',
    r'<script type="speculationrules">.*?</script>', r'<script id="wp-emoji-settings".*?</script>',
    r'<script type="module">(?:(?!</script>).)*wp-emoji-loader.*?</script>',
    r'/\*# sourceURL=.*?\*/',
    r'<div class="flex flex-col gap-gutter-sm">\s*<label for="newsletter-email".*?</form>\s*</div>',
]
URL = re.compile(re.escape(BASE) + r'''[^\s"'<>)\\]*''')


def target(path):
    """Ruta web -> archivo dentro de docs/."""
    path = unquote(path).lstrip('/')
    return path if posixpath.splitext(path)[1] else posixpath.join(path, 'index.html')


def main():
    shutil.rmtree(TMP, ignore_errors=True)
    queue, seen = ['/'], {'/'}
    while queue:
        path = queue.pop()
        with urllib.request.urlopen(BASE + path, timeout=30) as r:  # Un 404 o 500 detiene la exportación.
            body, kind = r.read(), r.headers.get_content_type()
        file = target(path)
        if kind == 'text/html':
            text = body.decode()
            for pattern in STRIP:
                text = re.sub(pattern, '', text, flags=re.S)

            def relative(m):
                url, anchor = urldefrag(html.unescape(m.group(0)))
                parts = urlsplit(url)
                dest = parts.path or '/'
                if dest not in seen:
                    seen.add(dest)
                    queue.append(dest)
                rel = posixpath.relpath(target(dest), posixpath.dirname(file) or '.')
                if target(dest) == file and anchor:
                    return '#' + anchor
                # ?ver= evita que el navegador use CSS y JS antiguos de su caché.
                return html.escape(rel + (f'?{parts.query}' if parts.query else '') + (f'#{anchor}' if anchor else ''))

            text = URL.sub(relative, text)
            left = re.search(r'.{0,60}(?:localhost|/wp-admin|/wp-json).{0,60}', text)
            if left:
                sys.exit(f'Queda una referencia a WordPress en {path}: {left.group(0)}')
            body = text.encode()
        dest = TMP / file
        dest.parent.mkdir(parents=True, exist_ok=True)
        dest.write_bytes(body)
    (TMP / '.nojekyll').touch()
    shutil.rmtree(OUT, ignore_errors=True)
    os.replace(TMP, OUT)
    size = sum(f.stat().st_size for f in OUT.rglob('*') if f.is_file()) / 1e6
    print(f'{len(seen)} archivos, {size:.1f} MB en {OUT}')


main()
