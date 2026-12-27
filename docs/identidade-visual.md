# Identidade visual da AORE/RN — "militar moderno"

Guia de referência para quem produz material da AORE/RN: site, painel, e-mails, cartazes, posts em redes sociais e apresentações. A ideia é que tudo pareça vir da mesma instituição: **sóbrio, militar e atual**.

> **Versão visual** (amostras de cor, fontes desenhadas e exemplos, com botão para salvar em PDF): `https://srv798468.hstgr.cloud/aorern-laravel/identidade-visual`, também no link "Identidade visual" do rodapé do site.

> **Princípio:** verde de campanha, dourado de insígnia, letras de estêncil e linhas retas. Pouco enfeite, nada de brilho ou degradê colorido.

---

## 1. Nome e marca

- **Sigla:** **AORE/RN**, sempre em maiúsculas, com barra e sem espaços.
- **Nome completo:** Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte.
- **Fundação:** 1993.

### Marca

A marca é o nome **"AORE/RN" em Saira Stencil One**, com o nome por extenso logo abaixo ("ASSOCIAÇÃO DOS OFICIAIS DA RESERVA DO EXÉRCITO" em Saira Condensed e "RIO GRANDE DO NORTE" em Share Tech Mono dourada), **sem ícone**. Desde 22/12/2026 é assim no site, no painel, nos e-mails e na assinatura de e-mail. O **ícone "A" com cantoneiras de mira** fica para onde o nome não cabe.

| Versão | Arquivo do kit | Uso |
|---|---|---|
| **Nome completo** (principal) | `01-marca-nominal/aorern-nome-completo-*` | Site, painel, e-mails, assinatura de e-mail, documentos, posts |
| Só a sigla | `01-marca-nominal/aorern-nome-*` | Espaços pequenos, ou quando o nome por extenso já aparece perto |
| Com o ícone, lado a lado | `02-horizontal/` | Faixas, banners e impressos vistos de longe |
| Com o ícone, empilhada | `03-empilhado/` | Cartazes, camisetas, espaços quadrados |
| Ícone | `04-icone/` | Só onde o nome não cabe: aba do navegador, celular, foto de perfil |

| Fundo escuro (verde) | Fundo claro (branco ou areia) | Uma cor |
|---|---|---|
| **Negativo**: nome em branco | **Positivo**: nome em verde-oliva 950 | Preto ou branco, para carimbo, gravação e bordado |

Deixe em volta da marca uma margem livre de pelo menos a altura das letras de "AORE/RN". Use sempre os arquivos do kit, sem redesenhar, esticar, girar ou trocar as cores.

### Ícone do site (favicon)

Na aba do navegador, nos favoritos e na tela inicial do celular, a AORE/RN aparece como um **"A" em Saira Stencil One, dourado-claro (`#ECD486`), num quadrado verde-oliva 950, com as quatro cantoneiras de mira em dourado (`#C9A227`)**.

- Arquivo-mestre: `public/images/brand/aorern-icone.svg` (o "A" está em contorno, sem depender da fonte). Para 16, 32 e 48 px há uma versão com traço mais grosso e "A" um pouco maior, para continuar legível.
- Arquivos: `favicon.ico` (16, 32 e 48 px), `favicon.svg`, `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png` (180 px), `android-chrome-192x192.png` e `-512x512.png`. O painel usa o mesmo ícone.
- Ao trocar o ícone, aumente o `?v=` nos links do `<head>` (layout do site e painel), senão os navegadores continuam mostrando o antigo.

### Onde cada versão aparece no site

