<?php

/*
|--------------------------------------------------------------------------
| Guardião, o assistente virtual do site
|--------------------------------------------------------------------------
|
| Responde dúvidas gerais sobre a AORE/RN (história, missão, filiação,
| diretoria, turmas, notícias, documentos e o Estatuto Social), com base no conteúdo publicado
| no site. Não consulta cadastros nem pedidos de filiação: encaminha para a
| secretaria.
|
| Fica desligado (e escondido) enquanto ANTHROPIC_API_KEY não estiver no .env.
|
*/

return [

    'name' => 'Guardião',

    'api_key' => env('ANTHROPIC_API_KEY'),

    'model' => env('ASSISTANT_MODEL', 'claude-opus-5-5'),

    // Conversa curta de site: esforço baixo responde rápido e gasta menos.
    'effort' => env('ASSISTANT_EFFORT', 'low'),

    'max_tokens' => 4000,

    'timeout_seconds' => 40,

    // Tamanho máximo de cada pergunta e quantas mensagens a conversa guarda.
    'max_question_length' => 500,
    'max_history_messages' => 12,

    // Quantas notícias recentes entram no conteúdo que o assistente conhece.
    'recent_posts' => 15,

    // Limites contra abuso e gasto inesperado.
    'limits' => [
        'per_minute_per_visitor' => 6,
        'per_day_per_visitor' => 40,
        'per_day_total' => (int) env('ASSISTANT_DAILY_LIMIT', 300),
    ],

];
