<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Multi-turn symbolic dialogue over an explicit snapshot.
 *
 * State is supplied and returned by the caller: topic, focus, context,
 * history, open questions and pending question ids. On ambiguous mention the
 * engine asks a question instead of selecting a sense itself. Free fluency
 * needs an external provider; no provider is connected in this runtime, so
 * unavailable model turns stay explicitly "unknown" and never become facts.
 */
final class SymbolicDialogueEngine
{
    public const FORMAT = 'ithink-symbolic-dialogue/1';
    private const MAX_TEXT = 2000;
    private const MAX_HISTORY = 50;
    private const MAX_CONTEXT = 10;

    /** @var array<string,mixed> */
    private array $snapshot;
    private SnapshotKnowledgeReasoner $reason;
    private EntityAmbiguityResolver $ambiguity;

    /**
     * @param array<string,mixed> $snapshot
     */
    public function __construct(array $snapshot = [])
    {
        $this->snapshot = $snapshot;
        $this->reason = new SnapshotKnowledgeReasoner($snapshot);
        $this->ambiguity = new EntityAmbiguityResolver($snapshot);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['state', 'text', 'use_model', 'snapshot'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown dialogue field: ' . $key . '.');
            }
        }
        if (isset($input['snapshot'])) {
            if (!is_array($input['snapshot'])) {
                throw new InvalidArgumentException('snapshot must be an array.');
            }
            $this->snapshot = $input['snapshot'];
            $this->reason = new SnapshotKnowledgeReasoner($this->snapshot);
            $this->ambiguity = new EntityAmbiguityResolver($this->snapshot);
        }
        $text = is_string($input['text'] ?? null) ? trim($input['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) {
            throw new InvalidArgumentException('text: must be a non-empty string up to ' . self::MAX_TEXT . ' chars.');
        }
        $useModel = $input['use_model'] ?? true;
        if (!is_bool($useModel)) {
            throw new InvalidArgumentException('use_model must be a boolean.');
        }
        $state = $this->state($input['state'] ?? null);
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
        foreach ($mentions as $mention) {
            if (!in_array($mention['id'], $ids, true)) {
                $ids[] = $mention['id'];
            }
        }

        if (count($ids) >= 2 && preg_match('/сравн/iu', $text)) {
            $a = $state['focus'] ?? $ids[0];
            $b = $ids[0] === $a ? $ids[1] : $ids[0];
            $result = $this->reason->compare($a, $b);
            $this->remember($state, $a);
            $this->remember($state, $b);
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
            if (!in_array($question['id'], $state['pending'], true)) {
                $state['pending'][] = $question['id'];
            }
            return $this->finish($state, $questions, $question['text'], 'symbolic', []);
        }

        if (count($ids) === 1) {
            $focus = $ids[0];
            $state['focus'] = $focus;
            $this->remember($state, $focus);
            if ($this->isQuestion($text)) {
                [$reply, $evidence, $known] = $this->answerAbout($focus, $text, $state);
                if ($known) {
                    return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
                }
                if ($useModel) {
                    return $this->model($state, $questions, $text);
                }
                return $this->finish($state, $questions, 'Не знаю ответа на этот вопрос о «' . $this->title($focus) . '».', 'unknown', $evidence);
            }
            [$reply, $evidence] = $this->describe($focus);
            return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
        }

        if (($state['focus'] ?? null) !== null) {
            $focus = $state['focus'];
            if (preg_match('/(?:похож|ещё|еще)/iu', $text)) {
                $similar = array_values(array_filter(
                    $this->reason->analogy($focus, 10),
                    static fn ($item) => $item['id'] !== $focus
                ));
                if ($similar !== []) {
                    $reply = 'Похожие: ' . implode(', ', array_map(static fn ($item) => $item['title'], array_slice($similar, 0, 5))) . '.';
                    return $this->finish($state, $questions, $reply, 'symbolic', $this->evidenceFor([$focus]));
                }
            }
            if ($this->isQuestion($text)) {
                [$reply, $evidence, $known] = $this->answerAbout($focus, $text, $state);
                if ($known) {
                    return $this->finish($state, $questions, $reply, 'symbolic', $evidence);
                }
            }
            if ($useModel) {
                return $this->model($state, $questions, $text);
            }
            return $this->finish($state, $questions, 'Уточните вопрос о выбранной теме «' . $this->title($focus) . '».', 'unknown', []);
        }

        if ($useModel) {
            return $this->model($state, $questions, $text);
        }
        return $this->finish($state, $questions, 'Не знаю такого понятия. Уточните, о чём идёт речь.', 'unknown', []);
    }

