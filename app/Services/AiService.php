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
            'q' => 'middle east tour operator houston desert souk',
            'a' => 'Oasisfold runs Middle East briefs, desert desks, souk stacks, heritage itineraries, kit routing, and tour-week support for Houston and Texas Gulf Coast travelers.',
        ],
        [
            'q' => 'middle east brief regions season party',
            'a' => 'Oasisfold stores heat windows and the first souk hold with the brief.',
        ],
        [
            'q' => 'desert desk camp heat notes',
            'a' => 'Desert jobs publish call times and camp contacts.',
        ],
        [
            'q' => 'heritage itinerary mosque meal windows',
            'a' => 'Itinerary jobs attach meal windows and mosque checks.',
        ],
        [
            'q' => 'houston texas gulf coast middle east service area',
            'a' => 'We serve Houston, the Texas Gulf Coast, and US Middle East heritage travelers.',
        ],
        [
            'q' => 'cost price middle east brief estimate',
            'a' => 'Fees depend on regions and season. Oasisfold quotes after the brief.',
        ],
        [
            'q' => 'whatsapp middle east tour status',
            'a' => 'Message Oasisfold on WhatsApp or call (713) 555-1305 for trip status.',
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
            'blog' => "Write a concise blog post outline and intro for a middle east tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a middle east tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a middle east tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this middle east tour operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Oasisfold Middle East Travel. We run Houston desert routes and souk stacks. Ask about planning - or call (713) 555-1305.';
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
                        'content' => 'You are the Oasisfold Middle East Travel assistant for a Houston, TX middle east tour operator. Be concise about deserts, souks, and kits. Never invent camp, visa, or souk-access guarantees.',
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
                            ['text' => "You are the Oasisfold Middle East Travel assistant for a Houston, TX middle east tour operator. Be concise about deserts, souks, and kits. Never invent camp, visa, or souk-access guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
