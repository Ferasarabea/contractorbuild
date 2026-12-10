#!/usr/bin/env python3
"""Check industry/service navigation and inquiry paths in the exported site."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urljoin, urlparse
import json

ROOT = Path(__file__).resolve().parents[1]
GROUPS = {
    'moving-company': ['moving-company-seo', 'google-ads-for-moving-companies', 'moving-company-website-design', 'local-services-ads-for-moving-companies'],
    'roofing': ['roofing-seo', 'google-ads-for-roofers', 'roofing-website-design', 'local-services-ads-for-roofers'],
    'locksmith': ['locksmith-seo', 'google-ads-for-locksmiths', 'locksmith-website-design', 'local-services-ads-for-locksmiths'],
}

class Page(HTMLParser):
    def __init__(self, path):
        super().__init__(); self.path = path; self.links = set(); self.forms = []; self.h1 = 0
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == 'a': self.links.add(urlparse(urljoin('https://contractor-build.com/' + self.path + '/', a.get('href', ''))).path)
        if tag == 'form': self.forms.append(a)
        if tag == 'h1': self.h1 += 1

def read(path):
    raw = (ROOT / path / 'index.html').read_text()
    p = Page(path); p.feed(raw)
    return p, raw

workflow = (ROOT / '.github/workflows/deploy-preview-pages.yml').read_text()
for industry, pages in GROUPS.items():
    hub = 'industries/' + industry + '-marketing'
    hp, _ = read(hub)
    for slug in pages:
        assert '/' + slug + '/' in hp.links, (hub, 'missing service link', slug)
        p, raw = read(slug)
        assert p.h1 == 1, (slug, 'H1 count')
        assert any(f.get('action') == 'https://formspree.io/f/xoevbrbv' and f.get('method', '').lower() == 'post' for f in p.forms), (slug, 'inquiry form')
        assert '/' + hub + '/' in p.links, (slug, 'missing overview link')
        assert all('/' + other + '/' in p.links for other in pages if other != slug), (slug, 'missing sibling link')
        assert slug in workflow, (slug, 'missing deployment packaging')
        assert 'data-cb-form=' in raw and 'G-3QR1BNJK69' in raw and 'assets/js/site.js' in raw, (slug, 'tracking not attached')
print('Industry-service checks passed: 3 overviews, 12 service pages, inquiry forms and reciprocal links')
