<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Explicit free-loop hypothesis engine over a read-only relation graph.
 *
 * The source's session tables, rule table, append-only journal and own-picture
 * table are represented as an explicit JSON-compatible state array supplied by
 * the caller and returned by every call. No database is opened or written.
 * The general world graph is never mutated; sessions may be opened, sliced,
 * activated, mined for path rules, proposed against hard checks and closed.
 * Journal rows are append-only and duplicate observations never raise
 * confidence. Results remain hypotheses, not confirmed facts.
 */
final class HypothesisLoopEngine
{
    public const FORMAT = 'ithink-hypothesis-loop/1';
    public const STATES = ['KNOWN', 'INFERRED', 'HYPOTHESIS', 'REJECTED'];
    public const CATEGORIES = ['accepted', 'rejected-rule', 'no-algorithm', 'no-data', 'contradiction', 'duplicate'];

    private const DEFAULT_CONFIG = [
        'hops' => 3, 'max_nodes' => 2000, 'hub' => 250, 'path_len' => 3, 'branch' => 40,
        'min_support' => 2, 'min_conf' => 0.05, 'inferred_conf' => 0.6, 'inferred_support' => 3,
        'decay' => 0.5, 'act_limit' => 400,
        'w_rule' => 1.0, 'w_link' => 0.2, 'w_act' => 0.0, 'w_base' => 1.0, 'w_rule_max' => 0.0,
        'checks' => 1, 'genus_kinds' => 0, 'own_picture' => 0, 'own_min' => 0.0,
    ];

    private array $graph = ['out' => [], 'in' => [], 'edges' => 0];
    private array $doubts = [];
    private array $range = [];
    private array $ancCache = [];
    private array $baseScores = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? null;
        $allowed = [
            'layer', 'open', 'close', 'slice', 'activate', 'mine_rules', 'check',
            'part_rank', 'propose', 'configurations', 'chains', 'slice_fan',
            'session_rules', 'kinds', 'global_fan', 'quantity_graph', 'quantity_chain',
            'remember', 'journal', 'journal_summary', 'cfg',
        ];
        if (!is_string($operation) || !in_array($operation, $allowed, true)) {
            throw new InvalidArgumentException('operation must be one of: ' . implode(', ', $allowed) . '.');
        }
        $state = $this->loadState($input['state'] ?? null);
        if (isset($input['config'])) {
            $state['config'] = $this->mergeConfig($state['config'], $input['config']);
        }
        $needsGraph = in_array($operation, ['open', 'check', 'part_rank', 'propose', 'kinds', 'global_fan'], true);
        $this->loadGraph($input['graph'] ?? null, $needsGraph);
        $this->loadBase($input['base_scores'] ?? null);

