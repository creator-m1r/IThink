<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaReason.php';
require_once __DIR__ . '/../language/understanding/RitaAmbiguity.php';
require_once __DIR__ . '/../language/speech/RitaAsk.php';

/**
 * Многоходовой диалог символического разума.
 *
 * Состояние передаёт и хранит вызывающая сторона: тема, контекст, история, открытые вопросы. При неоднозначном
 * упоминании диалог задаёт вопрос и не выбирает смысл сам. Свободная беглость — только через внедрённый
 * провайдер RitaAsk; в контекст уходят известные факты и связи темы, а ответ модели помечается source=model и
 * не становится фактом. Без провайдера и символического ответа — честное «не знаю».
 */
final class RitaDialogue
{
    public const RUN_FORMAT = 'rita-dialogue/1';
    private const MAX_TEXT = 2000;
    private const MAX_HISTORY = 50;
    private const MAX_CONTEXT = 10;

    private array $snapshot;
    private RitaReason $reason;
    private RitaAmbiguity $ambiguity;

    public function __construct(array $snapshot = [])
    {
        $this->snapshot = $snapshot;
        $this->reason = new RitaReason($snapshot);
        $this->ambiguity = new RitaAmbiguity($snapshot);
    }

    public function run(array $in): array
    {
        foreach (array_keys($in) as $key) if (!in_array($key, ['state', 'text', 'useModel'], true)) throw new InvalidArgumentException('Неизвестное поле dialogue: ' . $key . '.');
        $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) throw new InvalidArgumentException('text: непустая строка до ' . self::MAX_TEXT . ' знаков.');
        $useModel = $in['useModel'] ?? true;
        if (!is_bool($useModel)) throw new InvalidArgumentException('useModel: логическое значение.');
        $state = $this->state($in['state'] ?? null);
        $state['history'][] = ['role' => 'user', 'text' => $text];

        $questions = $state['questions'];
        $pending = $this->openQuestions($questions, $state['pending']);
        if ($pending !== []) {
            $resolved = $this->answerQuestion($text, $pending);
            if ($resolved === null) {
                $reply = 'Уточните, пожалуйста: ' . $pending[0]['text'];
                return $this->finish($state, $questions, $reply, 'symbolic', []);
            }
            foreach ($questions as &$question) {
                if ($question['id'] === $resolved['id']) {
                    $question['status'] = 'answered';
                    $question['answer'] = $text;
                }
            }
            unset($question);
            $state['pending'] = array_values(array_diff($state['pending'], [$resolved['id']]));
            $focus = $resolved['entity'];
            $state['focus'] = $focus;
            $this->remember($state, $focus);
            [$reply, $evidence] = $this->describe($focus);
            return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
        }

        $mentions = $this->ambiguity->mentions($text);
        $ids = [];
        foreach ($mentions as $mention) if (!in_array($mention['id'], $ids, true)) $ids[] = $mention['id'];

        if (count($ids) >= 2 && preg_match('/сравн/iu', $text)) {
            $a = $state['focus'] ?? $ids[0];
            $b = $ids[0] === $a ? $ids[1] : $ids[0];
            $result = $this->reason->compare($a, $b);
            $this->remember($state, $a); $this->remember($state, $b);
            $state['focus'] = $a;
            return $this->finish($state, $questions, $result['text'], 'symbolic', $this->evidenceFor([$a, $b]));
        }

        if (($state['focus'] ?? null) !== null && count($ids) === 1 && $ids[0] !== $state['focus'] && preg_match('/сравн/iu', $text)) {
            $result = $this->reason->compare($state['focus'], $ids[0]);
            $this->remember($state, $ids[0]);
            return $this->finish($state, $questions, $result['text'], 'symbolic', $this->evidenceFor([$state['focus'], $ids[0]]));
        }

        if (count($ids) > 1) {
            $question = $this->ambiguousQuestion($text, $mentions);
            $questions[] = $question;
            if (!in_array($question['id'], $state['pending'], true)) $state['pending'][] = $question['id'];
            return $this->finish($state, $questions, $question['text'], 'symbolic', []);
        }

