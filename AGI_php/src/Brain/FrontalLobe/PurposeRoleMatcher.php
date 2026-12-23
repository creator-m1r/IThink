<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Role-based purpose matching: derives structured requirements from explicit
 * lemmas/concepts/numbers, evaluates entity purposes against requirements,
 * ranks genus species, compares two concepts by role and synthesizes a
 * candidate combination from the best-fitting roles of other species.
 */
final class PurposeRoleMatcher
{
    public const FORMAT = 'ithink-purpose-roles/1';
    public const CAPACITY = ['capacity', 'volume', 'load'];
    public const TARGET = ['object', 'for_whom'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function evaluate(array $input): array
    {
        $operation = $input['operation'] ?? 'requirements';
        if (!is_string($operation) || !in_array($operation, ['requirements', 'plan', 'fit', 'choose', 'compare', 'synthesize'], true)) {
            throw new InvalidArgumentException('operation must be requirements, plan, fit, choose, compare or synthesize.');
        }
        $result = match ($operation) {
            'requirements' => $this->requirements(
                is_array($input['lemmas'] ?? null) ? $input['lemmas'] : throw new InvalidArgumentException('requirements requires lemmas list.'),
                is_array($input['concepts'] ?? null) ? $input['concepts'] : [],
                is_array($input['numbers'] ?? null) ? $input['numbers'] : [],
                is_array($input['quantity_lexicon'] ?? null) ? $input['quantity_lexicon'] : [],
                is_array($input['stop_words'] ?? null) ? $input['stop_words'] : [],
                is_array($input['quantity_condition_lemmas'] ?? null) ? $input['quantity_condition_lemmas'] : [],
                is_array($input['heads'] ?? null) ? $input['heads'] : []
            ),
            'plan' => self::plan(
                is_int($input['need'] ?? null) ? $input['need'] : throw new InvalidArgumentException('plan requires integer need.'),
                is_int($input['capacity'] ?? null) ? $input['capacity'] : throw new InvalidArgumentException('plan requires integer capacity.')
            ),
            'fit' => $this->fit(
                is_string($input['id'] ?? null) ? $input['id'] : throw new InvalidArgumentException('fit requires string id.'),
                $this->validateRequirements($input['requirements'] ?? null),
                $this->dataOf($input)
            ),
            'choose' => $this->choose(
                is_string($input['genus'] ?? null) ? $input['genus'] : throw new InvalidArgumentException('choose requires string genus.'),
                $this->validateRequirements($input['requirements'] ?? null),
                $this->dataOf($input)
            ),
            'compare' => $this->compare(
                is_string($input['a'] ?? null) ? $input['a'] : throw new InvalidArgumentException('compare requires string a.'),
                is_string($input['b'] ?? null) ? $input['b'] : throw new InvalidArgumentException('compare requires string b.'),
                $this->dataOf($input),
                is_array($input['role_titles'] ?? null) ? $input['role_titles'] : throw new InvalidArgumentException('compare requires role_titles map.')
            ),
            'synthesize' => $this->synthesize(
                is_string($input['genus'] ?? null) ? $input['genus'] : throw new InvalidArgumentException('synthesize requires string genus.'),
                $this->validateRequirements($input['requirements'] ?? null),
                $this->dataOf($input)
            ),
        };
        return ['format' => self::FORMAT, 'operation' => $operation, 'result' => $result, 'input_mutated' => false];
    }

    /**
     * @param array{0:int,1:int} $range
     */
    public static function needOf(array $range): int
    {
        return $range[0] === $range[1] ? $range[0] : (int) round(($range[0] + $range[1]) / 2);
    }

    /**
     * @return array{units:int,util:float,pct:int,verdict:string}
     */
    public static function plan(int $need, int $cap): array
    {
        $units = (int) max(1, ceil($need / max(1, $cap)));
        $util = $need / ($units * max(1, $cap));
        $pct = (int) round(100 * $util);
        $verdict = $util >= 0.6 ? ($units > 5 ? 'many_units' : 'efficient') : ($util >= 0.3 ? 'half' : 'empty');
        return ['units' => $units, 'util' => $util, 'pct' => $pct, 'verdict' => $verdict];
    }

    /**
     * @param array{0:?string,1:?int} $value
     */
    public static function say(array $value): string
    {
        return $value[1] !== null ? ($value[1] === 1 ? '1' : 'up to ' . $value[1]) : (string) $value[0];
    }

    /**
     * @param list<string> $lemmas
     * @param list<string> $concepts
     * @param list<mixed> $numbers
     * @param array<string,array{0:int,1:int}> $quantityLexicon
     * @param list<string> $stopWords
     * @param list<string> $quantityConditionLemmas
     * @param array<string,string> $heads
     * @return array{concepts:list<string>,range:?array{0:int,1:int},words:list<string>}
     */
    public function requirements(
        array $lemmas,
        array $concepts = [],
        array $numbers = [],
        array $quantityLexicon = [],
        array $stopWords = [],
        array $quantityConditionLemmas = [],
        array $heads = []
    ): array {
        $this->validateStringList($lemmas, 'lemmas');
        $this->validateStringList($concepts, 'concepts');
        $this->validateStringList($stopWords, 'stop_words');
        $this->validateStringList($quantityConditionLemmas, 'quantity_condition_lemmas');
        $this->validateStringMap($heads, 'heads');
        $lexicon = [];
        foreach ($quantityLexicon as $word => $range) {
            if (!is_string($word) || $word === '' || !is_array($range) || !array_is_list($range) || count($range) !== 2 || !is_int($range[0] ?? null) || !is_int($range[1] ?? null) || $range[0] > $range[1]) {
                throw new InvalidArgumentException('quantity_lexicon must map words to [min,max] integer ranges.');
            }
            $lexicon[$word] = [$range[0], $range[1]];
        }
        $range = null;
        foreach ($lemmas as $lemma) {
            if (isset($lexicon[$lemma])) {
                $range = $lexicon[$lemma];
            }
        }
        $hasNumber = $numbers !== [];
        foreach ($numbers as $index => $number) {
            if (is_array($number)) {
                $numerator = $number[0] ?? 0;
                $denominator = $number[1] ?? 1;
                if (!is_numeric($numerator) || !is_numeric($denominator)) {
                    throw new InvalidArgumentException('Numeric fraction at index ' . $index . ' must contain numbers.');
                }
                $value = (float) $numerator / max(1, (float) $denominator);
            } elseif (is_numeric($number)) {
                $value = (float) $number;
            } else {
                throw new InvalidArgumentException('numbers items must be numeric or [numerator,denominator] at index ' . $index . '.');
            }
            if ($value > 0) {
                $range = [(int) round($value), (int) round($value)];
            }
        }
        $conceptHeads = [];
        foreach ($concepts as $concept) {
            $conceptHeads[] = (string) ($heads[$concept] ?? '');
        }
        $stopSet = array_fill_keys($stopWords, true);
        $conditionSet = array_fill_keys($quantityConditionLemmas, true);
        $words = [];
        foreach ($lemmas as $lemma) {
            if (mb_strlen($lemma) <= 2 || isset($stopSet[$lemma])) {
                continue;
            }
            if (isset($lexicon[$lemma]) && !($hasNumber && isset($conditionSet[$lemma]))) {
                continue;
            }
            if (in_array($lemma, $conceptHeads, true)) {
                continue;
            }
            $words[] = mb_substr(mb_strtolower($lemma), 0, 4);
        }
        return [
            'concepts' => array_values(array_unique($concepts)),
            'range' => $range,
            'words' => array_values(array_unique($words)),
        ];
    }

    /**
     * @param array{concepts:list<string>,range:?array{0:int,1:int},words:list<string>} $req
     * @param array{purpose_of:array<string,mixed>,heads:array<string,string>,isa:array<string,list<string>>} $data
     * @return array{score:float,act:?string,why:array<string,mixed>,missing:array<string,mixed>}
     */
    public function fit(string $id, array $req, array $data): array
    {
        $best = ['score' => 0.0, 'act' => null, 'why' => [], 'missing' => []];
        foreach ($data['purpose_of'][$id] ?? [] as $act => $roles) {
            $score = 0.0;
            $why = [];
            $missing = [];
            $used = [];
            $actHead = mb_strtolower($data['heads'][$act] ?? '');
            foreach ($req['words'] as $stem) {
                if (str_starts_with($actHead, $stem)) {
                    $score += 1;
                    $why['action'] = $actHead;
                }
            }
            $numeric = [];
            foreach ($roles as $role => $value) {
                if ($value[1] !== null) {
                    $numeric[$role] = $value;
                }
            }
            if ($req['range'] !== null && $numeric !== []) {
                $need = self::needOf($req['range']);
                foreach ($numeric as $role => $value) {
                    $cap = (int) $value[1];
                    if (in_array($role, self::CAPACITY, true)) {
                        $plan = self::plan($need, $cap);
                        $score += 3 * $plan['util'] / (1 + 0.3 * ($plan['units'] - 1));
                        $why[$role] = $plan;
                        if ($plan['util'] < 0.3) {
                            $missing[$role] = $plan;
                        }
                    } elseif ($cap >= $req['range'][0] && $cap <= max($req['range'][0], $req['range'][1]) * 1.5) {
                        $score += 3;
                        $why[$role] = ['cap' => $cap, 'fits' => true];
                    } else {
                        $missing[$role] = ['cap' => $cap, 'needed_range' => $req['range']];
                    }
                }
            }
            foreach ($roles as $role => $value) {
                [$val] = $value;
                if ($val === null) {
                    continue;
                }
                $valueWords = preg_split('/[,\s]+/u', mb_strtolower((string) $val)) ?: [];
                if (in_array($role, self::TARGET, true)) {
                    foreach ($req['concepts'] as $concept) {
                        $conceptHead = mb_strtolower($data['heads'][$concept] ?? '');
                        foreach ($valueWords as $word) {
                            if (mb_strlen($word) > 2 && $conceptHead !== '' && mb_substr($word, 0, 4) === mb_substr($conceptHead, 0, 4)) {
                                $score += 2;
                                $why[$role] = $val;
                            }
                        }
                    }
                }
                foreach ($req['words'] as $stem) {
                    foreach ($valueWords as $word) {
                        if (mb_strlen($word) > 2
                            && (str_starts_with($word, $stem) || str_starts_with($stem, $word))
                            && !isset($why[$role])
                            && !isset($used[$stem])
                        ) {
                            $score += 1;
                            $why[$role] = $val;
                            $used[$stem] = true;
                        }
                    }
                }
            }
            if ($score > $best['score']) {
                $best = ['score' => round($score, 2), 'act' => (string) $act, 'why' => $why, 'missing' => $missing];
            }
        }
        return $best;
    }

    /**
     * @param array{concepts:list<string>,range:?array{0:int,1:int},words:list<string>} $req
     * @param array{purpose_of:array<string,mixed>,heads:array<string,string>,isa:array<string,list<string>>} $data
     * @return list<array<string,mixed>>
     */
    public function choose(string $genus, array $req, array $data): array
    {
        $out = [];
        foreach (array_keys($data['purpose_of']) as $id) {
            $id = (string) $id;
            if ($id === $genus || !$this->isA($id, $genus, $data['isa'])) {
                continue;
            }
            $fit = $this->fit($id, $req, $data);
            if ($fit['score'] > 0) {
                $out[] = ['id' => $id] + $fit;
            }
        }
        usort($out, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);
        return $out;
    }

    /**
     * @param array{purpose_of:array<string,mixed>,heads:array<string,string>,isa:array<string,list<string>>} $data
     * @param array<string,string> $roleTitles
     * @return list<array<string,mixed>>
     */
    public function compare(string $a, string $b, array $data, array $roleTitles): array
    {
        $this->validateStringMap($roleTitles, 'role_titles');
        $purposeA = $data['purpose_of'][$a] ?? [];
        $purposeB = $data['purpose_of'][$b] ?? [];
        $out = [];
        foreach (array_intersect_key($purposeA, $purposeB) as $act => $rolesA) {
            foreach ($roleTitles as $role => $title) {
                if (!isset($rolesA[$role], $purposeB[$act][$role]) || $rolesA[$role] === $purposeB[$act][$role]) {
                    continue;
                }
                $out[] = [
                    'role' => $role,
                    'title' => $title,
                    'a' => self::say($rolesA[$role]),
                    'b' => self::say($purposeB[$act][$role]),
                    'act' => $act,
                ];
            }
        }
        return $out;
    }

    /**
     * @param array{concepts:list<string>,range:?array{0:int,1:int},words:list<string>} $req
     * @param array{purpose_of:array<string,mixed>,heads:array<string,string>,isa:array<string,list<string>>} $data
     * @return array<string,mixed>|null
     */
    public function synthesize(string $genus, array $req, array $data): ?array
    {
        $ranked = $this->choose($genus, $req, $data);
        if ($ranked === []) {
            return null;
        }
        $base = $ranked[0];
        if ($base['missing'] === []) {
            return ['base' => $base['id'], 'borrow' => [], 'note' => 'fits_fully'];
        }
        $borrow = [];
        foreach ($base['missing'] as $role => $why) {
            foreach (array_slice($ranked, 1) as $candidate) {
                if (!isset($candidate['missing'][$role]) && isset($candidate['why'][$role])) {
                    $borrow[] = ['role' => $role, 'from' => $candidate['id'], 'value' => $candidate['why'][$role]];
                    break;
                }
            }
        }
        return [
            'base' => $base['id'],
            'borrow' => $borrow,
            'note' => $borrow === [] ? 'roles_missing' : 'hypothesis_borrow',
        ];
    }

    /**
     * @param array<string,list<string>> $isa
     */
    private function isA(string $concept, string $target, array $isa): bool
    {
        if ($concept === $target) {
            return true;
        }
        $visited = [$concept => true];
        $queue = [$concept];
        $head = 0;
        while ($head < count($queue)) {
            $current = $queue[$head++];
            foreach ($isa[$current] ?? [] as $parent) {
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

    /**
     * @param array<string,mixed> $input
     * @return array{purpose_of:array<string,mixed>,heads:array<string,string>,isa:array<string,list<string>>}
     */
    private function dataOf(array $input): array
    {
        $purposeOf = $input['purpose_of'] ?? [];
        if (!is_array($purposeOf)) {
            throw new InvalidArgumentException('purpose_of must be a map.');
        }
        $normalizedPurpose = [];
        foreach ($purposeOf as $concept => $acts) {
            if (!is_string($concept) || trim($concept) === '' || !is_array($acts)) {
                throw new InvalidArgumentException('purpose_of must map concepts to action maps.');
            }
            $normalizedActs = [];
            foreach ($acts as $act => $roles) {
                if (!is_string($act) || trim($act) === '' || !is_array($roles)) {
                    throw new InvalidArgumentException('purpose_of acts must map action names to role maps.');
                }
                $normalizedRoles = [];
                foreach ($roles as $role => $value) {
                    if (!is_string($role) || trim($role) === '' || !is_array($value) || !array_is_list($value) || count($value) !== 2 || !array_key_exists(0, $value) || !array_key_exists(1, $value)) {
                        throw new InvalidArgumentException('Purpose role value must be [string|null, number|null] for ' . $concept . '/' . $act . '.');
                    }
                    if ($value[0] !== null && !is_string($value[0])) {
                        throw new InvalidArgumentException('Purpose role text must be string or null.');
                    }
                    if ($value[1] !== null && !is_int($value[1]) && !is_float($value[1])) {
                        throw new InvalidArgumentException('Purpose role number must be numeric or null.');
                    }
                    $normalizedRoles[$role] = [$value[0], $value[1] === null ? null : (int) $value[1]];
                }
                $normalizedActs[$act] = $normalizedRoles;
            }
            $normalizedPurpose[$concept] = $normalizedActs;
        }
        $heads = $input['heads'] ?? [];
        if (!is_array($heads)) {
            throw new InvalidArgumentException('heads must be a map.');
        }
        $this->validateStringMap($heads, 'heads');
        $isa = $input['isa'] ?? [];
        if (!is_array($isa)) {
            throw new InvalidArgumentException('isa must be a map.');
        }
        $normalizedIsa = [];
        foreach ($isa as $concept => $parents) {
            if (!is_string($concept) || trim($concept) === '' || !is_array($parents) || !array_is_list($parents)) {
                throw new InvalidArgumentException('isa must map concepts to parent lists.');
            }
            $list = [];
            foreach ($parents as $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('isa parents must be non-empty strings.');
                }
                if (!in_array($parent, $list, true)) {
                    $list[] = $parent;
                }
            }
            $normalizedIsa[$concept] = $list;
        }
        return ['purpose_of' => $normalizedPurpose, 'heads' => $heads, 'isa' => $normalizedIsa];
    }

    /**
     * @param mixed $value
     * @return array{concepts:list<string>,range:?array{0:int,1:int},words:list<string>}
     */
    private function validateRequirements(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('requirements must be an array.');
        }
        $concepts = $value['concepts'] ?? [];
        $words = $value['words'] ?? [];
        if (!is_array($concepts) || !array_is_list($concepts) || !is_array($words) || !array_is_list($words)) {
            throw new InvalidArgumentException('requirements concepts and words must be lists.');
        }
        $this->validateStringList($concepts, 'requirements.concepts');
        $this->validateStringList($words, 'requirements.words');
        $range = $value['range'] ?? null;
        if ($range !== null) {
            if (!is_array($range) || !array_is_list($range) || count($range) !== 2 || !is_int($range[0] ?? null) || !is_int($range[1] ?? null)) {
                throw new InvalidArgumentException('requirements.range must be [int,int] or null.');
            }
        }
        return ['concepts' => $concepts, 'range' => $range, 'words' => $words];
    }

    /**
     * @param mixed $value
     * @param string $field
     */
    private function validateStringList(mixed $value, string $field): void
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        foreach ($value as $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . ' items must be strings.');
            }
        }
    }

    /**
     * @param mixed $value
     * @param string $field
     */
    private function validateStringMap(mixed $value, string $field): void
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of strings.');
        }
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '' || !is_string($item)) {
                throw new InvalidArgumentException($field . ' must map non-empty strings to strings.');
            }
        }
    }
}
