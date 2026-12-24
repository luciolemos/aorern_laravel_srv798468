// Monta e fotografa a Carta de Muriú: node wallpapers.mjs <pasta> <nome> <svg> <json> <largura> <altura> <dpr> <celular 0/1>
import { chromium } from '/var/www/aorern/node_modules/playwright/index.mjs';
import { readFileSync } from 'fs';
const [, , DIR, NOME, SVG, JSONF, W, H, DPR, CEL] = process.argv;
const w = +W, h = +H, cel = CEL === '1';
const FS = '/var/www/aorern-laravel/node_modules/@fontsource/';
const font = (f) => 'data:font/woff2;base64,' + readFileSync(FS + f).toString('base64');
const svg = readFileSync(SVG, 'utf8');
const meta = JSON.parse(readFileSync(JSONF, 'utf8'));

// Nomes geográficos escolhidos (grafia do OSM, com maiúscula inicial). Deslocamentos em px.
const ESTILO = {
  Muriú: { cls: 'loc1' }, 'Porto Mirim': { cls: 'loc2' }, Jacumã: { cls: 'loc2' }, Caiana: { cls: 'loc2' },
  Maxaranguape: { cls: 'loc1' }, Pitangui: { cls: 'loc2' },
  'Lagoa do Sagüi': { cls: 'loc3' }, 'Assentamento Shalom': { cls: 'loc3' },
  'Lagoa do Gaspar': { cls: 'agua' }, 'lagoa de Jacumã': { cls: 'agua', nome: 'Lagoa de Jacumã' },
  'Lagoa do Coração': { cls: 'agua' }, 'Lagoa de Pitangui': { cls: 'agua' },
};
const AJUSTE = JSON.parse(process.env.AJUSTE || '{}');
const nomes = meta.names
  .filter((n) => ESTILO[n[0]] && (AJUSTE[n[0]] || (n[2] > 40 && n[2] < w - 40 && n[3] > 40 && n[3] < h - 40)))
  .filter((n, i, a) => a.findIndex((m) => m[0] === n[0]) === i)
  .map(([nm, , x, y]) => {
    const e = ESTILO[nm], [dx, dy] = AJUSTE[nm] || [0, 0];
    const ponto = e.cls.startsWith('loc') ? `<i class="pt"></i>` : '';
    return `<div class="nome ${e.cls}" style="left:${x + dx}px;top:${y + dy}px">${ponto}${e.nome || nm}</div>`;
  })
  .join('');

// Coordenadas UTM nas margens (km, com os dois últimos algarismos em destaque, como nas cartas).
const fmt = (v) => { const s = String(v); return `<small>${s.slice(0, -2)}</small>${s.slice(-2)}`; };
let marg = '';
for (const [k, v, a, b] of meta.grid) {
  if (k === 'E') {
    const x = (a[0] + b[0]) / 2;
    if (x > 30 && x < w - 30) marg += `<div class="coord cE" style="left:${x}px;top:${cel ? 62 : 8}px">${fmt(v)}</div>${cel ? '' : `<div class="coord cE" style="left:${x}px;bottom:8px">${fmt(v)}</div>`}`;
  } else {
    const y = (a[1] + b[1]) / 2;
    if (y > 30 && y < h - 30) marg += `<div class="coord cN" style="top:${y}px;left:8px">${fmt(v)}</div><div class="coord cN dir" style="top:${y}px;right:8px">${fmt(v)}</div>`;
  }
}

