import glob
import html as H
import io
import json
import os
import re
import sys
import time
import urllib.request
import xml.etree.ElementTree as ET

sys.stdout.reconfigure(encoding='utf-8')
root = 'D:/Dev/nefro'
src = os.path.dirname(os.path.abspath(__file__))


def get(u):
    for _ in range(4):
        try:
            return urllib.request.urlopen(u, timeout=60).read()
        except Exception as e:
            err = e
            time.sleep(3)
    raise err


def a(u, t):
    return '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>' % (H.escape(u), H.escape(t))


def med(who, title, date, slug):
    return '%s. %s Medscape, %s. Sekundárny zdroj. %s' % (who, title, date, a('https://www.medscape.com/viewarticle/' + slug, 'Medscape'))


EMA = 'https://www.ema.europa.eu/en/'
X = {
    'medigan': med('Arnold B. Alper, Jr', 'The Evolving Therapeutic Landscape of IgA Nephropathy - A Clinician\u2019s Perspective.', '17. 12. 2026', 'igan-new-therapeutics-qa-2026a1001arc'),
    'medsit': med('Medscape News UK, redakčná správa', 'Sitting Time and Inactivity Each Tied to Mortality in Chronic Kidney Disease.', '3. 12. 2026', 'sitting-time-and-inactivity-each-tied-mortality-chronic-2026a1001acp'),
    'medmb': med('Michael van den Heuvel', 'Methylene Blue: Miracle Cure or Dangerous Trend?', '10. 4. 2025', 'methylene-blue-miracle-cure-or-dangerous-trend-2025a10008l2'),
    'meden': med('Veronique Duqueroy, Guillaume Davido', 'Energy Drinks May Raise Suicide Risk: What to Ask Your Patients.', '4. 9. 2025', 'energy-drinks-may-triple-suicide-risk-coffee-does-opposite-2025a1000ne8'),
    'medbr': med('Paolo Spriano', 'Is ‘Brain Rot’ Real? What Short Videos May Do to Cognition.', '29. 7. 2026', 'brain-rot-real-what-short-videos-may-do-cognition-2026a1000pro'),
    'medac': med('Juan Antequera Martín-Portugués', 'Air Conditioning or Viruses: What’s Causing Summer Colds?', '6. 8. 2026', 'air-conditioning-or-viruses-whats-causing-summer-colds-2026a1000qrs'),
    'medici': med('Keith Mulvihill, rozhovor s Aparom Kishorom Gantim', 'Q&A: Catching ICI-Induced Kidney Damage Early.', '24. 11. 2026', 'q-catching-ici-induced-kidney-damage-early-2026a10019q7'),
    'medacr': med('Shivani Garg', 'ACR 2026: Drug Monitoring, Earlier Risk Detection, and Emerging Treatment Strategies in SLE and Lupus Nephritis.', '3. 12. 2026', 'mdangle-acr-2026-sle-lupus-nephritis-clinical-impact-2026a10010f2'),
    'gaz': 'Gazyvaro (obinutuzumab): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 22. 12. 2026. '
           + a(EMA + 'documents/product-information/gazyvaro-epar-product-information_en.pdf', 'SPC (PDF)') + ' · '
           + a(EMA + 'medicines/human/EPAR/gazyvaro', 'EMA'),
    'spc': 'Methylthioninium chloride Proveblue 5 mg/ml: súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 22. 12. 2026. '
           + a(EMA + 'documents/product-information/methylthioninium-chloride-proveblue-epar-product-information_en.pdf', 'SPC (PDF)') + ' · '
           + a(EMA + 'medicines/human/EPAR/methylthioninium-chloride-proveblue', 'EMA'),
}
CACHE = os.path.join(src, 'refs.json')
R = json.load(io.open(CACHE, encoding='utf-8')) if os.path.exists(CACHE) else {}


def fetch(pmids):
    pmids = [p for p in pmids if p not in R]
    if not pmids:
        return
    x = ET.fromstring(get('https://eutils.ncbi.nlm.nih.gov/entrez/eutils/efetch.fcgi?db=pubmed&retmode=xml&id=' + ','.join(pmids)))
    for z in x.iter('PubmedArticle'):
        def g(p):
            return ''.join(z.find(p).itertext()).strip() if z.find(p) is not None else ''
        au = []
        for k in z.findall('./MedlineCitation/Article/AuthorList/Author'):
            c = k.findtext('CollectiveName')
            au.append(c.strip() if c else ((k.findtext('ForeName') or '') + ' ' + (k.findtext('LastName') or '')).strip())
        ids = {e.get('IdType'): e.text for e in z.findall('./PubmedData/ArticleIdList/ArticleId')}
        assert 'Retracted Publication' not in [p.text for p in z.findall('.//PublicationType')], g('.//PMID')
        eloc = next((e.text for e in z.findall('.//ELocationID') if e.get('EIdType') == 'pii'), '')
        j = re.sub(r'\s*\(.*?\)$', '', g('.//Journal/Title').split(' : ')[0])
        R[g('.//PMID')] = dict(au=au, title=g('.//ArticleTitle').rstrip('.'), j=j,
                               y=g('.//JournalIssue/PubDate/Year') or g('.//JournalIssue/PubDate/MedlineDate')[:4],
                               v=g('.//JournalIssue/Volume'), i=g('.//JournalIssue/Issue'),
                               p=g('.//Pagination/MedlinePgn') or eloc, doi=ids.get('doi', ''), pmc=ids.get('pmc', ''))


