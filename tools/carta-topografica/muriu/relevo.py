import math, os, urllib.request, numpy as np
from PIL import Image
Z=14
os.makedirs("tiles", exist_ok=True)
def tile(lon,lat,z=Z):
    n=2**z; x=(lon+180)/360*n
    y=(1-math.log(math.tan(math.radians(lat))+1/math.cos(math.radians(lat)))/math.pi)/2*n
    return x,y
W_,E_,S_,N_=-35.40,-35.19,-5.68,-5.46
x0,y0=tile(W_,N_); x1,y1=tile(E_,S_)
tx=range(int(x0),int(x1)+1); ty=range(int(y0),int(y1)+1)
print(len(tx)*len(ty),'tiles')
rows=[]
for y in ty:
    row=[]
    for x in tx:
        f=f'tiles/{Z}_{x}_{y}.png'
        if not os.path.exists(f):
            req=urllib.request.Request(f'https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{Z}/{x}/{y}.png',headers={'User-Agent':'carta/1.0'})
            open(f,'wb').write(urllib.request.urlopen(req,timeout=30).read())
        a=np.asarray(Image.open(f).convert('RGB')).astype(np.float64)
        row.append(a[:,:,0]*256+a[:,:,1]+a[:,:,2]/256-32768)
    rows.append(np.hstack(row))
dem=np.vstack(rows)
np.save('dem.npy',dem)
np.save('dem_meta.npy',np.array([Z,int(x0),int(y0)]))
print(dem.shape, dem.min(), dem.max())
