<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Abductive explanation over an explicit causal/process network.
 *
 * Backward traversal produces cause hypotheses with depth, path count and
 * score; forward traversal lists observable consequences; explain() ranks
 * single and composite hypotheses with noisy-OR likelihood, leak and an
 * Occam prior, then proposes a discriminating observation by information
 * gain. No database is read or written and no cause is confirmed.
 */
final class AbductiveExplanationEngine
{
    public const FORMAT = 'ithink-abduction/1';
    public const MAX_DEPTH = 4;
    public const MAX_HYPOTHESES = 12;

    private array $causal = [];
    private array $triggers = [];
    private array $links = [];
    private array $eventSubjects = [];
    private array $processNames = [];
    private array $isa = [];
    private array $params = [
        'step' => 0.7, 'leak' => 0.05, 'prior' => 0.1,
        'pairs_from' => 8, 'keep' => 8, 'sure_p' => 0.6,
    ];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'explain';
        if (!is_string($operation) || !in_array($operation, [
            'causes', 'consequences', 'discriminating_test', 'explain', 'param',
        ], true)) {
            throw new InvalidArgumentException('operation must be causes, consequences, discriminating_test, explain or param.');
        }
        $this->loadGraph($input['graph'] ?? null);
        if (isset($input['params'])) {
            $this->loadParams($input['params']);
        }

