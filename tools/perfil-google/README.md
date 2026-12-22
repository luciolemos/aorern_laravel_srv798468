# Capa do Perfil da Empresa no Google

`public/images/brand/google/aorern-capa-google-2048x1152.jpg` é a capa do perfil da AORE/RN no Google
(busca e Maps). Mesmo desenho da imagem de compartilhamento (`tools/imagem-compartilhamento/`), em
2048 × 1152, com tudo o que importa no miolo de 1536 × 1152: o Google corta a capa em 4:3 no Maps.

## Como gerar de novo

1. Confira em `public/build/manifest.json` o arquivo atual de `resources/css/app.css` e ajuste o `<link>` do `capa.html`.
2. Copie o `capa.html` para `public/` com um nome temporário e abra pelo endereço do desenvolvimento, com a
   janela em 2048 × 1152 (para o CSS e as fontes carregarem).
3. Capture o elemento `.capa` (Playwright: `page.locator('.capa').screenshot({ type: 'jpeg', quality: 88 })`),
   salve com o mesmo nome e apague a cópia temporária de `public/`.
