# Carta topográfica da AORE/RN

Este é o fundo de "carta topográfica" usado no site, no painel e nos wallpapers. É feito de curvas de nível com símbolos de convenção cartográfica: pontos cotados, cotas nas curvas mestras, vértice, RN, igreja, cemitério, pedreira, caixa d'água, casas e caminhos.

## Arquivos

| Arquivo | Para que serve |
|---|---|
| `curvas-de-nivel.svg` | Só as curvas de nível, sem símbolos. É a base de tudo. |
| `analisa.py` | Lê as curvas e grava `rings.json` (anéis, áreas, aninhamento). |
| `gera.py` | Gera `textura-topografica.svg`: curvas + símbolos, com a curva interrompida sob cada rótulo. |
| `wallpapers.mjs` | Gera os wallpapers em PNG (computador 3840×2160 e celular 1290×2796). Sem nomes nem marcas, para uso livre: só a carta, a seta do norte e a escala. |

## Como refazer

Rode os comandos dentro desta pasta:

```bash
python3 analisa.py
python3 gera.py
cp textura-topografica.svg ../../resources/images/
cp textura-topografica.svg ../../public/images/
cd ../.. && npm run build
```

Para mudar símbolos, posições ou cotas, edite `gera.py`. A faixa central da imagem (x entre 540 e 1060) fica sem símbolos, porque é ali que ficam os formulários de entrar e é a parte que aparece no celular.

### Wallpapers

`wallpapers.mjs` precisa do Playwright. Este projeto não tem o Playwright; o script o carrega de `/var/www/aorern/node_modules`. Se mudar de servidor, ajuste o `import` na primeira linha.

As fontes vêm de `node_modules/@fontsource`, então rode `npm install` antes. Os PNGs são gravados na pasta passada como argumento:

```bash
node wallpapers.mjs ../../public/images/wallpapers
```

Depois do script, refaça as prévias da página de identidade visual. São os arquivos `*-previa.webp`, com 1440 px de largura para o computador e 540 px para o celular. Os PNGs são servidos em cores completas, sem reduzir a paleta: com a paleta reduzida o dourado desbota.
