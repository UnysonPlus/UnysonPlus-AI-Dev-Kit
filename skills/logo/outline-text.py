# SPDX-License-Identifier: CC-BY-NC-SA-4.0
"""Turn a line of text into SVG outlines, so a logo never depends on a font being installed.

    python outline-text.py --family "Big Shoulders" --wght 900 --text "EMBER & RYE" [--size 100]
                           [--tracking 0.02] [--font path/to/font.ttf] [--svg out.svg] [--fill "#111"]

--family fetches the static TTF for that weight from Google Fonts (cached in the system temp folder);
--font uses a local file instead. Prints JSON: {d, width, height, capHeight, ascent, descent, size}.
The path's origin is the top of the capitals (y = 0) and its left edge (x = 0), so it can be placed
with a plain translate(). Pair kerning is read from the font's GPOS (formats 1 and 2) or 'kern' table.
--tracking is in em (0.02 = 2% of the size added after each letter).
"""
import argparse, hashlib, json, os, re, sys, tempfile, urllib.request

from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen


def fetch_google(family, wght, italic=False):
    ital = '1' if italic else '0'
    url = 'https://fonts.googleapis.com/css2?family=%s:ital,wght@%s,%s' % (family.replace(' ', '+'), ital, wght)
    cache = os.path.join(tempfile.gettempdir(), 'unysonplus-logo-fonts')
    os.makedirs(cache, exist_ok=True)
    key = hashlib.sha1(url.encode()).hexdigest()[:16]
    path = os.path.join(cache, key + '.ttf')
    if os.path.exists(path):
        return path
    # No browser User-Agent: Google then answers with TTF files, which fontTools reads directly.
    css = urllib.request.urlopen(urllib.request.Request(url, headers={'User-Agent': 'curl/8'})).read().decode()
    m = re.findall(r'src:\s*url\((https://[^)]+\.ttf)\)', css)
    if not m:
        sys.exit('No TTF found for %s %s. Check the family name on fonts.google.com.' % (family, wght))
    urllib.request.urlretrieve(m[-1], path)  # last block = the basic Latin subset
    return path


def gpos_kerning(font):
    """{(leftGlyph, rightGlyph): xAdvanceAdjust} from GPOS PairPos lookups, plus the old 'kern' table."""
    pairs = {}
    if 'kern' in font:
        for t in font['kern'].kernTables:
            pairs.update(getattr(t, 'kernTable', {}))
    if 'GPOS' not in font:
        return pairs, []
    gpos = font['GPOS'].table
    class_lookups = []
    for lookup in gpos.LookupList.Lookup:
        for st in lookup.SubTable:
            if lookup.LookupType == 9:  # extension
                st = st.ExtSubTable
            if getattr(st, 'LookupType', lookup.LookupType) != 2:
                continue
            cov = st.Coverage.glyphs
            if st.Format == 1:
                for i, first in enumerate(cov):
                    for rec in st.PairSet[i].PairValueRecord:
                        v = getattr(rec.Value1, 'XAdvance', 0) if rec.Value1 else 0
                        if v:
                            pairs.setdefault((first, rec.SecondGlyph), v)
            elif st.Format == 2:
                class_lookups.append(st)
    return pairs, class_lookups


def kern(pairs, class_lookups, a, b):
    if (a, b) in pairs:
        return pairs[(a, b)]
    for st in class_lookups:
        if a not in st.Coverage.glyphs:
            continue
        c1 = st.ClassDef1.classDefs.get(a, 0)
        c2 = st.ClassDef2.classDefs.get(b, 0)
        rec = st.Class1Record[c1].Class2Record[c2]
        v = getattr(rec.Value1, 'XAdvance', 0) if rec.Value1 else 0
        if v:
            return v
    return 0


def outline(font_path, text, size, tracking):
    font = TTFont(font_path)
    upm = font['head'].unitsPerEm
    cmap = font.getBestCmap()
    gs = font.getGlyphSet()
    hmtx = font['hmtx']
    os2 = font['OS/2']
    cap = getattr(os2, 'sCapHeight', 0) or int(upm * 0.7)
    scale = size / upm
    pairs, class_lookups = gpos_kerning(font)

    pen = SVGPathPen(gs)
    x = 0.0
    names = []
    for ch in text:
        g = cmap.get(ord(ch))
        if g is None:
            sys.exit('The font has no glyph for %r.' % ch)
        names.append(g)
    for i, g in enumerate(names):
        # Flip y (fonts are y-up) and put the cap height at y = 0.
        tp = TransformPen(pen, (scale, 0, 0, -scale, x, cap * scale))
        gs[g].draw(tp)
        adv = hmtx[g][0]
        if i + 1 < len(names):
            adv += kern(pairs, class_lookups, g, names[i + 1])
            x += adv * scale + tracking * size
        else:
            x += adv * scale
    d = pen.getCommands()
    # Round to 2 decimals: clean geometry, small file, no traced-looking noise.
    d = re.sub(r'-?\d+\.\d+', lambda m: ('%.2f' % float(m.group())).rstrip('0').rstrip('.'), d)
    asc = os2.sTypoAscender * scale
    desc = -os2.sTypoDescender * scale
    return {'d': d, 'width': round(x, 2), 'height': round(cap * scale, 2), 'capHeight': round(cap * scale, 2),
            'ascent': round(asc, 2), 'descent': round(desc, 2), 'size': size, 'font': os.path.basename(font_path)}


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--text', required=True)
    ap.add_argument('--family')
    ap.add_argument('--wght', default='400')
    ap.add_argument('--italic', action='store_true')
    ap.add_argument('--font')
    ap.add_argument('--size', type=float, default=100)
    ap.add_argument('--tracking', type=float, default=0)
    ap.add_argument('--svg')
    ap.add_argument('--fill', default='#111111')
    a = ap.parse_args()
    if not a.font and not a.family:
        sys.exit('Give --family (Google Fonts) or --font (a .ttf/.otf file).')
    path = a.font or fetch_google(a.family, a.wght, a.italic)
    r = outline(path, a.text, a.size, a.tracking)
    if a.svg:
        with open(a.svg, 'w', encoding='utf-8') as f:
            f.write('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %s %s"><path fill="%s" d="%s"/></svg>\n'
                    % (r['width'], r['height'] + r['descent'], a.fill, r['d']))
    print(json.dumps(r))


if __name__ == '__main__':
    main()