        $result = match ($operation) {
            'causes' => $this->causes(
                $this->requiredString($input, 'effect'),
                $this->depthOf($input['depth'] ?? 3)
            ),
            'consequences' => $this->consequences(
                $this->requiredString($input, 'cause'),
                $this->depthOf($input['depth'] ?? 2)
            ),
            'discriminating_test' => $this->discriminatingTest(
                $this->validateHypotheses($input['hypotheses'] ?? null),
                $this->validateStringList($input['skip'] ?? [], 'skip'),
                $this->aboutSet($input['about'] ?? null)
            ),
            'param' => $this->param($this->requiredString($input, 'key')),
            'explain' => $this->explain(
                $this->validateStringList($input['observations'] ?? null, 'observations'),
                $this->depthOf($input['depth'] ?? 3)
            ),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'graph_read_only' => true,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $graph
     */
    private function loadGraph(mixed $graph): void
    {
        if (!is_array($graph)) {
            throw new InvalidArgumentException('graph must be an array.');
        }
        $this->causal = [];
        $this->triggers = [];
        $this->links = [];
        $this->eventSubjects = [];
        $this->processNames = [];
        $this->isa = [];

        foreach ($this->validateRowList($graph['causal'] ?? [], 'graph.causal') as $index => $row) {
            $cause = $row['cause'] ?? null;
            $effect = $row['effect'] ?? null;
            if (!is_string($cause) || trim($cause) === '' || !is_string($effect) || trim($effect) === '') {
                throw new InvalidArgumentException('graph.causal[' . $index . '] requires non-empty cause and effect.');
            }
            $this->causal[] = ['cause' => $cause, 'effect' => $effect];
        }
        foreach ($this->validateRowList($graph['process_triggers'] ?? [], 'graph.process_triggers') as $index => $row) {
            $process = $row['process'] ?? null;
            $next = $row['next'] ?? null;
            if (!is_string($process) || trim($process) === '' || !is_string($next)) {
                throw new InvalidArgumentException('graph.process_triggers[' . $index . '] requires process and next strings.');
            }
            $this->triggers[] = ['process' => $process, 'next' => $next];
        }
        foreach ($this->validateRowList($graph['process_links'] ?? [], 'graph.process_links') as $index => $row) {
            $process = $row['process'] ?? null;
            $rel = $row['rel'] ?? null;
            $target = $row['target'] ?? null;
            if (!is_string($process) || trim($process) === '' || !is_string($rel) || trim($rel) === '' || !is_string($target) || trim($target) === '') {
                throw new InvalidArgumentException('graph.process_links[' . $index . '] requires process, rel and target.');
            }
            $this->links[] = ['process' => $process, 'rel' => $rel, 'target' => $target];
        }
        foreach ($this->validateRowList($graph['events'] ?? [], 'graph.events') as $index => $row) {
            $id = $row['id'] ?? null;
            $subj = $row['subj'] ?? '';
            if (!is_string($id) || trim($id) === '' || !is_string($subj)) {
                throw new InvalidArgumentException('graph.events[' . $index . '] requires string id and subj.');
            }
            $this->eventSubjects[$id] = $subj;
        }
        if (isset($graph['process_names'])) {
            if (!is_array($graph['process_names'])) {
                throw new InvalidArgumentException('graph.process_names must be a map.');
            }
            foreach ($graph['process_names'] as $id => $name) {
                if (!is_string($id) || trim($id) === '' || !is_string($name)) {
                    throw new InvalidArgumentException('graph.process_names must map strings to strings.');
                }
                $this->processNames[$id] = $name;
            }
        }
        if (isset($graph['isa'])) {
            if (!is_array($graph['isa'])) {
                throw new InvalidArgumentException('graph.isa must be a map.');
            }
            foreach ($graph['isa'] as $concept => $parents) {
                if (!is_string($concept) || trim($concept) === '' || !is_array($parents) || !array_is_list($parents)) {
                    throw new InvalidArgumentException('graph.isa must map concepts to parent lists.');
                }
                $this->isa[$concept] = $this->validateStringList($parents, 'graph.isa.' . $concept);
            }
        }
    }

    /**
     * @param mixed $params
     */
    private function loadParams(mixed $params): void
    {
        if (!is_array($params)) {
            throw new InvalidArgumentException('params must be a map.');
        }
        $defaults = ['step' => 0.7, 'leak' => 0.05, 'prior' => 0.1, 'pairs_from' => 8, 'keep' => 8, 'sure_p' => 0.6];
        foreach ($params as $key => $value) {
            if (!is_string($key) || !array_key_exists($key, $defaults) || (!is_int($value) && !is_float($value))) {
                throw new InvalidArgumentException('params must contain only numeric known abduction keys.');
            }
            $this->params[$key] = (float) $value;
        }
    }

    /**
     * @return list<array{cause:string,name:string,depth:int,paths:int,score:float}>
     */
    public function causes(string $effect, int $depth = 3): array
    {
        $depth = $this->depthOf($depth);
        $found = [];
        $front = [$effect => 0];
        $seen = [$effect => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach (array_keys($front) as $node) {
                foreach ($this->parents((string) $node) as $parent) {
                    $found[$parent]['depth'] = min($found[$parent]['depth'] ?? $d, $d);
                    $found[$parent]['paths'] = ($found[$parent]['paths'] ?? 0) + 1;
                    if (!isset($seen[$parent])) {
                        $seen[$parent] = true;
                        $next[$parent] = $d;
                    }
                }
            }
            if ($next === []) {
                break;
            }
            $front = $next;
        }
        $out = [];
        foreach ($found as $cause => $info) {
            $c = (string) $cause;
            $name = str_starts_with($c, 'proc:') ? ($this->processNames[$c] ?? $c) : $c;
            $out[] = [
                'cause' => $c,
                'name' => $name,
                'depth' => (int) $info['depth'],
                'paths' => (int) $info['paths'],
                'score' => round(((int) $info['paths']) / max(1, (int) $info['depth']), 4),
            ];
        }
        usort($out, static fn (array $a, array $b): int => $b['score'] <=> $a['score']
            ?: $a['depth'] <=> $b['depth']
            ?: strcmp($a['cause'], $b['cause']));
        return array_slice($out, 0, self::MAX_HYPOTHESES);
    }

    /** @return list<string> */
    private function parents(string $node): array
    {
        $out = [];
        if (str_starts_with($node, 'ev:')) {
            $causes = array_values(array_filter($this->causal, static fn (array $r): bool => $r['effect'] === $node));
            usort($causes, static fn (array $a, array $b): int => strcmp($a['cause'], $b['cause']));
            foreach ($causes as $row) {
                $out[] = $row['cause'];
            }
        }
        if (str_starts_with($node, 'proc:')) {
            $triggers = array_values(array_filter($this->triggers, static fn (array $r): bool => $r['next'] === $node));
            usort($triggers, static fn (array $a, array $b): int => strcmp($a['process'], $b['process']));
            foreach ($triggers as $row) {
                $out[] = $row['process'];
            }
            $links = array_values(array_filter($this->links, static fn (array $r): bool => $r['rel'] === 'causes' && $r['target'] === $node));
            usort($links, static fn (array $a, array $b): int => strcmp($a['process'], $b['process']));
            foreach ($links as $row) {
                $out[] = $row['process'];
            }
        }
        if (str_starts_with($node, 'ev:')) {
            $links = array_values(array_filter($this->links, static fn (array $r): bool => $r['rel'] === 'event' && $r['target'] === $node));
            usort($links, static fn (array $a, array $b): int => strcmp($a['process'], $b['process']));
            foreach ($links as $row) {
                $out[] = $row['process'];
            }
        }
        return array_values(array_unique($out));
    }

    /** @return array<string,int> */
    public function consequences(string $cause, int $depth = 2): array
    {
        $depth = $this->depthOf($depth);
        $out = [];
        $front = [$cause];
        $seen = [$cause => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach ($front as $node) {
                $kids = [];
                if (str_starts_with($node, 'ev:')) {
                    $rows = array_values(array_filter($this->causal, static fn (array $r): bool => $r['cause'] === $node));
                    usort($rows, static fn (array $a, array $b): int => strcmp($a['effect'], $b['effect']));
                    foreach ($rows as $row) {
                        $kids[] = $row['effect'];
                    }
                }
                if (str_starts_with($node, 'proc:')) {
                    $rows = array_values(array_filter($this->triggers, static fn (array $r): bool => $r['process'] === $node && $r['next'] !== ''));
                    usort($rows, static fn (array $a, array $b): int => strcmp($a['next'], $b['next']));
                    foreach ($rows as $row) {
                        $kids[] = $row['next'];
                    }
                    $links = array_values(array_filter($this->links, static fn (array $r): bool => $r['rel'] === 'causes' && $r['process'] === $node));
                    usort($links, static fn (array $a, array $b): int => strcmp($a['target'], $b['target']));
                    foreach ($links as $row) {
                        $kids[] = $row['target'];
                    }
                }
                foreach (array_unique($kids) as $kid) {
                    if (!isset($seen[$kid])) {
                        $seen[$kid] = true;
                        $out[$kid] = $d;
                        $next[] = $kid;
                    }
                }
            }
            if ($next === []) {
                break;
            }
            $front = $next;
        }
        return $out;
    }

    /**
     * @param list<array<string,mixed>> $hypotheses
     * @param list<string> $skip
     * @param array<string,bool>|null $about
     * @return array<string,mixed>|null
     */
    public function discriminatingTest(array $hypotheses, array $skip = [], ?array $about = null): ?array
    {
        $cons = [];
        $prior = [];
        foreach ($hypotheses as $h) {
            $causes = isset($h['causes']) && is_array($h['causes'])
                ? array_map('strval', $h['causes'])
                : [(string) ($h['cause'] ?? '')];
            $causes = array_values(array_filter($causes, static fn (string $c): bool => $c !== ''));
            if ($causes === []) {
                continue;
            }
            $key = implode('+', $causes);
            $set = [];
            foreach ($causes as $cause) {
                foreach ($this->consequences($cause, 2) as $effect => $depth) {
                    $set[$effect] = min($set[$effect] ?? $depth, $depth);
                }
            }
            $cons[$key] = ['set' => $set, 'causes' => $causes];
            $prior[$key] = isset($h['p']) ? max(0.0, (float) $h['p']) : 1.0;
        }
        if (count($cons) < 2) {
            return null;
        }
        $z = array_sum($prior);
        if ($z <= 0) {
            return null;
        }
        foreach ($prior as $key => $value) {
            $prior[$key] = $value / $z;
        }
        $step = $this->param('step');
        $leak = $this->param('leak');
        $total = count($cons);
        $best = null;
        $all = [];
        foreach ($cons as $key => $x) {
            foreach (array_keys($x['set']) as $effect) {
                $all[$effect][] = $key;
            }
        }
        $skipSet = array_flip(array_map('strval', $skip));
        $h0 = self::entropy($prior);
        foreach ($all as $effect => $with) {
            if (isset($skipSet[$effect]) || isset($cons[$effect])) {
                continue;
            }
            if ($about !== null && !isset($about[$this->subjOf((string) $effect)])) {
                continue;
            }
            if (count($with) >= $total) {
                continue;
            }
            $like = [];
            foreach ($cons as $key => $x) {
                $like[$key] = isset($x['set'][$effect]) ? $step ** (int) $x['set'][$effect] : $leak;
            }
            $gain = self::gain($prior, $like, $h0);
            if ($best === null || $gain > $best['gain'] + 1e-12
                || (abs($gain - $best['gain']) <= 1e-12 && strcmp((string) $effect, $best['observe']) < 0)) {
                $pYes = 0.0;
                foreach ($prior as $key => $p) {
                    $pYes += $p * $like[$key];
                }
                $dist = [];
                foreach ($with as $key) {
                    foreach ($cons[$key]['causes'] as $cause) {
                        $dist[$cause] = true;
                    }
                }
                $best = [
                    'observe' => (string) $effect,
                    'distinguishes' => array_keys($dist),
                    'split' => [count($with), $total],
                    'gain' => $gain,
                    'p_yes' => round($pYes, 4),
                ];
            }
        }
        if ($best !== null) {
            $best['gain'] = round($best['gain'], 4);
        }
        return $best;
    }

    /**
     * @param list<string> $observations
     * @return array<string,mixed>
     */
    public function explain(array $observations, int $depth = 3): array
    {
        $obs = array_values(array_unique(array_filter(array_map('strval', $observations), static fn (string $o): bool => $o !== '')));
        if ($obs === []) {
            throw new InvalidArgumentException('observations must contain at least one non-empty string.');
        }
        $depth = $this->depthOf($depth);
        $step = $this->param('step');
        $leak = $this->param('leak');
        $prior = $this->param('prior');
        $anc = [];
        foreach ($obs as $observation) {
            $anc[$observation] = $this->ancestors($observation, $depth);
        }
        $obsSet = array_flip($obs);
        $cands = [];
        foreach ($anc as $set) {
            foreach ($set as $hypothesis => $_) {
                if (!isset($obsSet[$hypothesis])) {
                    $cands[$hypothesis] = true;
                }
            }
        }
        $pOf = function (array $causes) use ($anc, $step, $leak): array {
            $p = [];
            foreach ($anc as $observation => $set) {
                $miss = 1.0 - $leak;
                foreach ($causes as $hypothesis) {
                    if (!isset($set[$hypothesis])) {
                        continue;
                    }
                    $one = $step ** (int) $set[$hypothesis]['depth'];
                    $miss *= (1.0 - $one) ** max(1, min(3, (int) $set[$hypothesis]['paths']));
                }
                $p[$observation] = 1.0 - $miss;
            }
            return $p;
        };
        $hyps = [];
        $score = function (array $causes) use ($pOf, $prior, $obs): array {
            $p = $pOf($causes);
            $ll = log($prior) * count($causes);
            foreach ($obs as $observation) {
                $ll += log(max(1e-12, $p[$observation]));
            }
            return [$ll, $p];
        };
        foreach (array_keys($cands) as $hypothesis) {
            [$ll, $p] = $score([(string) $hypothesis]);
            $hyps[] = ['causes' => [(string) $hypothesis], 'll' => $ll, 'pobs' => $p];
        }
        usort($hyps, static fn (array $a, array $b): int => $b['ll'] <=> $a['ll'] ?: strcmp($a['causes'][0], $b['causes'][0]));
        $top = array_slice($hyps, 0, max(2, (int) $this->param('pairs_from')));
        $covers = static function (array $causes) use ($obs, $anc): array {
            return array_values(array_filter($obs, static function (string $observation) use ($causes, $anc): bool {
                foreach ($causes as $hypothesis) {
                    if (isset($anc[$observation][$hypothesis])) {
                        return true;
                    }
                }
                return false;
            }));
        };
        $pairs = [];
        for ($i = 0; $i < count($top); $i++) {
            for ($j = $i + 1; $j < count($top); $j++) {
                $a = $top[$i]['causes'][0];
                $b = $top[$j]['causes'][0];
                $ca = $covers([$a]);
                $cb = $covers([$b]);
                $cab = $covers([$a, $b]);
                if (count($cab) <= max(count($ca), count($cb))) {
                    continue;
                }
                $pair = [$a, $b];
                sort($pair);
                [$ll, $p] = $score($pair);
                $pairs[] = ['causes' => $pair, 'll' => $ll, 'pobs' => $p];
            }
        }
        $all = array_merge($hyps, $pairs);
        if ($all === []) {
            return [
                'observations' => $obs, 'hypotheses' => [], 'best' => null,
                'sure' => false, 'test' => null, 'unexplained' => $obs,
            ];
        }
        $m = max(array_column($all, 'll'));
        $z = 0.0;
        foreach ($all as $h) {
            $z += exp($h['ll'] - $m);
        }
        foreach ($all as &$h) {
            $h['p'] = exp($h['ll'] - $m) / $z;
            $h['covers'] = $covers($h['causes']);
            $h['misses'] = array_values(array_diff($obs, $h['covers']));
        }
        unset($h);
        usort($all, static fn (array $a, array $b): int => $b['p'] <=> $a['p']
            ?: count($a['causes']) <=> count($b['causes'])
            ?: strcmp(implode('+', $a['causes']), implode('+', $b['causes'])));
        $keep = array_slice($all, 0, max(1, (int) $this->param('keep')));
        $out = array_map(static fn (array $h): array => [
            'causes' => $h['causes'],
            'covers' => $h['covers'],
            'misses' => $h['misses'],
            'p' => round($h['p'], 4),
            'composite' => count($h['causes']) > 1,
            'score' => round($h['ll'], 4),
        ], $keep);
        $best = $out[0];
        $sure = $best['p'] >= $this->param('sure_p') && $best['misses'] === [];
        $about = [];
        foreach ($obs as $observation) {
            foreach ($this->lineage($this->subjOf($observation)) as $concept) {
                $about[$concept] = true;
            }
        }
        unset($about['']);
        $test = $sure ? null : $this->discriminatingTest(array_slice($out, 0, 4), $obs, $about);
        $covered = [];
        foreach ($out as $h) {
            foreach ($h['covers'] as $observation) {
                $covered[$observation] = true;
            }
        }
        return [
            'observations' => $obs,
            'hypotheses' => $out,
            'best' => $best,
            'sure' => $sure,
            'test' => $test,
            'unexplained' => array_values(array_filter($obs, static fn (string $o): bool => !isset($covered[$o]))),
        ];
    }

    private function subjOf(string $node): string
    {
        if (!str_starts_with($node, 'ev:')) {
            return '';
        }
        return $this->eventSubjects[$node] ?? '';
    }

    /** @return list<string> */
    private function lineage(string $concept): array
    {
        if ($concept === '') {
            return [];
        }
        $out = [$concept];
        $front = [$concept];
        for ($d = 0; $d < 4 && $front !== []; $d++) {
            $next = [];
            foreach ($front as $conceptId) {
                $parents = $this->isa[$conceptId] ?? [];
                sort($parents, SORT_STRING);
                foreach ($parents as $genus) {
                    if (!in_array($genus, $out, true)) {
                        $out[] = $genus;
                        $next[] = $genus;
                    }
                }
            }
            $front = $next;
        }
        return $out;
    }

    /** @return array<string,array{depth:int,paths:int}> */
    private function ancestors(string $node, int $depth): array
    {
        $found = [];
        $front = [$node];
        $seen = [$node => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach ($front as $n) {
                foreach ($this->parents($n) as $parent) {
                    if (isset($found[$parent])) {
                        $found[$parent]['paths']++;
                        $found[$parent]['depth'] = min($found[$parent]['depth'], $d);
                    } else {
                        $found[$parent] = ['depth' => $d, 'paths' => 1];
                    }
                    if (!isset($seen[$parent])) {
                        $seen[$parent] = true;
                        $next[] = $parent;
                    }
                }
            }
            if ($next === []) {
                break;
            }
            $front = $next;
        }
        return $found;
    }

    public function param(string $key): float
    {
        return (float) ($this->params[$key] ?? 0.0);
    }

    private function depthOf(mixed $depth): int
    {
        if (!is_int($depth)) {
            throw new InvalidArgumentException('depth must be an integer.');
        }
        return max(1, min(self::MAX_DEPTH, $depth));
    }

    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    /** @return list<string> */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . '[' . $index . '] must be a string.');
            }
            $out[] = $item;
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    private function validateRowList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException($field . '[' . $index . '] must be an array.');
            }
        }
        return $value;
    }

    /** @return list<array<string,mixed>> */
    private function validateHypotheses(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('hypotheses must be a list.');
        }
        foreach ($value as $index => $h) {
            if (!is_array($h)) {
                throw new InvalidArgumentException('hypotheses[' . $index . '] must be an array.');
            }
        }
        return $value;
    }

    /** @return array<string,bool>|null */
    private function aboutSet(mixed $value): ?array
    {
        if ($value === null) {
            return null;
        }
        $list = $this->validateStringList($value, 'about');
        return array_fill_keys($list, true);
    }

    private static function entropy(array $p): float
    {
        $h = 0.0;
        foreach ($p as $x) {
            if ($x > 1e-15) {
                $h -= $x * log($x, 2);
            }
        }
        return $h;
    }

    private static function gain(array $prior, array $like, float $h0): float
    {
        $pYes = 0.0;
        foreach ($prior as $k => $p) {
            $pYes += $p * $like[$k];
        }
        $pNo = 1.0 - $pYes;
        $post = static function (bool $yes) use ($prior, $like): array {
            $o = [];
            $z = 0.0;
            foreach ($prior as $k => $p) {
                $o[$k] = $p * ($yes ? $like[$k] : 1.0 - $like[$k]);
                $z += $o[$k];
            }
            if ($z <= 0) {
                return [];
            }
            foreach ($o as $k => $v) {
                $o[$k] = $v / $z;
            }
            return $o;
        };
        $h = 0.0;
        if ($pYes > 1e-15) {
            $h += $pYes * self::entropy($post(true));
        }
        if ($pNo > 1e-15) {
            $h += $pNo * self::entropy($post(false));
        }
        return max(0.0, $h0 - $h);
    }
}
