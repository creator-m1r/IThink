<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Deterministic question answering, explanation, comparison, analogy,
 * reachability and transitive inference over an explicit knowledge snapshot.
 *
 * The source's SQL-backed world is represented by a plain snapshot array with
 * tables: entity, link, fact, reason, answer_tpl, lemma, ending. Nothing is
 * read from or written to a database. Answers keep the source's templates and
 * fall back to explicit "unknown" statements when data is missing.
 * Interface status: answer candidate, not a verified fact.
 */
final class SnapshotKnowledgeReasoner
{
    public const FORMAT = 'ithink-snapshot-reason/1';

    /** @var array<string,mixed> */
    private array $snapshot;

    /**
     * @param array<string,mixed> $snapshot
     */
    public function __construct(array $snapshot = [])
    {
        $this->snapshot = $snapshot;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['operation', 'snapshot', 'question', 'entity', 'a', 'b', 'rel', 'limit', 'state'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown snapshot reasoning field: ' . $key . '.');
            }
        }
        $snapshot = $input['snapshot'] ?? $this->snapshot;
        if (!is_array($snapshot)) {
            throw new InvalidArgumentException('snapshot must be an array.');
        }
        $operation = $input['operation'] ?? null;
        $allowedOperations = ['qa', 'explain', 'compare', 'analogy', 'deduce', 'infer', 'dialogue'];
        if (!is_string($operation) || !in_array($operation, $allowedOperations, true)) {
            throw new InvalidArgumentException('operation must be one of: ' . implode(', ', $allowedOperations) . '.');
        }
        $reasoner = new self($snapshot);
        $result = match ($operation) {
            'qa' => $reasoner->qa($this->requiredString($input, 'question')),
            'explain' => $reasoner->explain($this->requiredString($input, 'entity')),
            'compare' => $reasoner->compare($this->requiredString($input, 'a'), $this->requiredString($input, 'b')),
            'analogy' => $reasoner->analogy(
                $this->requiredString($input, 'entity'),
                $this->optionalLimit($input)
            ),
            'deduce' => $reasoner->deduce(
                $this->requiredString($input, 'entity'),
                $this->requiredString($input, 'rel')
            ),
            'infer' => $reasoner->infer($this->requiredString($input, 'entity')),
            'dialogue' => $reasoner->dialogue(
                is_array($input['state'] ?? null) ? $input['state'] : [],
                $this->requiredString($input, 'question')
            ),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
        ];
    }

    /**
     * Answer a question by matching question words and the longest entity title
     * mentioned in the question.
     *
     * @return array<string,mixed>
     */
    public function qa(string $question): array
    {
        $type = null;
        foreach (['when' => 'когда', 'where' => 'где', 'capital' => 'столиц', 'who' => 'кто', 'what' => 'что', 'why' => 'почему'] as $key => $word) {
            if (preg_match('/(?<![\p{L}])' . $word . '/iu', $question)) {
                $type = $key;
                break;
            }
        }
        $entity = $this->findEntity($question);
        $unknown = ['type' => $type, 'entity' => $entity['id'] ?? null, 'answer' => 'Не знаю ответа на этот вопрос.'];
        if ($entity === null || $type === null) {
            return $unknown;
        }

        $predicates = [
            'when' => ['year', 'born'],
            'where' => ['located_in', 'part_of'],
            'capital' => ['capital'],
            'who' => ['discovered', 'author', 'creator'],
            'what' => ['definition', 'description'],
            'why' => ['cause', 'reason'],
        ];
        $object = null;
        $predicate = null;
        foreach ($this->facts() as $fact) {
            if (($fact['subject'] ?? null) === $entity['id']
                && in_array($fact['predicate'] ?? '', $predicates[$type], true)
                && ($fact['object'] ?? '') !== '') {
                $object = $fact['object'];
                $predicate = $fact['predicate'];
                break;
            }
        }
        if ($object === null) {
            foreach ($this->links() as $link) {
                $reverse = $type === 'who';
                if (($link[$reverse ? 'to_id' : 'from_id'] ?? null) !== $entity['id']
                    || !in_array($link['rel'] ?? '', $predicates[$type], true)) {
                    continue;
                }
                $target = $link[$reverse ? 'from_id' : 'to_id'] ?? null;
                foreach ($this->entities() as $other) {
                    if (($other['id'] ?? null) === $target) {
                        $object = $other['title_ru'];
                        $predicate = $link['rel'];
                        break;
                    }
                }
                if ($object !== null) {
                    break;
                }
            }
        }
        if ($object === null) {
            return $unknown;
        }
        if ($predicate === 'born' && ($form = $this->bornForm($entity)) !== null) {
            return [
                'type' => $type,
                'entity' => $entity['id'],
                'answer' => $entity['title_ru'] . ' ' . $form . ': ' . $object . '.',
            ];
        }
        foreach ($this->entities() as $other) {
            if (($other['id'] ?? null) === $object) {
                $object = $other['title_ru'];
                break;
            }
        }
        $templateId = $type === 'capital' ? 'definition' : $type;
        $template = null;
        foreach ($this->templates() as $tpl) {
            if (($tpl['id'] ?? null) === $templateId) {
                $template = $tpl['template'];
                break;
            }
        }
        $template = $template ?? '{title}: {object}.';
        $answer = strtr($template, [
            '{title}' => $entity['title_ru'],
            '{predicate}' => $predicate,
            '{object}' => $object,
            '{fact_line}' => $object,
        ]);
        return ['type' => $type, 'entity' => $entity['id'], 'answer' => $answer];
    }

    /**
     * @return array<string,mixed>
     */
    public function explain(string $entity): array
    {
        $entities = [];
        foreach ($this->entities() as $item) {
            $entities[$item['id']] = $item;
        }
        if (!isset($entities[$entity])) {
            throw new InvalidArgumentException('Entity not found.');
        }
        $item = $entities[$entity];
        $facts = array_values(array_filter($this->facts(), static fn ($fact) => ($fact['subject'] ?? null) === $entity));
        $links = array_values(array_filter(
            $this->links(),
            static fn ($link) => ($link['from_id'] ?? null) === $entity && in_array($link['rel'] ?? '', ['part_of', 'is_a', 'located_in'], true)
        ));
        $kinds = [
            'organ' => 'орган', 'country' => 'страна', 'scientist' => 'учёный', 'person' => 'человек',
            'system' => 'система', 'organism' => 'организм', 'kingdom' => 'царство', 'class' => 'класс',
            'continent' => 'материк', 'ocean' => 'океан', 'river' => 'река', 'mountain' => 'гора',
        ];
        $kind = $kinds[$item['kind'] ?? ''] ?? 'понятие';
        $labels = [
            'function' => 'функция', 'capital' => 'столица', 'field' => 'область', 'country' => 'страна',
            'born' => 'год рождения', 'died' => 'год смерти', 'population' => 'население', 'area' => 'площадь',
        ];
        $details = [];
        foreach ($facts as $fact) {
            $value = $fact['object'] ?? '';
            if ($value === '') {
                continue;
            }
            $predicate = $fact['predicate'] ?? '';
            $details[] = ($labels[$predicate] ?? $predicate) . ': ' . ($entities[$value]['title_ru'] ?? $value);
            if ($predicate === 'born' && ($form = $this->bornForm($item)) !== null) {
                $details[] = $form . ': ' . $value;
            }
        }
        $relations = ['part_of' => 'часть', 'is_a' => 'относится к', 'located_in' => 'находится в'];
        foreach ($links as $link) {
            $details[] = $relations[$link['rel']] . ': ' . ($entities[$link['to_id']]['title_ru'] ?? $link['to_id']);
        }
        $template = '{title} — это {object} ({predicate}).';
        foreach ($this->templates() as $tpl) {
            if (($tpl['id'] ?? null) === 'definition') {
                $template = $tpl['template'];
                break;
            }
        }
        $text = strtr($template, [
            '{title}' => $item['title_ru'] ?? $entity,
            '{object}' => $kind,
            '{predicate}' => implode('; ', $details) ?: 'нет дополнительных данных',
            '{fact_line}' => implode('; ', $details),
        ]);
        return ['entity' => $entity, 'text' => $text, 'facts' => $facts, 'links' => $links];
    }

    /**
     * @return array<string,mixed>
     */
    public function compare(string $a, string $b): array
    {
        $entities = [];
        foreach ($this->entities() as $entity) {
            $entities[$entity['id']] = $entity;
        }
        if (!isset($entities[$a], $entities[$b])) {
            throw new InvalidArgumentException('Entity not found.');
        }

        $values = [[], []];
        foreach ([$a, $b] as $i => $id) {
            if (($entities[$id]['kind'] ?? '') !== '') {
                $values[$i]['kind']['kind'][] = $entities[$id]['kind'];
            }
            foreach ($this->links() as $link) {
                if (($link['from_id'] ?? null) === $id) {
                    $values[$i]['link'][$link['rel']][] = $link['to_id'];
                }
            }
            foreach ($this->facts() as $fact) {
                if (($fact['subject'] ?? null) === $id) {
                    $values[$i]['fact'][$fact['predicate']][] = $fact['object'];
                }
            }
        }
        $common = [];
        $different = [];
        foreach (['kind', 'link', 'fact'] as $source) {
            $keys = array_unique(array_merge(array_keys($values[0][$source] ?? []), array_keys($values[1][$source] ?? [])));
            sort($keys, SORT_STRING);
            foreach ($keys as $predicate) {
                $left = array_values(array_unique($values[0][$source][$predicate] ?? []));
                $right = array_values(array_unique($values[1][$source][$predicate] ?? []));
                sort($left, SORT_STRING);
                sort($right, SORT_STRING);
                $shared = array_values(array_intersect($left, $right));
                $onlyA = array_values(array_diff($left, $right));
                $onlyB = array_values(array_diff($right, $left));
                if ($shared) {
                    $common[] = ['source' => $source, 'predicate' => $predicate, 'values' => $shared];
                }
                if ($onlyA || $onlyB) {
                    $different[] = ['source' => $source, 'predicate' => $predicate, 'a' => $onlyA, 'b' => $onlyB];
                }
            }
        }
        $display = static function (array $items, bool $difference) use ($entities, $a, $b): string {
            $name = static fn ($value) => $entities[$value]['title_ru'] ?? $value;
            $lines = [];
            foreach ($items as $item) {
                if ($difference) {
                    $lines[] = $item['predicate'] . ': ' . $entities[$a]['title_ru'] . ' — '
                        . (implode(', ', array_map($name, $item['a'])) ?: 'нет данных') . '; '
                        . $entities[$b]['title_ru'] . ' — '
                        . (implode(', ', array_map($name, $item['b'])) ?: 'нет данных');
                } else {
                    $lines[] = $item['predicate'] . ': ' . implode(', ', array_map($name, $item['values']));
                }
            }
            return implode('; ', $lines) ?: 'нет данных';
        };
        $template = '{common}. {different}.';
        foreach ($this->templates() as $tpl) {
            if (($tpl['id'] ?? null) === 'compare') {
                $template = $tpl['template'];
                break;
            }
        }
        return [
            'a' => $a,
            'b' => $b,
            'common' => $common,
            'different' => $different,
            'text' => strtr($template, [
                '{common}' => $display($common, false),
                '{different}' => $display($different, true),
            ]),
        ];
    }

    /**
     * @return list<array<string,mixed>>
     */
    public function analogy(string $entity, int $limit = 5): array
    {
        $entities = [];
        foreach ($this->entities() as $item) {
            $entities[$item['id']] = $item;
        }
        if (!isset($entities[$entity])) {
            throw new InvalidArgumentException('Entity not found.');
        }

        $features = [];
        foreach ($this->links() as $link) {
            if (!empty($link['rel']) && isset($link['from_id'])) {
                $features[$link['from_id']]['link'][$link['rel']] = true;
            }
        }
        foreach ($this->facts() as $fact) {
            if (!empty($fact['predicate']) && isset($fact['subject'])) {
                $features[$fact['subject']]['fact'][$fact['predicate']] = true;
            }
        }
        $result = [];
        foreach ($entities as $id => $item) {
            if (($item['kind'] ?? null) !== ($entities[$entity]['kind'] ?? null)) {
                continue;
            }
            $common = [];
            foreach (['link', 'fact'] as $source) {
                $names = array_keys(array_intersect_key($features[$entity][$source] ?? [], $features[$id][$source] ?? []));
                sort($names, SORT_STRING);
                foreach ($names as $name) {
                    $common[] = ['source' => $source, 'predicate' => $name];
                }
            }
            $result[] = [
                'id' => $id,
                'title' => $item['title_ru'] ?? '',
                'score' => count($common),
                'common' => $common,
            ];
        }
        usort($result, static function ($a, $b) use ($entity) {
            return ($b['score'] <=> $a['score'])
                ?: (($b['id'] === $entity) <=> ($a['id'] === $entity))
                ?: strcmp($a['id'], $b['id']);
        });
        return array_slice($result, 0, max(0, $limit));
    }

    /**
     * @return array<string,mixed>
     */
    public function deduce(string $entity, string $rel): array
    {
        $edges = [];
        foreach ($this->links() as $link) {
            if (($link['rel'] ?? null) === $rel) {
                $edges[$link['from_id']][] = $link['to_id'];
            }
        }
        foreach ($edges as &$targets) {
            sort($targets, SORT_STRING);
        }
        unset($targets);
        $seen = [$entity => true];
        $queue = [$entity];
        $reachable = [];
        for ($i = 0; $i < count($queue); $i++) {
            foreach ($edges[$queue[$i]] ?? [] as $target) {
                if (isset($seen[$target])) {
                    continue;
                }
                $seen[$target] = true;
                $queue[] = $target;
                $reachable[] = $target;
            }
        }
        return ['entity' => $entity, 'rel' => $rel, 'reachable' => $reachable];
    }

    /**
     * @return array<string,mixed>
     */
    public function infer(string $entity): array
    {
        $relations = ['part_of', 'located_in', 'is_a'];
        foreach ($this->reasons() as $rule) {
            if (($rule['kind'] ?? '') !== 'transitive') {
                continue;
            }
            $value = $rule['rule'] ?? '';
            $decoded = is_string($value) ? json_decode($value, true) : $value;
            $rel = is_array($decoded) ? ($decoded['rel'] ?? null) : $value;
            if (is_string($rel) && preg_match('/^[a-z][a-z0-9_]*$/', $rel)) {
                $relations[] = $rel;
            }
        }
        $facts = [];
        foreach (array_unique($relations) as $rel) {
            foreach ($this->deduce($entity, $rel)['reachable'] as $target) {
                $facts[] = ['subject' => $entity, 'predicate' => $rel, 'object' => $target];
            }
        }
        return ['entity' => $entity, 'facts' => $facts];
    }

    /**
     * Single-turn symbolic dialogue compatible with the source behaviour.
     *
     * @param array<string,mixed> $state
     * @return array<string,mixed>
     */
    public function dialogue(array $state, string $text): array
    {
        $context = null;
        foreach ($this->entities() as $item) {
            if (is_string($state['context'] ?? null) && ($item['id'] ?? null) === $state['context']) {
                $context = $item;
                break;
            }
        }
        $mentioned = $this->findEntity($text);
        $reply = 'Уточните, о какой сущности идёт речь.';
        if (preg_match('/(?<!\p{L})сравни\p{L}*\s+с\s+/iu', $text)) {
            if ($context && $mentioned) {
                $reply = $this->compare($context['id'], $mentioned['id'])['text'];
            } elseif ($context) {
                $reply = 'Уточните, с чем сравнить.';
            }
        } elseif ($mentioned) {
            $context = $mentioned;
            $reply = $this->explain($context['id'])['text'];
        } elseif ($context && preg_match('/(?<!\p{L})(?:ещё|еще|похож\p{L}*)/iu', $text)) {
            $similar = array_values(array_filter(
                $this->analogy($context['id'], count($this->entities())),
                static fn ($item) => $item['id'] !== $context['id']
            ));
            $names = array_column(array_slice($similar, 0, 5), 'title');
            $reply = $names ? 'Похожие: ' . implode(', ', $names) . '.' : 'Похожие сущности не найдены.';
        } elseif ($context && preg_match('/(?<!\p{L})(?:когда|где|кто|что|почему|столиц)/iu', $text)) {
            $reply = $this->qa($text . ' ' . $context['title_ru'])['answer'];
        } elseif ($context) {
            $reply = 'Уточните вопрос о выбранной сущности.';
        }
        $id = $context['id'] ?? null;
        return ['reply' => $reply, 'context' => $id, 'next' => ['context' => $id]];
    }

    // ---------------------------------------------------------------------
    // Internal data access and morphology
    // ---------------------------------------------------------------------

    /**
     * @return array<string,mixed>|null
     */
    private function bornForm(array $entity): ?string
    {
        $gender = $entity['gender'] ?? null;
        if (($entity['number'] ?? null) === 'pl' || $gender === 'pl') {
            $gram = 'past_pl';
        } elseif (in_array($gender, ['m', 'f', 'n'], true)) {
            $gram = 'past_' . $gender;
        } else {
            return null;
        }
        foreach ($this->lemmas() as $lemma) {
            if (($lemma['lemma'] ?? null) !== 'родиться' || empty($lemma['paradigm'])) {
                continue;
            }
            $stem = $lemma['stem'] ?? '';
            if ($stem === '') {
                foreach ($this->endings() as $ending) {
                    $suffix = $ending['ending'] ?? null;
                    if (($ending['paradigm'] ?? null) === $lemma['paradigm']
                        && ($ending['gram'] ?? null) === 'inf'
                        && is_string($suffix)
                        && $suffix !== ''
                        && str_ends_with('родиться', $suffix)) {
                        $stem = substr('родиться', 0, -strlen($suffix));
                        break;
                    }
                }
            }
            if ($stem === '') {
                continue;
            }
            foreach ($this->endings() as $ending) {
                if (($ending['paradigm'] ?? null) === $lemma['paradigm']
                    && ($ending['gram'] ?? null) === $gram
                    && isset($ending['ending'])) {
                    $form = $stem . $ending['ending'];
                    return str_ends_with($form, 'ся') || str_ends_with($form, 'сь')
                        ? $form
                        : $form . ($gram === 'past_m' ? 'ся' : 'сь');
                }
            }
        }
        return ['past_m' => 'родился', 'past_f' => 'родилась', 'past_n' => 'родилось', 'past_pl' => 'родились'][$gram];
    }

    /**
     * @return array<string,mixed>|null
     */
    private function findEntity(string $text): ?array
    {
        $entity = null;
        $best = 0;
        foreach ($this->entities() as $candidate) {
            $title = $candidate['title_ru'] ?? '';
            if ($title === '') {
                continue;
            }
            preg_match_all('/[\p{L}\p{N}]+/u', $title, $words);
            $matches = count($words[0]) > 0;
            foreach ($words[0] as $word) {
                preg_match_all('/./u', $word, $chars);
                $prefix = implode('', array_slice($chars[0], 0, min(4, count($chars[0]))));
                if (!preg_match('/(?<![\p{L}\p{N}])' . preg_quote($prefix, '/') . '/iu', $text)) {
                    $matches = false;
                    break;
                }
            }
            $score = strlen($title);
            if ($matches && $score > $best) {
                $entity = $candidate;
                $best = $score;
            }
        }
        return $entity;
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function entities(): array
    {
        return $this->tableList('entity');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function links(): array
    {
        return $this->tableList('link');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function facts(): array
    {
        return $this->tableList('fact');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function reasons(): array
    {
        return $this->tableList('reason');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function templates(): array
    {
        return $this->tableList('answer_tpl');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function lemmas(): array
    {
        return $this->tableList('lemma');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function endings(): array
    {
        return $this->tableList('ending');
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function tableList(string $table): array
    {
        $tables = $this->snapshot['tables'] ?? null;
        if (!is_array($tables)) {
            return [];
        }
        $rows = $tables[$table] ?? null;
        if (!is_array($rows)) {
            return [];
        }
        $out = [];
        foreach ($rows as $row) {
            if (is_array($row)) {
                $out[] = $row;
            }
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function optionalLimit(array $input): int
    {
        $limit = $input['limit'] ?? 5;
        if (!is_int($limit) || $limit < 0) {
            throw new InvalidArgumentException('limit must be a non-negative integer.');
        }
        return $limit;
    }
}