- **Cabeçalho:** a marca principal (AORE/RN + nome por extenso + RIO GRANDE DO NORTE, sem ícone) no celular, no tablet e no computador a partir de 1280 px. Entre 1024 e 1279 px, onde o menu ocupa a largura toda, fica só "AORE/RN" em estêncil.
- **Rodapé:** a mesma marca, maior.
- **Painel:** AORE/RN + nome por extenso + "Painel administrativo", sem ícone, no menu e na tela de entrada.
- **E-mails automáticos:** a marca principal em positivo, em PNG (`public/images/brand/email/aorern-email-cabecalho-nominal.png`).
- **Ícone:** só na aba do navegador, nos favoritos, na tela do celular e na foto de perfil das redes.
- No site e no painel a marca é montada em HTML (componente `<x-brand-lockup>` e `resources/views/filament/brand.blade.php`), com texto de verdade, para ficar nítida nos tamanhos pequenos. O desenho é o mesmo do arquivo `01-marca-nominal/aorern-nome-completo-negativo.svg` do kit.

### Kit de marca (para baixar)

Em **/identidade-visual → Arquivos → Kit de marca** há um ZIP (`public/images/brand/aorern-kit-de-marca.zip`, 2,7 MB, versão 2) para gráficas, parceiros e redes sociais:

| Pasta | Conteúdo |
|---|---|
| `01-marca-nominal` | A marca sem ícone: **nome completo** (AORE/RN + nome por extenso + RIO GRANDE DO NORTE, a principal) e só "AORE/RN" |
| `02-horizontal` | Ícone + nome lado a lado; a versão **completo** traz o nome por extenso e "RIO GRANDE DO NORTE" |
| `03-empilhado` | Ícone sobre o nome, com e sem nome por extenso |
| `04-icone` | O "A" com cantoneiras, de 64 a 1024 px, e versões preta e branca |
| `05-redes-sociais` | Fotos de perfil 400 e 1080 px (cabem no recorte redondo) e capas: Facebook 1640×624, X 1500×500, LinkedIn 1584×396, YouTube 2560×1440, além da prévia de links 1200×630 |

- Cada marca vem em **positivo** (fundo claro), **negativo** (fundo escuro), **preto** e **branco** (uma cor só, para carimbo, gravação e bordado).
- **SVG** com o texto já em curvas, sem precisar instalar fontes, e **PNG transparente** em três larguras (positivo e negativo) ou uma (preto e branco).
- O `LEIA-ME.txt` do kit diz qual versão usar, as cores, as fontes e o que não fazer.
- Os SVG também ficam soltos em `public/images/brand/kit/`, usados nas prévias da página.
- **Foto de perfil recomendada:** `aorern-avatar-monograma-1080px.png`. A versão com o nome fica ilegível nas listas de conversa.

### Outros símbolos

A página "Selo institucional" está fora do ar (o endereço leva a /identidade-visual); o texto dela continua em `config/institutional.php` com `'hidden' => true`.

O **distintivo do NPOR** pertence ao NPOR, não à AORE/RN. Use-o só em conteúdos sobre o NPOR, como a página "História do NPOR".

---

## 2. Cores

### Verde-oliva (cor principal)

| Nome | Hex | Uso |
|---|---|---|
| Oliva 950 | `#14180C` | Cabeçalho, rodapé, fundos escuros, títulos sobre fundo claro |
| Oliva 900 | `#262E17` | Topo das páginas, faixa do e-mail, menu do painel |
| Oliva 800 | `#343F1E` | Quadrados dos ícones |
| Oliva 700 | `#435325` | **Botões principais** |
| Oliva 600 | `#556B2F` | Cor de destaque do painel |
| Oliva 500 | `#6A7A3B` | **Cantoneiras dos cartões**, textos de apoio |

### Dourado (destaque, com moderação)

| Nome | Hex | Uso |
|---|---|---|
| Ouro 300 | `#ECD486` | Textos de apoio sobre fundo escuro |
| Ouro 400 | `#DFBD4F` | Destaques sobre fundo escuro (ex.: "do Exército" no título) |
| Ouro 500 | `#C9A227` | Botão "Filie-se", filetes, cantoneiras das molduras escuras |

### Areia (fundos e bordas)

| Nome | Hex | Uso |
|---|---|---|
| Areia 50 | `#F8F6EF` | **Fundo geral** do site e do e-mail (no lugar do branco puro) |
| Areia 200 | `#E2DAC2` | Bordas finas dos cartões |
| Areia 300 | `#CFC29C` | Textos secundários sobre fundo escuro |

