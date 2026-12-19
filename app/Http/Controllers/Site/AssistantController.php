<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\SiteAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * Responde a pergunta de um visitante no site. A conversa fica só na sessão do
 * visitante (expira com ela) e não é gravada em tabela própria.
 */
class AssistantController extends Controller
{
    private const string SESSION_KEY = 'assistant.conversation';

    public function ask(Request $request, SiteAssistant $assistant): JsonResponse
    {
        abort_unless($assistant->isEnabled(), 404);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:'.config('assistant.max_question_length')],
            'reset' => ['sometimes', 'boolean'],
        ], [
            'question.required' => 'Escreva a sua pergunta.',
            'question.max' => 'A pergunta pode ter no máximo :max caracteres.',
        ]);

        if ($request->boolean('reset')) {
            $request->session()->forget(self::SESSION_KEY);
        }

        $conversation = [
            ...$request->session()->get(self::SESSION_KEY, []),
            ['role' => 'user', 'content' => trim($validated['question'])],
        ];

        try {
            $answer = $assistant->answer($conversation);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['answer' => SiteAssistant::UNAVAILABLE_ANSWER], 503);
        }

        $request->session()->put(
            self::SESSION_KEY,
            array_slice([...$conversation, ['role' => 'assistant', 'content' => $answer]], -config('assistant.max_history_messages')),
        );

        return response()->json(['answer' => $answer]);
    }

    /**
     * A conversa desta visita, para a janela mostrá-la de novo em outra página.
     */
    public function history(Request $request, SiteAssistant $assistant): JsonResponse
    {
        abort_unless($assistant->isEnabled(), 404);

        return response()->json(['messages' => $request->session()->get(self::SESSION_KEY, [])]);
    }
}
