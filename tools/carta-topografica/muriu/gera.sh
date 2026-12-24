#!/bin/sh
# Refaz a textura de fundo e os wallpapers da Carta de Muriú. Rode dentro desta pasta: sh gera.sh (depois: npm run build)
set -e
[ -f osm.json ] || curl -s --data-urlencode data@osm.overpass https://overpass-api.de/api/interpreter -o osm.json
[ -f dem.npy ] || python3 relevo.py
python3 carta.py desk.svg -35.338 -35.212 -5.5715 1920 1080
INT=10 SW=.8 python3 carta.py cel.svg -35.296 -35.218 -5.565 430 932
TEXTURA=1 python3 carta.py textura-topografica.svg -35.338 -35.212 -5.5715 1600 900
cp textura-topografica.svg ../../../resources/images/
cp textura-topografica.svg ../../../public/images/
OUT=../../../public/images/wallpapers
node wallpapers.mjs . carta-topografica-computador-4k desk.svg desk.json 1920 1080 2 0
AJUSTE='{"Pitangui":[-48,-34],"Lagoa do Coração":[34,0]}' node wallpapers.mjs . carta-topografica-celular cel.svg cel.json 430 932 3 1
for f in carta-topografica-computador-4k carta-topografica-celular; do
  convert $f.png -strip -define png:compression-level=9 -define png:compression-strategy=1 $OUT/$f.png
done
convert $OUT/carta-topografica-computador-4k.png -resize 1440x -quality 82 $OUT/carta-topografica-computador-4k-previa.webp
convert $OUT/carta-topografica-celular.png -resize 540x -quality 82 $OUT/carta-topografica-celular-previa.webp