### Proporção sugerida

**60 %** areia ou branco · **30 %** verde-oliva · **10 %** dourado.
O dourado é como a insígnia na farda: **pouco e no lugar certo**.

### Evite

- Verde-limão, verde-bandeira saturado ou verde "neon".
- Dourado em grandes áreas ou em texto corrido longo.
- Texto dourado sobre fundo claro (pouco contraste).
- Preto puro (`#000`). Use o oliva 950.

---

## 3. Tipografia

Todas as fontes são livres (licença Open Font License) e estão incluídas no próprio site.

| Fonte | Papel | Onde usar |
|---|---|---|
| **Saira Stencil One** | Impacto | Marca "AORE/RN", títulos grandes de página, chamadas de cartaz. **Sempre em maiúsculas.** |
| **Saira Condensed** (600 e 700) | Comando | Menu, botões, títulos de seção e de cartão, rótulos de formulário. **Maiúsculas com espaçamento entre letras.** |
| **Saira** | Leitura | Texto corrido, parágrafos, descrições. Normal, sem maiúsculas. |
| **Share Tech Mono** | Código | Etiquetas de seção, datas, matrículas, coordenadas, rodapé. Maiúsculas e espaçada. |

### Exemplos de aplicação

- Título de página: **OFICIAIS DA RESERVA** (Stencil)
- Título de seção: **CAMARADAGEM** (Condensed 700, espaçamento largo)
- Etiqueta de seção: `// 01 · COMUNICAÇÃO` (Mono, dourado)
- Dado técnico: `MATRÍCULA 2008-15` · `05°47'S 035°12'W` (Mono)

### Regras

- No máximo **duas fontes** no mesmo bloco de texto.
- **Nunca** use Stencil em texto corrido: cansa a leitura.
- **Nomes de pessoas em maiúsculas**, como nos documentos militares: posto abreviado e nome de guerra, por exemplo **Cap L. LEMOS**; nome completo **JOÃO DA SILVA D'ÁVILA**. O site e o painel já gravam assim os campos de nome completo, nome da mãe, nome do pai e nome de guerra.
- Para programas sem essas fontes (Word, PowerPoint), use as alternativas: **Arial Narrow** para Condensed, **Arial** para Saira e **Courier New** para Mono. Para o Stencil, instale a fonte gratuita do Google Fonts.

---

## 4. Elementos gráficos

### Cantoneiras

São a "assinatura" visual. Há **dois estilos**, cada um com seu lugar:

| Estilo | Onde | Como é |
|---|---|---|
| **Cartão claro** | Cartões brancos: pilares, atalhos, formulários, logins do site e do painel | Cantoneira **verde-oliva 500**, **dentro** do cartão, com 12 px de comprimento e 2 px de espessura; borda areia 200 fina; cantos retos |
| **Moldura escura** | Destaques sobre fundo verde (ex.: ficha de identificação na página inicial) | Cantoneira **dourada** maior, **para fora** da moldura |

### Filete dourado com losango

Linha dourada curta terminada em losango, logo abaixo de títulos grandes. Marca o fim do título e o início do texto.

### Numeração de seções

Etiquetas no formato `// 01 · NOME DA SEÇÃO`, em fonte mono dourada. Dão o tom de "relatório" ou "ordem de operações".

### Carta topográfica e grade tática

- **Textura de fundo** (`textura-topografica.svg`): a **Carta de Muriú**, o litoral de Muriú, em Ceará-Mirim/RN, desenhado a partir de dados abertos (relevo SRTM e OpenStreetMap). Só traços dourados bem suaves sobre o verde escuro: curvas de nível reais (mais fortes a cada 20 m), lagoas, litoral com o mar hachurado e as estradas principais tracejadas. Sem nomes nem rótulos, para não disputar com os títulos. Aparece no topo das páginas, no rodapé, nas telas de login, na carteirinha e nas capas impressas; como não tem preenchimento escuro, funciona também sobre fundo branco.
- **Wallpapers** para computador e celular, para baixar na página de identidade visual: a mesma carta, completa, com quadrícula UTM de 1 km, coordenadas, escala e só nomes geográficos (localidades, lagoas, oceano).
- **Regras da carta:** não leva a marca nem limites ou nomes de áreas militares, e não copia cartas oficiais (BDGEx/DSG). O crédito "© colaboradores do OpenStreetMap" é obrigatório e aparece nos wallpapers e na página de identidade visual.
- **Grade tática:** linhas finas a cada 48 px, quase invisíveis.
- Nunca sobre fundo claro nem atrás de texto longo.

