"""Gera textura-topografica.svg: curvas de nível originais + convenções cartográficas
(pontos cotados, cotas nas curvas mestras, vértice, RN, igreja, cemitério, pedreira,
caixa d'água, casas e caminho). Sob cada símbolo e rótulo a curva é interrompida
por máscara, como numa carta impressa."""
import re, json, math
src = open('curvas-de-nivel.svg').read()
paths = re.findall(r'<path [^>]+/>', src)
rings = json.load(open('rings.json'))

G = '#dfbd4f'
FONT = "font-family=\"'Arial Narrow',Arial,Helvetica,sans-serif\""
sym, holes = [], []   # holes: (cx, cy, rx, ry, rot) elipses/retângulos a recortar

def hole(x, y, w, h, rot=0):
    holes.append(f'<rect x="{x - w/2:.1f}" y="{y - h/2:.1f}" width="{w:.1f}" height="{h:.1f}" rx="3" '
                 f'transform="rotate({rot:.1f} {x:.1f} {y:.1f})" fill="#000"/>')

def text(x, y, t, size=11, anchor='start', rot=0, italic=False, op=0.42):
    tw = len(t) * size * 0.5
    cx = x + (tw/2 if anchor == 'start' else -tw/2 if anchor == 'end' else 0)
    hole(cx, y - size*0.35, tw + 6, size + 4, rot)
    st = ' font-style="italic"' if italic else ''
    sym.append(f'<text x="{x:.1f}" y="{y:.1f}" font-size="{size}" text-anchor="{anchor}"{st} '
               f'transform="rotate({rot:.1f} {x:.1f} {y:.1f})" fill="{G}" fill-opacity="{op}" stroke="none" '
               f'letter-spacing="0.5">{t}</text>')

def centro(i):
    p = rings[i]['pts']; return (sum(q[0] for q in p)/len(p), sum(q[1] for q in p)/len(p))

# --- Pontos cotados nos topos (anel mais interno de cada morro)
def pcot(x, y, cota):
    hole(x, y, 8, 8)
    sym.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="2.2" fill="{G}" fill-opacity="0.5" stroke="none"/>')
    text(x + 6, y + 4, str(cota))

for i, cota in [(0, 96), (20, 93), (26, 148), (33, 88)]:
    pcot(*centro(i), cota)
pcot(1095, 395, 65)          # ponto cotado no vale
pcot(150, 845, 34)

# --- Vértice de triangulação no morro mais alto
x, y = centro(9)
hole(x, y, 18, 16)
sym.append(f'<path d="M{x:.1f} {y-7:.1f} L{x+7:.1f} {y+5:.1f} L{x-7:.1f} {y+5:.1f}Z" stroke="{G}" stroke-opacity="0.5" stroke-width="1.1"/>'
           f'<circle cx="{x:.1f}" cy="{y+1:.1f}" r="1.5" fill="{G}" fill-opacity="0.6" stroke="none"/>')
text(x + 10, y + 4, 'V 152')

# --- Referência de nível
x, y = 1540, 850
hole(x, y, 10, 10)
sym.append(f'<path d="M{x-3.5} {y-3.5} L{x+3.5} {y+3.5} M{x+3.5} {y-3.5} L{x-3.5} {y+3.5}" stroke="{G}" stroke-opacity="0.5" stroke-width="1.1"/>')
text(x - 8, y + 4, 'RN 38', anchor='end')

# --- Cotas nas curvas mestras (texto acompanha a curva)
mestras = {4: '50', 13: '100', 18: '50', 24: '50', 30: '100', 37: '50'}
evitar = [(1095, 395), (520, 360), (60, 600), (1100, 150), (1330, 420)]
for i, cota in mestras.items():
    p = rings[i]['pts']; feitos = []
    cand = []
    for k in range(0, len(p), 2):
        (x1, y1), (x2, y2) = p[k-3], p[(k+3) % len(p)]
        ang = math.degrees(math.atan2(y2-y1, x2-x1))
        if ang > 90: ang -= 180
        if ang < -90: ang += 180
        x, y = p[k]
        if 70 < x < 1530 and 50 < y < 850 and not 540 < x < 1060 and abs(ang) < 40 and all(math.dist((x, y), e) > 90 for e in evitar):
            cand.append((abs(ang), x, y, ang))
    cand.sort()
    for _, x, y, ang in cand:
        if all(math.dist((x, y), f) > 450 for f in feitos):
            feitos.append((x, y))
            text(x, y + 4, cota, size=10.5, anchor='middle', rot=ang, op=0.45)
        if len(feitos) == 2: break

