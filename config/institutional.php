<?php

/*
 * Páginas de /institucional/{página}: textos trazidos do portal antigo.
 * Cada página: title, menu (rótulo curto do menu), badge, tagline, lead e blocos opcionais (hero_highlights, sections,
 * value_cards (title, description, icon opcional), timeline, spotlight, media, lyrics, audio_url, links, resources).
 * Endereços sem http são relativos ao site (url()).
 * 'hidden' => true tira a página do ar (o endereço redireciona para /identidade-visual)
 * sem apagar o texto, para reativar depois.
 * 'route' => nome de uma rota: a página continua no menu, mas os links levam a essa rota e o
 * endereço /institucional/{página} redireciona para ela (o texto ainda serve ao assistente virtual).
 */

return [
    'missao' => [
        'menu' => 'Missão',
        'title' => 'Missão Institucional',
        'badge' => 'Missão',
        'tagline' => 'Congregar, representar e preservar os valores dos oficiais da reserva.',
        'lead' => 'A missão da AORE/RN é congregar os Oficiais da Reserva do Exército no Rio Grande do Norte, fortalecer a camaradagem e o espírito de corpo, preservar tradições e símbolos militares e promover a valorização institucional, cívica e social dos oficiais R/2.',
        'hero_highlights' => [
            [
                'value' => 'R/2',
                'label' => 'Oficiais da reserva',
            ],
            [
                'value' => 'RN',
                'label' => 'Atuação estadual',
            ],
            [
                'value' => 'Cívico-militar',
                'label' => 'Vínculo permanente',
            ],
        ],
        'sections' => [
            [
                'title' => 'Diretrizes que nos guiam',
                'description' => 'A missão institucional da AORE/RN se apoia em princípios de unidade, representação e continuidade histórica.',
                'items' => [
                    'Congregar oficiais da reserva formados pelo NPOR do 16º BI Mtz em ambiente de camaradagem e respeito mútuo.',
                    'Preservar valores, tradições, símbolos e referências do Exército Brasileiro no âmbito associativo estadual.',
                    'Fortalecer a identidade institucional dos oficiais R/2 e seu vínculo permanente com a Pátria.',
                ],
            ],
            [
                'title' => 'Atuação associativa permanente',
                'description' => 'A associação mantém agenda contínua de integração, memória e representação institucional.',
                'items' => [
                    'Promoção de encontros, solenidades, homenagens e eventos voltados à reserva.',
                    'Apoio à valorização institucional dos oficiais e à defesa de seus interesses legítimos.',
                    'Produção e organização de conteúdos oficiais que reforçam a memória associativa da entidade.',
                ],
            ],
            [
                'title' => 'Relação com a sociedade e instituições',
                'description' => 'A AORE/RN também projeta sua presença no ambiente cívico e institucional potiguar.',
                'items' => [
                    'Integração com organizações militares, entidades parceiras e órgãos públicos quando pertinente.',
                    'Participação em atos cívicos, comemorações militares e agendas de representação institucional.',
                    'Estímulo à participação responsável dos oficiais da reserva na vida social, cívica e comunitária.',
                ],
            ],
        ],
        'spotlight' => [
            'title' => 'Síntese da missão associativa',
            'description' => 'A AORE/RN existe para unir a reserva, preservar a tradição militar e manter viva a contribuição institucional dos oficiais R/2 no Rio Grande do Norte.',
            'chips' => [
                'Congregação',
                'Memória institucional',
                'Representação associativa',
            ],
        ],
        'resources' => [
            [
                'label' => 'Conhecer a AORE/RN',
                'type' => 'Página institucional',
                'url' => 'sobre',
                'external' => false,
            ],
            [
                'label' => 'Falar com a associação',
                'type' => 'Formulário',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'AORE/RN',
    ],
    'valores' => [
        'menu' => 'Valores',
        'title' => 'Valores Institucionais',
        'badge' => 'Valores',
        'tagline' => 'Princípios que sustentam a vida associativa e a conduta dos oficiais da reserva.',
        'lead' => 'Os valores da AORE/RN orientam sua cultura institucional, sua forma de representação e o modo como a associação preserva a honra, a disciplina e o compromisso cívico dos oficiais da reserva.',
        'hero_highlights' => [
            [
                'value' => '06',
                'label' => 'Valores centrais',
            ],
            [
                'value' => 'Associativo',
                'label' => 'Compromisso institucional',
            ],
            [
                'value' => 'Permanente',
                'label' => 'Vínculo com a reserva',
            ],
        ],
        'sections' => [
            [
                'title' => 'Honra e lealdade',
                'description' => 'A atuação associativa se fundamenta no respeito à palavra empenhada, à tradição e ao espírito militar.',
                'items' => [
                    'Fidelidade aos valores do Exército Brasileiro e à dignidade da oficialidade.',
                    'Preservação da honra pessoal e institucional em todas as manifestações da associação.',
                    'Postura leal nas relações entre associados, parceiros e instituições.',
                ],
            ],
            [
                'title' => 'Disciplina e responsabilidade',
                'description' => 'A associação valoriza organização, respeito às normas internas e responsabilidade na vida pública e associativa.',
                'items' => [
                    'Compromisso com ordem, sobriedade e coerência institucional.',
                    'Condução responsável de atos, comunicações e representações oficiais.',
                    'Respeito aos deveres morais e cívicos inerentes ao oficial da reserva.',
                ],
            ],
        ],
        'value_cards' => [
            [
                'title' => 'Honra',
                'icon' => 'heroicon-o-shield-check',
                'description' => 'Agir com dignidade e retidão na vida associativa e pública.',
            ],
            [
                'title' => 'Disciplina',
                'icon' => 'heroicon-o-clipboard-document-check',
                'description' => 'Respeitar normas, hierarquia moral e compromissos institucionais.',
            ],
            [
                'title' => 'Lealdade',
                'icon' => 'heroicon-o-hand-raised',
                'description' => 'Ser fiel à Pátria, à tradição militar e à própria associação.',
            ],
            [
                'title' => 'Camaradagem',
                'icon' => 'heroicon-o-user-group',
                'description' => 'Fortalecer vínculos de respeito, solidariedade e espírito de corpo.',
            ],
            [
                'title' => 'Patriotismo',
                'icon' => 'heroicon-o-flag',
                'description' => 'Manter vivo o compromisso cívico com o Brasil e seus valores permanentes.',
            ],
            [
                'title' => 'Responsabilidade social',
                'icon' => 'heroicon-o-globe-americas',
                'description' => 'Estimular participação consciente e contribuição positiva à sociedade.',
            ],
        ],
        'resources' => [
            [
                'label' => 'Conhecer a base institucional',
                'type' => 'Página',
                'url' => 'sobre',
                'external' => false,
            ],
            [
                'label' => 'Entrar em contato',
                'type' => 'Canal institucional',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'AORE/RN',
    ],
    'visao' => [
        'menu' => 'Visão de futuro',
        'title' => 'Visão de Futuro',
        'badge' => 'Planejamento 2030',
        'tagline' => 'Consolidar a AORE/RN como referência associativa da reserva no Rio Grande do Norte.',
        'lead' => 'A visão de futuro da AORE/RN aponta para o fortalecimento de sua presença institucional, a ampliação da integração entre oficiais da reserva e a consolidação de um legado associativo sólido, respeitado e permanente.',
        'hero_highlights' => [
            [
                'value' => '2030',
                'label' => 'Horizonte estratégico',
            ],
            [
                'value' => 'Mais integração',
                'label' => 'Reserva e sociedade',
            ],
            [
                'value' => 'Presença digital',
                'label' => 'Comunicação institucional',
            ],
        ],
        'sections' => [
            [
                'title' => 'Fortalecimento institucional',
                'description' => 'A associação busca ampliar sua capacidade de representação e sua presença pública qualificada.',
                'items' => [
                    'Consolidação de uma comunicação institucional estável, clara e reconhecível.',
                    'Ampliação da produção de conteúdos oficiais, históricos e simbólicos da associação.',
                    'Fortalecimento da imagem pública da AORE/RN como entidade representativa da reserva.',
                ],
            ],
            [
                'title' => 'Integração entre gerações da reserva',
                'description' => 'A visão institucional inclui maior aproximação entre oficiais formados em diferentes épocas.',
                'items' => [
                    'Estímulo à participação de novos e antigos oficiais da reserva na vida associativa.',
                    'Criação de ambientes de memória, intercâmbio e colaboração entre gerações.',
                    'Valorização das trajetórias pessoais e profissionais construídas após a formação militar.',
                ],
            ],
            [
                'title' => 'Memória e continuidade',
                'description' => 'O futuro da AORE/RN depende da preservação organizada de sua história e de seus marcos institucionais.',
                'items' => [
                    'Preservação documental de símbolos, homenagens, atos e registros relevantes da associação.',
                    'Disponibilização crescente de acervo institucional em ambiente digital.',
                    'Consolidação de uma cultura de continuidade entre passado, presente e futuro da reserva.',
                ],
            ],
        ],
        'timeline' => [
            [
                'label' => '2025-2026',
                'description' => 'Organização do portal institucional, padronização da identidade visual e fortalecimento dos canais oficiais.',
            ],
            [
                'label' => '2027-2028',
                'description' => 'Ampliação da agenda associativa e maior integração entre oficiais da reserva em âmbito estadual.',
            ],
            [
                'label' => '2029-2030',
                'description' => 'Consolidação de memória institucional estruturada e presença pública mais ampla da associação.',
            ],
        ],
        'resources' => [
            [
                'label' => 'Conhecer a missão',
                'type' => 'Página institucional',
                'url' => 'institucional/missao',
                'external' => false,
            ],
            [
                'label' => 'Fale com a associação',
                'type' => 'Contato',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'AORE/RN',
    ],
    // FORA DO AR: ainda não há consenso sobre a marca gráfica da AORE/RN. Antes de reativar,
    // revisar os textos: "+40 anos" (fundada em 1993), "uniformes, viaturas", "Diretoria de
    // Comunicação Social", "uso controlado por atos normativos" e os rótulos de download (PNG/WEBP).
    'selo' => [
        'menu' => 'Selo institucional',
        'hidden' => true,
        'title' => 'AORE/RN - Selo Institucional',
        'badge' => 'Identidade Visual da AORE/RN',
        'tagline' => 'Descrição heráldica, esmaltes e interpretação simbólica oficial.',
        'lead' => 'Selo da Associação dos Oficiais da Reserva do Exército – Rio Grande do Norte, conforme descrição heráldica institucional.',
        'hero_highlights' => [
            [
                'value' => '+40 anos',
                'label' => 'Identidade preservada',
            ],
            [
                'value' => 'Aplicações oficiais',
                'label' => 'Uniformes, viaturas e documentos',
            ],
            [
                'value' => 'Uso controlado',
                'label' => 'Por atos normativos internos',
            ],
        ],
        'sections' => [
            [
                'title' => 'Descrição Heráldica (Blasonamento)',
                'description' => 'O Selo da Associação dos Oficiais da Reserva do Exército – Rio Grande do Norte é assim composto:',
                'items' => [
                    'Escudo de formato português, com bordadura filetada de ouro.',
                    'No campo superior, de blau (azul celeste), um chefe partido verticalmente, sendo o flanco central de goles (vermelho), carregado de uma estrela de cinco pontas de prata; sobre o campo azul, a inscrição “NATAL” em letras de prata.',
                    'No campo inferior, cortado em faixas horizontais de sinopla (verde), prata e blau, figurando ao centro um resplendor ovalado de ouro, com campo azul celeste semeado de estrelas de prata, circundado por raios dourados, sustentado por ramos de louro também de ouro, atados na base.',
                    'Sobre o escudo, elmo de prata, posto de frente, com viseira cerrada, adornado de paquife de blau e goles, esvoaçante para ambos os flancos.',
                    'O conjunto encontra-se circundado por anel circular de blau, filetado de ouro, carregado na parte superior com a inscrição “ASSOCIAÇÃO DOS OFICIAIS DA RESERVA DO EXÉRCITO” em letras de ouro e, na parte inferior, “RIO GRANDE DO NORTE”, igualmente de ouro, separados lateralmente por duas estrelas de ouro.',
                ],
            ],
            [
                'title' => 'Esmaltes (Cores Heráldicas)',
                'description' => 'Significados tradicionais dos esmaltes empregados no selo institucional.',
                'items' => [
                    'Blau → Azul (lealdade, justiça, perseverança).',
                    'Goles → Vermelho (bravura, valor militar).',
                    'Ouro → Nobreza, autoridade, honra.',
                    'Prata → Pureza, integridade.',
                    'Sinopla → Esperança e serviço.',
                ],
            ],
            [
                'title' => 'Interpretação Simbólica',
                'description' => 'Leitura institucional dos principais elementos heráldicos do selo.',
                'items' => [
                    'Elmo de frente → Condição de oficialidade e honra militar.',
                    'Paquife azul e vermelho → Cores tradicionais associadas à representação do Exército Brasileiro.',
                    'Estrela de ouro → Oficialato e liderança.',
                    'Ramos de louro → Mérito e reconhecimento.',
                    'Resplendor central → Referência à tradição e identidade nacional.',
                    'Anel circular → Unidade e permanência institucional.',
                ],
            ],
        ],
        'media' => [
            'type' => 'image',
            'src' => 'images/brand/aore1.webp',
            'alt' => 'Selo oficial da AORE/RN',
            'caption' => 'Utilizar apenas versões autorizadas pela Diretoria de Comunicação Social.',
            'download_url' => 'images/brand/aore1.webp',
            'download_name' => 'aore1.png',
            'download_label' => 'Download da marca (PNG)',
            'download_png_url' => 'images/brand/aore1.webp',
            'download_png_name' => 'aore1.webp',
            'download_png_label' => 'Download da marca (WEBP)',
            'download_png_icon' => 'bi-file-earmark-image',
            'download_png_aria_label' => 'Baixar imagem WEBP otimizada do selo da AORE/RN',
        ],
        'resources' => [
            [
                'label' => 'Manual de Identidade Visual',
                'type' => 'PDF',
                'url' => 'images/brand/aorern-manual-identidade-visual.pdf',
                'external' => false,
            ],
            [
                'label' => 'Solicitar arquivo vetorial',
                'type' => 'Contato',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'Símbolos',
    ],
    'cancao-aorern' => [
        'menu' => 'Canção da AORE/RN',
        'title' => 'Canção da AORE/RN',
        'badge' => 'Memória e Cultura',
        'tagline' => 'A canção da associação, com letra e versão em PDF para impressão.',
        'lead' => 'Composição institucional concebida para execução em contexto marcial, solene e progressivo, adequada a solenidades, formaturas, encontros associativos e atos cívicos da AORE/RN.',
        'hero_highlights' => [
            [
                'value' => '4/4',
                'label' => 'Compasso',
            ],
            [
                'value' => '112-116',
                'label' => 'Andamento de marcha',
            ],
            [
                'value' => 'Si bemol maior',
                'label' => 'Tom sugerido',
            ],
        ],
        'sections' => [
            [
                'title' => 'Parâmetros musicais',
                'description' => 'Referências recomendadas para arranjo, execução e adaptação do hino em banda, coral ou conjunto instrumental.',
                'items' => [
                    'Compasso: 4/4.',
                    'Andamento: semínima = 112-116, em marcha padrão.',
                    'Tom sugerido: Si bemol maior, especialmente adequado a bandas militares.',
                    'Caráter: marcial, solene e progressivo.',
                ],
            ],
            [
                'title' => 'Contexto de execução',
                'description' => 'O hino pode ser empregado em cerimônias associativas e institucionais, preservando sempre a dignidade do ambiente cívico-militar.',
                'items' => [
                    'Solenidades da associação e eventos comemorativos da reserva.',
                    'Atos de integração com organizações militares e encontros institucionais.',
                    'Cerimônias de reconhecimento, homenagens e outorga de honrarias.',
                ],
            ],
        ],
        'lyrics' => [
            [
                'title' => 'Introdução (falado + musical crescente)',
                'lines' => [
                    'Tropa, sentido!',
                    'Olhar à direita!!!!',
                ],
            ],
            [
                'title' => 'Verso 1',
                'lines' => [
                    'AORE Natal, firmes na missão,',
                    'Servindo ao Brasil com fé e razão,',
                    'Civismo e cidadania em cada ação,',
                    'Moral e ética guiando a nação.',
                    '',
                    'Hierarquia e disciplina a conduzir,',
                    'Honestidade em todo o agir e servir,',
                    'Honra estampada em nosso olhar,',
                    'Compromisso eterno de sempre lutar.',
                ],
            ],
            [
                'title' => 'Pré-Refrão',
                'lines' => [
                    'Somos reserva que não recua,',
                    'Força que nunca se apaga ou flutua,',
                    'Unidos no mesmo ideal,',
                    'Defendendo os valores do nosso Brasil.',
                ],
            ],
            [
                'title' => 'Refrão',
                'lines' => [
                    'Reserva atenta e forte!',
                    'Nosso lema, nossa voz!',
                    'AORE Natal presente,',
                    'Sempre unidos, sempre nós!',
                    '',
                    'Reserva atenta e forte!',
                    'Com honra, fé e coração,',
                    'Marchamos firmes pelo Brasil,',
                    'Em defesa da nossa nação!',
                ],
            ],
            [
                'title' => 'Verso 2',
                'lines' => [
                    'Levamos adiante o legado imortal,',
                    'De Caxias, Correia Lima e Apollo Rezk, ideal,',
                    'Exemplo de bravura, honra e dever,',
                    'Luz que nos guia no servir e vencer.',
                    '',
                    'Apoiamos os Oficiais R2 do Brasil,',
                    'Com lealdade, respeito e valor varonil,',
                    'Fortalecendo os laços do Exército,',
                    'Na sociedade, nossa missão e mérito.',
                ],
            ],
            [
                'title' => 'Pré-Refrão 2',
                'lines' => [
                    'Somos porta-vozes da farda honrada,',
                    'Na vida civil, voz respeitada,',
                    'Levamos valores por onde for,',
                    'Com disciplina, verdade e amor.',
                ],
            ],
            [
                'title' => 'Refrão',
                'lines' => [
                    '(Repetição com mais força)',
                    'Reserva atenta e forte!',
                    'Nosso lema, nossa voz!',
                    'AORE Natal presente,',
                    'Sempre unidos, sempre nós!',
                    '',
                    'Reserva atenta e forte!',
                    'Com honra, fé e coração,',
                    'Marchamos firmes pelo Brasil,',
                    'Em defesa da nossa nação!',
                ],
            ],
            [
                'title' => 'Ponte (parte mais emocional)',
                'lines' => [
                    'De norte a sul ecoa a canção,',
                    'É AORE Natal em cada missão,',
                    'Unidos na ética, na honra e no bem,',
                    'Servindo ao povo, servindo além.',
                ],
            ],
            [
                'title' => 'Final (grandioso e solene)',
                'lines' => [
                    'AORE Natal, orgulho de ser,',
                    'Nossa bandeira é servir e vencer,',
                    'Reserva que inspira, exemplo de ação,',
                    'Guardando os valores da nossa nação!',
                    '',
                    'Tropa, descansar!!!!',
                ],
            ],
        ],
        'resources' => [
            [
                'label' => 'Baixar hino em PDF',
                'type' => 'PDF',
                'url' => 'docs/hino-aorern.pdf',
                'external' => false,
            ],
            [
                'label' => 'Solicitar partitura oficial',
                'type' => 'Contato institucional',
                'url' => 'contato',
                'external' => false,
            ],
            [
                'label' => 'Solicitar arranjo para banda ou coral',
                'type' => 'Atendimento',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'download_pdf_url' => 'docs/hino-aorern.pdf',
        'download_pdf_name' => 'hino-aorern.pdf',
        'group' => 'Símbolos',
    ],
    'identidade-visual' => [
        // Um guia só: o menu leva ao manual completo (/identidade-visual), que tem tudo o que esta página resumia.
        'route' => 'brand',
        'menu' => 'Identidade visual',
        'title' => 'Identidade Visual',
        'badge' => 'Marca',
        'tagline' => 'Marca, ícone, cores e kit para baixar: como a AORE/RN se apresenta.',
        'lead' => 'A AORE/RN se apresenta pelo nome, AORE/RN, em letras de estêncil, com o nome por extenso logo abaixo, nas cores verde-oliva, dourado e areia. Onde o nome inteiro não cabe (ícone do site, celular e foto de perfil nas redes), usa o "A" com cantoneiras de mira. O símbolo da associação (selo ou brasão) continua em discussão e ainda não foi aprovado pela Diretoria.',
        'media' => [
            'type' => 'image',
            'src' => 'images/brand/kit/01-marca-nominal/aorern-nome-completo-positivo.svg',
            'alt' => 'Marca da AORE/RN: AORE/RN e o nome por extenso',
            'caption' => 'Marca principal: AORE/RN e o nome por extenso, sem ícone. Há também versões só com a sigla, com o ícone, empilhadas, em preto e em branco, todas no kit de marca.',
        ],
        'spotlight' => [
            'title' => 'Como usar',
            'description' => 'Use a marca AORE/RN, com ou sem o ícone, sempre a partir dos arquivos do kit, sem redesenhar, distorcer ou trocar as cores. Não junte a marca a símbolos oficiais do Exército ou do Estado.',
            'chips' => [
                'AORE/RN',
                'Ícone "A" com cantoneiras',
                'Verde-oliva, dourado e areia',
                'Sem selo por enquanto',
            ],
        ],
        'sections' => [
            [
                'title' => 'O que já está definido',
                'description' => 'O guia completo, com exemplos, está na página Identidade visual do portal.',
                'items' => [
                    'Nome: AORE/RN e, por extenso, Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte.',
                    'Marca: AORE/RN em Saira Stencil One, sozinha ou com o ícone; versões horizontal e empilhada, com ou sem o nome por extenso.',
                    'Ícone: o "A" da marca, dourado, num quadrado verde-oliva com cantoneiras de mira. É usado na aba do navegador, na tela do celular e como foto de perfil nas redes sociais.',
                    'Cores: verde-oliva, dourado e areia.',
                    'Letras: Saira Stencil One no nome AORE/RN; Saira Condensed nos títulos; Saira nos textos; Share Tech Mono em códigos e datas.',
                    'Elementos: carta topográfica, grade tática, cantoneiras e filetes dourados.',
                ],
            ],
            [
                'title' => 'Kit de marca',
                'description' => 'Um arquivo único para gráficas, parceiros e quem cuida das redes sociais.',
                'items' => [
                    'Todas as versões da marca em SVG (para gráfica) e PNG com fundo transparente, em positivo, negativo, preto e branco.',
                    'Ícone de 64 a 1024 px.',
                    'Foto de perfil para Instagram, WhatsApp e Facebook, e capas para Facebook, X, LinkedIn e YouTube.',
                    'Um LEIA-ME explica qual versão usar em cada caso.',
                ],
            ],
        ],
        'resources' => [
            [
                'label' => 'Baixar o kit de marca (ZIP, 2,2 MB)',
                'type' => 'SVG e PNG',
                'url' => 'images/brand/aorern-kit-de-marca.zip',
                'external' => false,
            ],
            [
                'label' => 'Guia de identidade visual',
                'type' => 'Página do portal',
                'url' => 'identidade-visual',
                'external' => false,
            ],
            [
                'label' => 'Ver todos os documentos oficiais',
                'type' => 'Acervo institucional',
                'url' => 'institucional/documentos',
                'external' => false,
            ],
            [
                'label' => 'Solicitar aplicação específica da marca',
                'type' => 'Contato institucional',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'Símbolos',
    ],
    'npor-historico' => [
        'menu' => 'Histórico de criação',
        'title' => 'NPOR - Histórico de Criação',
        'badge' => 'NPOR',
        'tagline' => 'Referências de criação, missão e organização do Núcleo de Preparação de Oficiais da Reserva.',
        'lead' => 'Conteúdo institucional sobre o NPOR do 16º Batalhão de Infantaria Motorizado, incluindo histórico, missão, critérios de seleção e organização do curso.',
        'sections' => [
            [
                'title' => '9.5.1 - O QUE SÃO?',
                'description' => 'São estabelecimentos de ensino militar de formação de grau médio, da linha de ensino bélico.',
                'items' => [
                    'Destinados a formar o Aspirante-a-Oficial da Reserva de 2ª classe.',
                    'Habilitam o formando a ingressar no Corpo de Oficiais da Reserva do Exército (CORE).',
                    'Contribuem para o desenvolvimento da Doutrina Militar na área de sua competência.',
                ],
            ],
            [
                'title' => '9.5.2 - HISTÓRICO',
                'description' => 'Idealizado pelo Capitão Correia Lima, foi criado, em 1926, o Centro de Preparação de Oficiais da Reserva (CPOR).',
                'items' => [
                    'Mais tarde, alguns dos vários Centros de Preparação de Oficiais da Reserva foram desmembrados, criando-se os Núcleos de Preparação de Oficiais da Reserva (NPOR).',
                    'O Núcleo de Preparação de Oficiais da Reserva do 16º Batalhão de Infantaria Motorizado surgiu na década de 1940, por necessidade do Exército Brasileiro para completar seu quadro de oficiais, durante a II Guerra Mundial.',
                    'No período do pós-guerra o Núcleo teve suas atividades de instrução paralisadas, só retomando-as em 1962, por solicitação da Universidade Federal do Rio Grande do Norte (UFRN), como forma dos universitários potiguares cumprirem o Serviço Militar obrigatório.',
                ],
            ],
            [
                'title' => '9.5.3 - MISSÃO E CRITÉRIO DE SELEÇÃO',
                'description' => 'O NPOR tem por missão a formação moral, física, técnica e profissional do Oficial Subalterno da Reserva do Exército Brasileiro.',
                'items' => [
                    'Preparação para o desempenho de funções elementares de tropa, na paz ou na guerra.',
                    'A seleção dos alunos, dentre os jovens que se alistam anualmente, segue normas estabelecidas pela instituição.',
                    'O candidato deve, obrigatoriamente, estar matriculado em um curso superior.',
                    'Mérito intelectual e físico são fatores condicionantes para o ingresso desses jovens no Exército Brasileiro.',
                ],
            ],
            [
                'title' => '9.5.4 - ORGANIZAÇÃO DO CURSO',
                'description' => 'O curso do NPOR compreende dois períodos de instrução: Período Básico e Período de Formação e Aplicação.',
                'items' => [
                    'O Período de Formação e Aplicação é complementado por um Estágio de Instrução Preparatório para Oficiais Temporários (EIPOT), de duração aproximada de três meses, realizado apenas pelos Aspirantes-a-oficial convocados para o serviço ativo do Exército.',
                    'Concluído o EIPOT, o Aspirante-a-oficial estará em condições de ser promovido a 2º Tenente e a ingressar no Estágio de Instrução Complementar (EIC), com duração de três anos, quando estará apto à promoção a 1º Tenente.',
                    'O período máximo de permanência na Força Terrestre é de oito anos, incluindo o período de formação.',
                    'Desde a sua criação, o NPOR do 16º Batalhão de Infantaria Motorizado já formou 1.332 jovens da sociedade potiguar.',
                ],
            ],
        ],
        'media' => [
            'type' => 'image',
            'src' => 'images/npor_2010_1.webp',
            'alt' => 'Registro histórico do NPOR em 2010',
            'caption' => 'Registro histórico do NPOR/16º BI Mtz (2010).',
        ],
        'resources' => [
            [
                'label' => 'NPOR - Patrono',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-patrono',
                'external' => false,
            ],
            [
                'label' => 'Canção do NPOR',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-cancao',
                'external' => false,
            ],
            [
                'label' => 'NPOR - Distintivo',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-brasao',
                'external' => false,
            ],
        ],
        'group' => 'NPOR',
    ],
    'npor-patrono' => [
        'menu' => 'Patrono',
        'title' => 'NPOR - Patrono',
        'badge' => 'NPOR',
        'tagline' => 'Tenente-Coronel Correia Lima e o legado da formação de Oficiais da Reserva (R/2).',
        'lead' => 'No dia 4 de novembro celebra-se o Dia do Oficial da Reserva (R/2) do Exército Brasileiro. A data remete à trajetória do Tenente-Coronel Correia Lima, nome historicamente associado à estruturação da formação de oficiais da reserva no País.',
        'sections' => [
            [
                'title' => 'Dados biográficos e trajetória',
                'description' => 'José Pessoa Cavalcanti de Albuquerque Correia Lima, conhecido como Correia Lima, é apresentado na tradição institucional do Exército como referência da formação dos oficiais da reserva.',
                'items' => [
                    'Nascido em Porto Alegre, destacou-se no debate sobre modernização da formação militar no período entre-guerras.',
                    'Atuou como defensor de uma reserva mobilizável de oficiais com sólida preparação intelectual, técnica e moral.',
                    'É reconhecido como figura inspiradora na consolidação do sistema de Oficiais da Reserva (R/2).',
                ],
            ],
            [
                'title' => 'CPOR e NPOR: base do sistema R/2',
                'description' => 'O modelo de formação da reserva se apoia em organizações específicas, voltadas à preparação de lideranças para situações de mobilização nacional.',
                'items' => [
                    'CPOR: Centro de Preparação de Oficiais da Reserva.',
                    'NPOR: Núcleo de Preparação de Oficiais da Reserva.',
                    'Essas organizações formam Oficiais da Reserva de 2ª Classe, em geral a partir de jovens em serviço militar com aptidão para liderança.',
                    'A criação do primeiro CPOR, em 1927, consolidou um padrão de formação que permanece como referência histórica no Exército Brasileiro.',
                ],
            ],
            [
                'title' => 'Contribuições para a doutrina de formação',
                'description' => 'No processo de profissionalização do Exército, Correia Lima esteve associado a diretrizes que aproximaram a formação militar do ambiente civil e universitário.',
                'items' => [
                    'Valorização da formação intelectual e técnica do oficial temporário.',
                    'Aproximação entre o meio civil universitário e a Força Terrestre.',
                    'Fortalecimento de uma reserva mobilizável de oficiais preparados para emprego em crises.',
                    'Ênfase em liderança, disciplina, patriotismo e compromisso institucional.',
                ],
            ],
            [
                'title' => 'Importância histórica e atualidade',
                'description' => 'O legado de Correia Lima permanece na cultura institucional do CPOR/NPOR e na valorização do Oficial da Reserva.',
                'items' => [
                    'Seu nome é frequentemente lembrado em pavilhões, turmas, homenagens e referências históricas do ensino militar.',
                    'Os oficiais R/2 abrangem diversas áreas: Infantaria, Cavalaria, Artilharia, Engenharia, Comunicações, Material Bélico, Intendência, Administração, Comunicação Social, Saúde, Magistério, entre outras.',
                    'Mesmo fora do serviço ativo, mantêm compromisso com a Pátria e podem ser convocados em situações excepcionais.',
                    'Seu papel inclui apoio à instrução, consultoria técnica, logística, projetos e atividades de saúde operacional e assistencial.',
                ],
            ],
        ],
        'media' => [
            'type' => 'image',
            'src' => 'images/patrono-correia-lima.jpg',
            'alt' => 'Tenente-Coronel Correia Lima, patrono dos oficiais da reserva',
            'caption' => 'Fonte: Exército Brasileiro (Flickr oficial) - Tenente Coronel Correia Lima.',
        ],
        'resources' => [
            [
                'label' => 'Canção da AORE/RN',
                'type' => 'Página institucional',
                'url' => 'institucional/cancao-aorern',
                'external' => false,
            ],
        ],
        'group' => 'NPOR',
    ],
    'npor-brasao' => [
        'menu' => 'Distintivo',
        'title' => 'NPOR - Distintivo de Órgão de Formação',
        'badge' => 'NPOR',
        'tagline' => 'Distintivo e simbologia institucional vinculados à tradição de formação do Oficial da Reserva.',
        'lead' => 'O distintivo de órgão de formação do NPOR sintetiza valores como honra, disciplina, liderança e compromisso com a Pátria. Seu uso em ambientes institucionais reforça a identidade dos ex-alunos e a continuidade do legado cívico-militar da formação R/2.',
        'sections' => [
            [
                'title' => 'Representação institucional',
                'description' => 'O distintivo cumpre papel de identificação e pertencimento no contexto dos núcleos de formação de oficiais da reserva.',
                'items' => [
                    'Marca visual associada à tradição dos NPOR no Exército Brasileiro.',
                    'Elemento de reconhecimento entre ex-alunos, instrutores e instituições parceiras.',
                    'Referência simbólica de unidade, disciplina e compromisso com o serviço à Nação.',
                ],
            ],
            [
                'title' => 'Uso em comunicações e memória',
                'description' => 'A aplicação do distintivo deve preservar contexto, dignidade e coerência institucional.',
                'items' => [
                    'Emprego em materiais comemorativos, apresentações institucionais e registros históricos.',
                    'Uso em publicações de caráter associativo e cívico, sempre com respeito ao protocolo.',
                    'Valorização da memória dos oficiais da reserva formados no NPOR.',
                ],
            ],
        ],
        'media' => [
            'type' => 'image',
            'src' => 'images/distintivo-npor-dourado-820.webp',
            'alt' => 'Distintivo de Órgão de Formação do NPOR',
            'caption' => 'Distintivo do NPOR em destaque na página institucional.',
        ],
        'resources' => [
            [
                'label' => 'NPOR - Patrono',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-patrono',
                'external' => false,
            ],
            [
                'label' => 'Canção do NPOR',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-cancao',
                'external' => false,
            ],
            [
                'label' => 'Canção da AORE/RN',
                'type' => 'Página institucional',
                'url' => 'institucional/cancao-aorern',
                'external' => false,
            ],
        ],
        'group' => 'NPOR',
    ],
    'npor-cancao' => [
        'menu' => 'Canção do NPOR',
        'title' => 'Canção do NPOR',
        'badge' => 'NPOR',
        'tagline' => 'A canção do NPOR/16º BI Mtz, com letra e áudio para ouvir.',
        'lead' => 'O verso “Reforçando os da ativa na batalha Com glória, com orgulho excelso e ledo” mostra que os oficiais da reserva compartilham o mesmo compromisso e honra dos militares da ativa, reforçando a ideia de unidade e prontidão entre todos que servem ao Exército Brasileiro.',
        'audio_label' => 'Ouça a Canção do NPOR',
        'audio_type' => 'audio/mpeg',
        'audio_url' => 'audio/cancao-npor-16bi-mtz.mp3',
        'lyrics_heading' => 'Letra da Canção do NPOR',
        'lyrics' => [
            [
                'title' => '1ª Parte',
                'lines' => [
                    'Nós somos a reserva atenta e forte,',
                    'Em guarda à egrégia Pátria Brasileira;',
                    'Dispostos a lutar até morte,',
                    'Unidos em defesa da bandeira.',
                    'Reforçando os da ativa na batalha',
                    'Com glória, com orgulho excelso e ledo,',
                    'Iremos ao encontro da metralha,',
                    'Com viva fé, sem mácula e sem medo.',
                ],
            ],
            [
                'title' => 'Refrão',
                'lines' => [
                    'Eia, avante, com alma ungida e pura!',
                    'Em defesa da nossa Pátria amada,',
                    'Na honradez, no civismo e na bravura,',
                    'Afiemos nossa espada!',
                ],
            ],
            [
                'title' => '2ª Parte',
                'lines' => [
                    'Honremos a memória de alto nível',
                    'Do nosso fundador, patrono e guia,',
                    'Padrão de militar inconfundível',
                    'Espírito de nobre hierarquia.',
                    'Imitemos com religiosa estima,',
                    'Com fibra, com heróica devoção,',
                    'O bravo Coronel Correia Lima,',
                    'Exemplo de soldado e cidadão!',
                ],
            ],
            [
                'title' => 'Refrão',
                'lines' => [
                    'Eia, avante, com alma ungida e pura!',
                    'Em defesa da nossa Pátria amada,',
                    'Na honradez, no civismo e na bravura,',
                    'Afiemos nossa espada!',
                ],
            ],
        ],
        'resources' => [
            [
                'label' => 'Abrir áudio (MP3)',
                'type' => 'Arquivo local',
                'url' => 'audio/cancao-npor-16bi-mtz.mp3',
                'external' => true,
            ],
            [
                'label' => 'NPOR - Patrono',
                'type' => 'Página institucional',
                'url' => 'institucional/npor-patrono',
                'external' => false,
            ],
            [
                'label' => 'Falar com a AORE/RN',
                'type' => 'Contato',
                'url' => 'contato',
                'external' => false,
            ],
        ],
        'group' => 'NPOR',
    ],
    // Fatos reunidos de https://aoregoiania.org.br/institucional/cnor e de documentos do próprio CNOR
    // (texto reescrito, não copiado). Números são os divulgados pelo CNOR: revisar se mudarem.
    'cnor' => [
        'menu' => 'CNOR',
        'title' => 'CNOR',
        'badge' => 'Conselho Nacional de Oficiais da Reserva',
        'tagline' => 'A entidade nacional que reúne as AOREs de todo o Brasil, à qual a AORE/RN é filiada.',
        'lead' => 'O Conselho Nacional de Oficiais da Reserva (CNOR) é uma associação civil de direito privado, sem fins lucrativos, que representa em âmbito nacional os oficiais da reserva não remunerada, na grande maioria oficiais R/2 do Exército Brasileiro. A AORE/RN é uma das associações filiadas.',
        'hero_highlights' => [
            ['value' => '1997', 'label' => 'Fundação'],
            ['value' => '30+', 'label' => 'AOREs regionais'],
            ['value' => '10,8 mil', 'label' => 'Oficiais cadastrados'],
        ],
        'sections' => [
            [
                'title' => 'O que é o CNOR',
                'description' => 'O CNOR está no centro de um sistema que coordena as Associações de Oficiais da Reserva (AOREs) espalhadas pelo país. É o elo entre o Exército e os oficiais que voltaram à vida civil, e atua nas esferas judicial, administrativa e social em defesa das prerrogativas, dos direitos e dos deveres da oficialidade da reserva.',
            ],
            [
                'title' => 'Alcance',
                'description' => 'Segundo dados divulgados pelo próprio CNOR, o sistema começou com 6 associações fundadoras e hoje reúne mais de 30 entidades regionais, com mais de 10.800 oficiais da reserva cadastrados, em 22 unidades da federação.',
                'items' => [
                    'Os oficiais da reserva atuam na sociedade civil como gestores, empresários, profissionais liberais e formadores de opinião.',
                    'Um dos objetivos do CNOR é fazer desses oficiais um elo entre a sociedade civil e as Forças Armadas, em defesa dos interesses nacionais, da Lei e da ordem constitucional.',
                ],
            ],
            [
                'title' => 'ENOREx: o encontro nacional',
                'description' => 'Todos os anos o CNOR organiza o Encontro Nacional de Oficiais da Reserva do Exército (ENOREx), que reúne cerca de 300 oficiais para atualização doutrinária, debates sobre temas nacionais e confraternização entre as associações.',
            ],
        ],
        'timeline' => [
            ['label' => '1997 · Fundação', 'description' => 'Criado em 22 de abril de 1997, durante o I ENOREx, no CPOR/RJ, por sugestão do General de Exército Gleuber Vieira, para centralizar a comunicação entre o Exército e as associações regionais de oficiais da reserva.'],
            ['label' => '2009–2015 · Padronização', 'description' => 'As entidades filiadas passam a adotar a sigla AORE (Associação de Oficiais da Reserva), com identidade e procedimentos comuns.'],
            ['label' => '2015 · Novo nome', 'description' => 'A entidade adota o nome Conselho Nacional de Oficiais da Reserva, abrindo espaço para oficiais da reserva da Marinha e da Força Aérea.'],
        ],
        'value_cards' => [
            ['icon' => 'heroicon-o-arrows-right-left', 'title' => 'Ligação', 'description' => 'Canal de comunicação entre o Exército, por meio do Departamento de Educação e Cultura do Exército (DECEx), e os oficiais da reserva.'],
            ['icon' => 'heroicon-o-squares-2x2', 'title' => 'Coesão', 'description' => 'Procedimentos, estatutos e identidade comuns às AOREs, para que as associações atuem de forma integrada.'],
            ['icon' => 'heroicon-o-flag', 'title' => 'Civismo', 'description' => 'Difusão de valores cívicos pela atuação dos oficiais da reserva como lideranças na sociedade.'],
        ],
        'spotlight' => [
            'title' => 'A AORE/RN no CNOR',
            'description' => 'Fundada em 10 de dezembro de 1993, a AORE/RN é filiada ao CNOR e representa os oficiais R/2 formados pelo NPOR do 16º BI Mtz no sistema nacional das AOREs.',
            'chips' => ['AORE/RN', 'Filiada ao CNOR', 'Oficiais R/2'],
        ],
        'resources' => [
            ['label' => 'Portal do CNOR', 'type' => 'Site oficial', 'url' => 'https://cnor.org.br', 'external' => true],
            ['label' => 'Outras AOREs do Brasil', 'type' => 'Links úteis', 'url' => 'institucional/links', 'external' => false],
        ],
        'group' => 'AORE/RN',
    ],
    'links' => [
        'menu' => 'Links úteis',
        'title' => 'Links Úteis',
        'badge' => 'Serviços e Portais',
        'tagline' => 'Acesso rápido a portais, referências militares e canais institucionais relacionados à AORE/RN.',
        'lead' => 'Reunimos aqui links de referência para consulta institucional, relacionamento associativo e acesso a ambientes oficiais de interesse dos oficiais da reserva.',
        'hero_highlights' => [
            [
                'value' => '00',
                'label' => 'Referências selecionadas',
                'count' => true, // trocado pelo total de links visíveis
            ],
            [
                'value' => 'Atualização',
                'label' => 'Revisão trimestral',
            ],
            [
                'value' => 'HTTPS',
                'label' => 'Ambiente seguro',
            ],
        ],
        // Os links são cadastrados no painel (Site e contato → Links úteis), em grupos.
        'useful_links' => true,
        'resources' => [
            [
                'label' => 'Contato da AORE/RN',
                'type' => 'Canal institucional',
                'url' => 'contato',
                'external' => false,
            ],
            [
                'label' => 'Conhecer a associação',
                'type' => 'Página institucional',
                'url' => 'sobre',
                'external' => false,
            ],
        ],
        'group' => 'AORE/RN',
    ],
];
