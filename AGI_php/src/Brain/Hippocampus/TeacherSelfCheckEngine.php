<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;

/**
 * Teacher sandbox self-check over explicit world/morphology/stage data.
 *
 * Implements the ten source rules T1..T10: long-term genus, at least two
 * species, definition head line, domain branch, homonym domain, relation
 * reversal, self-support, rule statement concept, trust from history and
 * empty genus. Notes are explicit strings preserving rule identifiers; the
 * component never decides final admission or changes the world.
 */
final class TeacherSelfCheckEngine
{
    public const FORMAT = 'ithink-teacher-self-check/1';

    public const RULES = [
        ['T1', 'род — из долговременной памяти', 'родом может быть только понятие картины мира (long_term, утверждённое, перенесённое), не временная заготовка new:*'],
        ['T2', 'род делится на виды', 'род — то, у чего в картине мира уже есть хотя бы два вида; понятие-одиночка родом не годится без человека'],
        ['T3', 'определение = род + отличие', 'главное слово определения «X — это Y …» — тот же род, что записан, его вид или его род; «набор», «последовательность», «совокупность» пропускаются к зависимому слову'],
        ['T4', 'род из той же ветви', 'род из соседней специальной ветви той же отрасли не годится (инструмент машиностроения — не род для понятия вычислительной техники); общие роды других отраслей — число, профессия — годятся'],
        ['T5', 'омоним не дополняется чужим смыслом', 'понятие с таким именем уже есть в другой области, и записанный род не сходится с его родом — это другой смысл: «дерево» ботаники не получает связей «дерева» программ'],
        ['T6', 'связь не переворачивает известную', 'нельзя записать «A состоит из B», если в картине мира B состоит из A или A — часть B; то же для «вид — род»'],
        ['T7', 'своё не подтверждает себя', 'значение связи, которое в картину мира принёс тот же учитель тем же запуском, не считается опорой: связь ждёт, пока значение не подтвердит другой источник'],
        ['T8', 'правило — о мире, код — в примере', 'текст правила — русское утверждение, в котором названо хотя бы одно понятие картины мира; латиница и код — только в примере'],
        ['T10', 'род — ближайший, а не пустой', 'род «понятие», «предмет», «объект», «вещь», «явление» ничего не говорит о понятии: нужен ближайший род'],
        ['T9', 'доверие учителю — по опыту', 'если в этой области у учителя отклонено больше трети из десяти и более решений, его новые записи идут на проверку человеку'],
    ];

    private const DEFAULT_HOLDERS = ['набор', 'последовательность', 'совокупность', 'множество', 'группа', 'ряд', 'система', 'вид', 'тип', 'разновидность', 'способ', 'часть', 'форма'];
    private const DEFAULT_EMPTY_GENERA = ['понятие', 'предмет', 'объект', 'вещь', 'сущность', 'общий понятие', 'общее понятие', 'явление', 'штука', 'нечто'];