const km = 1000 / meta.m_per_px;          // px por quilômetro
const css = `
@font-face{font-family:'Saira Condensed';font-weight:500;src:url(${font('saira-condensed/files/saira-condensed-latin-500-normal.woff2')})}
@font-face{font-family:'Saira Condensed';font-weight:600;src:url(${font('saira-condensed/files/saira-condensed-latin-600-normal.woff2')})}
@font-face{font-family:'Saira Condensed';font-weight:500;font-style:italic;src:url(${font('saira-condensed/files/saira-condensed-latin-500-normal.woff2')})}
@font-face{font-family:'Share Tech Mono';src:url(${font('share-tech-mono/files/share-tech-mono-latin-400-normal.woff2')})}
*{margin:0;box-sizing:border-box}
html,body{width:100%;height:100%;overflow:hidden;background:#14180c}
.wall{position:relative;width:100%;height:100%;overflow:hidden;
  background:radial-gradient(ellipse at 50% 45%, #1d2311 0%, #14180c 70%, #0e1108 100%)}
.carta{position:absolute;inset:0}
.carta svg{display:block;width:100%;height:100%}
.nome{position:absolute;transform:translate(-50%,-50%);white-space:nowrap;font-family:'Saira Condensed';text-transform:uppercase;
  color:rgb(223 189 79/.62);text-shadow:0 0 4px #14180c,0 0 8px #14180c}
.loc1{font-weight:600;font-size:${cel ? 15 : 19}px;letter-spacing:.32em;color:rgb(236 212 134/.78)}
.loc2{font-weight:500;font-size:${cel ? 11 : 13}px;letter-spacing:.22em}
.loc3{font-weight:500;font-size:${cel ? 9.5 : 11}px;letter-spacing:.18em;color:rgb(207 194 156/.5)}
.agua{font-weight:500;font-style:italic;font-size:${cel ? 10 : 12}px;letter-spacing:.2em;text-transform:none;color:rgb(236 212 134/.6)}
.mar{font-weight:500;font-size:${cel ? 12 : 15}px;letter-spacing:.6em;color:rgb(223 189 79/.32)}
.pt{display:inline-block;width:5px;height:5px;border:1px solid rgb(223 189 79/.7);margin-right:7px;vertical-align:middle;transform:rotate(45deg) translateY(-1px)}
.loc1 .pt{width:7px;height:7px;background:rgb(223 189 79/.5)}
.coord{position:absolute;font-family:'Share Tech Mono';font-size:${cel ? 9 : 11}px;color:rgb(223 189 79/.5);letter-spacing:.05em}
.coord small{font-size:.75em;opacity:.7}
.cE{transform:translateX(-50%)}
.cN{transform:translateY(-50%)}
.mono{font-family:'Share Tech Mono',monospace;text-transform:uppercase;color:rgb(223 189 79/.55);letter-spacing:.25em}
.norte{position:absolute;text-align:center;color:rgb(223 189 79/.6);font-family:'Saira Condensed';font-weight:600;font-size:16px}
.escala{position:absolute;font-size:11px}
.escala .bar{display:flex;margin-top:6px;border:1px solid rgb(223 189 79/.5)}
.escala .bar span{width:${(cel ? 2 * km : km) / 5}px;height:6px}
.escala .bar span:nth-child(odd){background:rgb(223 189 79/.45)}
.escala .num{display:flex;justify-content:space-between;margin-top:4px}
.rotulo{position:absolute;font-size:${cel ? 8 : 10}px;line-height:1.7;color:rgb(223 189 79/.42)}
.rotulo b{font-weight:400;color:rgb(236 212 134/.7);letter-spacing:.35em}
`;
const norte = (s) => `<div class="norte" style="${s}"><svg width="22" height="34" viewBox="0 0 22 34"><path d="M11 0 L21 30 L11 23 L1 30Z" fill="none" stroke="rgb(223 189 79/.6)" stroke-width="1.3"/><path d="M11 0 L11 23 L1 30Z" fill="rgb(223 189 79/.45)"/></svg><div>N</div></div>`;
const escala = (s) => `<div class="escala mono" style="${s}">Escala<div class="bar"><span></span><span></span><span></span><span></span><span></span></div><div class="num">${cel ? '<span>0</span><span>1 km</span><span>2 km</span>' : '<span>0</span><span>500 m</span><span>1 km</span>'}</div></div>`;
const rotulo = (s) => `<div class="rotulo mono" style="${s}"><b>Muriú · Ceará-Mirim/RN</b><br>Curvas de nível a cada ${cel ? 10 : 5} m · Quadrícula UTM 1 km, fuso 25 S<br>Relevo SRTM · Dados © colaboradores do OpenStreetMap</div>`;
const mar = meta.sea ? `<div class="nome mar" style="left:${cel ? w - 62 : w - 260}px;top:${cel ? h * 0.30 : h * 0.26}px;${cel ? 'transform:translate(-50%,-50%) rotate(90deg)' : ''}">Oceano Atlântico</div>` : '';

const html = cel
  ? `<div class="wall"><div class="carta">${svg}</div>${nomes}${mar}${marg}
     ${norte('top:100px;right:30px;font-size:12px;transform:scale(.8);transform-origin:top right')}
     ${escala('bottom:26px;left:50%;transform:translateX(-50%);font-size:8px;letter-spacing:.2em')}
     ${rotulo('bottom:84px;left:50%;transform:translateX(-50%);text-align:center;white-space:nowrap;font-size:6.5px;letter-spacing:.16em')}</div>`
  : `<div class="wall"><div class="carta">${svg}</div>${nomes}${mar}${marg}
     ${norte('top:190px;right:60px')}
     ${escala('bottom:44px;right:400px')}
     ${rotulo('bottom:40px;left:56px')}</div>`;

const b = await chromium.launch();
const p = await b.newPage({ viewport: { width: w, height: h }, deviceScaleFactor: +DPR });
await p.setContent(`<!doctype html><html><head><meta charset="utf-8"><style>${css}</style></head><body>${html}</body></html>`);
await p.evaluate(() => document.fonts.ready); await p.waitForTimeout(300);
await p.screenshot({ path: `${DIR}/${NOME}.png` });
await b.close();
