<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Candidate creative transform: transfer own parts, purposes and capabilities
 * from a donor concept to a base concept while preserving the base essence.
 *
 * Opposite donors are rejected. If transferred features satisfy the donor's
 * essential traits too, the candidate is marked as a combination of two
 * essences. The result is a hypothesis candidate only and never enters
 * long-term memory.
 */
final class CreativeTransformPlanner
{
    public const FORMAT = 'ithink-creative-transform/1';

    /** @var array<string,list<array{rel:string,object:string,from:string}>> */
    private array $relations = [];
    /** @var array<string,list<string>> */
    private array $isa = [];
    /** @var list<array{concept:string,kind:string,rel:?string,obj:?string,note:?string}> */
    private array $essence = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $base = $input['base'] ?? null;
        $donor = $input['donor'] ?? null;
        if (!is_string($base) || trim($base) === '' || !is_string($donor) || trim($donor) === '') {
            throw new InvalidArgumentException('base and donor must be non-empty strings.');
        }
        $this->relations = $this->validateRelations($input['relations'] ?? []);
        $this->isa = $this->validateIsa($input['isa'] ?? []);
        $this->essence = $this->validateEssence($input['essence'] ?? []);

        $result = [
            'format' => self::FORMAT,
            'status' => 'CREATIVE_TRANSFORM_CANDIDATE_ONLY',
            'ok' => false,
            'base' => $base,
            'donor' => $donor,
            'parts' => [],
            'uses' => [],
            'can' => [],
            'both' => false,
            'kept' => null,
            'reason' => null,
            'self_part' => false,
            'truth_verified' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];
        if ($base === $donor) {
            $result['reason'] = 'same';
            return $result;
        }
        foreach ($this->relationsOf($base, 'opposite_of') as $opposite) {
            if ($opposite['object'] === $donor || $this->isA($donor, $opposite['object'])) {
                $result['reason'] = 'opposite';
                return $result;
            }
        }

        $parts = array_values(array_diff($this->ownObjects($donor, 'has_part'), $this->allObjects($base, 'has_part')));
        $uses = array_values(array_diff($this->ownObjects($donor, 'used_for'), $this->allObjects($base, 'used_for')));
        $can = array_values(array_diff($this->ownObjects($donor, 'can'), $this->allObjects($base, 'can')));
        $selfPart = $parts === [];
        if ($parts === [] && $uses === [] && $can === []) {
            $result['reason'] = 'nothing';
            $result['self_part'] = $selfPart;
            return $result;
        }

        $kept = null;
        foreach ($this->essence as $trait) {
            if ($trait['concept'] === $base && $trait['kind'] === 'essential') {
                $kept = $trait['note'];
                break;
            }
        }
        $donorEssence = [];
        foreach ($this->essence as $trait) {
            if ($trait['concept'] === $donor && $trait['kind'] === 'essential' && in_array($trait['rel'], ['has_part', 'used_for'], true)) {
                $donorEssence[] = $trait;
            }
        }
        $both = false;
        if ($donorEssence !== []) {
            $both = true;
            foreach ($donorEssence as $trait) {
                $available = array_merge($parts, $uses, $this->allObjects($base, (string) $trait['rel']));
                if (!in_array($trait['obj'], $available, true)) {
                    $both = false;
                }
            }
        }

        return [
            'format' => self::FORMAT,
            'status' => 'CREATIVE_TRANSFORM_CANDIDATE_ONLY',
            'ok' => true,
            'base' => $base,
            'donor' => $donor,
            'parts' => $parts,
            'uses' => $uses,
            'can' => $can,
            'both' => $both,
            'kept' => $kept,
            'reason' => null,
            'self_part' => $selfPart,
            'truth_verified' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @return list<array{rel:string,object:string,from:string}>
     */
    private function relationsOf(string $concept, string $rel): array
    {
        $out = [];
        foreach ($this->relations[$concept] ?? [] as $row) {
            if ($row['rel'] === $rel) {
                $out[] = $row;
            }
        }
        return $out;
    }

    /** @return list<string> */
    private function allObjects(string $concept, string $rel): array
    {
        return array_map(static fn (array $row): string => $row['object'], $this->relationsOf($concept, $rel));
    }

    /** @return list<string> */
    private function ownObjects(string $concept, string $rel): array
    {
        $out = [];
        foreach ($this->relationsOf($concept, $rel) as $row) {
            if ($row['from'] === $concept) {
                $out[] = $row['object'];
            }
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

    /**
     * @param mixed $value
     * @return array<string,list<array{rel:string,object:string,from:string}>>
     */
    private function validateRelations(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('relations must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Relation at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $rel = $row['rel'] ?? null;
            $object = $row['object'] ?? null;
            $from = $row['from'] ?? $concept;
            if (!is_string($concept) || trim($concept) === '' || !is_string($rel) || trim($rel) === '' || !is_string($object) || trim($object) === '' || !is_string($from) || trim($from) === '') {
                throw new InvalidArgumentException('Relation at index ' . $index . ' requires non-empty concept, rel, object and from.');
            }
            $out[$concept][] = ['rel' => $rel, 'object' => $object, 'from' => $from];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateIsa(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('isa must be a map of concept to parent list.');
        }
        $out = [];
        foreach ($value as $concept => $parents) {
            if (!is_string($concept) || trim($concept) === '' || !is_array($parents) || !array_is_list($parents)) {
                throw new InvalidArgumentException('isa must map non-empty concepts to lists.');
            }
            $list = [];
            foreach ($parents as $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('isa parents must be non-empty strings for: ' . $concept);
                }
                if (!in_array($parent, $list, true)) {
                    $list[] = $parent;
                }
            }
            $out[$concept] = $list;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{concept:string,kind:string,rel:?string,obj:?string,note:?string}>
     */
    private function validateEssence(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('essence must be a list.');
        }
        $out = [];
        foreach ($value as $index => $trait) {
            if (!is_array($trait)) {
                throw new InvalidArgumentException('Essence trait at index ' . $index . ' must be an array.');
            }
            $concept = $trait['concept'] ?? null;
            $kind = $trait['kind'] ?? null;
            if (!is_string($concept) || trim($concept) === '' || !is_string($kind) || trim($kind) === '') {
                throw new InvalidArgumentException('Essence trait at index ' . $index . ' requires non-empty concept and kind.');
            }
            $rel = $trait['rel'] ?? null;
            $obj = $trait['obj'] ?? null;
            $note = $trait['note'] ?? null;
            if (($rel !== null && !is_string($rel)) || ($obj !== null && !is_string($obj)) || ($note !== null && !is_string($note))) {
                throw new InvalidArgumentException('Essence rel, obj and note must be strings or null at index ' . $index . '.');
            }
            $out[] = [
                'concept' => $concept,
                'kind' => $kind,
                'rel' => $rel,
                'obj' => $obj,
                'note' => $note,
            ];
        }
        return $out;
    }
}