### Toques militares

- **Data-hora-grupo (DTG):** os cards da lista de notícias mostram a data também no formato militar, por exemplo `171430P DEZ 26` (dia, hora e minuto, fuso P de Natal, mês e ano), em fonte mono. Componente `<x-dtg :at="..."/>`. Na página da notícia, o cabeçalho traz só "Publicada em 17 de dezembro de 2026, às 14h30", para não repetir a mesma data em dois formatos.
- **Cantoneiras que travam no alvo:** nos cartões clicáveis, ao passar o mouse, as cantoneiras avançam para dentro e ficam douradas, como um retículo travando.
- **Ícones de mira e mapa** nos botões principais do início: "Quero me filiar" e "Conheça a associação".
- **Insígnias de posto na Diretoria:** ao lado da foto de cada membro, a platina do posto, do Aspirante ao Coronel, na disposição oficial do Exército: estrelas com o Cruzeiro do Sul, e estrelas compostas (com resplendor dourado) para os oficiais superiores. Generais e praças não têm platina. Componente `<x-insignia :rank="..."/>`.
- **Datas militares:** no início, as quatro próximas datas comemorativas (Dia do Exército, dias das Armas e Serviços com seus patronos, Soldado, Reservista e datas cívicas como a Proclamação da República), com o dia em stencil e a contagem regressiva `D-123`; no próprio dia aparece "HOJE" em dourado.
- **Teletipo (efeito de digitação):** no computador, a ficha de identificação do início se preenche letra a letra, com cursor dourado (`data-typewriter`, `.tw-*` em `app.css`). Só num destaque curto, no máximo um por página; uma vez por visita, em até 4 segundos, e o clique completa na hora. Nunca em textos longos, títulos de seção ou conteúdo que precisa ser lido logo. O texto real fica na página desde o início (Google e leitores de tela) e, com "reduzir animações", aparece pronto.
- **PCot 62 com pulso de radar:** na carta da página inicial (só no computador), o ponto cotado 62, que lembra a cota do exercício de defensiva anual do NPOR, com três anéis dourados finos se abrindo devagar a partir dele. Começa depois que a ficha termina de se digitar; com "reduzir animações", ficam só o ponto e a cota. O símbolo está sobre um topo real de cerca de 61 m da Carta de Muriú (relevo SRTM, em -5.5576, -35.2723), escolhido por cair entre o título e a ficha; não é a posição exata do exercício. A carta da hero é alinhada pelo ponto (`background-position: 52.1% 30.4%`), para o símbolo ficar sobre o morro em qualquer tela.
- **Página 404 tática:** "Fora da área de operações", com a carta de fundo e o botão "Retornar à base".

### Cantos

**Retos** ou quase retos (2 px). Nada de cantos muito arredondados ou "pílulas".

### Ícones

Traço fino, monocromáticos (conjunto Heroicons "outline"). Em **dourado dentro de um quadrado verde-oliva 800**.

---

## 5. Fotografia e ilustração

### Fotos de tropa

- Devem mostrar o **Exército Brasileiro**: camuflado, armamento e bandeira nacionais. **Não use** fotos genéricas de bancos de imagem com tropas estrangeiras.
- Prefira cenas de **campo, instrução e formação**, sem rostos muito em destaque.
- **Tratamento:** leve sépia, um pouco menos de saturação e mais contraste, para conversar com o verde-oliva.

### Licenças: use só imagens com permissão

