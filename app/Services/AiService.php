<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'ranch vacation operator cody cabin pasture corral',
            'a' => 'Windrail runs ranch briefs, cabin-match desks, pasture stacks, kit routing, meal logistics, and stay-week support for Cody guests.',
        ],
        [
            'q' => 'ranch brief dates cabins guest count',
            'a' => 'Windrail stores cabin windows and the first pasture hold with the brief.',
        ],
        [
            'q' => 'cabin match desk cabin notes',
            'a' => 'Match jobs publish call times and cabin notes.',
        ],
        [
            'q' => 'pasture stack trail backup corral',
            'a' => 'Pasture jobs store trail notes and backup corrals.',
        ],
        [
            'q' => 'cody powell billings service area',
            'a' => 'We serve Cody, Absaroka foothills, and Greater Yellowstone ranch vacation corridors.',
        ],
        [
            'q' => 'cost price ranch stay estimate',
            'a' => 'Fees depend on nights and cabin depth. Windrail quotes after the brief.',
        ],
        [
            'q' => 'whatsapp ranch stay status',
            'a' => 'Message Windrail on WhatsApp or call (307) 555-2301 for stay status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a ranch vacation operator about: {$prompt}",
            'description' => "Write a compelling service description for a ranch vacation operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a ranch vacation operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this ranch vacation operator operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Windrail Ranch Escapes. We run Cody ranch vacations and cabin matches. Ask about planning - or call (307) 555-2301.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Windrail Ranch Escapes assistant for a Cody, WY ranch vacation operator. Be concise about cabins, pastures, and kits. Never invent horse availability, trail access, or unsafe ride advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Windrail Ranch Escapes assistant for a Cody, WY ranch vacation operator. Be concise about cabins, pastures, and kits. Never invent horse availability, trail access, or unsafe ride advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