        if (count($ids) === 1) {
            $focus = $ids[0];
            $state['focus'] = $focus;
            $this->remember($state, $focus);
            if ($this->isQuestion($text)) {
                [$reply, $evidence, $known] = $this->answerAbout($focus, $text, $state);
                if ($known) return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
                if ($useModel) return $this->model($state, $questions, $text);
                return $this->finish($state, $questions, 'Не знаю ответа на этот вопрос о «' . $this->title($focus) . '».', 'unknown', $evidence);
            }
            [$reply, $evidence] = $this->describe($focus);
            return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
        }

        if (($state['focus'] ?? null) !== null) {
            $focus = $state['focus'];
            if (preg_match('/(?:похож|ещё|еще)/iu', $text)) {
                $similar = array_values(array_filter($this->reason->analogy($focus, 10), static fn($item) => $item['id'] !== $focus));
                if ($similar !== []) {
                    $reply = 'Похожие: ' . implode(', ', array_map(static fn($item) => $item['title'], array_slice($similar, 0, 5))) . '.';
                    return $this->finish($state, $questions, $reply, 'symbolic', $this->evidenceFor([$focus]));
                }
            }
            if ($this->isQuestion($text)) {
                [$reply, $evidence, $known] = $this->answerAbout($focus, $text, $state);
                if ($known) return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
            }
            if ($useModel) return $this->model($state, $questions, $text);
            return $this->finish($state, $questions, 'Уточните вопрос о выбранной теме «' . $this->title($focus) . '».', 'unknown', []);
        }

