// SPDX-License-Identifier: CC-BY-NC-SA-4.0
/**
 * logo-kit.mjs — check and export logo concepts for a Unyson+ site.
 *
 *   node logo-kit.mjs lint   <dir|file.svg ...>
 *   node logo-kit.mjs sheet  <dir> [--name "Site Name"] [--light "#fff"] [--dark "#111"] [--accent "#f50"]
 *   node logo-kit.mjs export <dir> <concept-id> [--icon-bg "#111"] [--icon-pad 0.16]
 *
 * A concept is a set of SVG files in one folder, named after its id:
 *   <id>.svg          the main lockup, in colour, for LIGHT backgrounds        (required)
 *   <id>-reverse.svg  the lockup for DARK backgrounds                          (optional; else <id>.svg)
 *   <id>-mark.svg     the symbol alone, for the favicon and small sizes         (optional; else <id>.svg)
 *   <id>-mark-reverse.svg  the symbol for a dark icon tile (export --icon-bg)  (optional; else <id>-mark.svg)
 *
 * lint   flags what breaks a logo: live <text> (font-dependent), raster <image>, <style>/classes,
 *        missing viewBox, traced-looking paths (long runs of 3+ decimal coordinates), heavy files.
 * sheet  writes <dir>/sheet.png: per concept, the lockup on light and dark, in one colour (black and
 *        white silhouettes), in a site header at its real size, and the mark at 64/32/16 px with a
 *        browser-tab mock. LOOK at it before showing anyone the concepts.
 * export writes <dir>/export/<id>/: the SVGs, logo@2x PNGs (160 px tall), site-icon-512.png (the mark
 *        centred on a square tile) and favicon-32.png / apple-touch-icon-180.png, ready for upload_media.
 *
 * Needs playwright-core and Chrome, resolved like the kit's other tools (tools/measure's install,
 * the design-capture install, or KIT_MODS).
 */
import { createRequire } from 'module';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const require = createRequire(import.meta.url);
const HERE = path.dirname(fileURLToPath(import.meta.url));
const KIT = path.resolve(HERE, '..', '..');
let chromium = null;
for (const base of [null, path.join(KIT, 'tools', 'measure', 'node_modules'),
  path.join(KIT, 'assembled', 'UnysonPlus-Capture-Service', 'tools', 'design-capture', 'node_modules'),
  process.env.KIT_MODS].filter(v => v !== undefined)) {
  try { ({ chromium } = require(base ? require.resolve('playwright-core', { paths: [base] }) : 'playwright-core')); break; } catch {}
}

const args = process.argv.slice(2);
const cmd = args[0];
const opt = (k, d) => { const i = args.indexOf('--' + k); return i >= 0 ? args[i + 1] : d; };
const positional = args.filter((a, i) => i > 0 && !a.startsWith('--') && !(args[i - 1] || '').startsWith('--'));

function concepts(dir) {
  const files = fs.readdirSync(dir).filter(f => f.endsWith('.svg'));
  const ids = files.filter(f => !/-(reverse|mark|mark-reverse)\.svg$/.test(f)).map(f => f.replace(/\.svg$/, '')).sort();
  return ids.map(id => {
    const p = s => path.join(dir, id + s + '.svg');
    return {
      id,
      main: p(''),
      reverse: fs.existsSync(p('-reverse')) ? p('-reverse') : p(''),
      mark: fs.existsSync(p('-mark')) ? p('-mark') : p(''),
      markReverse: fs.existsSync(p('-mark-reverse')) ? p('-mark-reverse') : (fs.existsSync(p('-mark')) ? p('-mark') : p('')),
      hasMarkReverse: fs.existsSync(p('-mark-reverse')),
      hasMark: fs.existsSync(p('-mark')),
      hasReverse: fs.existsSync(p('-reverse')),
    };
  });
}

function lintFile(file) {
  const s = fs.readFileSync(file, 'utf8');
  const out = [];
  if (!/viewBox=/.test(s)) out.push('no viewBox: it will not scale');
  if (/<text[\s>]/.test(s)) out.push('live <text>: outline it (outline-text.py) or it changes with the installed fonts');
  if (/<image[\s>]/.test(s)) out.push('embedded raster <image>: draw it as vector shapes');
  if (/<style[\s>]|\sclass=/.test(s)) out.push('<style> or class attributes: use presentation attributes (fill=, stroke=)');
  const longNums = (s.match(/\d+\.\d{3,}/g) || []).length;
  if (longNums > 40) out.push(`${longNums} coordinates with 3+ decimals: looks auto-traced; redraw as clean geometry or round to 2 decimals`);
  const kb = Buffer.byteLength(s) / 1024;
  if (kb > 40) out.push(`${kb.toFixed(0)} KB: heavy for a logo (aim under 20 KB)`);
  if (/<script|on\w+=/i.test(s)) out.push('script or event handler: not allowed in a logo');
  return out;
}