    /**
     * @param mixed $raw
     * @return array<string,mixed>
     */
    private function state(mixed $raw): array
    {
        if ($raw === null) {
            $raw = [];
        }
        if (!is_array($raw) || ($raw !== [] && array_is_list($raw))) {
            throw new InvalidArgumentException('state must be an object.');
        }
        $allowed = ['id', 'topic', 'context', 'history', 'pending', 'questions', 'focus'];
        foreach (array_keys($raw) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('state: unknown field ' . $key . '.');
            }
        }
        $context = [];
        $rawContext = $raw['context'] ?? [];
        if (is_string($rawContext)) {
            $rawContext = [$rawContext];
        }
        if (!is_array($rawContext)) {
            throw new InvalidArgumentException('state.context must be a list of identifiers.');
        }
        foreach ($rawContext as $id) {
            if (is_string($id) && trim($id) !== '') {
                $context[] = trim($id);
            }
        }
        $history = [];
        foreach (is_array($raw['history'] ?? null) ? $raw['history'] : [] as $turn) {
            if (!is_array($turn)) {
                continue;
            }
            $role = ($turn['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
            $value = is_string($turn['text'] ?? null) ? mb_substr($turn['text'], 0, self::MAX_TEXT) : '';
            if ($value !== '') {
                $history[] = ['role' => $role, 'text' => $value];
            }
        }
        $pending = [];
        foreach (is_array($raw['pending'] ?? null) ? $raw['pending'] : [] as $id) {
            if (is_string($id)) {
                $pending[] = $id;
            }
        }
        $questions = [];
        foreach (is_array($raw['questions'] ?? null) ? $raw['questions'] : [] as $question) {
            if (!is_array($question)) {
                continue;
            }
            $id = is_string($question['id'] ?? null) ? $question['id'] : '';
            $text = is_string($question['text'] ?? null) ? $question['text'] : '';
            if ($id === '' || $text === '') {
                continue;
            }
            $options = [];
            foreach (is_array($question['options'] ?? null) ? $question['options'] : [] as $option) {
                if (!is_array($option) || !is_string($option['entity'] ?? null)) {
                    continue;
                }
                $options[] = [
                    'id' => (string) ($option['id'] ?? ''),
                    'label' => mb_substr((string) ($option['label'] ?? ''), 0, 200),
                    'entity' => $option['entity'],
                    'kind' => mb_substr((string) ($option['kind'] ?? ''), 0, 40),
                ];
            }
            $questions[] = [
                'id' => $id,
                'text' => mb_substr($text, 0, 500),
                'status' => ($question['status'] ?? '') === 'answered' ? 'answered' : 'open',
                'answer' => is_string($question['answer'] ?? null) ? mb_substr($question['answer'], 0, self::MAX_TEXT) : null,
                'options' => $options,
            ];
        }
        return [
            'id' => is_string($raw['id'] ?? null) && $raw['id'] !== '' ? mb_substr($raw['id'], 0, 60) : 'dialog-1',
            'topic' => is_string($raw['topic'] ?? null) ? mb_substr($raw['topic'], 0, 60) : null,
            'focus' => is_string($raw['focus'] ?? null) ? $raw['focus'] : null,
            'context' => array_values(array_unique($context)),
            'history' => $history,
            'pending' => array_values(array_unique($pending)),
            'questions' => $questions,
        ];
    }

    /**
     * @param list<array<string,mixed>> $questions
     * @param list<string> $pending
     * @return list<array<string,mixed>>
     */
    private function openQuestions(array $questions, array $pending): array
    {
        $out = [];
        foreach ($questions as $question) {
            if ($question['status'] === 'open' && in_array($question['id'], $pending, true)) {
                $out[] = $question;
            }
        }
        return $out;
    }

    /**
     * @param list<array<string,mixed>> $questions
     * @return array{id: string, entity: string}|null
     */
    private function answerQuestion(string $text, array $questions): ?array
    {
        $question = $questions[0];
        $words = $this->words($text);
        $scored = [];
        $ordinal = (bool) preg_match('/^(?:перв|втор|трет|четв|пят)/u', mb_strtolower(trim($text)));
        foreach ($question['options'] as $index => $option) {
            $haystack = mb_strtolower($option['label'] . ' ' . $option['entity'] . ' ' . $option['kind']);
            $score = str_contains($haystack, mb_strtolower(trim($text))) && mb_strlen(trim($text)) >= 3 ? 1000 : 0;
            foreach ($words as $word) {
                if (mb_strlen($word) >= 3 && str_contains($haystack, $word)) {
                    $score += mb_strlen($word);
                }
            }
            if ($ordinal && $index === 0) {
                $score += 1;
            }
            if ($score > 0 && $option['entity'] !== '') {
                $scored[] = ['option' => $option, 'score' => $score];
            }
        }
        $best = 0;
        foreach ($scored as $item) {
            $best = max($best, $item['score']);
        }
        $matches = array_values(array_filter($scored, static fn ($item) => $item['score'] === $best));
        if ($best === 0 || count($matches) !== 1) {
            return null;
        }
        return ['id' => $question['id'], 'entity' => $matches[0]['option']['entity']];
    }

    /**
     * @param list<array{id: string, title: string, kind: string}> $mentions
     * @return array<string,mixed>
     */
    private function ambiguousQuestion(string $text, array $mentions): array
    {
        $labels = [
            'country' => 'страна', 'continent' => 'континент', 'city' => 'город', 'place' => 'место',
            'river' => 'река', 'mountain' => 'гора', 'ocean' => 'океан', 'scientist' => 'учёный',
            'person' => 'человек', 'artist' => 'художник', 'writer' => 'писатель', 'composer' => 'композитор',
            'organ' => 'орган', 'system' => 'система', 'organism' => 'организм', 'work' => 'произведение',
            'book' => 'книга', 'movement' => 'направление', 'discovery' => 'открытие',
        ];
        $options = [];
        foreach ($mentions as $index => $mention) {
            $kind = (string) ($mention['kind'] ?? '');
            $options[] = [
                'id' => 'm' . ($index + 1),
                'label' => $mention['title'] . ($kind !== '' ? ' (' . ($labels[$kind] ?? $kind) . ')' : ''),
                'entity' => $mention['id'],
                'kind' => $kind,
            ];
        }
        return [
            'id' => 'q1',
            'text' => 'Вы имеете в виду ' . implode(' или ', array_map(static fn ($o) => '«' . $o['label'] . '»', $options)) . '?',
            'status' => 'open',
            'answer' => null,
            'options' => $options,
        ];
    }

    /**
     * @return array{0: string, 1: list<string>}
     */
    private function describe(string $entity): array
    {
        $result = $this->reason->explain($entity);
        return [
            $result['text'],
            array_values(array_map(static fn ($fact) => (string) ($fact['id'] ?? ''), $result['facts'])),
        ];
    }

    /**
     * @param array<string,mixed> $state
     * @return array{0: string, 1: list<string>, 2: bool}
     */
    private function answerAbout(string $focus, string $text, array $state): array
    {
        $question = $text;
        if (!preg_match('/(?:когда|где|кто|что|почему|столиц|сколько)/iu', $question)) {
            [$reply, $evidence] = $this->describe($focus);
            return [$reply, $evidence, true];
        }
        $answer = $this->reason->qa($question . ' ' . $this->title($focus));
        $evidence = $this->evidenceFor([$focus]);
        if (preg_match('/^Не знаю/iu', (string) ($answer['answer'] ?? ''))) {
            return ['', $evidence, false];
        }
        return [$answer['answer'], $evidence, true];
    }

    /**
     * External free-fluency provider is not connected in this runtime.
     *
     * @param array<string,mixed> $state
     * @param list<array<string,mixed>> $questions
     * @return array<string,mixed>
     */
    private function model(array $state, array $questions, string $text): array
    {
        return $this->finish(
            $state,
            $questions,
            'Не знаю ответа на этот вопрос: символические знания его не покрывают.',
            'unknown',
            []
        );
    }

    /**
     * @param array<string,mixed> $state
     * @param list<array<string,mixed>> $questions
     * @param list<string> $evidence
     * @return array<string,mixed>
     */
    private function finish(array $state, array $questions, string $reply, string $source, array $evidence): array
    {
        $state['questions'] = $questions;
        $state['pending'] = array_values(array_map(
            static fn ($q) => $q['id'],
            array_filter($questions, static fn ($q) => $q['status'] === 'open')
        ));
        $state['history'][] = ['role' => 'assistant', 'text' => mb_substr($reply, 0, self::MAX_TEXT)];
        $state['history'] = array_slice($state['history'], -self::MAX_HISTORY);
        $state['context'] = array_values(array_slice($state['context'], -self::MAX_CONTEXT));
        $state['topic'] = $state['focus'] ?? $state['topic'];
        $public = ['id', 'topic', 'focus', 'context', 'history', 'pending', 'questions'];
        $state = array_intersect_key($state, array_fill_keys($public, true));
        return [
            'format' => self::FORMAT,
            'reply' => $reply,
            'state' => $state,
            'questions' => array_map(
                static fn ($q) => ['id' => $q['id'], 'text' => $q['text'], 'status' => $q['status'], 'answer' => $q['answer']],
                $questions
            ),
            'evidence' => array_values(array_filter($evidence, static fn ($id) => is_string($id) && $id !== '')),
            'source' => $source,
        ];
    }

    /**
     * @param array<string,mixed> $state
     */
    private function remember(array &$state, string $id): void
    {
        if (!in_array($id, $state['context'], true)) {
            $state['context'][] = $id;
        }
        $state['context'] = array_values(array_slice($state['context'], -self::MAX_CONTEXT));
    }

    /**
     * @param list<string> $ids
     * @return list<string>
     */
    private function evidenceFor(array $ids): array
    {
        $out = [];
        $tables = $this->snapshot['tables'] ?? null;
        $facts = is_array($tables) && is_array($tables['fact'] ?? null) ? $tables['fact'] : [];
        foreach ($facts as $fact) {
            if (!is_array($fact) || !in_array($fact['subject'] ?? null, $ids, true)) {
                continue;
            }
            if (is_string($fact['id'] ?? null)) {
                $out[] = $fact['id'];
            }
            if (count($out) >= 10) {
                break;
            }
        }
        return $out;
    }

    private function isQuestion(string $text): bool
    {
        return (bool) preg_match('/(?:когда|где|кто|что|почему|столиц|сколько|\?)/iu', $text);
    }

    private function title(string $id): string
    {
        $tables = $this->snapshot['tables'] ?? null;
        $entities = is_array($tables) && is_array($tables['entity'] ?? null) ? $tables['entity'] : [];
        foreach ($entities as $entity) {
            if (is_array($entity) && ($entity['id'] ?? null) === $id && is_string($entity['title_ru'] ?? null)) {
                return $entity['title_ru'];
            }
        }
        return $id;
    }

    /**
     * @return list<string>
     */
    private function words(string $text): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text)) ?? '';
        return array_values(array_filter(preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: []));
    }
}
