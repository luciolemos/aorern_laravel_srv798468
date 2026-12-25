# PDF da Canção da AORE/RN

`public/docs/hino-aorern.pdf` sai da view `resources/views/print/cancao-aorern.blade.php`, que lê a letra de
`config/institutional.php` (a mesma da página /institucional/cancao-aorern). Se a letra mudar, gere o PDF de novo.

O PDF é pensado para imprimir e fotocopiar: fundo branco, sem faixa escura, carta topográfica nem grade.
Cabeçalho só com texto (AORE/RN em Saira Stencil One, título, subtítulo e parâmetros musicais) e um filete
separando da letra; refrões com filete dourado à esquerda e texto em negrito, sem fundo. Não usa selo.

## Como gerar

1. Renderize a view para HTML: `php artisan tinker --execute='file_put_contents("/tmp/cancao.html", view("print.cancao-aorern")->render());'`
2. Abra esse HTML num navegador a partir do domínio do site (para o CSS e as fontes carregarem) e imprima em PDF,
   A4, com "gráficos de fundo" ligados. Com Playwright:
   `page.goto(site)`, `page.setContent(html)`, `page.emulateMedia({ media: 'print' })`,
   `page.pdf({ format: 'A4', printBackground: true, preferCSSPageSize: true })`.
3. Confira se coube em uma página e salve em `public/docs/hino-aorern.pdf`.

Observação: o CSS do site esconde `body > header` e `body > footer` na impressão; por isso a view usa `div`.