function lint(targets) {
  let bad = 0;
  for (const t of targets) {
    const files = fs.statSync(t).isDirectory() ? fs.readdirSync(t).filter(f => f.endsWith('.svg')).map(f => path.join(t, f)) : [t];
    for (const f of files) {
      const issues = lintFile(f);
      console.log(`${issues.length ? 'FIX ' : 'ok  '} ${path.basename(f)}${issues.length ? '\n     - ' + issues.join('\n     - ') : ''}`);
      bad += issues.length ? 1 : 0;
    }
  }
  return bad;
}

const dataUri = f => 'data:image/svg+xml;base64,' + fs.readFileSync(f).toString('base64');

async function browser() {
  if (!chromium) { console.error('playwright-core not found. Run `npm i` in tools/measure, or set KIT_MODS.'); process.exit(1); }
  try { return await chromium.launch({ channel: 'chrome' }); } catch { return await chromium.launch(); }
}

async function sheet(dir) {
  const list = concepts(dir);
  if (!list.length) { console.error('No <id>.svg concepts in ' + dir); process.exit(1); }
  const name = opt('name', 'Site name');
  const light = opt('light', '#ffffff');
  const dark = opt('dark', '#141414');
  const accent = opt('accent', '#888888');
  const esc = s => s.replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const tile = (bg, inner, label) => `<figure><div class="t" style="background:${bg}">${inner}</div><figcaption>${label}</figcaption></figure>`;
  const img = (f, h) => `<img src="${dataUri(f)}" style="height:${h}px;max-width:100%">`;
  const mask = (f, color, h) => `<span class="m" style="height:${h}px;aspect-ratio:${ratio(f)};background:${color};-webkit-mask-image:url('${dataUri(f)}');mask-image:url('${dataUri(f)}')"></span>`;
  const rows = list.map(c => `
    <section><h2>${esc(c.id)}${c.hasMark ? '' : ' <small>(no -mark.svg: the lockup is used for the icon)</small>'}${c.hasReverse ? '' : ' <small>(no -reverse.svg)</small>'}</h2>
      <div class="row">
        ${tile(light, img(c.main, 90), 'Colour on light')}
        ${tile(dark, img(c.reverse, 90), 'Colour on dark')}
        ${tile('#fff', mask(c.main, '#000', 90), 'One colour')}
        ${tile('#000', mask(c.reverse, '#fff', 90), 'Reversed, one colour')}
      </div>
      <div class="row">
        <figure style="flex:2.2"><div class="hdr" style="background:${dark}">${img(c.reverse, 40)}<nav><span>Menu</span><span>About</span><span>Visit</span><b style="background:${accent}">Book</b></nav></div>
          <div class="hdr" style="background:${light}">${img(c.main, 32)}<nav style="color:#222"><span>Menu</span><span>About</span><span>Visit</span><b style="background:${accent}">Book</b></nav></div>
          <figcaption>In a header at real size (40 px and 32 px tall)</figcaption></figure>
        <figure><div class="t icons" style="background:${light}">${img(c.mark, 64)}${img(c.mark, 32)}${img(c.mark, 16)}</div><figcaption>Mark at 64 / 32 / 16 px</figcaption></figure>
        <figure><div class="tab"><span class="fav">${img(c.mark, 16)}</span><span>${esc(name)}</span><span class="x">×</span></div><figcaption>Browser tab, 16 px</figcaption></figure>
      </div>
    </section>`).join('');
  const html = `<!doctype html><meta charset="utf-8"><style>
    body{margin:0;padding:28px;background:#e9e9e9;font:14px system-ui,sans-serif;color:#222;width:1500px}
    h1{font-size:20px;margin:0 0 18px} h2{font-size:16px;margin:0 0 10px} small{font-weight:400;color:#888}
    section{background:#f7f7f7;border-radius:10px;padding:18px;margin-bottom:22px}
    .row{display:flex;gap:14px;margin-bottom:14px} figure{margin:0;flex:1;min-width:0}
    figcaption{font-size:12px;color:#666;margin-top:6px}
    .t{height:150px;display:flex;align-items:center;justify-content:center;border-radius:6px;padding:0 18px;gap:22px}
    .m{display:block;max-width:100%;-webkit-mask-size:contain;mask-size:contain;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-position:center;mask-position:center}
    .hdr{height:72px;display:flex;align-items:center;justify-content:space-between;padding:0 24px;border-radius:6px;margin-bottom:8px}
    .hdr nav{display:flex;gap:22px;align-items:center;color:#eee;font-weight:600}
    .hdr b{color:#fff;padding:9px 14px;font-weight:600}
    .tab{background:#dfe1e5;border-radius:8px 8px 0 0;height:36px;display:flex;align-items:center;gap:8px;padding:0 12px;margin-top:57px;width:220px;font-size:12px}
    .tab .x{margin-left:auto;color:#666}.tab .fav{display:flex}
  </style><h1>${esc(name)} — logo concepts</h1>${rows}`;
  const b = await browser();
  const p = await b.newPage({ viewport: { width: 1556, height: 800 }, deviceScaleFactor: 1 });
  await p.setContent(html, { waitUntil: 'load' });
  const out = path.join(dir, 'sheet.png');
  await p.screenshot({ path: out, fullPage: true });
  await b.close();
  console.log('Wrote ' + out);
}

