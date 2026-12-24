"""Desenha a Carta de Muriú (SVG) no estilo da AORE/RN, a partir de dados abertos:
relevo SRTM (blocos Terrarium da AWS, ver relevo.py) e OpenStreetMap (osm.json, ver osm.overpass).

Uso: python3 carta.py <saida.svg> <lon_oeste> <lon_leste> <lat_centro> <largura_px> <altura_px>
Variáveis: INT (equidistância das curvas, m) e SW (espessura relativa das curvas).
"""
import json, math, sys
import numpy as np

out = sys.argv[1]; LW, LE, LATC = map(float, sys.argv[2:5]); WPX, HPX = int(sys.argv[5]), int(sys.argv[6])
G = '#dfbd4f'

# ---------- projeção: Web Mercator em pixels de saída ----------
def merc(lon, lat):
    x = (lon + 180) / 360
    y = (1 - math.log(math.tan(math.radians(lat)) + 1 / math.cos(math.radians(lat))) / math.pi) / 2
    return x, y

mx0, _ = merc(LW, LATC); mx1, myc = merc(LE, LATC)
k = WPX / (mx1 - mx0)                       # px de saída por unidade de Mercator
my0 = myc - HPX / 2 / k
def P(lon, lat):
    x, y = merc(lon, lat)
    return (x - mx0) * k, (y - my0) * k
def unP(px, py):
    x = px / k + mx0; y = py / k + my0
    lon = x * 360 - 180
    lat = math.degrees(math.atan(math.sinh(math.pi * (1 - 2 * y))))
    return lon, lat

# metros por px (escala), no centro
m_per_px = 2 * math.pi * 6378137 * math.cos(math.radians(LATC)) / k

# ---------- relevo ----------
dem = np.load('dem.npy'); Z, tx0, ty0 = np.load('dem_meta.npy')
n = 2 ** int(Z)
# pixel do DEM -> px de saída
def dem2out(r, c):
    x = (tx0 * 256 + c) / (n * 256); y = (ty0 * 256 + r) / (n * 256)
    return (x - mx0) * k, (y - my0) * k
# recorte do DEM que cobre a moldura (com margem)
def out2dem(px, py):
    x = px / k + mx0; y = py / k + my0
    return y * n * 256 - ty0 * 256, x * n * 256 - tx0 * 256
r0, c0 = out2dem(-40, -40); r1, c1 = out2dem(WPX + 40, HPX + 40)
r0, c0 = max(0, int(r0)), max(0, int(c0)); r1, c1 = int(r1) + 1, int(c1) + 1
sub = dem[r0:r1, c0:c1].copy()
sub[sub < 0] = -2  # mar

def blur(a, s):
    rad = int(s * 3); x = np.arange(-rad, rad + 1); g = np.exp(-x**2 / (2 * s * s)); g /= g.sum()
    a = np.pad(a, rad, mode='edge')
    a = np.apply_along_axis(lambda v: np.convolve(v, g, 'valid'), 0, a)
    return np.apply_along_axis(lambda v: np.convolve(v, g, 'valid'), 1, a)
sub = blur(sub, 2.6)