| Fonte | Licença | Crédito |
|---|---|---|
| Fotos dos próprios associados e eventos da AORE/RN | Da associação | "Foto: AORE/RN" |
| DECEx / Exército no Wikimedia Commons (licença CC0) | Domínio público | Opcional, recomendado: "Foto: DECEx · Exército Brasileiro" |
| Perfil oficial do Exército no Flickr (licença CC BY 2.0) | Livre **com crédito** | **Obrigatório:** "Foto: Exército Brasileiro · CC BY 2.0" |
| Qualquer outra | Verificar foto a foto | Na dúvida, **não use** |

A página de identidade visual mostra só essas regras, sem fotos de exemplo, para ficar leve. As fotos de tropa que ficavam guardadas no site e não eram usadas foram retiradas em 25/12/2026 (continuam no histórico do Git).

### Fotos de pessoas

Retrato de associado: **quadrado**, rosto centralizado, fundo neutro e boa luz. O mesmo retrato aparece na **carteirinha** e no **carômetro** da área do associado; no carômetro ele é recortado na vertical (4:5) pelo centro, por isso o rosto centralizado importa ainda mais.

**In memoriam.** No carômetro, o associado falecido aparece com a foto em **preto e branco** e uma tarja quase preta (`stone-950` do Tailwind, 85% de opacidade) com "IN MEMORIAM" em Share Tech Mono, cor areia, no canto superior esquerdo, onde os demais têm o número de aluno. É o **único** uso de preto e branco em retratos: reserve-o a essa homenagem. Sem fita de luto, cruz, flores ou outros símbolos; a sobriedade é a homenagem.

---

## 6. Tom de voz

- **Direto e respeitoso**, como uma boa comunicação militar: frases curtas, voz ativa.
- Trate o leitor por **"você"**. Em comunicações formais, use "o(a) associado(a)".
- Use os **postos e graduações** por extenso ou na forma abreviada oficial (Asp Of, 2º Ten, Cap…).
- **Evite** jargão excessivo, exclamações em série e letras maiúsculas para "gritar". Nomes de pessoas em maiúsculas não são grito: são o padrão militar (veja Tipografia).
- Lemas e chamadas curtas combinam com a identidade: "Prontos para servir", "Apresente-se".

---

## 7. Aplicações

### Site

Fundo areia, cabeçalho e rodapé verde-oliva 950 com filete dourado, títulos em Stencil e cartões com cantoneiras.

### Painel administrativo

Mesma paleta: barra superior e menu lateral em verde escuro, item ativo em dourado, títulos em Condensed maiúsculo e cartões com cantoneiras.

### Prévia de links (compartilhamento)

Imagem de 1200 × 630 px (`public/images/brand/aorern-compartilhamento-1200x630.jpg`): fundo verde-oliva 950 com carta topográfica, grade tática e brilho dourado ao centro; cantoneiras douradas; "// NATAL · RIO GRANDE DO NORTE" (mono, dourado), **AORE/RN** em Stencil branco, filete dourado com losango, "ASSOCIAÇÃO DOS OFICIAIS DA RESERVA DO EXÉRCITO" (Condensed, areia) e, no rodapé, "DESDE 1993" e as coordenadas de Natal. Notícias com capa usam a própria capa. A fonte para gerar de novo está em `tools/imagem-compartilhamento/`.

### Carteirinha digital

Formato de cartão de crédito (85,6 × 54 mm). **Frente** em verde-oliva 950 com a carta topográfica e a grade tática: no topo, centralizado, "ASSOCIAÇÃO DOS OFICIAIS DA RESERVA DO EXÉRCITO" (Condensed, branco) e "RIO GRANDE DO NORTE" (mono, dourado); logo abaixo, foto, chip dourado decorativo à direita, matrícula em mono espaçada, nome completo em branco e categoria num selo dourado; no canto inferior direito, o número da carteirinha ("Nº 000002-AORE/RN", mono pequeno) sobre "Válida até MM/AA". **Verso** em areia, com tarja escura, turma do NPOR, datas, número da carteirinha, QR code e o aviso de que não substitui documento oficial. Nunca com brasões oficiais. Há um contorno do Rio Grande do Norte pronto para uso futuro (`<x-contorno-rn/>`, malha do IBGE, com um ponto em Natal), fora da carteirinha por enquanto. Os dados exibidos e o motivo de cada um estão no manual do administrador (5.6).