        $result = match ($operation) {
            'layer' => ['layer' => self::layer($this->requiredString($input, 'rel'))],
            'open' => $this->cmdOpen($state, $input),
            'close' => $this->cmdClose($state, $input),
            'slice' => $this->cmdSlice($state, $input),
            'activate' => $this->cmdActivate($state, $input),
            'mine_rules' => $this->cmdMineRules($state, $input),
            'check' => $this->cmdCheck($state, $input),
            'part_rank' => $this->cmdPartRank($state, $input),
            'propose' => $this->cmdPropose($state, $input),
            'configurations' => $this->cmdConfigurations($state, $input),
            'chains' => $this->cmdChains($state, $input),
            'slice_fan' => ['fan' => $this->sessionFan($state, $this->sessionId($input), $this->requiredString($input, 'node'))],
            'session_rules' => $this->cmdSessionRules($state, $input),
            'kinds' => ['kinds' => $this->kinds($this->requiredString($input, 'node'), $this->optionalPositiveInt($input, 'max', 200))],
            'global_fan' => ['fan' => $this->fan($this->requiredString($input, 'node'))],
            'quantity_graph' => $this->cmdQuantityGraph($input),
            'quantity_chain' => $this->cmdQuantityChain($input),
            'remember' => $this->cmdRemember($state, $input),
            'journal' => $this->cmdJournal($state, $input),
            'journal_summary' => ['summary' => $this->journalSummary($state)],
            'cfg' => $this->cmdCfg($state, $input),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'state' => $state,
            'general_graph_mutated' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    public static function layer(string $rel): string
    {
        return match (true) {
            in_array($rel, ['has_part', 'part_of', 'made_of', 'made_from', 'is_a', 'lives_in'], true) => 'structure',
            in_array($rel, ['used_for', 'can', 'gives', 'serves', 'uses_tool', 'needs'], true) => 'function',
            in_array($rel, ['causes', 'undergoes'], true) => 'causal',
            in_array($rel, ['next', 'before', 'after'], true) => 'time',
            in_array($rel, ['measured_in', 'has_quality'], true) => 'information',
            in_array($rel, ['controls', 'regulates'], true) => 'control',
            default => 'other',
        };
    }

    private function cmdOpen(array &$state, array $input): array
    {
        $task = $this->requiredString($input, 'task');
        $seeds = $this->stringList($input['seeds'] ?? null, 'seeds');
        $hide = $this->validateHide($input['hide'] ?? []);
        $goal = $input['goal'] ?? '';
        if (!is_string($goal)) {
            throw new InvalidArgumentException('goal must be a string.');
        }
        $sid = (int) $state['next_session']++;
        $hidden = $this->hiddenFn($hide);
        $out = $this->graph['out'];
        $in = $this->graph['in'];
        $cfg = $state['config'];
        $hop = [];
        foreach ($seeds as $seed) {
            $hop[$seed] = 0;
        }
        $front = array_keys($hop);
        for ($k = 1; $k <= (int) $cfg['hops'] && $front !== [] && count($hop) < $cfg['max_nodes']; $k++) {
            $next = [];
            foreach ($front as $x) {
                if ($this->fan($x) > $cfg['hub'] && $k > 1) {
                    continue;
                }
                foreach ([$out[$x] ?? [], $in[$x] ?? []] as $dir => $rels) {
                    foreach ($rels as $rel => $ys) {
                        foreach ($ys as $y) {
                            if ($dir === 0 ? $hidden($x, $rel, $y) : $hidden($y, $rel, $x)) {
                                continue;
                            }
                            if (isset($hop[$y])) {
                                continue;
                            }
                            if (count($hop) >= $cfg['max_nodes']) {
                                break 3;
                            }
                            $hop[$y] = $k;
                            $next[] = $y;
                        }
                    }
                }
            }
            $front = $next;
        }
        $adj = [];
        $edges = [];
        foreach ($hop as $x => $_) {
            foreach ($out[$x] ?? [] as $rel => $ys) {
                foreach ($ys as $y) {
                    if (!isset($hop[$y]) || $hidden($x, $rel, $y)) {
                        continue;
                    }
                    $adj[$x][] = [$rel, $y];
                    $adj[$y][] = [$rel . '~', $x];
                    $edges[] = [$x, $rel, $y];
                }
            }
        }
        if (!empty($cfg['own_picture'])) {
            foreach ($state['own'] as $row) {
                if ((float) $row['confidence'] < (float) ($cfg['own_min'] ?? 0)) {
                    continue;
                }
                [$x, $rel, $y] = [$row['subj'], $row['rel'], $row['obj']];
                if (!isset($hop[$x]) || !isset($hop[$y]) || $hidden($x, $rel, $y)) {
                    continue;
                }
                $adj[$x][] = [$rel, $y];
                $adj[$y][] = [$rel . '~', $x];
                $edges[] = [$x, $rel, $y];
            }
        }
        $state['sessions'][$sid] = [
            'task' => $task, 'goal' => $goal, 'seeds' => $seeds, 'hop' => $hop,
            'adj' => $adj, 'edges' => $edges, 'hide' => $hide, 'rules' => [],
            'config_edges' => [], 'trace' => [],
        ];
        $this->trace($state, $sid, 'copy', ['nodes' => count($hop), 'edges' => count($edges)]);
        return [
            'session_id' => $sid,
            'slice' => ['nodes' => count($hop), 'edges' => count($edges)],
        ];
    }

    private function cmdClose(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $this->requireSession($state, $sid);
        unset($state['sessions'][$sid]);
        return ['closed' => true, 'session_id' => $sid];
    }

    private function cmdSlice(array $state, array $input): array
    {
        $sid = $this->sessionId($input);
        $session = $this->requireSession($state, $sid);
        return ['nodes' => count($session['hop']), 'edges' => count($session['edges'])];
    }

    private function cmdActivate(array $state, array $input): array
    {
        $sid = $this->sessionId($input);
        $from = null;
        if (array_key_exists('from', $input) && $input['from'] !== null) {
            $from = $this->stringList($input['from'], 'from');
        }
        return $this->activate($state, $sid, $from);
    }

    /** @param list<string>|null $from
     *  @return array<string,float>
     */
    private function activate(array $state, int $sid, ?array $from = null): array
    {
        $session = $this->requireSession($state, $sid);
        $cfg = $state['config'];
        $starts = $from ?? $session['seeds'];
        $a = [];
        $front = [];
        foreach ($starts as $x) {
            $a[$x] = 1.0;
            $front[$x] = 1.0;
        }
        for ($k = 1; $k <= (int) $cfg['hops'] + 1 && $front !== []; $k++) {
            $next = [];
            foreach ($front as $x => $v) {
                $neighbours = $session['adj'][$x] ?? [];
                if ($neighbours === []) {
                    continue;
                }
                $give = $v * $cfg['decay'] / log(M_E + count($neighbours));
                foreach ($neighbours as $neighbour) {
                    $y = $neighbour[1];
                    $a[$y] = ($a[$y] ?? 0) + $give;
                    $next[$y] = ($next[$y] ?? 0) + $give;
                }
            }
            arsort($next);
            $front = array_slice($next, 0, (int) $cfg['act_limit'], true);
        }
        foreach ($starts as $x) {
            unset($a[$x]);
        }
        arsort($a);
        return $a;
    }

    /** @return array<string,array<string,bool>> */
    private function paths(array $session, string $start, array $cfg): array
    {
        $adj = $session['adj'];
        $result = [];
        $layer = [['', $start, [$start => true]]];
        for ($k = 1; $k <= (int) $cfg['path_len']; $k++) {
            $next = [];
            foreach ($layer as [$body, $node, $seen]) {
                $neighbours = $adj[$node] ?? [];
                if ($k > 1 && count($neighbours) > $cfg['hub']) {
                    continue;
                }
                if (count($neighbours) > $cfg['branch']) {
                    $neighbours = array_slice($neighbours, 0, (int) $cfg['branch']);
                }
                foreach ($neighbours as [$relation, $target]) {
                    if (isset($seen[$target])) {
                        continue;
                    }
                    $newBody = $body === '' ? $relation : $body . '/' . $relation;
                    $result[$newBody][$target] = true;
                    if ($k < $cfg['path_len']) {
                        $next[] = [$newBody, $target, $seen + [$target => true]];
                    }
                }
            }
            $layer = $next;
        }
        return $result;
    }

    private function cmdMineRules(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $rel = $this->requiredString($input, 'rel');
        $exclude = $this->stringList($input['exclude'] ?? [], 'exclude');
        return $this->mineRules($state, $sid, $rel, $exclude);
    }

    /** @param list<string> $exclude
     *  @return array<string,array{0:int,1:int,2:float}>
     */
    private function mineRules(array &$state, int $sid, string $rel, array $exclude = []): array
    {
        $session = $this->requireSession($state, $sid);
        $cfg = $state['config'];
        $ex = array_flip($exclude);
        $sup = [];
        $cnt = [];
        $done = [];
        $n = 0;
        foreach ($session['edges'] as $edge) {
            $a = $edge[0];
            $r = $edge[1];
            if ($r !== $rel || isset($ex[$a]) || isset($done[$a])) {
                continue;
            }
            $done[$a] = true;
            if (++$n > 300) {
                break;
            }
            $truth = [];
            foreach ($session['adj'][$a] as [$rr, $y]) {
                if ($rr === $rel) {
                    $truth[$y] = true;
                }
            }
            foreach ($this->paths($session, $a, $cfg) as $body => $ys) {
                if ($body === $rel) {
                    continue;
                }
                foreach ($ys as $y => $_) {
                    $cnt[$body] = ($cnt[$body] ?? 0) + 1;
                    if (isset($truth[$y])) {
                        $sup[$body] = ($sup[$body] ?? 0) + 1;
                    }
                }
            }
        }
        $rules = [];
        foreach ($sup as $body => $value) {
            $conf = $value / $cnt[$body];
            if ($value >= $cfg['min_support'] && $conf >= $cfg['min_conf']) {
                $rules[$body] = [$value, $cnt[$body], round($conf, 4)];
            }
        }
        uasort($rules, static fn (array $p, array $q): int => $q[2] <=> $p[2]);
        $stored = array_slice($rules, 0, 50, true);
        $state['sessions'][$sid]['rules'][$rel] = $stored;
        $this->trace($state, $sid, 'rules', ['head' => $rel, 'n' => count($rules), 'examples' => $n]);
        return $rules;
    }

    /** @return array<string,bool> */
    private function ancestors(string $x): array
    {
        if (isset($this->ancCache[$x])) {
            return $this->ancCache[$x];
        }
        $seen = [];
        $stack = [$x];
        while ($stack !== [] && count($seen) < 60) {
            $z = array_pop($stack);
            foreach ($this->graph['out'][$z]['is_a'] ?? [] as $parent) {
                if (!isset($seen[$parent])) {
                    $seen[$parent] = true;
                    $stack[] = $parent;
                }
            }
        }
        return $this->ancCache[$x] = $seen;
    }

    private function cmdCheck(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $conf = $input['conf'] ?? 0.0;
        if (!is_int($conf) && !is_float($conf)) {
            throw new InvalidArgumentException('conf must be numeric.');
        }
        $support = $input['support'] ?? 0;
        if (!is_int($support)) {
            throw new InvalidArgumentException('support must be an integer.');
        }
        return $this->check(
            $state,
            $sid,
            $this->requiredString($input, 'subj'),
            $this->requiredString($input, 'rel'),
            $this->requiredString($input, 'obj'),
            $this->requiredString($input, 'origin'),
            (float) $conf,
            $support
        );
    }

    /**
     * @return array{state:string,category:string,checks:array<string,bool>}
     */
    private function check(array $state, int $sid, string $subj, string $rel, string $obj, string $origin, float $conf, int $support = 0): array
    {
        $session = $this->requireSession($state, $sid);
        $cfg = $state['config'];
        $hidden = $this->hiddenFn($session['hide']);
        $checks = [];
        $checks['self'] = $obj !== $subj;
        $prefix = strstr($obj, ':', true) ?: '';
        $total = array_sum($this->range[$rel] ?? []);
        $checks['range'] = $total === 0 || (($this->range[$rel][$prefix] ?? 0) / $total >= 0.01);
        $checks['kind_part'] = !in_array($rel, ['has_part', 'part_of'], true)
            || (!isset($this->ancestors($subj)[$obj]) && !isset($this->ancestors($obj)[$subj]));
        $asymmetric = in_array($rel, ['has_part', 'part_of', 'made_of', 'made_from', 'is_a'], true);
        $checks['contradiction'] = !isset($this->doubts["{$subj}|{$rel}|{$obj}"])
            && !($asymmetric
                && in_array($subj, $this->graph['out'][$obj][$rel] ?? [], true)
                && !$hidden($obj, $rel, $subj));
        $hint = null;
        if (in_array($rel, ['has_part', 'part_of'], true)) {
            [$whole, $part] = $rel === 'has_part' ? [$subj, $obj] : [$obj, $subj];
            [$rankWhole, $countWhole] = $this->partRank($state, $sid, $whole);
            [$rankPart, $countPart] = $this->partRank($state, $sid, $part);
            if ($countWhole >= 3 && $countPart >= 3 && abs($rankWhole - $rankPart) >= 3) {
                $hint = $rankWhole < $rankPart;
            }
        }
        if ($rel === 'is_a' && (int) $cfg['genus_kinds'] > 0) {
            $k = 0;
            foreach ($this->graph['in'][$obj]['is_a'] ?? [] as $x) {
                if ($x !== $subj && !$hidden($x, 'is_a', $obj)) {
                    $k++;
                }
            }
            $checks['genus_kinds'] = $k >= (int) $cfg['genus_kinds'];
        }
        $checks['rejected_before'] = !$this->rejectedBefore($state, $subj, $rel, $obj);
        if (!(bool) $cfg['checks']) {
            $checks = array_map(static fn (): bool => true, $checks);
        }
        $hintOnly = $hint !== null ? ['part_whole_hint' => $hint] : [];
        $known = in_array($obj, $this->graph['out'][$subj][$rel] ?? [], true) && !$hidden($subj, $rel, $obj);
        $failed = array_keys(array_filter($checks, static fn (bool $value): bool => !$value));
        $checks += $hintOnly;
        if ($known) {
            return ['state' => 'KNOWN', 'category' => 'duplicate', 'checks' => $checks];
        }
        if ($failed !== []) {
            $category = in_array('contradiction', $failed, true) ? 'contradiction'
                : (in_array('rejected_before', $failed, true) ? 'duplicate' : 'rejected-rule');
            return ['state' => 'REJECTED', 'category' => $category, 'checks' => $checks];
        }
        $stateName = $origin === 'path_rule' && $conf >= $cfg['inferred_conf'] && $support >= $cfg['inferred_support']
            ? 'INFERRED' : 'HYPOTHESIS';
        return ['state' => $stateName, 'category' => 'accepted', 'checks' => $checks];
    }

    private function cmdPartRank(array $state, array $input): array
    {
        $sid = $this->sessionId($input);
        $rank = $this->partRank($state, $sid, $this->requiredString($input, 'node'));
        return ['rank' => $rank[0], 'count' => $rank[1]];
    }

    /** @return array{0:int,1:int} */
    private function partRank(array $state, int $sid, string $x): array
    {
        $session = $this->requireSession($state, $sid);
        $hidden = $this->hiddenFn($session['hide']);
        $asPart = 0;
        $asWhole = 0;
        foreach ($this->graph['in'][$x]['has_part'] ?? [] as $whole) {
            if (!$hidden($whole, 'has_part', $x)) {
                $asPart++;
            }
        }
        foreach ($this->graph['out'][$x]['part_of'] ?? [] as $whole) {
            if (!$hidden($x, 'part_of', $whole)) {
                $asPart++;
            }
        }
        foreach ($this->graph['out'][$x]['has_part'] ?? [] as $part) {
            if (!$hidden($x, 'has_part', $part)) {
                $asWhole++;
            }
        }
        foreach ($this->graph['in'][$x]['part_of'] ?? [] as $part) {
            if (!$hidden($part, 'part_of', $x)) {
                $asWhole++;
            }
        }
        return [$asPart - $asWhole, $asPart + $asWhole];
    }

    private function rejectedBefore(array $state, string $subj, string $rel, string $obj): bool
    {
        foreach ($state['journal'] as $row) {
            if ($row['subj'] === $subj && $row['rel'] === $rel && $row['obj'] === $obj && $row['state'] === 'REJECTED') {
                return true;
            }
        }
        return false;
    }

    private function cmdPropose(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $subj = $this->requiredString($input, 'subj');
        $rel = $this->requiredString($input, 'rel');
        $k = $this->optionalPositiveInt($input, 'k', 10);
        return $this->propose($state, $sid, $subj, $rel, $k);
    }

    /** @return list<array<string,mixed>> */
    private function propose(array &$state, int $sid, string $subj, string $rel, int $k = 10): array
    {
        $session = $this->requireSession($state, $sid);
        $cfg = $state['config'];
        $f = [];
        $evidence = [];
        $rules = $this->mineRules($state, $sid, $rel, [$subj]);
        $session = $state['sessions'][$sid];
        $best = [];
        $bestSupport = [];
        foreach ($this->paths($session, $subj, $cfg) as $body => $ys) {
            if (!isset($rules[$body])) {
                continue;
            }
            [$support, , $conf] = $rules[$body];
            foreach ($ys as $y => $_) {
                $f[$y]['rule'] = 1 - (1 - ($f[$y]['rule'] ?? 0)) * (1 - $conf);
                if ($conf > ($best[$y] ?? 0)) {
                    $best[$y] = $conf;
                    $bestSupport[$y] = $support;
                }
                if (count($evidence[$y] ?? []) < 3) {
                    $evidence[$y][] = "rule:{$body}=>{$rel}({$conf}/{$support})";
                }
            }
        }
        foreach ($best as $y => $value) {
            $f[$y]['rule_max'] = $value;
        }
        $activation = $this->activate($state, $sid, [$subj]);
        $max = $activation === [] ? 1 : max($activation);
        $mine = [];
        foreach ($session['adj'][$subj] ?? [] as $neighbour) {
            $mine[$neighbour[1]] = true;
        }
        foreach (array_slice($activation, 0, 200, true) as $y => $value) {
            $f[$y]['act'] = $value / $max;
            $common = 0.0;
            foreach ($session['adj'][$y] ?? [] as $neighbour) {
                $z = $neighbour[1];
                if (isset($mine[$z])) {
                    $common += 1 / log(M_E + count($session['adj'][$z] ?? []));
                }
            }
            if ($common > 0) {
                $f[$y]['link'] = $common;
            }
        }
        $baseKey = $subj . '|' . $rel;
        if (array_key_exists($baseKey, $this->baseScores)) {
            $base = $this->baseScores[$baseKey];
            $baseMax = $base === [] ? 1 : max(1e-9, (float) $base[0]['score']);
            foreach (array_slice($base, 0, 30) as $item) {
                $f[$item['value']]['base'] = (float) $item['score'] / $baseMax;
                $evidence[$item['value']][] = 'base';
            }
        }
        $linkMax = 1e-9;
        foreach ($f as $components) {
            $linkMax = max($linkMax, $components['link'] ?? 0);
        }
        $out = [];
        foreach ($f as $y => $components) {
            $y = (string) $y;
            $score = $cfg['w_rule'] * ($components['rule'] ?? 0)
                + $cfg['w_rule_max'] * ($components['rule_max'] ?? 0)
                + $cfg['w_link'] * (($components['link'] ?? 0) / $linkMax)
                + $cfg['w_act'] * ($components['act'] ?? 0)
                + $cfg['w_base'] * ($components['base'] ?? 0);
            if ($score <= 0) {
                continue;
            }
            $out[] = [
                'value' => $y,
                'score' => round($score, 5),
                'origin' => $components,
                'evidence' => $evidence[$y] ?? [],
            ];
        }
        usort($out, static function (array $a, array $b): int {
            $byScore = $b['score'] <=> $a['score'];
            return $byScore !== 0 ? $byScore : strcmp($a['value'], $b['value']);
        });
        $result = [];
        foreach ($out as $candidate) {
            if (count($result) >= $k) {
                break;
            }
            $origin = isset($candidate['origin']['rule']) ? 'path_rule'
                : (isset($candidate['origin']['base']) ? 'base'
                    : (isset($candidate['origin']['link']) ? 'link_score' : 'activation'));
            $check = $this->check(
                $state,
                $sid,
                $subj,
                $rel,
                $candidate['value'],
                $origin,
                (float) ($best[$candidate['value']] ?? 0),
                (int) ($bestSupport[$candidate['value']] ?? 0)
            );
            $candidate += [
                'state' => $check['state'],
                'category' => $check['category'],
                'checks' => $check['checks'],
                'gen' => $origin,
            ];
            $candidate['passed'] = !in_array($check['state'], ['REJECTED', 'KNOWN'], true);
            $result[] = $candidate;
        }
        $this->trace($state, $sid, 'propose', ['subj' => $subj, 'rel' => $rel, 'candidates' => count($out)]);
        return $result;
    }

    private function cmdConfigurations(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $this->requireSession($state, $sid);
        $class = $this->requiredString($input, 'class');
        $rows = $input['state_transitions'] ?? null;
        if (!is_array($rows) || !array_is_list($rows)) {
            throw new InvalidArgumentException('state_transitions must be a list.');
        }
        $transitions = [];
        foreach ($rows as $index => $row) {
            if (!is_array($row) || !is_string($row['class'] ?? null) || !is_string($row['from_state'] ?? null)
                || !is_string($row['to_state'] ?? null) || !is_string($row['cond'] ?? null)
                || !is_string($row['process'] ?? null)) {
                throw new InvalidArgumentException('state_transitions[' . $index . '] requires string class, from_state, to_state, cond and process.');
            }
            if ($row['class'] === $class) {
                $transitions[] = $row + ['_i' => $index];
            }
        }
        usort($transitions, static fn (array $a, array $b): int => strcmp($a['from_state'], $b['from_state'])
            ?: strcmp($a['to_state'], $b['to_state']) ?: $a['_i'] <=> $b['_i']);
        $states = [];
        foreach ($transitions as $row) {
            preg_match_all('/\b(self|exec|env)\.([A-Za-z_][A-Za-z0-9_]*)/', $row['cond'], $matches);
            $vars = array_values(array_unique(array_map(static fn (string $a, string $b): string => "{$a}.{$b}", $matches[1], $matches[2])));
            $states[$row['from_state']]['exits'][] = [$row['to_state'], $row['cond'], $vars];
            $states[$row['to_state']] ??= ['exits' => []];
        }
        $count = [];
        foreach ($states as $stateName => &$info) {
            $control = [];
            foreach ($info['exits'] as [$to, $cond, $vars]) {
                foreach ($vars as $var) {
                    $control[$var] = true;
                    $state['sessions'][$sid]['config_edges'][] = [
                        'subj' => "{$class}@{$stateName}", 'rel' => 'controlled_by', 'obj' => $var,
                        'layer' => 'control', 'state' => 'HYPOTHESIS', 'weight' => 1.0,
                        'confidence' => 0.5, 'origin' => 'config',
                        'evidence' => "state_transition:{$class}|{$stateName}|{$to}", 'cond' => $cond,
                    ];
                }
            }
            $info['control'] = array_keys($control);
            foreach ($info['control'] as $var) {
                $count[$var] = ($count[$var] ?? 0) + 1;
            }
        }
        unset($info);
        $active = array_filter($states, static fn (array $info): bool => $info['control'] !== []);
        $n = count($active);
        $core = array_keys(array_filter($count, static fn (int $c): bool => $n > 1 && $c === $n));
        $local = array_keys(array_filter($count, static fn (int $c): bool => $c === 1));
        $sets = array_unique(array_map(static fn (array $info): string => implode(',', $info['control']), $active));
        return [
            'states' => $states,
            'core' => $core,
            'local' => $local,
            'with_control' => $n,
            'configs' => count($sets),
            'structure_changes' => count($sets) > 1,
            'same_structure' => $n > 1 && count($sets) === 1,
        ];
    }

    private function cmdChains(array $state, array $input): array
    {
        $sid = $this->sessionId($input);
        $session = $this->requireSession($state, $sid);
        $start = $this->requiredString($input, 'start');
        $body = $this->requiredString($input, 'body');
        $target = $this->requiredString($input, 'target');
        $limit = $this->optionalPositiveInt($input, 'limit', 3);
        $adj = $session['adj'];
        $steps = explode('/', $body);
        $result = [];
        $walk = function (string $node, int $index, array $path) use (&$walk, &$result, $adj, $steps, $target, $limit): void {
            if (count($result) >= $limit) {
                return;
            }
            if ($index === count($steps)) {
                if ($node === $target) {
                    $result[] = $path;
                }
                return;
            }
            foreach ($adj[$node] ?? [] as [$relation, $nextNode]) {
                if ($relation === $steps[$index] && !in_array($nextNode, $path, true)) {
                    $walk($nextNode, $index + 1, array_merge($path, [$relation, $nextNode]));
                }
            }
        };
        $walk($start, 0, [$start]);
        return $result;
    }

    private function cmdSessionRules(array $state, array $input): array
    {
        $sid = $this->sessionId($input);
        $session = $this->requireSession($state, $sid);
        $rel = $this->requiredString($input, 'rel');
        return ['rules' => $session['rules'][$rel] ?? []];
    }

    private function cmdQuantityGraph(array $input): array
    {
        $domain = $this->requiredString($input, 'domain');
        $pre = $input['pre'] ?? '';
        if (!is_string($pre)) {
            throw new InvalidArgumentException('pre must be a string.');
        }
        $design = $this->validateDesign($input['design'] ?? null);
        $g = ['edges' => [], 'unit' => [], 'title' => [], 'kind' => []];
        $this->quantityGraph($design, $domain, $pre, 0, $g);
        return $g;
    }

    private function quantityGraph(array $design, string $domain, string $pre, int $depth, array &$g): void
    {
        if ($depth > 4) {
            return;
        }
        $functions = ['min', 'max', 'sqrt', 'ceil', 'floor', 'abs', 'round', 'pow', 'log', 'exp', 'sin', 'cos', 'tan', 'pi'];
        $ids = static function (string $expression) use ($functions): array {
            preg_match_all('/\b[a-z_][a-z0-9_]*\b/i', $expression, $matches);
            return array_values(array_diff(array_unique($matches[0]), $functions));
        };
        foreach ($design['vars'][$domain] ?? [] as $variable) {
            $key = $pre . $variable['var'];
            $g['unit'][$key] = (string) $variable['unit'];
            $g['title'][$key] = (string) $variable['title'];
            $g['kind'][$key] = (string) $variable['kind'];
        }
        foreach ($design['calcs'][$domain] ?? [] as $calc) {
            foreach ($ids($calc['expr']) as $dependency) {
                if ($dependency !== $calc['var']) {
                    $g['edges'][$pre . $dependency][$pre . $calc['var']] = $calc['expr'];
                }
            }
            if (preg_match_all('/\b([a-z_][a-z0-9_]*)\s*(?:=|!=|<|>)/i', $calc['cond'], $matches)) {
                foreach (array_unique($matches[1]) as $dependency) {
                    if ($dependency !== $calc['var']) {
                        $g['edges'][$pre . $dependency][$pre . $calc['var']] = 'cond:' . $calc['cond'];
                    }
                }
            }
        }
        foreach ($design['children'][$domain] ?? [] as $child) {
            $childPrefix = $pre . $child['prefix'] . '_';
            foreach (array_filter(array_map('trim', explode(';', $child['map']))) as $pair) {
                if (!str_contains($pair, '=')) {
                    continue;
                }
                [$inputName, $expression] = array_map('trim', explode('=', $pair, 2));
                foreach ($ids($expression) as $dependency) {
                    $g['edges'][$pre . $dependency][$childPrefix . $inputName] = 'map:' . $expression;
                }
            }
            $this->quantityGraph($design, $child['child'], $childPrefix, $depth + 1, $g);
        }
    }

    private function cmdQuantityChain(array $input): ?array
    {
        $graph = $this->validateQuantityGraph($input['quantity_graph'] ?? null);
        $from = $this->requiredString($input, 'from');
        $to = $this->requiredString($input, 'to');
        $max = $this->optionalPositiveInt($input, 'max', 8);
        $prev = [$from => null];
        $queue = [$from];
        while ($queue !== []) {
            $x = array_shift($queue);
            if ($x === $to) {
                break;
            }
            foreach ($graph['edges'][$x] ?? [] as $y => $expression) {
                if (!array_key_exists($y, $prev)) {
                    $prev[$y] = [$x, $expression];
                    $queue[] = $y;
                }
            }
        }
        if (!array_key_exists($to, $prev)) {
            return null;
        }
        $chain = [];
        $x = $to;
        while ($prev[$x] !== null) {
            $chain[] = [$x, $prev[$x][1]];
            $x = $prev[$x][0];
        }
        $chain[] = [$from, null];
        $chain = array_reverse($chain);
        return count($chain) - 1 <= $max ? $chain : null;
    }

    private function cmdRemember(array &$state, array $input): array
    {
        $subj = $this->requiredString($input, 'subj');
        $rel = $this->requiredString($input, 'rel');
        $obj = $this->requiredString($input, 'obj');
        $conf = $input['confidence'] ?? null;
        if (!is_int($conf) && !is_float($conf)) {
            throw new InvalidArgumentException('confidence must be numeric.');
        }
        $origin = $this->requiredString($input, 'origin');
        $at = $input['at'] ?? gmdate('c');
        if (!is_string($at)) {
            throw new InvalidArgumentException('at must be a string.');
        }
        foreach ($state['own'] as $row) {
            if ($row['subj'] === $subj && $row['rel'] === $rel && $row['obj'] === $obj) {
                return ['remembered' => false, 'duplicate' => true];
            }
        }
        $state['own'][] = [
            'subj' => $subj, 'rel' => $rel, 'obj' => $obj,
            'confidence' => (float) $conf, 'origin' => $origin, 'at' => $at,
        ];
        return ['remembered' => true, 'duplicate' => false];
    }

    private function cmdJournal(array &$state, array $input): array
    {
        $sid = $this->sessionId($input);
        $session = $this->requireSession($state, $sid);
        $subj = $this->requiredString($input, 'subj');
        $rel = $this->requiredString($input, 'rel');
        $hypothesis = $input['hypothesis'] ?? null;
        if (!is_array($hypothesis)) {
            throw new InvalidArgumentException('hypothesis must be an array.');
        }
        foreach (['value', 'category', 'state'] as $field) {
            if (!is_string($hypothesis[$field] ?? null) || trim($hypothesis[$field]) === '') {
                throw new InvalidArgumentException('hypothesis.' . $field . ' must be a non-empty string.');
            }
        }
        $note = $input['note'] ?? '';
        if (!is_string($note)) {
            throw new InvalidArgumentException('note must be a string.');
        }
        $at = $input['at'] ?? gmdate('c');
        if (!is_string($at)) {
            throw new InvalidArgumentException('at must be a string.');
        }
        $duplicate = false;
        foreach ($state['journal'] as $row) {
            if ($row['subj'] === $subj && $row['rel'] === $rel && $row['obj'] === $hypothesis['value']) {
                $duplicate = true;
                break;
            }
        }
        $category = $duplicate && $hypothesis['category'] === 'accepted' ? 'duplicate' : $hypothesis['category'];
        $entry = [
            'id' => (int) $state['next_journal']++,
            'at' => $at,
            'task' => $session['task'],
            'subj' => $subj,
            'rel' => $rel,
            'obj' => $hypothesis['value'],
            'origin' => $hypothesis['gen'] ?? '',
            'confidence' => $hypothesis['score'] ?? 0,
            'evidence' => $hypothesis['evidence'] ?? [],
            'checks' => $hypothesis['checks'] ?? [],
            'state' => $hypothesis['state'],
            'category' => $category,
            'note' => $note,
        ];
        $state['journal'][] = $entry;
        return $entry;
    }

    private function cmdCfg(array $state, array $input): array
    {
        if (array_key_exists('key', $input) && $input['key'] !== null) {
            $key = $this->requiredString($input, 'key');
            return ['key' => $key, 'value' => (float) ($state['config'][$key] ?? 0.0)];
        }
        return ['config' => $state['config']];
    }

    /** @return array<string,int> */
    private function journalSummary(array $state): array
    {
        $summary = [];
        foreach ($state['journal'] as $row) {
            $summary[$row['category']] = ($summary[$row['category']] ?? 0) + 1;
        }
        uksort($summary, static fn (string $a, string $b): int => $summary[$b] <=> $summary[$a] ?: strcmp($a, $b));
        return $summary;
    }

    private function sessionFan(array $state, int $sid, string $node): int
    {
        $session = $this->requireSession($state, $sid);
        return count($session['adj'][$node] ?? []);
    }

    /** @return list<string> */
    private function kinds(string $node, int $max): array
    {
        $seen = [];
        $stack = [$node];
        while ($stack !== [] && count($seen) < $max) {
            $z = array_pop($stack);
            foreach ($this->graph['in'][$z]['is_a'] ?? [] as $kind) {
                if (!isset($seen[$kind])) {
                    $seen[$kind] = true;
                    $stack[] = $kind;
                }
            }
        }
        return array_keys($seen);
    }

    private function fan(string $node): int
    {
        $count = 0;
        foreach ([$this->graph['out'][$node] ?? [], $this->graph['in'][$node] ?? []] as $relations) {
            foreach ($relations as $objects) {
                $count += count($objects);
            }
        }
        return $count;
    }

    private function trace(array &$state, int $sid, string $what, array $data): void
    {
        $step = count($state['sessions'][$sid]['trace']) + 1;
        $state['sessions'][$sid]['trace'][] = ['step' => $step, 'what' => $what, 'data' => $data];
    }

    /** @return callable(string,string,string):bool */
    private function hiddenFn(array $hide): callable
    {
        $hs = [];
        $ht = [];
        foreach ($hide as $entry) {
            if (count($entry) === 2) {
                $hs["{$entry[0]}|{$entry[1]}"] = true;
            } else {
                $ht["{$entry[0]}|{$entry[1]}|{$entry[2]}"] = true;
            }
        }
        return static fn (string $a, string $r, string $b): bool => isset($hs["{$a}|{$r}"]) || isset($ht["{$a}|{$r}|{$b}"]);
    }

    /** @return list<array{0:string,1:string}|array{0:string,1:string,2:string}> */
    private function validateHide(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('hide must be a list.');
        }
        $out = [];
        foreach ($value as $index => $entry) {
            if (!is_array($entry) || !array_is_list($entry) || (count($entry) !== 2 && count($entry) !== 3)) {
                throw new InvalidArgumentException('hide[' . $index . '] must be [subj,rel] or [subj,rel,obj].');
            }
            foreach ($entry as $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException('hide entries must contain non-empty strings.');
                }
            }
            $out[] = $entry;
        }
        return $out;
    }

    private function loadGraph(mixed $graph, bool $required): void
    {
        if ($graph === null) {
            if ($required) {
                throw new InvalidArgumentException('graph is required for this operation.');
            }
            $this->graph = ['out' => [], 'in' => [], 'edges' => 0];
            $this->doubts = [];
            $this->range = [];
            $this->ancCache = [];
            return;
        }
        if (!is_array($graph) || !isset($graph['out']) || !is_array($graph['out'])) {
            throw new InvalidArgumentException('graph must contain out map.');
        }
        $out = [];
        $in = [];
        $edgeCount = 0;
        foreach ($graph['out'] as $subj => $relations) {
            if (!is_string($subj) || trim($subj) === '' || !is_array($relations)) {
                throw new InvalidArgumentException('graph.out must map subjects to relation maps.');
            }
            foreach ($relations as $rel => $objects) {
                if (!is_string($rel) || trim($rel) === '' || !is_array($objects) || !array_is_list($objects)) {
                    throw new InvalidArgumentException('graph.out relations must map to object lists.');
                }
                foreach ($objects as $index => $obj) {
                    if (!is_string($obj) || trim($obj) === '') {
                        throw new InvalidArgumentException('graph.out object must be a non-empty string.');
                    }
                    $out[$subj][$rel][] = $obj;
                    $in[$obj][$rel][] = $subj;
                    $edgeCount++;
                }
            }
        }
        $doubts = [];
        $rawDoubts = $graph['doubted_edges'] ?? [];
        if (!is_array($rawDoubts) || !array_is_list($rawDoubts)) {
            throw new InvalidArgumentException('graph.doubted_edges must be a list.');
        }
        foreach ($rawDoubts as $index => $edge) {
            if (!is_array($edge)) {
                throw new InvalidArgumentException('graph.doubted_edges[' . $index . '] must be an array or list.');
            }
            $subj = $edge['subj'] ?? ($edge[0] ?? null);
            $rel = $edge['rel'] ?? ($edge[1] ?? null);
            $obj = $edge['obj'] ?? ($edge[2] ?? null);
            if (!is_string($subj) || !is_string($rel) || !is_string($obj)) {
                throw new InvalidArgumentException('graph.doubted_edges[' . $index . '] must identify subj, rel and obj.');
            }
            $doubts["{$subj}|{$rel}|{$obj}"] = true;
        }
        $range = [];
        foreach ($out as $relations) {
            foreach ($relations as $rel => $objects) {
                foreach ($objects as $obj) {
                    $prefix = strstr($obj, ':', true) ?: '';
                    $range[$rel][$prefix] = ($range[$rel][$prefix] ?? 0) + 1;
                }
            }
        }
        $this->graph = ['out' => $out, 'in' => $in, 'edges' => $edgeCount];
        $this->doubts = $doubts;
        $this->range = $range;
        $this->ancCache = [];
    }

    private function loadBase(mixed $value): void
    {
        if ($value === null) {
            $this->baseScores = [];
            return;
        }
        if (!is_array($value)) {
            throw new InvalidArgumentException('base_scores must be a map.');
        }
        $out = [];
        foreach ($value as $key => $rows) {
            if (!is_string($key) || !is_array($rows) || !array_is_list($rows)) {
                throw new InvalidArgumentException('base_scores must map subj|rel keys to lists.');
            }
            $list = [];
            foreach ($rows as $index => $row) {
                if (!is_array($row) || !is_string($row['value'] ?? null) || (!is_int($row['score'] ?? null) && !is_float($row['score'] ?? null))) {
                    throw new InvalidArgumentException('base_scores row at ' . $key . '[' . $index . '] requires string value and numeric score.');
                }
                $list[] = ['value' => $row['value'], 'score' => (float) $row['score']];
            }
            $out[$key] = $list;
        }
        $this->baseScores = $out;
    }

    private function loadState(mixed $value): array
    {
        $default = [
            'sessions' => [], 'journal' => [], 'own' => [],
            'next_session' => 1, 'next_journal' => 1, 'config' => self::DEFAULT_CONFIG,
        ];
        if ($value === null) {
            return $default;
        }
        if (!is_array($value)) {
            throw new InvalidArgumentException('state must be an array.');
        }
        if (isset($value['sessions'])) {
            if (!is_array($value['sessions'])) {
                throw new InvalidArgumentException('state.sessions must be a map.');
            }
            foreach ($value['sessions'] as $sid => $session) {
                if (!is_array($session)) {
                    throw new InvalidArgumentException('state.sessions entries must be arrays.');
                }
                $default['sessions'][(int) $sid] = $session;
            }
        }
        if (isset($value['journal'])) {
            if (!is_array($value['journal']) || !array_is_list($value['journal'])) {
                throw new InvalidArgumentException('state.journal must be a list.');
            }
            $default['journal'] = $value['journal'];
        }
        if (isset($value['own'])) {
            if (!is_array($value['own']) || !array_is_list($value['own'])) {
                throw new InvalidArgumentException('state.own must be a list.');
            }
            foreach ($value['own'] as $index => $row) {
                if (!is_array($row) || !is_string($row['subj'] ?? null) || !is_string($row['rel'] ?? null)
                    || !is_string($row['obj'] ?? null) || (!is_int($row['confidence'] ?? null) && !is_float($row['confidence'] ?? null))) {
                    throw new InvalidArgumentException('state.own[' . $index . '] requires subj, rel, obj and numeric confidence.');
                }
            }
            $default['own'] = $value['own'];
        }
        if (isset($value['next_session'])) {
            if (!is_int($value['next_session']) || $value['next_session'] < 1) {
                throw new InvalidArgumentException('state.next_session must be a positive integer.');
            }
            $default['next_session'] = $value['next_session'];
        }
        if (isset($value['next_journal'])) {
            if (!is_int($value['next_journal']) || $value['next_journal'] < 1) {
                throw new InvalidArgumentException('state.next_journal must be a positive integer.');
            }
            $default['next_journal'] = $value['next_journal'];
        }
        if (isset($value['config'])) {
            $default['config'] = $this->mergeConfig($default['config'], $value['config']);
        }
        return $default;
    }

    private function mergeConfig(array $base, mixed $set): array
    {
        if (!is_array($set)) {
            throw new InvalidArgumentException('config must be a map.');
        }
        foreach ($set as $key => $value) {
            if (!is_string($key) || trim($key) === '' || (!is_int($value) && !is_float($value) && !is_bool($value))) {
                throw new InvalidArgumentException('config must map keys to numeric or boolean values.');
            }
            $base[$key] = is_bool($value) ? (int) $value : $value;
        }
        return $base;
    }

    private function validateDesign(mixed $design): array
    {
        if (!is_array($design)) {
            throw new InvalidArgumentException('design must be an array.');
        }
        $out = ['vars' => [], 'calcs' => [], 'children' => []];
        foreach (['vars', 'calcs', 'children'] as $section) {
            $map = $design[$section] ?? [];
            if (!is_array($map)) {
                throw new InvalidArgumentException('design.' . $section . ' must be a map.');
            }
            foreach ($map as $domain => $rows) {
                if (!is_string($domain) || trim($domain) === '' || !is_array($rows) || !array_is_list($rows)) {
                    throw new InvalidArgumentException('design.' . $section . ' must map domains to lists.');
                }
                $out[$section][$domain] = [];
                foreach ($rows as $index => $row) {
                    if (!is_array($row)) {
                        throw new InvalidArgumentException('design.' . $section . '.' . $domain . '[' . $index . '] must be an array.');
                    }
                    if ($section === 'vars') {
                        if (!is_string($row['var'] ?? null) || trim($row['var']) === '') {
                            throw new InvalidArgumentException('design var requires a non-empty var string.');
                        }
                        foreach (['unit', 'title', 'kind'] as $field) {
                            if (isset($row[$field]) && !is_string($row[$field])) {
                                throw new InvalidArgumentException('design var ' . $field . ' must be a string.');
                            }
                        }
                        $out['vars'][$domain][] = [
                            'var' => $row['var'], 'unit' => $row['unit'] ?? '',
                            'title' => $row['title'] ?? '', 'kind' => $row['kind'] ?? '',
                        ];
                    } elseif ($section === 'calcs') {
                        if (!is_string($row['var'] ?? null) || trim($row['var']) === ''
                            || !is_string($row['expr'] ?? null) || !is_string($row['cond'] ?? null)) {
                            throw new InvalidArgumentException('design calc requires string var, expr and cond.');
                        }
                        $out['calcs'][$domain][] = ['var' => $row['var'], 'expr' => $row['expr'], 'cond' => $row['cond']];
                    } else {
                        if (!is_string($row['child'] ?? null) || trim($row['child']) === ''
                            || !is_string($row['prefix'] ?? null) || !is_string($row['map'] ?? null)) {
                            throw new InvalidArgumentException('design child requires string child, prefix and map.');
                        }
                        $out['children'][$domain][] = ['child' => $row['child'], 'prefix' => $row['prefix'], 'map' => $row['map']];
                    }
                }
            }
        }
        return $out;
    }

    private function validateQuantityGraph(mixed $value): array
    {
        if (!is_array($value) || !isset($value['edges']) || !is_array($value['edges'])) {
            throw new InvalidArgumentException('quantity_graph must contain an edges map.');
        }
        foreach ($value['edges'] as $from => $targets) {
            if (!is_string($from) || trim($from) === '' || !is_array($targets)) {
                throw new InvalidArgumentException('quantity_graph.edges must map variable names to target maps.');
            }
            foreach ($targets as $to => $expression) {
                if (!is_string($to) || trim($to) === '' || !is_string($expression)) {
                    throw new InvalidArgumentException('quantity_graph edge expressions must be strings.');
                }
            }
        }
        return $value;
    }

    private function sessionId(array $input): int
    {
        $sid = $input['session_id'] ?? null;
        if (!is_int($sid) || $sid < 1) {
            throw new InvalidArgumentException('session_id must be a positive integer.');
        }
        return $sid;
    }

    private function requireSession(array $state, int $sid): array
    {
        if (!isset($state['sessions'][$sid]) || !is_array($state['sessions'][$sid])) {
            throw new InvalidArgumentException('unknown session_id: ' . $sid);
        }
        return $state['sessions'][$sid];
    }

    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    private function optionalPositiveInt(array $input, string $field, int $default): int
    {
        $value = $input[$field] ?? $default;
        if (!is_int($value) || $value < 1) {
            throw new InvalidArgumentException($field . ' must be a positive integer.');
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