def bib(k):
    if k == 'x:kdigo':
        k = '38490803'
    if k.startswith('x:'):
        return X[k[2:]]
    if k.startswith('doi:') and k not in R:
        m = json.loads(get('https://api.crossref.org/works/' + k[4:]))['message']
        assert not m.get('update-to')
        R[k] = dict(au=[x.get('name') or (x.get('given', '') + ' ' + x['family']) for x in m.get('author', [])],
                    title=m['title'][0], j=m['container-title'][0], y=str(m['published']['date-parts'][0][0]),
                    v=m.get('volume', ''), i=m.get('issue', ''), p=m.get('page') or m.get('article-number') or '', doi=k[4:], pmc='')
    r = R[k]
    vi = r['v'] + ('(%s)' % r['i'] if r['i'] else '')
    s = ', '.join(r['au']) + '. ' + r['title'] + ('' if r['title'][-1] in '?!' else '.') + ' ' + r['j'] + '. '
    s += ', '.join(q for q in [r['y'], vi, r['p']] if q) + '. '
    s = H.escape(s.replace('\u2013', '-').replace('\u2014', '-'), quote=False)
    links = []
    if r['doi']:
        links.append(a('https://doi.org/' + r['doi'], 'DOI ' + r['doi']))
    if not k.startswith('doi:'):
        links.append(a('https://pubmed.ncbi.nlm.nih.gov/%s/' % k, 'PubMed'))
    if r.get('pmc'):
        links.append(a('https://pmc.ncbi.nlm.nih.gov/articles/%s/' % r['pmc'], 'Plný text (PMC)'))
    if r.get('url'):
        links.append(a(r['url'], 'Vydavateľ'))
    return s + ' · '.join(links)


SLUGS = set()
for f in glob.glob(root + '/add_*_article.php'):
    SLUGS.update(re.findall(r"'slug'\s*=>\s*'([a-z0-9-]+)'", io.open(f, encoding='utf-8', errors='ignore').read()))
tpl = io.open(root + '/add_TEMPLATE_article.php', encoding='utf-8', newline='').read().replace('\r\n', '\n')


def q(s):
    return s.replace('\\', '\\\\').replace("'", "\\'")


for f in sorted(glob.glob(src + '/*.html')):
    h, b = io.open(f, encoding='utf-8').read().split('\n===\n', 1)
    m = dict(l.split(': ', 1) for l in h.strip().split('\n'))
    s = m['SLUG']
    if len(sys.argv) > 1 and os.path.basename(f)[:-5] not in sys.argv[1:]:
        continue
    assert re.fullmatch('[a-z0-9-]{1,80}', s), s
    b = re.sub(r' < (?=\d)', ' &lt; ', b)
    order = []
    for g in re.findall(r'\[\[(.+?)\]\]', b):
        for k in g.split(','):
            if k.strip() not in order:
                order.append(k.strip())
    fetch(['38490803' if k == 'x:kdigo' else k for k in order if k.isdigit() or k == 'x:kdigo'])
    b = re.sub(r'\[\[(.+?)\]\]', lambda g: '[' + ', '.join(str(n) for n in sorted(order.index(k.strip()) + 1 for k in g.group(1).split(','))) + ']', b)
    fig = ('<figure>\n<a href="img/%s.webp" rel="noopener noreferrer" target="_blank"><img src="img/%s.webp" alt="%s" width="1600" height="1000" '
           'loading="lazy" decoding="async"></a>\n<figcaption>%s</figcaption>\n</figure>') % (s, s, H.escape(m['ALT']), H.escape(m['CAP'], quote=False))
    assert b.count('<!--FIGURE-->') == 1
    b = b.replace('<!--FIGURE-->', fig)
    for r in re.findall(r'article\.php\?slug=([a-z0-9-]+)', b):
        assert r in SLUGS, (s, r)
    words = len(re.sub('<[^>]+>', ' ', b).split())
    b = b.strip() + '\n<h2>Zdroje</h2>\n<ol>\n' + '\n'.join('<li><small><em>%s</em></small></li>' % bib(k) for k in order) + '\n</ol>'
    for bad in ['\u2013', '\u2014', 'style="', '\u200b', '\u00ad', '\ufeff']:
        assert bad not in b + m['TITLE'] + m['EXCERPT'], (s, repr(bad), b[max(0, b.find(bad) - 60):b.find(bad) + 30])
    o = '<?php\n\n// Odborný článok: %s\n' % s + tpl[tpl.index(' */') + 3:].lstrip('\n')
    for fld, key in (('title', 'TITLE'), ('slug', 'SLUG'), ('excerpt', 'EXCERPT')):
        o = re.sub(r"('%s' +=> )'',.*\n" % fld, lambda g: g.group(1) + "'%s',\n" % q(m[key]), o, count=1)
    o = re.sub(r"<<<'HTML'\n.*?\nHTML,", lambda _: "<<<'HTML'\n" + b + "\nHTML,", o, count=1, flags=re.S)
    o = o.replace('add_TEMPLATE_article', 'add_%s_article' % s)
    assert "'enqueue_newsletter' => false" in o and 'VYPLNIŤ' not in o, s
    io.open(root + '/add_%s_article.php' % s, 'w', encoding='utf-8', newline='').write(o)
    print('OK', s, words, 'slov', len(order), 'zdrojov, perex', len(m['EXCERPT']))
json.dump(R, io.open(CACHE, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