def contours(a, level):
    """Marching squares: devolve polilinhas (listas de (linha, coluna)) da curva no nível."""
    b = a >= level
    tl, tr, br, bl = b[:-1, :-1], b[:-1, 1:], b[1:, 1:], b[1:, :-1]
    case = tl * 8 + tr * 4 + br * 2 + bl * 1
    rr, cc = np.nonzero((case != 0) & (case != 15))
    def pt(edge, i, j):
        if edge == 'T': v0, v1 = a[i, j], a[i, j + 1]; t = (level - v0) / (v1 - v0); return (i, j + t)
        if edge == 'B': v0, v1 = a[i + 1, j], a[i + 1, j + 1]; t = (level - v0) / (v1 - v0); return (i + 1, j + t)
        if edge == 'L': v0, v1 = a[i, j], a[i + 1, j]; t = (level - v0) / (v1 - v0); return (i + t, j)
        v0, v1 = a[i, j + 1], a[i + 1, j + 1]; t = (level - v0) / (v1 - v0); return (i + t, j + 1)
    key = {'T': lambda i, j: ('h', i, j), 'B': lambda i, j: ('h', i + 1, j), 'L': lambda i, j: ('v', i, j), 'R': lambda i, j: ('v', i, j + 1)}
    table = {1: [('L', 'B')], 2: [('B', 'R')], 3: [('L', 'R')], 4: [('T', 'R')], 5: [('L', 'T'), ('B', 'R')], 6: [('T', 'B')], 7: [('L', 'T')],
             8: [('L', 'T')], 9: [('T', 'B')], 10: [('T', 'R'), ('L', 'B')], 11: [('T', 'R')], 12: [('L', 'R')], 13: [('B', 'R')], 14: [('L', 'B')]}
    adj, coord = {}, {}
    for i, j in zip(rr, cc):
        for e0, e1 in table[int(case[i, j])]:
            k0, k1 = key[e0](i, j), key[e1](i, j)
            coord[k0] = pt(e0, i, j); coord[k1] = pt(e1, i, j)
            adj.setdefault(k0, []).append(k1); adj.setdefault(k1, []).append(k0)
    seen, lines = set(), []
    for start in list(adj):
        if start in seen: continue
        # anda até uma ponta (ou volta ao início, se fechada)
        a0 = start; prev = None
        while True:
            nxt = [q for q in adj[a0] if q != prev]
            if len(adj[a0]) == 1 and prev is not None: break
            if not nxt or nxt[0] == start: break
            if len(adj[a0]) == 1: break
            prev, a0 = a0, nxt[0]
            if a0 == start: break
        chain = [a0]; seen.add(a0); prev = None; cur = a0
        while True:
            nxt = [q for q in adj[cur] if q != prev and q not in seen]
            if not nxt:
                if start in adj[cur] and len(chain) > 2 and chain[0] in adj[cur]: chain.append(chain[0])
                break
            prev, cur = cur, nxt[0]; chain.append(cur); seen.add(cur)
        lines.append([coord[q] for q in chain])
    return lines

def rdp(pts, eps):
    if len(pts) < 3: return pts
    a, b = np.array(pts[0]), np.array(pts[-1]); d = b - a; L = np.hypot(*d)
    arr = np.array(pts)
    dist = np.abs(np.cross(d, arr - a)) / L if L else np.hypot(*(arr - a).T)
    i = int(np.argmax(dist))
    if dist[i] > eps:
        return rdp(pts[:i + 1], eps)[:-1] + rdp(pts[i:], eps)
    return [pts[0], pts[-1]]

def smooth_path(pts, closed):
    """Catmull-Rom -> Bézier cúbica."""
    if len(pts) < 3: return 'M' + ' L'.join(f'{x:.1f},{y:.1f}' for x, y in pts)
    p = pts[:-1] if closed else pts
    nP = len(p); d = f'M{p[0][0]:.1f},{p[0][1]:.1f}'
    rng = range(nP) if closed else range(nP - 1)
    for i in rng:
        p0 = p[(i - 1) % nP] if closed or i > 0 else p[i]
        p1 = p[i]; p2 = p[(i + 1) % nP]
        p3 = p[(i + 2) % nP] if closed or i + 2 < nP else p2
        c1 = (p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6)
        c2 = (p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6)
        d += f' C{c1[0]:.1f},{c1[1]:.1f} {c2[0]:.1f},{c2[1]:.1f} {p2[0]:.1f},{p2[1]:.1f}'
    return d + (' Z' if closed else '')

def rel_path(pts, closed):
    """Caminho compacto: coordenadas inteiras e relativas (para a textura do site)."""
    q = [(round(x), round(y)) for x, y in pts]
    d = f'M{q[0][0]} {q[0][1]}l'
    d += ' '.join(f'{b[0]-a[0]} {b[1]-a[1]}' for a, b in zip(q, q[1:]) if b != a)
    return d.replace(' -', '-') + ('z' if closed else '')

def plen(pts): return sum(math.hypot(pts[i + 1][0] - pts[i][0], pts[i + 1][1] - pts[i][1]) for i in range(len(pts) - 1))