# --- Caminhos (tracejado): um passa pelo povoado da igreja, outro sai da pedreira.
# A faixa central (x 540-1060) fica livre de símbolos: é onde ficam os formulários.
sym.append(f'<path d="M-10 520 C 120 500, 260 430, 380 400 S 500 370, 520 362 S 470 200, 430 -10 M1100 150 C 1150 240, 1250 280, 1350 300 S 1500 330, 1610 320" '
           f'stroke="{G}" stroke-opacity="0.32" stroke-width="1.3" stroke-dasharray="7 5"/>')

# --- Igreja (templo) e casas do povoado
x, y = 520, 360
hole(x, y - 4, 14, 22)
sym.append(f'<circle cx="{x}" cy="{y}" r="3.2" fill="{G}" fill-opacity="0.55" stroke="none"/>'
           f'<path d="M{x} {y-3} V{y-14} M{x-4} {y-10} H{x+4}" stroke="{G}" stroke-opacity="0.55" stroke-width="1.2"/>')
text(x + 8, y - 9, 'Ig')
for cx, cy in [(492, 378), (500, 392), (548, 380), (560, 368), (536, 396)]:
    hole(cx, cy, 8, 8)
    sym.append(f'<rect x="{cx-2.5}" y="{cy-2.5}" width="5" height="5" fill="{G}" fill-opacity="0.45" stroke="none"/>')

# --- Cemitério
x, y = 62, 600
hole(x, y, 30, 20)
sym.append(f'<rect x="{x-12}" y="{y-7}" width="24" height="14" stroke="{G}" stroke-opacity="0.45" stroke-width="1"/>')
for cx in (x-6, x, x+6):
    sym.append(f'<path d="M{cx} {y-4} V{y+4} M{cx-2} {y-1.5} H{cx+2}" stroke="{G}" stroke-opacity="0.5" stroke-width="0.9"/>')
text(x + 17, y + 4, 'Cem')

# --- Pedreira (picaretas cruzadas)
x, y = 1100, 150
hole(x, y, 20, 20)
sym.append(f'<g stroke="{G}" stroke-opacity="0.5" stroke-width="1.3" stroke-linecap="round">'
           f'<path d="M{x-6} {y+6} L{x+6} {y-6} M{x+6} {y+6} L{x-6} {y-6}"/>'
           f'<path d="M{x+2} {y-9} Q{x+8} {y-8} {x+9} {y-2} M{x-2} {y-9} Q{x-8} {y-8} {x-9} {y-2}" stroke-width="1.1"/></g>')
text(x + 13, y + 4, 'Pedr')

# --- Caixa d'água
x, y = 1330, 420
hole(x, y, 12, 12)
sym.append(f'<circle cx="{x}" cy="{y}" r="4" stroke="{G}" stroke-opacity="0.5" stroke-width="1.1"/>'
           f'<circle cx="{x}" cy="{y}" r="1.3" fill="{G}" fill-opacity="0.55" stroke="none"/>')
text(x + 9, y + 4, "Cx d'água")

svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 900" fill="none" stroke="{G}" stroke-opacity="0.18" {FONT}>
<defs><mask id="corte" maskUnits="userSpaceOnUse" x="-200" y="-200" width="2000" height="1300"><rect x="-200" y="-200" width="2000" height="1300" fill="#fff"/>{''.join(holes)}</mask></defs>
<g mask="url(#corte)">{''.join(paths)}</g>
<g>{''.join(sym)}</g>
</svg>'''
open('textura-topografica.svg', 'w').write(svg)
print(len(svg), 'bytes')