        if ($useModel) return $this->model($state, $questions, $text);
        return $this->finish($state, $questions, 'Не знаю такого понятия. Уточните, о чём идёт речь.', 'unknown', []);
    }

    private function state(mixed $raw): array
    {
        if ($raw === null) $raw = [];
        if (!is_array($raw) || ($raw !== [] && array_is_list($raw))) throw new InvalidArgumentException('state должен быть объектом.');
        $allowed = ['id', 'topic', 'context', 'history', 'pending', 'questions', 'focus'];
        foreach (array_keys($raw) as $key) if (!in_array($key, $allowed, true)) throw new InvalidArgumentException('state: неизвестное поле ' . $key . '.');
        $context = [];
        $rawContext = $raw['context'] ?? [];
        if (is_string($rawContext)) $rawContext = [$rawContext];
        if (!is_array($rawContext)) throw new InvalidArgumentException('state.context: список идентификаторов.');
        foreach ($rawContext as $id) if (is_string($id) && trim($id) !== '') $context[] = trim($id);
        $history = [];
        foreach (is_array($raw['history'] ?? null) ? $raw['history'] : [] as $turn) {
            if (!is_array($turn)) continue;
            $role = ($turn['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
            $value = is_string($turn['text'] ?? null) ? mb_substr($turn['text'], 0, self::MAX_TEXT) : '';
            if ($value !== '') $history[] = ['role' => $role, 'text' => $value];
        }
        $pending = [];
        foreach (is_array($raw['pending'] ?? null) ? $raw['pending'] : [] as $id) if (is_string($id)) $pending[] = $id;
        $questions = [];
        foreach (is_array($raw['questions'] ?? null) ? $raw['questions'] : [] as $question) {
            if (!is_array($question)) continue;
            $id = is_string($question['id'] ?? null) ? $question['id'] : '';
            $text = is_string($question['text'] ?? null) ? $question['text'] : '';
            if ($id === '' || $text === '') continue;
            $options = [];
            foreach (is_array($question['options'] ?? null) ? $question['options'] : [] as $option) {
                if (!is_array($option) || !is_string($option['entity'] ?? null)) continue;
                $options[] = ['id' => (string)($option['id'] ?? ''), 'label' => mb_substr((string)($option['label'] ?? ''), 0, 200),
                    'entity' => $option['entity'], 'kind' => mb_substr((string)($option['kind'] ?? ''), 0, 40)];
            }
            $questions[] = ['id' => $id, 'text' => mb_substr($text, 0, 500), 'status' => ($question['status'] ?? '') === 'answered' ? 'answered' : 'open',
                'answer' => is_string($question['answer'] ?? null) ? mb_substr($question['answer'], 0, self::MAX_TEXT) : null, 'options' => $options];
        }
        return ['id' => is_string($raw['id'] ?? null) && $raw['id'] !== '' ? mb_substr($raw['id'], 0, 60) : 'dialog-1',
            'topic' => is_string($raw['topic'] ?? null) ? mb_substr($raw['topic'], 0, 60) : null,
            'focus' => is_string($raw['focus'] ?? null) ? $raw['focus'] : null,
            'context' => array_values(array_unique($context)), 'history' => $history, 'pending' => array_values(array_unique($pending)), 'questions' => $questions];
    }

    private function openQuestions(array $questions, array $pending): array
    {
        $out = [];
        foreach ($questions as $question) if ($question['status'] === 'open' && in_array($question['id'], $pending, true)) $out[] = $question;
        return $out;
    }

    private function answerQuestion(string $text, array $questions): ?array
    {
        $question = $questions[0];
        $words = $this->words($text);
        $scored = [];
        $ordinal = (bool)preg_match('/^(?:перв|втор|трет|четв|пят)/u', mb_strtolower(trim($text)));
        foreach ($question['options'] as $index => $option) {
            $haystack = mb_strtolower($option['label'] . ' ' . $option['entity'] . ' ' . $option['kind']);
            $score = str_contains($haystack, mb_strtolower(trim($text))) && mb_strlen(trim($text)) >= 3 ? 1000 : 0;
            foreach ($words as $word) if (mb_strlen($word) >= 3 && str_contains($haystack, $word)) $score += mb_strlen($word);
            if ($ordinal && $index === 0) $score += 1;
            if ($score > 0 && $option['entity'] !== '') $scored[] = ['option' => $option, 'score' => $score];
        }
        $best = 0;
        foreach ($scored as $item) $best = max($best, $item['score']);
        $matches = array_values(array_filter($scored, static fn($item) => $item['score'] === $best));
        if ($best === 0 || count($matches) !== 1) return null;
        return ['id' => $question['id'], 'entity' => $matches[0]['option']['entity']];
    }

    private function ambiguousQuestion(string $text, array $mentions): array
    {
        $labels = ['country' => 'страна', 'continent' => 'континент', 'city' => 'город', 'place' => 'место', 'river' => 'река',
            'mountain' => 'гора', 'ocean' => 'океан', 'scientist' => 'учёный', 'person' => 'человек', 'artist' => 'художник',
            'writer' => 'писатель', 'composer' => 'композитор', 'organ' => 'орган', 'system' => 'система', 'organism' => 'организм',
            'work' => 'произведение', 'book' => 'книга', 'movement' => 'направление', 'discovery' => 'открытие'];
        $options = [];
        foreach ($mentions as $index => $mention) {
            $kind = (string)($mention['kind'] ?? '');
            $options[] = ['id' => 'm' . ($index + 1), 'label' => $mention['title'] . ($kind !== '' ? ' (' . ($labels[$kind] ?? $kind) . ')' : ''),
                'entity' => $mention['id'], 'kind' => $kind];
        }
        return ['id' => 'q1', 'text' => 'Вы имеете в виду ' . implode(' или ', array_map(static fn($o) => '«' . $o['label'] . '»', $options)) . '?',
            'status' => 'open', 'answer' => null, 'options' => $options];
    }

    private function describe(string $entity): array
    {
        $result = $this->reason->explain($entity);
        return [$result['text'], array_values(array_map(static fn($fact) => (string)($fact['id'] ?? ''), $result['facts']))];
    }

    private function answerAbout(string $focus, string $text, array $state): array
    {
        $question = $text;
        if (!preg_match('/(?:когда|где|кто|что|почему|столиц|сколько)/iu', $question)) {
            [$reply, $evidence] = $this->describe($focus);
            return [$reply, $evidence, true];
        }
        $answer = $this->reason->qa($question . ' ' . $this->title($focus));
        $evidence = $this->evidenceFor([$focus]);
        if (preg_match('/^Не знаю/iu', (string)($answer['answer'] ?? ''))) return ['', $evidence, false];
        return [$answer['answer'], $evidence, true];
    }

    private function model(array $state, array $questions, string $text): array
    {
        if (!RitaAsk::available()) {
            return $this->finish($state, $questions, 'Не знаю ответа на этот вопрос: символические знания его не покрывают.', 'unknown', []);
        }
        $context = ['goal' => $text, 'history' => array_slice($state['history'], -6), 'facts' => [], 'links' => [], 'topic' => null];
        $focus = $state['focus'] ?? null;
        if ($focus !== null) {
            $context['topic'] = $this->title($focus);
            foreach (is_array($this->snapshot['tables']['fact'] ?? null) ? $this->snapshot['tables']['fact'] : [] as $fact) {
                if (is_array($fact) && ($fact['subject'] ?? null) === $focus) $context['facts'][] = $fact;
                if (count($context['facts']) >= 20) break;
            }
            foreach (is_array($this->snapshot['tables']['link'] ?? null) ? $this->snapshot['tables']['link'] : [] as $link) {
                if (is_array($link) && ($link['from_id'] ?? null) === $focus) $context['links'][] = $link;
                if (count($context['links']) >= 20) break;
            }
        }
        $reply = RitaAsk::ask($text, $context);
        if ($reply === null) {
            return $this->finish($state, $questions, 'Ответа нет: провайдер свободной беглости недоступен или не ответил.', 'unknown', []);
        }
        $result = $this->finish($state, $questions, $reply['text'], 'model', []);
        $result['model'] = $reply['model'];
        return $result;
    }

    private function finish(array $state, array $questions, string $reply, string $source, array $evidence): array
    {
        $state['questions'] = $questions;
        $state['pending'] = array_values(array_map(static fn($q) => $q['id'], array_filter($questions, static fn($q) => $q['status'] === 'open')));
        $state['history'][] = ['role' => 'assistant', 'text' => mb_substr($reply, 0, self::MAX_TEXT)];
        $state['history'] = array_slice($state['history'], -self::MAX_HISTORY);
        $state['context'] = array_values(array_slice($state['context'], -self::MAX_CONTEXT));
        $state['topic'] = $state['focus'] ?? $state['topic'];
        $public = ['id', 'topic', 'focus', 'context', 'history', 'pending', 'questions'];
        $state = array_intersect_key($state, array_fill_keys($public, true));
        return ['format' => self::RUN_FORMAT, 'reply' => $reply, 'state' => $state,
            'questions' => array_map(static fn($q) => ['id' => $q['id'], 'text' => $q['text'], 'status' => $q['status'], 'answer' => $q['answer']], $questions),
            'evidence' => array_values(array_filter($evidence, static fn($id) => is_string($id) && $id !== '')), 'source' => $source];
    }

    private function remember(array &$state, string $id): void
    {
        if (!in_array($id, $state['context'], true)) $state['context'][] = $id;
        $state['context'] = array_values(array_slice($state['context'], -self::MAX_CONTEXT));
    }

    private function evidenceFor(array $ids): array
    {
        $out = [];
        foreach (is_array($this->snapshot['tables']['fact'] ?? null) ? $this->snapshot['tables']['fact'] : [] as $fact) {
            if (!is_array($fact) || !in_array($fact['subject'] ?? null, $ids, true)) continue;
            if (is_string($fact['id'] ?? null)) $out[] = $fact['id'];
            if (count($out) >= 10) break;
        }
        return $out;
    }

    private function isQuestion(string $text): bool
    {
        return (bool)preg_match('/(?:когда|где|кто|что|почему|столиц|сколько|\?)/iu', $text);
    }

    private function title(string $id): string
    {
        foreach (is_array($this->snapshot['tables']['entity'] ?? null) ? $this->snapshot['tables']['entity'] : [] as $entity) {
            if (is_array($entity) && ($entity['id'] ?? null) === $id && is_string($entity['title_ru'] ?? null)) return $entity['title_ru'];
        }
        return $id;
    }

    private function words(string $text): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text)) ?? '';
        return array_values(array_filter(preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: []));
    }
}