layers = {'curvas': [], 'mestras': [], 'cotas': []}
import os
INT, MASTER = int(os.environ.get('INT', 5)), 20
TEX = bool(os.environ.get('TEXTURA'))
EPS = 1.4 if TEX else 0.6
SW = float(os.environ.get('SW', 1))
for lev in range(INT, 95, INT):
    for line in contours(sub, lev):
        pts = [dem2out(r + r0, c + c0) for r, c in line]
        closed = len(pts) > 3 and math.hypot(pts[0][0] - pts[-1][0], pts[0][1] - pts[-1][1]) < 1e-6
        pts = rdp(pts, EPS)
        L = plen(pts)
        if L < 40: continue
        d = rel_path(pts, closed) if TEX else smooth_path(pts, closed)
        if lev % MASTER == 0:
            layers['mestras'].append(d)
            if L > 260:
                # cota na curva mestra, num ponto do meio, dentro da moldura
                for frac in (0.5,) if L < 900 else (0.3, 0.75):
                    acc, target = 0, L * frac
                    for i in range(len(pts) - 1):
                        seg = math.hypot(pts[i + 1][0] - pts[i][0], pts[i + 1][1] - pts[i][1])
                        if acc + seg >= target:
                            x, y = pts[i]; x2, y2 = pts[i + 1]
                            ang = math.degrees(math.atan2(y2 - y, x2 - x))
                            if ang > 90: ang -= 180
                            if ang < -90: ang += 180
                            if 30 < x < WPX - 30 and 30 < y < HPX - 30:
                                layers['cotas'].append((x, y, ang, lev))
                            break
                        acc += seg
        else:
            layers['curvas'].append(d)

# ---------- OpenStreetMap ----------
osm = json.load(open('osm.json'))['elements']
def geom(e): return [P(g['lon'], g['lat']) for g in e.get('geometry', [])]
water, roads, tracks, rivers, sand, coast, names = [], [], [], [], [], [], []
for e in osm:
    t = e.get('tags', {})
    if e['type'] == 'way':
        g = geom(e)
        if t.get('natural') == 'water': water.append(g)
        elif t.get('natural') == 'coastline': coast.append(g)
        elif t.get('natural') in ('beach', 'sand', 'dune'): sand.append(g)
        elif t.get('highway') in ('primary', 'secondary', 'tertiary'): roads.append((g, 'major'))
        elif t.get('highway') in ('unclassified', 'residential'): roads.append((g, 'minor'))
        elif t.get('highway') == 'track': tracks.append(g)
        elif t.get('waterway') in ('river', 'stream', 'canal'): rivers.append((g, t.get('name')))
    elif e['type'] == 'relation' and t.get('natural') == 'water':
        for m in e.get('members', []):
            if m.get('role') == 'outer' and m.get('geometry'):
                water.append([P(g['lon'], g['lat']) for g in m['geometry']])
    elif e['type'] == 'node' and t.get('place') and t.get('name'):
        names.append((t['name'], t['place'], *P(e['lon'], e['lat'])))
    if t.get('natural') == 'water' and t.get('name') and e['type'] in ('way', 'relation'):
        b = e.get('bounds')
        if b: names.append((t['name'], 'water', *P((b['minlon'] + b['maxlon']) / 2, (b['minlat'] + b['maxlat']) / 2)))

def inside(pts, m=0): return any(-m <= x <= WPX + m and -m <= y <= HPX + m for x, y in pts)
def poly(pts, closed=True): return 'M' + ' L'.join(f'{x:.1f},{y:.1f}' for x, y in pts) + (' Z' if closed else '')

# Mar: litoral do OSM (terra à esquerda do sentido do traço) fechado pela borda direita da moldura.
coast_pts = []
segs = [c for c in coast if inside(c, 400)]
# junta os trechos pela ponta
while segs:
    if not coast_pts: coast_pts = segs.pop(0); continue
    for i, s in enumerate(segs):
        if math.hypot(s[0][0] - coast_pts[-1][0], s[0][1] - coast_pts[-1][1]) < 1: coast_pts += s[1:]; segs.pop(i); break
        if math.hypot(s[-1][0] - coast_pts[0][0], s[-1][1] - coast_pts[0][1]) < 1: coast_pts = s[:-1] + coast_pts; segs.pop(i); break
    else: break
# garante sentido norte -> sul
if coast_pts and coast_pts[0][1] > coast_pts[-1][1]: coast_pts = coast_pts[::-1]
sea = ''
if coast_pts:
    big = 5000
    ring = [(coast_pts[0][0], -big)] + coast_pts + [(coast_pts[-1][0], HPX + big), (WPX + big, HPX + big), (WPX + big, -big)]
    sea = poly(ring)

