// Gera os wallpapers da carta topográfica (computador 3840×2160 e celular 1290×2796) a partir da textura do site.
// Sem nomes nem marcas: só a carta, a seta do norte e a escala, para uso livre.
import { chromium } from '/var/www/aorern/node_modules/playwright/index.mjs';
import { readFileSync } from 'fs';
const FS = '/var/www/aorern-laravel/node_modules/@fontsource/';
const OUT = process.argv[2] || '.';
const font = (f) => 'data:font/woff2;base64,' + readFileSync(FS + f).toString('base64');
let svg = readFileSync('/var/www/aorern-laravel/resources/images/textura-topografica.svg', 'utf8')
  .replace(/font-family="[^"]*"/, `font-family="'Saira Condensed',sans-serif" font-weight="500"`)
  .replace('<svg ', '<svg preserveAspectRatio="none" ');

const css = `
@font-face{font-family:'Saira Condensed';font-weight:500;src:url(${font('saira-condensed/files/saira-condensed-latin-500-normal.woff2')})}
@font-face{font-family:'Saira Condensed';font-weight:600;src:url(${font('saira-condensed/files/saira-condensed-latin-600-normal.woff2')})}
@font-face{font-family:'Share Tech Mono';src:url(${font('share-tech-mono/files/share-tech-mono-latin-400-normal.woff2')})}
*{margin:0;box-sizing:border-box}
html,body{width:100%;height:100%;overflow:hidden;background:#14180c}
.wall{position:relative;width:100%;height:100%;overflow:hidden;
  background:radial-gradient(ellipse at 50% 45%, #1d2311 0%, #14180c 70%, #0e1108 100%)}
.grid{position:absolute;inset:0;background-image:linear-gradient(rgb(201 162 39/.05) 1px,transparent 1px),linear-gradient(90deg,rgb(201 162 39/.05) 1px,transparent 1px);background-size:40px 40px}
.topo{position:absolute}
.topo svg{width:100%;height:100%;display:block}
.mono{font-family:'Share Tech Mono',monospace;text-transform:uppercase;color:rgb(223 189 79/.55);letter-spacing:.25em}
.norte{position:absolute;text-align:center;color:rgb(223 189 79/.6);font-family:'Saira Condensed';font-weight:600;font-size:16px}
.escala{position:absolute;font-size:11px}
.escala .bar{display:flex;margin-top:6px;border:1px solid rgb(223 189 79/.5)}
.escala .bar span{width:40px;height:6px}
.escala .bar span:nth-child(odd){background:rgb(223 189 79/.45)}
.celular .escala .bar span{width:26px;height:5px}
.escala .num{display:flex;justify-content:space-between;margin-top:4px}
`;
const norte = (s) => `<div class="norte" style="${s}"><svg width="22" height="34" viewBox="0 0 22 34"><path d="M11 0 L21 30 L11 23 L1 30Z" fill="none" stroke="rgb(223 189 79/.6)" stroke-width="1.3"/><path d="M11 0 L11 23 L1 30Z" fill="rgb(223 189 79/.45)"/></svg><div>N</div></div>`;
const escala = (s) => `<div class="escala mono" style="${s}">Escala 1:25.000<div class="bar"><span></span><span></span><span></span><span></span><span></span></div><div class="num"><span>0</span><span>500 m</span><span>1 km</span></div></div>`;

const desktop = `<div class="wall"><div class="grid"></div>
  <div class="topo" style="inset:0">${svg}</div>
  ${norte('top:190px;right:52px')}
  ${escala('bottom:44px;right:260px')}
</div>`;

// Celular: recorte da metade direita da carta (pedreira, vértice, caixa d'água, cotas).
// Norte abaixo do relógio; escala centralizada rente à borda de baixo (os cantos ficam para lanterna e câmera).
const k = 932 / 900;
const mobile = `<div class="wall celular"><div class="grid"></div>
  <div class="topo" style="top:0;left:${-1080 * k}px;width:${1600 * k}px;height:932px">${svg}</div>
  ${norte('top:96px;right:24px;font-size:12px;transform:scale(.8);transform-origin:top right')}
  ${escala('bottom:26px;left:50%;transform:translateX(-50%);font-size:8px;letter-spacing:.2em')}
</div>`;

const b = await chromium.launch();
for (const [nome, html, w, h, dpr] of [['carta-topografica-computador-4k', desktop, 1920, 1080, 2], ['carta-topografica-celular', mobile, 430, 932, 3]]) {
  const p = await b.newPage({ viewport: { width: w, height: h }, deviceScaleFactor: dpr });
  await p.setContent(`<!doctype html><html><head><meta charset="utf-8"><style>${css}</style></head><body>${html}</body></html>`);
  await p.evaluate(() => document.fonts.ready); await p.waitForTimeout(300);
  await p.screenshot({ path: `${OUT}/${nome}.png` });
  await p.close();
}
await b.close();
