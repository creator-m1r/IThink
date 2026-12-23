<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\LimbicSystem;

use InvalidArgumentException;

/**
 * Layered resolution of a candidate motive or driving cause for a subject.
 *
 * Layers follow explicit data from specific to general: own drive, genus
 * drives, class rules, inert-class fallback and structural analogy. Rule and
 * analogy results are marked as hypotheses; no drive is promoted to fact and
 * no memory is queried or written.
 */
final class MotiveResolver
{
    public const FORMAT = 'ithink-motive-resolution/1';

    /** @var array<string,list<string>> */
    private array $isa = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function resolve(array $input): array
    {
        $subject = $input['subject'] ?? null;
        if (!is_string($subject) || trim($subject) === '') {
            throw new InvalidArgumentException('subject must be a non-empty string.');
        }
        $act = $input['act'] ?? null;
        if ($act !== null && (!is_string($act) || trim($act) === '')) {
            throw new InvalidArgumentException('act must be a non-empty string or null.');
        }
        $this->isa = $this->validateStringListMap($input['isa'] ?? [], 'isa');
        $drives = $this->validateDrivesMap($input['drives'] ?? [], 'drives');
        $rules = $this->validateDrivesMap($input['drive_rules'] ?? [], 'drive_rules');
        $analogies = $this->validateAnalogies($input['analogies'] ?? []);
        $heads = $this->validateStringMap($input['heads'] ?? [], 'heads');
        $livingClass = $input['living_class'] ?? null;
        $matterClass = $input['matter_class'] ?? null;
        foreach (['living_class' => $livingClass, 'matter_class' => $matterClass] as $field => $value) {
            if ($value !== null && (!is_string($value) || trim($value) === '')) {
                throw new InvalidArgumentException($field . ' must be a non-empty string or null.');
            }
        }

        $chain = $this->ancestors($subject);
        $result = null;

        foreach ($chain as $index => $concept) {
            foreach ($drives[$concept] ?? [] as $drive) {
                if ($act !== null && !$this->sameAct($act, $drive['act'])) {
                    continue;
                }
                if ($act === null && $index > 0) {
                    continue;
                }
                $result = [
                    'kind' => $drive['kind'],
                    'cause' => $drive['cause'],
                    'why' => $drive['why'],
                    'act' => $drive['act'],
                    'origin' => $index === 0 ? 'own' : 'genus:' . $this->head($heads, $concept),
                    'hypothesis' => false,
                    'layer' => $index === 0 ? 'own' : 'genus',
                    'origin_concept' => $concept,
                ];
                break 2;
            }
        }

        if ($result === null) {
            foreach ($chain as $concept) {
                $matched = $this->ruleFor($rules, $concept, $act);
                if ($matched !== null) {
                    $result = [
                        'kind' => $matched['kind'],
                        'cause' => $matched['cause'],
                        'why' => $matched['why'],
                        'act' => $act,
                        'origin' => 'class_rule:' . $this->head($heads, $concept),
                        'hypothesis' => true,
                        'layer' => 'class_rule',
                        'origin_concept' => $concept,
                    ];
                    break;
                }
            }
        }

        if ($result === null && $livingClass !== null && $matterClass !== null && !$this->isA($subject, $livingClass)) {
            foreach ($rules[$matterClass] ?? [] as $rule) {
                if ($rule['act'] !== '*') {
                    continue;
                }
                $result = [
                    'kind' => $rule['kind'],
                    'cause' => $rule['cause'],
                    'why' => $rule['why'],
                    'act' => $act,
                    'origin' => 'inert_rule',
                    'hypothesis' => true,
                    'layer' => 'inert_rule',
                    'origin_concept' => $matterClass,
                ];
                break;
            }
        }

        if ($result === null) {
            foreach ($analogies as $analogy) {
                foreach ($analogy['drives'] as $drive) {
                    if ($act !== null && !$this->sameAct($act, $drive['act'])) {
                        continue;
                    }
                    $result = [
                        'kind' => $drive['kind'],
                        'cause' => $drive['cause'],
                        'why' => $drive['why'],
                        'act' => $drive['act'],
                        'origin' => 'analogy:' . $this->head($heads, $analogy['subject']),
                        'hypothesis' => true,
                        'layer' => 'analogy',
                        'origin_concept' => $analogy['subject'],
                    ];
                    break 2;
                }
            }
        }

        return [
            'format' => self::FORMAT,
            'status' => 'MOTIVE_CANDIDATE_ONLY',
            'subject' => $subject,
            'requested_act' => $act,
            'result' => $result,
            'known' => $result !== null && $result['hypothesis'] === false,
            'layer' => $result['layer'] ?? null,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,list<array<string,mixed>>> $rules
     * @return array<string,mixed>|null
     */
    private function ruleFor(array $rules, string $concept, ?string $act): ?array
    {
        $need = $act === null ? '' : $act;
        $matches = [];
        foreach ($rules[$concept] ?? [] as $rule) {
            if ($rule['act'] === '*' || $rule['act'] === $need) {
                $matches[] = $rule;
            }
        }
        if ($matches === []) {
            return null;
        }
        usort($matches, static fn (array $a, array $b): int => strcmp($b['act'], $a['act']));
        return $matches[0];
    }

    private function sameAct(string $a, string $b): bool
    {
        return $a === $b || $this->isA($a, $b) || $this->isA($b, $a);
    }

    /** @return list<string> */
    private function ancestors(string $id): array
    {
        $out = [$id];
        $seen = [$id => true];
        $level = [$id];
        for ($depth = 0; $depth < 8 && $level !== []; $depth++) {
            $next = [];
            foreach ($level as $current) {
                foreach ($this->isa[$current] ?? [] as $parent) {
                    if (!isset($seen[$parent])) {
                        $seen[$parent] = true;
                        $next[] = $parent;
                        $out[] = $parent;
                    }
                }
            }
            $level = $next;
        }
        return $out;
    }

    private function isA(string $concept, string $target): bool
    {
        if ($concept === $target) {
            return true;
        }
        $visited = [$concept => true];
        $queue = [$concept];
        $head = 0;
        while ($head < count($queue)) {
            $current = $queue[$head++];
            foreach ($this->isa[$current] ?? [] as $parent) {
                if ($parent === $target) {
                    return true;
                }
                if (!isset($visited[$parent])) {
                    $visited[$parent] = true;
                    $queue[] = $parent;
                }
            }
        }
        return false;
    }

    /** @param array<string,string> $heads */
    private function head(array $heads, string $id): string
    {
        return $heads[$id] ?? $id;
    }

    /**
     * @param mixed $value
     * @return array<string,list<array{act:string,kind:string,cause:string,why:string}>>
     */
    private function validateDrivesMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of concept to drive list.');
        }
        $out = [];
        foreach ($value as $concept => $list) {
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_array($list) || !array_is_list($list)) {
                throw new InvalidArgumentException($field . ' values must be lists for: ' . $concept);
            }
            $normalized = [];
            foreach ($list as $index => $drive) {
                if (!is_array($drive)) {
                    throw new InvalidArgumentException('Drive at index ' . $index . ' must be an array for: ' . $concept);
                }
                foreach (['act', 'kind', 'cause', 'why'] as $key) {
                    if (!array_key_exists($key, $drive) || !is_string($drive[$key])) {
                        throw new InvalidArgumentException('Drive at index ' . $index . ' requires string ' . $key . ' for: ' . $concept);
                    }
                }
                $normalized[] = [
                    'act' => $drive['act'],
                    'kind' => $drive['kind'],
                    'cause' => $drive['cause'],
                    'why' => $drive['why'],
                ];
            }
            $out[$concept] = $normalized;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{subject:string,drives:list<array{act:string,kind:string,cause:string,why:string}>}>
     */
    private function validateAnalogies(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('analogies must be a list.');
        }
        $out = [];
        foreach ($value as $index => $analogy) {
            if (!is_array($analogy)) {
                throw new InvalidArgumentException('Analogy at index ' . $index . ' must be an array.');
            }
            $subject = $analogy['subject'] ?? null;
            if (!is_string($subject) || trim($subject) === '') {
                throw new InvalidArgumentException('Analogy at index ' . $index . ' requires non-empty subject.');
            }
            $drives = $analogy['drives'] ?? null;
            if (!is_array($drives) || !array_is_list($drives)) {
                throw new InvalidArgumentException('Analogy drives must be a list at index ' . $index . '.');
            }
            $normalized = [];
            foreach ($drives as $driveIndex => $drive) {
                if (!is_array($drive)) {
                    throw new InvalidArgumentException('Analogy drive at index ' . $driveIndex . ' must be an array.');
                }
                foreach (['act', 'kind', 'cause', 'why'] as $key) {
                    if (!array_key_exists($key, $drive) || !is_string($drive[$key])) {
                        throw new InvalidArgumentException('Analogy drive requires string ' . $key . ' at index ' . $driveIndex . '.');
                    }
                }
                $normalized[] = [
                    'act' => $drive['act'],
                    'kind' => $drive['kind'],
                    'cause' => $drive['cause'],
                    'why' => $drive['why'],
                ];
            }
            $out[] = ['subject' => $subject, 'drives' => $normalized];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateStringListMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of concept to string list.');
        }
        $out = [];
        foreach ($value as $key => $items) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_array($items) || !array_is_list($items)) {
                throw new InvalidArgumentException($field . ' values must be lists for: ' . $key);
            }
            $list = [];
            foreach ($items as $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException($field . ' items must be non-empty strings for: ' . $key);
                }
                if (!in_array($item, $list, true)) {
                    $list[] = $item;
                }
            }
            $out[$key] = $list;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateStringMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of strings.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '' || !is_string($item)) {
                throw new InvalidArgumentException($field . ' must map non-empty strings to strings.');
            }
            $out[$key] = $item;
        }
        return $out;
    }
}
