<?php
declare(strict_types=1);

/** Data gates before prototype search; prose and thresholds are read from the knowledge base. */
final class RitaProtoReadiness
{
    public const SCHEMA = 'rita-proto-readiness/1';

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param list<RitaWorldClass|array<string,mixed>> $parents
     * @param array<string,mixed> $context
     * @return array<string,mixed>
     */
    public function check(array $parents, array $context = []): array
    {
        $rules = $this->rules();
        $missing = [];
        $parentsReport = [];
        $confirmed = 0;
        $known = 0;
        foreach ($parents as $parent) {
            $id = $this->parentId($parent);
            $facts = $this->facts($parent);
            $required = $this->requiredSlots($parent, $context);
            $factFields = array_fill_keys(array_map(static fn(array $f): string => (string)($f['field'] ?? $f['rel'] ?? ''), $facts), true);
            $empty = [];
            foreach ($required as $slot) if (!isset($factFields[$slot])) $empty[] = $slot;
            foreach ($facts as $fact) {
                $status = (string)($fact['status'] ?? '');
                $known++;
                if (in_array($status, ['confirmed', 'almost_confirmed', 'verified', 'known'], true)) $confirmed++;
            }
            if ($empty !== []) $missing[] = ['parent' => $id, 'slots' => array_values(array_unique($empty)), 'reason' => 'slot_missing'];
            $parentsReport[] = ['parent' => $id, 'facts' => count($facts), 'missing' => $empty];
        }
        $share = $known > 0 ? $confirmed / $known : 0.0;
        $sourceKinds = array_values(array_unique(array_map('strval', (array)($context['source_kinds'] ?? []))));
        $newShare = (float)($context['new_share'] ?? 0.0);
        $checks = [
            'slots' => $missing === [],
            'evidence' => $share >= (float)$rules['min_confirmed_share'],
            'saturation' => $newShare <= (float)$rules['max_saturation_new_share'],
            'sources' => count($sourceKinds) >= (int)$rules['required_source_kinds'],
            'unfound_list' => array_key_exists('unfound', $context),
        ];
        $failed = array_keys(array_filter($checks, static fn(bool $ok): bool => !$ok));
        $dossier = [
            'schema' => self::SCHEMA,
            'ready' => $failed === [],
            'checks' => $checks,
            'failed' => $failed,
            'parents' => $parentsReport,
            'evidence' => ['confirmed' => $confirmed, 'known' => $known, 'share' => round($share, 6)],
            'source_kinds' => $sourceKinds,
            'unfound' => array_values((array)($context['unfound'] ?? [])),
            'rules' => $rules,
        ];
        return $dossier;
    }

    public function ready(array $parents, array $context = []): bool { return $this->check($parents, $context)['ready']; }

    /** @return array<string,mixed> */
    private function rules(): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, num, text_value FROM rita_proto_readiness_rule') as $row) {
            $out[(string)$row['key_name']] = (string)$row['text_value'] !== '' ? (string)$row['text_value'] : (float)$row['num'];
        }
        return $out + ['min_confirmed_share' => 0.8, 'max_saturation_new_share' => 0.1, 'required_source_kinds' => 4];
    }

    private function parentId(RitaWorldClass|array $parent): string
    {
        return $parent instanceof RitaWorldClass ? $parent->id() : (string)($parent['id'] ?? $parent['class'] ?? '');
    }

    private function facts(RitaWorldClass|array $parent): array { return $parent instanceof RitaWorldClass ? $parent->facts() : array_values((array)($parent['facts'] ?? [])); }

    private function requiredSlots(RitaWorldClass|array $parent, array $context): array
    {
        $declared = (array)($context['required_slots'] ?? []);
        if ($parent instanceof RitaWorldClass) {
            foreach ($parent->world()->slots($parent->id()) as $slot) {
                $field = (string)($slot['param'] ?? $slot['rel'] ?? '');
                if ($field !== '') $declared[] = str_starts_with($field, 'param:') ? $field : (str_starts_with($field, 'rel:') ? $field : (str_starts_with((string)($slot['rel'] ?? ''), 'rel:') ? (string)$slot['rel'] : (string)($slot['rel'] ?? $field)));
            }
            foreach ($parent->facts() as $fact) if (($fact['field'] ?? '') !== '') $declared[] = (string)$fact['field'];
        } else foreach ((array)($parent['slots'] ?? []) as $slot) $declared[] = is_array($slot) ? (string)($slot['key'] ?? $slot['field'] ?? '') : (string)$slot;
        return array_values(array_unique(array_filter($declared)));
    }
}
