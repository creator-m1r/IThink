<?php
declare(strict_types=1);

/** The language model behind Rita. Swappable: tests use a fake, production uses Claude. */
interface RitaModel
{
    public function name(): string;

    /**
     * @param list<array{role:string,content:string}> $messages
     * @return array{text:string, stopReason:?string, model:string, inputTokens:int, outputTokens:int}
     */
    public function reply(string $system, array $messages): array;
}

/**
 * Claude through the official Anthropic PHP SDK (composer: anthropic-ai/sdk).
 * Server-side fallbacks ("default") keep Rita answering when the requested model declines a request for
 * policy reasons; the stable system prompt is cached.
 */
final class ClaudeRitaModel implements RitaModel
{
    public function __construct(
        private string $apiKey,
        private string $model,
        private string $baseUrl,
        private string $effort = 'medium',
        private float $timeout = 90.0,
    ) {}

    public function name(): string { return $this->model; }

    public function reply(string $system, array $messages): array
    {
        $autoload = dirname(__DIR__, 3) . '/vendor/autoload.php';
        if (!is_file($autoload)) throw new RuntimeException('Anthropic SDK is not installed (run composer install)');
        require_once $autoload;

        // authToken '' — only the configured key is used, never ambient credentials of the host.
        $client = new \Anthropic\Client(apiKey: $this->apiKey, authToken: '', baseUrl: $this->baseUrl,
            requestOptions: ['timeout' => $this->timeout, 'maxRetries' => 2]);
        $message = $client->beta->messages->create(
            model: $this->model,
            maxTokens: 16000,
            system: [['type' => 'text', 'text' => $system, 'cacheControl' => ['type' => 'ephemeral']]],
            messages: $messages,
            outputConfig: ['effort' => $this->effort],
            fallbacks: 'default',
            betas: ['server-side-fallback-2026-07-01'],
        );
        $text = '';
        foreach ($message->content as $block) {
            if ($block->type === 'text') $text .= $block->text;
        }
        return ['text' => $text, 'stopReason' => $message->stopReason, 'model' => $message->model,
            'inputTokens' => $message->usage->inputTokens, 'outputTokens' => $message->usage->outputTokens];
    }
}

/**
 * Любой OpenAI-совместимый API (`{base}/chat/completions`, ключ в `Authorization: Bearer`): Рег.облако «ИИ-модели»
 * (https://ai.reg.cloud/v1), OpenAI, OpenRouter, DeepSeek и др. Подключается администратором (AiProvider).
 * Системный промпт уходит первым сообщением с ролью system; finish_reason переводится в словарь stopReason Claude,
 * чтобы сервисы (Рита, ИИ-CAD) одинаково обрабатывали отказ и обрыв ответа.
 */
final class OpenAiCompatibleRitaModel implements RitaModel
{
    public function __construct(
        private string $apiKey,
        private string $model,
        private string $baseUrl,
        private float $timeout = 90.0,
        private int $maxTokens = 8000,
    ) {}

    public function name(): string { return $this->model; }

    public function reply(string $system, array $messages): array
    {
        $data = self::request('POST', $this->baseUrl, '/chat/completions', $this->apiKey, $this->timeout, [
            'model' => $this->model,
            'messages' => [['role' => 'system', 'content' => $system], ...$messages],
            'max_tokens' => $this->maxTokens,
        ]);
        $choice = $data['choices'][0] ?? null;
        if (!is_array($choice)) throw new RuntimeException('AI provider returned no choices');
        $content = $choice['message']['content'] ?? '';
        if (is_array($content)) $content = implode('', array_map(fn($p) => is_array($p) ? (string)($p['text'] ?? '') : '', $content));
        $stop = match ($choice['finish_reason'] ?? null) {
            'stop' => 'end_turn', 'length' => 'max_tokens', 'content_filter' => 'refusal', null => null, default => (string)$choice['finish_reason'],
        };
        return ['text' => (string)$content, 'stopReason' => $stop, 'model' => (string)($data['model'] ?? $this->model),
            'inputTokens' => (int)($data['usage']['prompt_tokens'] ?? 0), 'outputTokens' => (int)($data['usage']['completion_tokens'] ?? 0)];
    }

    /** Модели, доступные ключу (`GET {base}/models`): для выбора в панели администратора. @return list<string> */
    public static function listModels(string $baseUrl, string $apiKey, float $timeout = 20.0): array
    {
        $data = self::request('GET', $baseUrl, '/models', $apiKey, $timeout, null);
        $ids = [];
        foreach (($data['data'] ?? []) as $m) if (is_array($m) && is_string($m['id'] ?? null)) $ids[] = $m['id'];
        sort($ids);
        return $ids;
    }

    /** @return array<string,mixed> */
    private static function request(string $method, string $baseUrl, string $path, string $apiKey, float $timeout, ?array $body): array
    {
        if (!function_exists('curl_init')) throw new RuntimeException('PHP curl extension is required for the AI provider');
        $ch = curl_init(rtrim($baseUrl, '/') . $path);
        $headers = ['Accept: application/json', 'Authorization: Bearer ' . $apiKey];
        if ($body !== null) $headers[] = 'Content-Type: application/json';
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT_MS => (int)($timeout * 1000),
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => false, // ключ не уходит по перенаправлению на другой адрес
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS | CURLPROTO_HTTP,
        ]);
        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        $raw = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($raw === false) throw new RuntimeException('AI provider unreachable: ' . $err);
        $data = json_decode((string)$raw, true);
        if ($status < 200 || $status >= 300) {
            $msg = is_array($data) ? (string)($data['error']['message'] ?? $data['detail'] ?? $data['message'] ?? '') : '';
            throw new AiProviderHttpException($status, $msg !== '' ? mb_substr($msg, 0, 300) : 'HTTP ' . $status);
        }
        if (!is_array($data)) throw new RuntimeException('AI provider returned invalid JSON');
        return $data;
    }
}

final class AiProviderHttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message) { parent::__construct($message, $status); }
}
