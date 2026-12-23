<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Metacognitive review of one candidate hypothesis over explicit session data.
 *
 * Produces a candidate verdict (grounded, weak or suspect), explicit flaws
 * and non-fatal notes, cause list with rule/chains statistics, consequence
 * summary and an account of the algorithmic steps. It never writes a journal,
 * never selects truth and never promotes a hypothesis to fact.
 */
final class HypothesisMetaReviewer
{
    public const FORMAT = 'ithink-hypothesis-meta-review/1';

    private const DEFAULTS = [
        'conf_ok' => 0.3,
        'support_ok' => 3,
        'hub_fan' => 120,
        'generic_fan' => 150,
        'margin' => 0.05,
        'hops' => 3,
        'max_nodes' => 2000,
        'min_support' => 2,
    ];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function review(array $input): array
    {
        $subject = $input['subject'] ?? null;
        $relation = $input['relation'] ?? null;
        if (!is_string($subject) || trim($subject) === '') {
            throw new InvalidArgumentException('subject must be a non-empty string.');
        }
        if (!is_string($relation) || trim($relation) === '') {
            throw new InvalidArgumentException('relation must be a non-empty string.');
        }
        $hypothesis = $input['hypothesis'] ?? null;
        if (!is_array($hypothesis)) {
            throw new InvalidArgumentException('hypothesis must be an array.');
        }
        $value = $hypothesis['value'] ?? null;
        if (!is_scalar($value)) {
            throw new InvalidArgumentException('hypothesis.value must be scalar.');
        }
        $value = (string) $value;
        $score = $hypothesis['score'] ?? null;
        if (!is_int($score) && !is_float($score)) {
            throw new InvalidArgumentException('hypothesis.score must be numeric.');
        }
        $origin = $this->validateNumericMap($hypothesis['origin'] ?? [], 'hypothesis.origin');
        $evidence = $hypothesis['evidence'] ?? [];
        if (!is_array($evidence) || !array_is_list($evidence)) {
            throw new InvalidArgumentException('hypothesis.evidence must be a list.');
        }
        $evidenceStrings = [];
        foreach ($evidence as $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException('hypothesis.evidence items must be strings.');
            }
            $evidenceStrings[] = $item;
        }
        $state = $hypothesis['state'] ?? '';
        if (!is_string($state)) {
            throw new InvalidArgumentException('hypothesis.state must be a string.');
        }
        $checks = $hypothesis['checks'] ?? [];
        if (!is_array($checks)) {
            throw new InvalidArgumentException('hypothesis.checks must be an array.');
        }

        $alternatives = $input['alternatives'] ?? [];
        if (!is_array($alternatives) || !array_is_list($alternatives)) {
            throw new InvalidArgumentException('alternatives must be a list.');
        }
        $next = null;
        if (isset($alternatives[0]) && is_array($alternatives[0]) && array_key_exists('score', $alternatives[0])) {
            if (!is_int($alternatives[0]['score']) && !is_float($alternatives[0]['score'])) {
                throw new InvalidArgumentException('alternatives[0].score must be numeric.');
            }
            $next = (float) $alternatives[0]['score'];
        }

        $rules = $this->validateRules($input['rules'] ?? []);
        $chains = $this->validateChains($input['chains'] ?? []);
        $sliceFans = $this->validateNumericMap($input['slice_fans'] ?? [], 'slice_fans');
        $globalFan = $this->validateNumericMap($input['global_fan'] ?? [], 'global_fan');
        $kinds = $this->validateStringList($input['kinds'] ?? [], 'kinds');
        $config = $this->validateConfig($input['config'] ?? []);

        $cause = [];
        $chainsAll = [];
        $hub = false;
        $bestConf = 0.0;
        $bestSup = 0.0;
        foreach ($evidenceStrings as $evidenceItem) {
            if (preg_match('/^rule:(.+)=>/', $evidenceItem, $matches) !== 1) {
                continue;
            }
            $body = $matches[1];
            [$support, $made, $confidence] = $rules[$body] ?? [0.0, 0.0, 0.0];
            $bodyChains = $chains[$body] ?? [];
            foreach ($bodyChains as $chain) {
                $chainsAll[implode('>', $chain)] = true;
                for ($i = 2; $i < count($chain) - 1; $i += 2) {
                    if (($sliceFans[$chain[$i]] ?? 0.0) > $config['hub_fan']) {
                        $hub = true;
                    }
                }
            }
            if ($confidence > $bestConf) {
                $bestConf = $confidence;
                $bestSup = $support;
            }
            $cause[] = [
                'kind' => 'path_rule',
                'body' => $body,
                'conf' => $confidence,
                'support' => $support,
                'made' => $made,
                'chains' => $bodyChains,
            ];
        }

        $gens = [];
        foreach ($origin as $key => $amount) {
            if ($amount > 0) {
                $gens[] = $key;
            }
        }
        if (in_array('base', $gens, true)) {
            $cause[] = ['kind' => 'base', 'score' => $origin['base']];
        }
        if (in_array('link', $gens, true)) {
            $cause[] = ['kind' => 'link', 'score' => round($origin['link'], 3)];
        }
        $own = array_values(array_intersect($gens, ['rule', 'link']));