function ratio(f) {
  const m = fs.readFileSync(f, 'utf8').match(/viewBox="\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/);
  return m ? `${m[1]} / ${m[2]}` : '3 / 1';
}

async function exportConcept(dir, id) {
  const c = concepts(dir).find(x => x.id === id);
  if (!c) { console.error(`No concept "${id}" in ${dir}`); process.exit(1); }
  const issues = [c.main, c.reverse, c.mark, c.markReverse].flatMap(lintFile);
  if (issues.length) { console.error('Fix these first (node logo-kit.mjs lint):\n - ' + [...new Set(issues)].join('\n - ')); process.exit(1); }
  const out = path.join(dir, 'export', id);
  fs.mkdirSync(out, { recursive: true });
  fs.copyFileSync(c.main, path.join(out, 'logo.svg'));
  fs.copyFileSync(c.reverse, path.join(out, 'logo-reverse.svg'));
  fs.copyFileSync(c.mark, path.join(out, 'mark.svg'));
  if (c.hasMarkReverse) fs.copyFileSync(c.markReverse, path.join(out, 'mark-reverse.svg'));
  const iconBg = opt('icon-bg', 'transparent');
  // On a tile, use the reverse mark when there is one (a dark mark disappears on a dark tile).
  const iconMark = iconBg !== 'transparent' && c.hasMarkReverse ? c.markReverse : c.mark;
  if (iconBg !== 'transparent' && !c.hasMarkReverse) console.warn('Note: --icon-bg without <id>-mark-reverse.svg; check the icon is visible on its tile.');
  const pad = parseFloat(opt('icon-pad', '0.16'));
  const b = await browser();
  const p = await b.newPage({ deviceScaleFactor: 1 });
  const shoot = async (html, w, h, file) => {
    await p.setViewportSize({ width: w, height: h });
    await p.setContent(`<!doctype html><style>html,body{margin:0;background:transparent}</style>${html}`, { waitUntil: 'load' });
    await p.screenshot({ path: path.join(out, file), omitBackground: true, clip: { x: 0, y: 0, width: w, height: h } });
  };
  for (const [src, file] of [[c.main, 'logo@2x.png'], [c.reverse, 'logo-reverse@2x.png']]) {
    const [rw, rh] = ratio(src).split('/').map(Number);
    const h = 160, w = Math.round(h * rw / rh);
    await shoot(`<img src="${dataUri(src)}" style="display:block;width:${w}px;height:${h}px">`, w, h, file);
  }
  for (const [size, file] of [[512, 'site-icon-512.png'], [180, 'apple-touch-icon-180.png'], [32, 'favicon-32.png']]) {
    const inner = Math.round(size * (1 - pad * 2));
    await shoot(`<div style="width:${size}px;height:${size}px;background:${iconBg};display:flex;align-items:center;justify-content:center;border-radius:${iconBg === 'transparent' ? 0 : Math.round(size * 0.18)}px">
      <img src="${dataUri(iconMark)}" style="width:${inner}px;height:${inner}px;object-fit:contain"></div>`, size, size, file);
  }
  await b.close();
  console.log('Wrote ' + out + '\n  ' + fs.readdirSync(out).join('\n  '));
}

if (cmd === 'lint') process.exit(lint(positional.length ? positional : ['.']) ? 1 : 0);
else if (cmd === 'sheet') await sheet(positional[0] || '.');
else if (cmd === 'export') await exportConcept(positional[0], positional[1]);
else { console.log(fs.readFileSync(fileURLToPath(import.meta.url), 'utf8').split('*/')[0]); process.exit(cmd ? 1 : 0); }
