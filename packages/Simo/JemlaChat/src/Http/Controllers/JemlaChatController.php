<?php

namespace Simo\JemlaChat\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Simo\JemlaChat\Services\JemlaChatService;

/**
 * POST /api/jemla-chat — one visitor message in, one answer out.
 *
 * The visitor message is validated (max 500 chars), rate limited
 * (1 request per 2 seconds per IP) and never logged or stored.
 * The widget also sends the last 6 conversation turns it kept in
 * the visitor's browser, so follow-ups have context; history is
 * validated (roles, per-turn and count caps) and likewise never
 * logged or stored server-side.
 * The answer comes from JemlaChatService: verified storefront facts
 * phrased by Gemini, or a facts-only fallback when Gemini is not
 * configured or fails.
 */
class JemlaChatController
{
    public function __invoke(Request $request, JemlaChatService $chat): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'history' => ['nullable', 'array', 'max:6'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
        ]);

        $rateKey = 'jemla-chat:'.$request->ip();
        $attempts = (int) config('jemla-chat.rate_limit.attempts', 1);
        $decaySeconds = (int) config('jemla-chat.rate_limit.decay_seconds', 2);

        if (RateLimiter::tooManyAttempts($rateKey, $attempts)) {
            return response()->json([
                'reply' => 'شوية بشوية، عاود المحاولة من بعد ثانيتين.',
                'products' => [],
                'ai_available' => false,
            ], 429);
        }

        RateLimiter::hit($rateKey, $decaySeconds);

        $result = $chat->chat((string) $validated['message'], (array) ($validated['history'] ?? []));

        return response()->json([
            'reply' => $result['reply'],
            'products' => $result['products'],
            'ai_available' => $result['ai_available'],
            'intent' => $result['intent'],
        ]);
    }
}