# ---------- quadrícula UTM (fuso 25S), 1 km ----------
def utm(lon, lat, zone=25):
    a, f = 6378137.0, 1 / 298.257223563; e2 = f * (2 - f); ep2 = e2 / (1 - e2); k0 = 0.9996
    lon0 = math.radians((zone - 1) * 6 - 180 + 3); phi = math.radians(lat); lam = math.radians(lon)
    N = a / math.sqrt(1 - e2 * math.sin(phi)**2); T = math.tan(phi)**2; C = ep2 * math.cos(phi)**2; A = math.cos(phi) * (lam - lon0)
    M = a * ((1 - e2/4 - 3*e2**2/64 - 5*e2**3/256) * phi - (3*e2/8 + 3*e2**2/32 + 45*e2**3/1024) * math.sin(2*phi)
             + (15*e2**2/256 + 45*e2**3/1024) * math.sin(4*phi) - (35*e2**3/3072) * math.sin(6*phi))
    E = k0 * N * (A + (1 - T + C) * A**3 / 6 + (5 - 18*T + T*T + 72*C - 58*ep2) * A**5 / 120) + 500000
    Nn = k0 * (M + N * math.tan(phi) * (A*A/2 + (5 - T + 9*C + 4*C*C) * A**4 / 24 + (61 - 58*T + T*T + 600*C - 330*ep2) * A**6 / 720)) + 10000000
    return E, Nn
