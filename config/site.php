<?php

/*
 * Dados institucionais da AORE/RN usados no site, no painel e nos e-mails.
 * Contatos vêm do .env (SITE_*) para mudar sem mexer no código.
 */
return [
    'short_name' => 'AORE/RN',

    // Seção "Patrocinadores e parceiros" na página inicial (e no Guardião). Desligada por padrão:
    // os patrocinadores continuam sendo cadastrados no painel; SITE_SHOW_SPONSORS=true exibe.
    'show_sponsors' => (bool) env('SITE_SHOW_SPONSORS', false),

    // Google Analytics 4 (G-XXXXXXXXXX). Vazio = nenhum script do Google e nenhum banner.
    // Só carrega depois de o visitante clicar em "Aceitar" (resources/js/analytics.js).
    'analytics' => ['ga4' => env('SITE_GA4_ID')],
    'name' => 'Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte',
    'tagline' => 'Camaradagem, tradição e serviço à Pátria',
    'founded_on' => '10 de dezembro de 1993',
    'cnpj' => '70.145.065/0001-00',
    // Entidade nacional à qual a AORE/RN é filiada.
    'affiliation' => ['short' => 'CNOR', 'name' => 'Conselho Nacional de Oficiais da Reserva'],
    'description' => 'A AORE/RN congrega os Oficiais da Reserva do Exército formados pelo NPOR do 16º Batalhão de Infantaria Motorizado, em Natal, preservando tradições, fortalecendo a camaradagem e promovendo a valorização cívica dos oficiais R/2.',

    'contact' => [
        'phone_display' => env('SITE_PHONE_DISPLAY', '+55 84 99903-1906'),
        'whatsapp' => env('SITE_WHATSAPP', '5584999031906'),
        'whatsapp_message' => env('SITE_WHATSAPP_MESSAGE', 'Olá! Como faço para me filiar à AORE/RN?'),
        'email' => env('SITE_EMAIL', 'aorern.comunicacao@gmail.com'),
        'email_secondary' => env('SITE_EMAIL_SECONDARY', 'aorern.oficial@gmail.com'),
        'address' => [
            env('SITE_ADDRESS_LINE_1', '16º Batalhão de Infantaria Motorizado'),
            env('SITE_ADDRESS_LINE_2', 'Bairro Tirol, Natal/RN'),
        ],
        'instagram' => env('SITE_INSTAGRAM', 'https://www.instagram.com/aorern.oficial/'),
        'instagram_handle' => env('SITE_INSTAGRAM_HANDLE', '@aorern.oficial'),
    ],

    // Anuidade (Estatuto, Art. 46, f): 1/10 do salário mínimo, sem centavos, com vencimento em 31 de março.
    // SITE_SALARIO_MINIMO (ex.: 1627) mostra o valor em reais; vazio, o site mostra só a regra.
    // Anuidade (Estatuto, Art. 9 a 11, 18 e 46): salário mínimo para o valor, primeiro ano cobrado pelo
    // sistema (decisão da Diretoria: 2027) e chave PIX mostrada ao associado na área dele.
    'annual_fee' => [
        'minimum_wage' => env('SITE_SALARIO_MINIMO'),
        'start_year' => (int) env('SITE_ANUIDADE_INICIO', 2027),
        'pix_key' => env('SITE_ANUIDADE_PIX'),
        'pix_name' => env('SITE_ANUIDADE_PIX_NOME'),
    ],

    // Quem recebe o aviso de cada nova solicitação de filiação e de cada mensagem de contato.
    'membership_email' => env('SITE_MEMBERSHIP_EMAIL', env('SITE_EMAIL', 'aorern.oficial@gmail.com')),
    'contact_email' => env('SITE_CONTACT_EMAIL', env('SITE_EMAIL', 'aorern.comunicacao@gmail.com')),

    // Opções do formulário de filiação.
    'ranks' => ['Gen Ex', 'Gen Div', 'Gen Bda', 'Cel', 'Ten Cel', 'Maj', 'Cap', '1º Ten', '2º Ten', 'Asp Of', 'Al CPOR', 'Al NPOR', 'Al CFGS', 'ST', '1º Sgt', '2º Sgt', '3º Sgt', 'Cb', 'Sd'],
    'default_rank' => 'Asp Of',
    'branches' => ['Infantaria', 'Artilharia', 'Cavalaria', 'Engenharia', 'Comunicações', 'Aviação', 'Quadro de Material Bélico', 'Quadro de Engenheiros Militares', 'Serviço de Saúde', 'Serviço de Intendência', 'Quadro Complementar de Oficiais', 'Serviço de Assistência Religiosa'],
    // Situação militar atual: ao fim do NPOR o aluno é declarado Aspirante a Oficial da Reserva de 2ª Classe;
    // se convocado pelo Exército, serve como Oficial Combatente Temporário (OCT). "Outra" é detalhada nas observações.
    'military_situations' => ['Reserva de 2ª Classe (R/2)', 'Oficial Combatente Temporário (OCT), em serviço ativo', 'Outra situação'],
    'states' => ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'],
];
