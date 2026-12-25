# Carta topográfica da AORE/RN: Carta de Muriú

A "carta topográfica" do site é o litoral de Muriú, em Ceará-Mirim/RN, desenhado a partir de dados abertos: relevo SRTM e OpenStreetMap. Dela saem dois produtos:

- **Textura de fundo** (`textura-topografica.svg`, 1600 × 900): só traços dourados translúcidos, sem nomes. Usada pela classe `bg-topo` (topo das páginas, rodapé, login, carteirinha, capas impressas) e pelas telas simples do painel.
- **Wallpapers** (computador 3840 × 2160 e celular 1290 × 2796): a carta completa, com nomes geográficos, quadrícula UTM de 1 km, coordenadas, escala e créditos.

## Arquivos (pasta `muriu/`)

| Arquivo | Para que serve |
|---|---|
| `osm.overpass` | Consulta ao OpenStreetMap: lagoas, litoral, praias, estradas, rios e nomes de lugares. |
| `relevo.py` | Baixa o relevo SRTM em blocos Terrarium (AWS, nível 14) e grava `dem.npy`. |
| `carta.py` | Desenha a carta em SVG: curvas de nível (marching squares sobre o relevo suavizado), mar, lagoas, estradas e quadrícula UTM. Com `TEXTURA=1`, grava a versão compacta da textura. |
| `wallpapers.mjs` | Põe nomes, coordenadas, seta do norte, escala e créditos, e fotografa os wallpapers em PNG. |
| `gera.sh` | Faz tudo: copia a textura para `resources/images/` e `public/images/` e grava os PNGs e as prévias em `public/images/wallpapers/`. |

## Como refazer

```bash
cd muriu && sh gera.sh
cd ../../.. && npm run build && php artisan view:clear
```

Precisa de Python 3 com numpy e Pillow, do ImageMagick, de `npm install` (fontes de `node_modules/@fontsource`) e do Playwright, que vem de `/var/www/aorern/node_modules` (ajuste o `import` em `wallpapers.mjs` se mudar de servidor). Os dados baixados (`osm.json`, `dem.npy`, `tiles/`) e os arquivos intermediários ficam fora do Git; apague `osm.json` e `dem.npy` para baixar de novo.

## Regras

- Só nomes geográficos (localidades, lagoas, oceano). Sem limites nem nomes de áreas militares e sem copiar cartas oficiais (BDGEx/DSG): tudo é redesenhado dos dados abertos.
- O crédito "© colaboradores do OpenStreetMap" é exigido pela licença (ODbL). Vai nos wallpapers e na página de identidade visual.
- A textura não tem preenchimentos escuros, porque também é usada sobre fundo branco (capa do estatuto e da canção).
- Os nomes mostrados nos wallpapers estão em `ESTILO`, no `wallpapers.mjs`; os recortes (longitudes e latitude central), no `gera.sh`.
- Ao trocar os wallpapers, aumente o `?v=` dos endereços deles em `resources/views/site/brand.blade.php`: o servidor manda os navegadores guardarem as imagens por 7 dias.
- Os PNGs são servidos em cores completas, sem reduzir a paleta: com a paleta reduzida o dourado desbota.
