<?php
declare(strict_types=1);

/**
 * Внедряемый провайдер свободной беглости для символического разума.
 *
 * PHP не вызывает сеть и не читает настройки модели сам: провайдер задаёт оболочка (или тест) через
 * useProvider(). Символический слой передаёт провайдеру только ограниченный контекст — вопрос, тему,
 * известные факты и связи, — а ответ модели остаётся непроверенным текстом, а не фактом графа.
 * Недоступный или упавший провайдер возвращает null: вызывающая сторона обязана сказать «не знаю»,
 * а не подставить шаблон.
 */
final class RitaAsk
{
    /** @var callable(string, array): (string|array|null)|null */
    private static $provider = null;
    private static ?string $name = null;

    /** @param callable(string, array): (string|array|null)|null $provider */
    public static function useProvider(?callable $provider, string $name = 'external'): void
    {
        self::$provider = $provider;
        self::$name = $provider === null ? null : mb_substr($name, 0, 80);
    }

    public static function available(): bool { return self::$provider !== null; }

    public static function name(): ?string { return self::$name; }

    /**
     * Ответ провайдера: {text, model} или null. Контекст обрезается до известных полей и размеров;
     * произвольные ключи и исполняемый код запроса сюда не попадают.
     *
     * @return array{text: string, model: string}|null
     */
    public static function ask(string $question, array $context): ?array
    {
        if (self::$provider === null) return null;
        try {
            $answer = (self::$provider)(mb_substr($question, 0, 2000), self::bounded($context));
        } catch (Throwable $e) {
            return null;
        }
        if (is_string($answer)) $answer = ['text' => $answer];
        if (!is_array($answer)) return null;
        $text = trim((string)($answer['text'] ?? ''));
        if ($text === '') return null;
        $model = trim((string)($answer['model'] ?? self::$name ?? 'external'));
        return ['text' => mb_substr($text, 0, 4000), 'model' => $model !== '' ? mb_substr($model, 0, 80) : 'external'];
    }

    private static function bounded(array $context): array
    {
        $facts = [];
        foreach (array_slice(is_array($context['facts'] ?? null) ? $context['facts'] : [], 0, 20) as $fact) {
            if (!is_array($fact)) continue;
            $facts[] = [
                'predicate' => mb_substr((string)($fact['predicate'] ?? ''), 0, 40),
                'object' => mb_substr((string)($fact['object'] ?? ''), 0, 200),
            ];
        }
        $links = [];
        foreach (array_slice(is_array($context['links'] ?? null) ? $context['links'] : [], 0, 20) as $link) {
            if (!is_array($link)) continue;
            $links[] = [
                'rel' => mb_substr((string)($link['rel'] ?? ''), 0, 40),
                'to' => mb_substr((string)($link['to_id'] ?? ''), 0, 60),
            ];
        }
        $history = [];
        foreach (array_slice(is_array($context['history'] ?? null) ? $context['history'] : [], -6) as $turn) {
            if (!is_array($turn)) continue;
            $history[] = [
                'role' => ($turn['role'] ?? '') === 'assistant' ? 'assistant' : 'user',
                'text' => mb_substr((string)($turn['text'] ?? ''), 0, 1000),
            ];
        }
        return [
            'topic' => isset($context['topic']) ? mb_substr((string)$context['topic'], 0, 200) : null,
            'goal' => mb_substr((string)($context['goal'] ?? ''), 0, 600),
            'facts' => $facts,
            'links' => $links,
            'history' => $history,
        ];
    }
}