### E-mails

- Cabeçalho sobre o fundo areia, com a **marca principal em positivo** (sem ícone, PNG `aorern-email-cabecalho-nominal.png`) à esquerda e filete dourado embaixo. Os PNG antigos, com o ícone, ficam no servidor porque e-mails já enviados ainda os usam.
- Corpo em cartão branco sobre fundo areia. Títulos em Condensed maiúsculo com sublinhado dourado. Botões verde-oliva em maiúsculas.
- Rodapé em fonte mono.

> Alguns programas de e-mail, como o **Gmail**, não carregam fontes da internet. Neles o e-mail aparece com fontes parecidas (Arial Narrow ou Arial), mantendo cores e estrutura. O Apple Mail, o iPhone e o Thunderbird mostram as fontes originais.

### Assinatura de e-mail

Em **/identidade-visual → Arquivos → Assinatura de e-mail** há um gerador: a pessoa preenche nome, cargo, celular (opcional) e e-mail, confere a prévia e clica em **Copiar assinatura** para colar no Gmail (Configurações → Ver todas as configurações → Geral → Assinatura).

- Estrutura: **nome** em negrito, cargo em verde-oliva 700, filete dourado, a **marca principal em positivo** (PNG de 200 × 61 px, com link para o site) e, em cinza, celular, e-mail, site e Instagram da AORE/RN.
- Arial em tudo: programas de e-mail não carregam as fontes da identidade. Estilos em linha, numa tabela, que é o que o Gmail aceita.
- Nada do que se digita sai do navegador; o gerador fica em `resources/views/site/_email-signature.blade.php` e `resources/js/app.js` (`data-signature`).

### Perfil da Empresa no Google

Em **/identidade-visual → Arquivos → Perfil da Empresa no Google** ficam a capa, o logo e os textos prontos, com botão **Copiar**. Roteiro completo: `docs/perfil-google.md`.

- **Capa** `public/images/brand/google/aorern-capa-google-2048x1152.jpg` (16:9): mesmo desenho da imagem de compartilhamento, com tudo no miolo de 1536 × 1152, porque o Google corta a capa em 4:3 no Maps. Fonte: `tools/perfil-google/capa.html`.
- **Logo:** a foto de perfil com o ícone (`05-redes-sociais/aorern-avatar-monograma-1080px.png`): o Google recorta em círculo.
- **Fotos:** reais, de encontros e solenidades (da Galeria), com as mesmas regras de "Fotos de pessoas".

### Redes sociais e cartazes

- Fundo verde-oliva 950 ou 900, com curvas de nível suaves.
- Título em Stencil branco, com uma palavra-chave em dourado.
- Etiqueta mono no alto (ex.: `// EVENTO · 12 OUT 2026`).
- Marca "AORE/RN" em Stencil no canto inferior.

---

## 8. Arquivos de referência no projeto

| Item | Arquivo |
|---|---|
| Cores, fontes e componentes do site | `resources/css/app.css` |
| Tema do painel | `resources/css/filament/admin/theme.css` |
| Tema dos e-mails | `resources/views/vendor/mail/html/themes/aorern.css` |
| Textura topográfica | `resources/images/textura-topografica.svg` |
| Gerador da textura e dos wallpapers (Carta de Muriú) | `tools/carta-topografica/muriu/` |
| Wallpapers | `public/images/wallpapers/` |
| Capa do Perfil do Google (fonte e JPG) | `tools/perfil-google/capa.html`, `public/images/brand/google/` |
| Datas militares do início | `config/military_dates.php` |
| Insígnias de posto, DTG e mira | `resources/views/components/insignia.blade.php`, `dtg.blade.php`, `icon/mira.blade.php` |
| Fontes para e-mail | `public/fonts/email/` |
| Brasão, medalhão, timbre e manual antigo (fora de uso; guardados) | `public/images/brand/` |