        $flaws = [];
        $notes = [];
        if ($hub) {
            $notes[] = 'hub_path';
        }
        if ($own !== [] && in_array('rule', $own, true) && $bestConf < $config['conf_ok']) {
            $flaws[] = 'low_conf';
        }
        if (count($chainsAll) === 1) {
            $flaws[] = 'single_chain';
        }
        if ($own === [] && in_array('base', $gens, true)) {
            $flaws[] = 'base_only';
        }
        if (($globalFan[$value] ?? 0.0) > $config['generic_fan']) {
            $notes[] = 'generic_value';
        }
        if ($next !== null && (float) $score - $next < $config['margin'] * max(1e-9, (float) $score)) {
            $flaws[] = 'thin_margin';
        }

        $grounded = $bestConf >= $config['conf_ok']
            && $bestSup >= $config['support_ok']
            && count($chainsAll) >= 2
            && in_array('base', $gens, true);
        if ($flaws === [] && $grounded) {
            $verdict = 'grounded';
        } elseif ($flaws === []) {
            $verdict = 'weak';
        } else {
            $verdict = 'suspect';
        }

        $inverse = null;
        if ($relation === 'has_part') {
            $inverse = $value . ' part_of ' . $subject;
        } elseif ($relation === 'part_of') {
            $inverse = $value . ' has_part ' . $subject;
        }
        $consequence = [
            'kinds' => count($kinds),
            'kinds_sample' => array_slice($kinds, 0, 5),
            'inverse' => $inverse,
        ];
        $algorithm = [
            ['step' => 'copy', 'hops' => $config['hops'], 'max_nodes' => $config['max_nodes']],
            ['step' => 'mine_rules', 'head' => $relation, 'rules' => count($rules), 'min_support' => $config['min_support']],
            ['step' => 'apply', 'fired' => count($cause), 'chains' => count($chainsAll)],
            ['step' => 'fuse', 'score' => $score, 'parts' => $origin, 'next_best' => $next],
            ['step' => 'check', 'state' => $state, 'checks' => $checks],
            ['step' => 'verdict', 'verdict' => $verdict, 'flaws' => $flaws],
        ];

        return [
            'format' => self::FORMAT,
            'verdict' => $verdict,
            'flaws' => $flaws,
            'notes' => $notes,
            'cause' => $cause,
            'consequence' => $consequence,
            'algorithm' => $algorithm,
            'config' => $config,
            'truth_verified' => false,
            'journal_written' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param mixed $value
     * @return array<string,array{0:float,1:float,2:float}>
     */
    private function validateRules(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('rules must be a map of rule body to statistics.');
        }
        $out = [];
        foreach ($value as $body => $stats) {
            if (!is_string($body) || $body === '') {
                throw new InvalidArgumentException('Rule body must be a non-empty string.');
            }
            if (is_array($stats) && array_is_list($stats)) {
                if (count($stats) < 3) {
                    throw new InvalidArgumentException('Rule statistics list requires support, made and conf: ' . $body);
                }
                $support = $stats[0];
                $made = $stats[1];
                $confidence = $stats[2];
            } elseif (is_array($stats)) {
                $support = $stats['support'] ?? 0;
                $made = $stats['made'] ?? ($stats['count'] ?? 0);
                $confidence = $stats['conf'] ?? 0;
            } else {
                throw new InvalidArgumentException('Rule statistics must be an array for: ' . $body);
            }
            foreach ([$support, $made, $confidence] as $number) {
                if (!is_int($number) && !is_float($number)) {
                    throw new InvalidArgumentException('Rule statistics must be numeric for: ' . $body);
                }
            }
            $out[$body] = [(float) $support, (float) $made, (float) $confidence];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<list<string>>>
     */
    private function validateChains(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('chains must be a map of rule body to chain list.');
        }
        $out = [];
        foreach ($value as $body => $list) {
            if (!is_string($body) || $body === '') {
                throw new InvalidArgumentException('Chain rule body must be a non-empty string.');
            }
            if (!is_array($list) || !array_is_list($list)) {
                throw new InvalidArgumentException('Chains must be a list for: ' . $body);
            }
            $normalized = [];
            foreach ($list as $chainIndex => $chain) {
                if (!is_array($chain) || !array_is_list($chain)) {
                    throw new InvalidArgumentException('Chain at index ' . $chainIndex . ' must be a list for: ' . $body);
                }
                $nodes = [];
                foreach ($chain as $node) {
                    if (!is_string($node) || trim($node) === '') {
                        throw new InvalidArgumentException('Chain nodes must be non-empty strings for: ' . $body);
                    }
                    $nodes[] = $node;
                }
                $normalized[] = $nodes;
            }
            $out[$body] = $normalized;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,float>
     */
    private function validateNumericMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of string to number.');
        }
        $out = [];
        foreach ($value as $key => $number) {
            if (!is_string($key) || $key === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_int($number) && !is_float($number)) {
                throw new InvalidArgumentException($field . ' value must be numeric for: ' . $key);
            }
            $out[$key] = (float) $number;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' items must be non-empty strings.');
            }
            $out[] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,float>
     */
    private function validateConfig(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('config must be an array.');
        }
        $config = self::DEFAULTS;
        foreach ($value as $key => $item) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('Config key must be a non-empty string.');
            }
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException('Config value must be numeric: ' . $key);
            }
            $config[$key] = (float) $item;
        }
        return $config;
    }
}
