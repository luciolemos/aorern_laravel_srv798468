# Imagem de compartilhamento (prévia de links)

`public/images/brand/aorern-compartilhamento-1200x630.jpg` é a imagem que aparece quando um link do site é
compartilhado (WhatsApp, Facebook, LinkedIn, X). Ela usa a identidade do site: AORE/RN em Saira Stencil One,
fundo oliva 950 com carta topográfica e grade tática, cantoneiras e filete dourados. Não usa medalhão nem
brasões oficiais.

Notícias com capa usam a própria capa; as demais páginas usam esta imagem.

## Como gerar de novo

`og.html` é a fonte. Ele usa o CSS do site para carregar as fontes e as texturas:

1. Confira em `public/build/manifest.json` o arquivo atual de `resources/css/app.css` e ajuste o `<link>` do `og.html`.
2. Abra o `og.html` num navegador a partir do domínio do site (para o CSS e as fontes carregarem), com a janela
   em 1200 × 630, e capture o elemento `.og` (por exemplo, com Playwright: `page.locator('.og').screenshot()`).
3. Salve como JPG (qualidade ~88) com o mesmo nome. Se mudar o nome, ajuste o layout do site
   (`resources/views/components/layouts/site.blade.php`).

O WhatsApp e o Facebook guardam a prévia por um tempo. Para forçar a atualização no Facebook, use o
Depurador de Compartilhamento (developers.facebook.com/tools/debug).