def utm_inv_grid():
    """Linhas da quadrícula: amostra a moldura e acha E/N inteiros em km por interpolação."""
    lines = []
    corners = [unP(x, y) for x, y in ((0, 0), (WPX, 0), (0, HPX), (WPX, HPX))]
    es = [utm(*c)[0] for c in corners]; ns = [utm(*c)[1] for c in corners]
    # grade fina de amostras
    gx = np.linspace(-20, WPX + 20, 90); gy = np.linspace(-20, HPX + 20, 90)
    EE = np.zeros((90, 90)); NN = np.zeros((90, 90))
    for i, y in enumerate(gy):
        for j, x in enumerate(gx):
            EE[i, j], NN[i, j] = utm(*unP(x, y))
    for val in range(int(min(es) // 1000) + 1, int(max(es) // 1000) + 1):
        pts = []
        for i, y in enumerate(gy):
            row = EE[i]; j = np.searchsorted(row, val * 1000)
            if 0 < j < 90:
                t = (val * 1000 - row[j - 1]) / (row[j] - row[j - 1]); pts.append((gx[j - 1] + t * (gx[j] - gx[j - 1]), y))
        if pts: lines.append(('E', val, pts))
    for val in range(int(min(ns) // 1000) + 1, int(max(ns) // 1000) + 1):
        pts = []
        for j, x in enumerate(gx):
            col = NN[:, j][::-1]; ys = gy[::-1]; i = np.searchsorted(col, val * 1000)
            if 0 < i < 90:
                t = (val * 1000 - col[i - 1]) / (col[i] - col[i - 1]); pts.append((x, ys[i - 1] + t * (ys[i] - ys[i - 1])))
        if pts: lines.append(('N', val, pts))
    return lines
grid = utm_inv_grid()

# ---------- textura do site (TEXTURA=1): só traços dourados translúcidos, sem nomes, sem preenchimentos escuros ----------
if os.environ.get('TEXTURA'):
    T = [f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {WPX} {HPX}" fill="none" stroke="{G}">',
         f'<defs><pattern id="mar" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(-35)"><path d="M0 0V9" stroke-opacity=".10"/></pattern>'
         f'<clipPath id="m"><rect width="{WPX}" height="{HPX}"/></clipPath></defs><g clip-path="url(#m)">']
    T.append('<g stroke-opacity=".15" stroke-width=".8">' + ''.join(f'<path d="{d}"/>' for d in layers['curvas']) + '</g>')
    T.append('<g stroke-opacity=".24" stroke-width="1.1">' + ''.join(f'<path d="{d}"/>' for d in layers['mestras']) + '</g>')
    if sea:
        T.append(f'<path d="{sea}" fill="url(#mar)" stroke="none"/><path d="{poly(coast_pts, False)}" stroke-opacity=".38" stroke-width="1.2"/>')
    T.append('<g stroke-opacity=".30" stroke-width="1" fill="#dfbd4f" fill-opacity=".04">' + ''.join(f'<path d="{poly(g)}"/>' for g in water if inside(g, 50)) + '</g>')
    T.append('<g stroke-opacity=".22" stroke-width="1" stroke-dasharray="9 4">' + ''.join(f'<path d="{poly(g, False)}"/>' for g, kd in roads if kd == 'major' and inside(g, 50)) + '</g>')
    T.append('</g></svg>')
    open(out, 'w').write(''.join(T))
    print(out, 'textura', round(os.path.getsize(out) / 1024), 'KB')
    sys.exit()

# ---------- SVG ----------
S = []
S.append(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {WPX} {HPX}" width="{WPX}" height="{HPX}" fill="none">')
S.append(f'''<defs>
<pattern id="mar" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(-35)"><line x1="0" y1="0" x2="0" y2="7" stroke="{G}" stroke-opacity=".16" stroke-width="1"/></pattern>
<pattern id="areia" width="9" height="9" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r=".8" fill="{G}" fill-opacity=".30"/><circle cx="6.5" cy="6.5" r=".6" fill="{G}" fill-opacity=".22"/></pattern>
<clipPath id="moldura"><rect width="{WPX}" height="{HPX}"/></clipPath>
</defs><g clip-path="url(#moldura)">''')
# quadrícula
for kind, val, pts in grid:
    S.append(f'<path d="{poly(pts, False)}" stroke="{G}" stroke-opacity=".10" stroke-width=".8"/>')
# areia / dunas
for g in sand:
    if inside(g, 50): S.append(f'<path d="{poly(g)}" fill="url(#areia)"/>')
# curvas
S.append(f'<g stroke="{G}" stroke-opacity=".20" stroke-width="{.8*SW:.2f}">' + ''.join(f'<path d="{d}"/>' for d in layers['curvas']) + '</g>')
S.append(f'<g stroke="{G}" stroke-opacity="{.34 if SW==1 else .28}" stroke-width="{1.25*SW:.2f}">' + ''.join(f'<path d="{d}"/>' for d in layers['mestras']) + '</g>')
# mar por cima das curvas
if sea:
    S.append(f'<path d="{sea}" fill="#10130a"/><path d="{sea}" fill="url(#mar)"/>')
    S.append(f'<path d="{poly(coast_pts, False)}" stroke="{G}" stroke-opacity=".55" stroke-width="1.4"/>')
# rios
for g, nm in rivers:
    if inside(g, 50): S.append(f'<path d="{poly(g, False)}" stroke="{G}" stroke-opacity=".38" stroke-width="1" stroke-dasharray="7 3 1.5 3"/>')
# lagoas
for g in water:
    if inside(g, 50): S.append(f'<path d="{poly(g)}" fill="{G}" fill-opacity=".10" stroke="{G}" stroke-opacity=".55" stroke-width="1.1"/>')
# estradas
for g, kind in roads:
    if not inside(g, 50): continue
    if kind == 'major':
        S.append(f'<path d="{poly(g, False)}" stroke="{G}" stroke-opacity=".42" stroke-width="2.2"/><path d="{poly(g, False)}" stroke="#14180c" stroke-width="1"/>')
    else:
        S.append(f'<path d="{poly(g, False)}" stroke="{G}" stroke-opacity=".26" stroke-width=".9"/>')
for g in tracks:
    if inside(g, 50): S.append(f'<path d="{poly(g, False)}" stroke="{G}" stroke-opacity=".30" stroke-width=".9" stroke-dasharray="5 4"/>')
# cotas das mestras (com "corte" na curva feito pelo contorno da letra)
for x, y, ang, lev in layers['cotas']:
    S.append(f'<text x="{x:.1f}" y="{y:.1f}" transform="rotate({ang:.1f} {x:.1f} {y:.1f})" dy="3.5" text-anchor="middle" '
             f'font-family="Share Tech Mono" font-size="10" fill="{G}" fill-opacity=".55" stroke="#161a0d" stroke-width="4" paint-order="stroke">{lev}</text>')
S.append('</g>')
json.dump({'grid': [(kd, v, p[0], p[-1]) for kd, v, p in grid], 'names': [n for n in names if -60 <= n[2] <= WPX + 60 and -60 <= n[3] <= HPX + 60],
           'm_per_px': m_per_px, 'sea': bool(sea)}, open(out.replace('.svg', '.json'), 'w'), ensure_ascii=False, indent=1, default=float)
S.append('</svg>')
open(out, 'w').write('\n'.join(S))
print(out, 'curvas', len(layers['curvas']), 'mestras', len(layers['mestras']), 'cotas', len(layers['cotas']), 'm/px', round(m_per_px, 2))
