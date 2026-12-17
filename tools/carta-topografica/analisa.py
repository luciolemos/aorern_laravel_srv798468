import re, json
s=open('curvas-de-nivel.svg').read()
rings=[]
for d,w in re.findall(r'<path d="([^"]+)" stroke-width="([^"]+)"',s):
    for sub in d.split('M')[1:]:
        rings.append({'pts':[tuple(map(float,p.split(','))) for p in re.findall(r'[-\d.]+,[-\d.]+',sub)],'w':w})
def area(p): return abs(sum(p[i][0]*p[i-1][1]-p[i-1][0]*p[i][1] for i in range(len(p))))/2
def inside(pt,poly):
    x,y=pt;c=False
    for i in range(len(poly)):
        x1,y1=poly[i-1];x2,y2=poly[i]
        if (y1>y)!=(y2>y) and x<(x2-x1)*(y-y1)/(y2-y1)+x1: c=not c
    return c
for i,r in enumerate(rings):
    p=r['pts']; r['area']=area(p)
for i,r in enumerate(rings):
    r['parents']=[j for j,o in enumerate(rings) if j!=i and o['area']>r['area'] and inside(r['pts'][0],o['pts'])]
    r['kids']=[j for j,o in enumerate(rings) if j!=i and o['area']<r['area'] and inside(o['pts'][0],r['pts'])]
    xs=[q[0] for q in r['pts']];ys=[q[1] for q in r['pts']]
    r['bbox']=[min(xs),min(ys),max(xs),max(ys)]
    print(i,r['w'],'area',int(r['area']),'depth',len(r['parents']),'kids',len(r['kids']),'bbox',[int(v) for v in r['bbox']])
json.dump(rings,open('rings.json','w'))