    private array $concepts = [];
    private array $relations = [];
    private array $isa = [];
    private array $domains = [];
    private array $domainParents = [];
    private array $morphology = [];
    private array $heads = [];
    private array $stageDecisions = [];
    private array $emptyGenera = self::DEFAULT_EMPTY_GENERA;
    private array $holders = self::DEFAULT_HOLDERS;
    private array $longTermStatuses = ['long_term', 'confirmed', 'given', 'self'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? null;
        if (!is_string($operation) || !in_array($operation, ['concept', 'relation', 'rule'], true)) {
            throw new InvalidArgumentException('operation must be concept, relation or rule.');
        }
        $row = $input['row'] ?? null;
        if (!is_array($row)) {
            throw new InvalidArgumentException('row must be an array.');
        }
        $this->loadWorld($input['world'] ?? []);

        $result = match ($operation) {
            'concept' => ['notes' => $this->concept(
                $row,
                $this->optionalString($input, 'genus_id'),
                $this->optionalString($input, 'existing')
            )],
            'relation' => ['note' => $this->relation(
                $row,
                $this->optionalString($input, 'subj'),
                $this->requiredString($input, 'rel'),
                $this->optionalString($input, 'obj')
            )],
            'rule' => ['notes' => $this->rule($row)],
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'world_lookup_performed' => false,
            'admission_decided' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    private function loadWorld(mixed $world): void
    {
        if (!is_array($world)) {
            throw new InvalidArgumentException('world must be an array.');
        }
        $this->concepts = [];
        $this->relations = [];
        $this->isa = [];
        $this->domains = [];
        $this->domainParents = [];
        $this->morphology = [];
        $this->heads = [];
        $this->stageDecisions = [];
        $this->emptyGenera = self::DEFAULT_EMPTY_GENERA;
        $this->holders = self::DEFAULT_HOLDERS;
        $this->longTermStatuses = ['long_term', 'confirmed', 'given', 'self'];

        $concepts = $world['concepts'] ?? [];
        if (!is_array($concepts)) {
            throw new InvalidArgumentException('world.concepts must be a map.');
        }
        foreach ($concepts as $id => $concept) {
            if (!is_string($id) || trim($id) === '' || !is_array($concept)) {
                throw new InvalidArgumentException('world.concepts must map ids to concept arrays.');
            }
            $head = $concept['head'] ?? null;
            if (!is_string($head) || trim($head) === '') {
                throw new InvalidArgumentException('world.concepts.' . $id . '.head must be a non-empty string.');
            }
            $this->concepts[$id] = [
                'head' => $head,
                'mods' => $this->stringField($concept, 'mods', ''),
                'status' => $this->stringField($concept, 'status', ''),
                'source' => $this->stringField($concept, 'source', ''),
            ];
            $this->heads[$head] = true;
        }
        foreach ($this->stringList($world['known_heads'] ?? [], 'world.known_heads') as $head) {
            $this->heads[$head] = true;
        }

        if (!isset($world['relations']) || !is_array($world['relations']) || !array_is_list($world['relations'])) {
            throw new InvalidArgumentException('world.relations must be a list.');
        }
        foreach ($world['relations'] as $index => $relation) {
            if (!is_array($relation)) {
                throw new InvalidArgumentException('world.relations[' . $index . '] must be an array.');
            }
            $subj = $relation['subj'] ?? null;
            $rel = $relation['rel'] ?? null;
            $obj = $relation['obj'] ?? null;
            if (!is_string($subj) || trim($subj) === '' || !is_string($rel) || trim($rel) === '' || !is_string($obj) || trim($obj) === '') {
                throw new InvalidArgumentException('world.relations[' . $index . '] requires non-empty subj, rel and obj.');
            }
            $this->relations[] = ['subj' => $subj, 'rel' => $rel, 'obj' => $obj];
            if ($rel === 'is_a') {
                $this->isa[$subj][] = $obj;
            }
        }
        if (isset($world['isa'])) {
            if (!is_array($world['isa'])) {
                throw new InvalidArgumentException('world.isa must be a map.');
            }
            foreach ($world['isa'] as $concept => $parents) {
                if (!is_string($concept) || trim($concept) === '' || !is_array($parents) || !array_is_list($parents)) {
                    throw new InvalidArgumentException('world.isa must map concepts to parent lists.');
                }
                foreach ($this->stringList($parents, 'world.isa.' . $concept) as $parent) {
                    if (trim($parent) !== '' && !in_array($parent, $this->isa[$concept] ?? [], true)) {
                        $this->isa[$concept][] = $parent;
                    }
                }
            }
        }

        $domains = $world['domains'] ?? [];
        if (!is_array($domains) || !array_is_list($domains)) {
            throw new InvalidArgumentException('world.domains must be a list.');
        }
        foreach ($domains as $index => $row) {
            if (!is_array($row) || !is_string($row['concept'] ?? null) || trim($row['concept']) === ''
                || !is_string($row['domain'] ?? null) || trim($row['domain']) === '') {
                throw new InvalidArgumentException('world.domains[' . $index . '] requires concept and domain strings.');
            }
            $this->domains[] = ['concept' => $row['concept'], 'domain' => $row['domain']];
        }
        $domainParents = $world['domain_parent'] ?? [];
        if (!is_array($domainParents)) {
            throw new InvalidArgumentException('world.domain_parent must be a map.');
        }
        foreach ($domainParents as $domain => $parent) {
            if (!is_string($domain) || trim($domain) === '' || !is_string($parent)) {
                throw new InvalidArgumentException('world.domain_parent must map domains to parent strings.');
            }
            $this->domainParents[$domain] = $parent;
        }

        $morphology = $world['morphology'] ?? [];
        if (!is_array($morphology)) {
            throw new InvalidArgumentException('world.morphology must be a map.');
        }
        foreach ($morphology as $token => $analyses) {
            if (!is_string($token) || trim($token) === '' || !is_array($analyses) || !array_is_list($analyses)) {
                throw new InvalidArgumentException('world.morphology must map tokens to analysis lists.');
            }
            $list = [];
            foreach ($analyses as $index => $analysis) {
                if (!is_array($analysis) || !is_string($analysis['pos'] ?? null) || !is_string($analysis['lemma'] ?? null) || trim($analysis['lemma']) === '') {
                    throw new InvalidArgumentException('world.morphology.' . $token . '[' . $index . '] requires pos and lemma.');
                }
                $gram = $analysis['gram'] ?? null;
                if ($gram !== null && !is_string($gram)) {
                    throw new InvalidArgumentException('world.morphology analysis gram must be a string.');
                }
                $nominative = $analysis['nominative'] ?? ($gram !== null && str_starts_with($gram, 'nom'));
                if (!is_bool($nominative)) {
                    throw new InvalidArgumentException('world.morphology analysis nominative must be boolean.');
                }
                $list[] = ['pos' => $analysis['pos'], 'lemma' => $analysis['lemma'], 'nominative' => $nominative];
            }
            $this->morphology[mb_strtolower($token)] = $list;
        }

        $decisions = $world['stage_decisions'] ?? [];
        if (!is_array($decisions) || !array_is_list($decisions)) {
            throw new InvalidArgumentException('world.stage_decisions must be a list.');
        }
        foreach ($decisions as $index => $decision) {
            if (!is_array($decision) || !is_string($decision['teacher'] ?? null)
                || !is_string($decision['domain'] ?? null) || !is_string($decision['status'] ?? null)) {
                throw new InvalidArgumentException('world.stage_decisions[' . $index . '] requires teacher, domain and status strings.');
            }
            $this->stageDecisions[] = [
                'teacher' => $decision['teacher'],
                'domain' => $decision['domain'],
                'status' => $decision['status'],
            ];
        }

        if (array_key_exists('empty_genera', $world)) {
            $this->emptyGenera = $this->stringList($world['empty_genera'], 'world.empty_genera');
        }
        if (array_key_exists('holders', $world)) {
            $this->holders = $this->stringList($world['holders'], 'world.holders');
        }
        if (array_key_exists('long_term_statuses', $world)) {
            $this->longTermStatuses = $this->stringList($world['long_term_statuses'], 'world.long_term_statuses');
        }
    }

    /** @return list<string> */
    public function concept(array $row, ?string $genusId, ?string $existing): array
    {
        $notes = [];
        $domain = $this->stringField($row, 'domain', '');
        if ($genusId !== null) {
            if (in_array($this->name($genusId), $this->emptyGenera, true)) {
                $notes[] = 'T10: род «' . $this->name($genusId) . '» слишком общий — нужен ближайший';
            }
            if (!$this->longTerm($genusId)) {
                $notes[] = 'T1: род «' . $this->name($genusId) . '» — временная заготовка, не понятие картины мира';
            } elseif ($this->species($genusId) < 2) {
                $notes[] = 'T2: у рода «' . $this->name($genusId) . '» в картине мира меньше двух видов';
            }
            $g = $this->definitionGenus($this->stringField($row, 'definition', ''));
            if ($g !== null && !$this->sameLine($g, $genusId)) {
                $notes[] = "T3: в определении род «{$g['word']}», а записан «" . $this->name($genusId) . '»';
            }
            $gd = $this->domainsOf($genusId);
            if ($domain !== '' && $gd !== [] && !$this->related($domain, $gd) && $this->sameBranch($domain, $gd)) {
                $notes[] = 'T4: род «' . $this->name($genusId) . '» из другой ветви (' . implode(', ', array_slice($gd, 0, 2)) . ')';
            }
        }
        if ($existing !== null && $domain !== '') {
            $ed = $this->domainsOf($existing, 1);
            $sameSense = $genusId !== null && ($existing === $genusId
                || $this->isA($existing, $genusId)
                || $this->isA($genusId, $this->genusOf($existing)));
            if ($ed !== [] && !$this->related($domain, $ed) && !$sameSense) {
                $notes[] = 'T5: «' . $this->name($existing) . '» уже есть в другой области (' . implode(', ', array_slice($ed, 0, 2)) . ') — омоним, нужен свой смысл';
            }
        }
        $distrust = $this->distrust($this->stringField($row, 'teacher', ''), $domain);
        if ($distrust !== null) {
            $notes[] = $distrust;
        }
        return $notes;
    }

    public function relation(array $row, ?string $subj, string $rel, ?string $obj): ?string
    {
        if ($obj === null) {
            return null;
        }
        if ($subj !== null) {
            $back = ['has_part' => ['has_part', 'part_of'], 'part_of' => ['part_of', 'has_part'], 'is_a' => ['is_a']][$rel] ?? [];
            foreach ($back as $index => $reverseRelation) {
                [$source, $target] = $index === 0 ? [$obj, $subj] : [$subj, $obj];
                if ($this->relationExists($source, $reverseRelation, $target)) {
                    return 'T6: в картине мира связь обратная — ' . $this->name($source) . " {$reverseRelation} " . $this->name($target);
                }
            }
            if ($rel === 'is_a' && $this->isA($obj, $subj)) {
                return 'T6: «' . $this->name($obj) . '» уже вид «' . $this->name($subj) . '»';
            }
        }
        $sourceTag = 'teacher:' . $this->stringField($row, 'teacher', '') . ':' . $this->stringField($row, 'run', '');
        $concept = $this->concepts[$obj] ?? null;
        if ($concept !== null && $concept['source'] === $sourceTag) {
            return 'T7: значение «' . $this->name($obj) . '» принёс тот же учитель тем же запуском';
        }
        return null;
    }

    /** @return list<string> */
    public function rule(array $row): array
    {
        $notes = [];
        $body = $this->stringField($row, 'body', '');
        if (preg_match('/[A-Za-z]{2,}/', $body)) {
            $notes[] = 'T8: в тексте правила латиница — код переносится в пример';
        }
        $known = 0;
        foreach (preg_split('/[^\p{Cyrillic}-]+/u', mb_strtolower($body)) ?: [] as $token) {
            if (mb_strlen($token) < 4) {
                continue;
            }
            foreach ($this->analyses($token) as $analysis) {
                if ($analysis['pos'] === 'NOUN' && isset($this->heads[$analysis['lemma']])) {
                    $known++;
                    break;
                }
            }
            if ($known > 0) {
                break;
            }
        }
        if ($known === 0) {
            $notes[] = 'T8: в правиле не названо ни одного понятия картины мира';
        }
        $distrust = $this->distrust($this->stringField($row, 'teacher', ''), $this->stringField($row, 'domain', ''));
        if ($distrust !== null) {
            $notes[] = $distrust;
        }
        return $notes;
    }

    private function longTerm(string $id): bool
    {
        if (str_starts_with($id, 'new:')) {
            return false;
        }
        $status = $this->concepts[$id]['status'] ?? '';
        return in_array($status, $this->longTermStatuses, true);
    }

    private function species(string $id): int
    {
        $species = [];
        foreach ($this->relations as $row) {
            if ($row['rel'] === 'is_a' && $row['obj'] === $id && !str_starts_with($row['subj'], 'new:')) {
                $species[$row['subj']] = true;
            }
        }
        return count($species);
    }

    /** @return array{word:string,heads:list<string>}|null */
    private function definitionGenus(string $definition): ?array
    {
        $parts = preg_split('/\s[—–-]\s/u', $definition, 2) ?: [];
        if (count($parts) < 2) {
            return null;
        }
        $words = preg_split('/[^\p{Cyrillic}-]+/u', mb_strtolower($parts[1])) ?: [];
        $head = null;
        $dep = null;
        foreach ($words as $token) {
            if ($token === '' || $token === 'это') {
                continue;
            }
            $analyses = array_values(array_filter($this->analyses($token), static fn (array $a): bool => $a['pos'] === 'NOUN'));
            if ($analyses === []) {
                if ($head !== null) {
                    break;
                }
                continue;
            }
            if ($head === null) {
                $nominative = array_values(array_filter($analyses, static fn (array $a): bool => $a['nominative']));
                if ($nominative === []) {
                    return null;
                }
                $head = $nominative[0]['lemma'];
                if (!in_array($head, $this->holders, true)) {
                    break;
                }
                continue;
            }
            $dep = $analyses[0]['lemma'];
            break;
        }
        if ($head === null || (in_array($head, $this->holders, true) && $dep === null)) {
            return null;
        }
        return ['word' => $head, 'heads' => array_values(array_filter([$head, $dep]))];
    }

    /** @param array{word:string,heads:list<string>} $definition */
    private function sameLine(array $definition, string $genusId): bool
    {
        $genusHead = $this->concepts[$genusId]['head'] ?? '';
        foreach ($definition['heads'] as $head) {
            if ($head === $genusHead) {
                return true;
            }
            foreach ($this->concepts as $id => $concept) {
                if ($concept['head'] !== $head) {
                    continue;
                }
                if ($id === $genusId || $this->isA($id, $genusId) || $this->isA($genusId, $id)) {
                    return true;
                }
            }
        }
        return false;
    }

    /** @return list<string> */
    private function domainsOf(string $id, int $depth = 4): array
    {
        $current = $id;
        for ($i = 0; $i < $depth && $current !== '' && $current !== 'obj:world'; $i++) {
            $found = [];
            foreach ($this->domains as $row) {
                if ($row['concept'] === $current && $row['domain'] !== 'dom:world' && !in_array($row['domain'], $found, true)) {
                    $found[] = $row['domain'];
                }
            }
            if ($found !== []) {
                return $found;
            }
            $current = $this->genusOf($current);
        }
        return [];
    }

    /** @param list<string> $list */
    private function related(string $domain, array $list): bool
    {
        $mine = $this->domainAncestors($domain);
        foreach ($list as $other) {
            if (in_array($other, $mine, true) || in_array($domain, $this->domainAncestors($other), true)) {
                return true;
            }
        }
        return false;
    }

    /** @param list<string> $list */
    private function sameBranch(string $domain, array $list): bool
    {
        $top = function (string $value): ?string {
            $ancestors = $this->domainAncestors($value);
            return $ancestors[count($ancestors) - 2] ?? null;
        };
        $t = $top($domain);
        foreach ($list as $other) {
            if ($t !== null && $top($other) === $t) {
                return true;
            }
        }
        return false;
    }

    /** @return list<string> */
    private function domainAncestors(string $domain): array
    {
        $out = [];
        $current = $domain;
        for ($i = 0; $i < 8 && $current !== ''; $i++) {
            $out[] = $current;
            if (!isset($this->domainParents[$current])) {
                break;
            }
            $current = $this->domainParents[$current];
        }
        return $out;
    }

    private function distrust(string $teacher, string $domain): ?string
    {
        if ($teacher === '') {
            return null;
        }
        $counts = [];
        foreach ($this->stageDecisions as $decision) {
            if ($decision['teacher'] === $teacher && $decision['domain'] === $domain
                && in_array($decision['status'], ['rejected', 'transferred'], true)) {
                $counts[$decision['status']] = ($counts[$decision['status']] ?? 0) + 1;
            }
        }
        $rejected = (int) ($counts['rejected'] ?? 0);
        $all = $rejected + (int) ($counts['transferred'] ?? 0);
        if ($all >= 10 && $rejected * 3 > $all) {
            return "T9: в этой области у учителя отклонено {$rejected} из {$all} решений";
        }
        return null;
    }

    private function name(string $id): string
    {
        if (!isset($this->concepts[$id])) {
            return $id;
        }
        $concept = $this->concepts[$id];
        return trim(($concept['mods'] !== '' ? $concept['mods'] . ' ' : '') . $concept['head']);
    }

    private function genusOf(string $id): string
    {
        return $this->isa[$id][0] ?? '';
    }

    private function relationExists(string $subj, string $rel, string $obj): bool
    {
        foreach ($this->relations as $row) {
            if ($row['subj'] === $subj && $row['rel'] === $rel && $row['obj'] === $obj) {
                return true;
            }
        }
        return false;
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

    /** @return list<array{pos:string,lemma:string,nominative:bool}> */
    private function analyses(string $token): array
    {
        return $this->morphology[mb_strtolower($token)] ?? [];
    }

    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    private function optionalString(array $input, string $field): ?string
    {
        $value = $input[$field] ?? null;
        if ($value !== null && !is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a string or null.');
        }
        return $value;
    }

    private function stringField(array $row, string $field, string $default): string
    {
        $value = $row[$field] ?? $default;
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a string.');
        }
        return $value;
    }

    /** @return list<string> */
    private function stringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . '[' . $index . '] must be a non-empty string.');
            }
            $out[] = $item;
        }
        return $out;
    }
}
