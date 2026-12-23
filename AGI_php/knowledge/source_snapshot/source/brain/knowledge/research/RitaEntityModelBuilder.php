<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaResearchIntake.php';

/**
 * Хранитель кандидатных моделей сущностей (Rita/ai-engineer/30 §7–8, 33 §5.3, 34 §2.4): паспорт из 14 разделов —
 * определение и отличие, таксономия, свойства с единицами и диапазонами, отношения и состав, входы и выходы,
 * законы, поведенческие правила, область применимости с противопоказаниями, режимы отказа, неизвестные,
 * доказательная карта, план проверки. Ревизии неизменяемы: новая версия ссылается на прежнюю ревизию ТОЙ ЖЕ
 * кандидатной ветви (supersedes).
 *
 * Конкурирующие модели (30 §7): у одной сущности может быть несколько несводимых кандидатов (поле candidate).
 * Обе сохраняются как гипотезы, усреднение запрещено; расхождения записываются в rita_research_model_conflict.
 * Пока у сущности есть непримиримые кандидаты, её состояние — E3_HYPOTHESIS, а не E2_CANDIDATE.
 *
 * Нехватка обязательных разделов паспорта не создаёт «пустой класс», а открывает исследовательский пробел
 * (RitaResearchIntake → research-gap/1); id пробела возвращается в поле research_gap.
 *
 * Версия схемы, состояния, список обязательных разделов и виды расхождений — строки данных (tbl research.default,
 * research.state.map, research.required, research.conflict); в PHP только порядок работы.
 */
final class RitaEntityModelBuilder
{
    public function __construct(private RitaMemory $mem) {}

    /** Собрать новую ревизию кандидатной модели из описания. → entity-model/1 (+ conflicts, missing, research_gap). */
    public function build(array $in): array
    {
        $entityId = trim((string)($in['entity_id'] ?? ''));
        if ($entityId === '') throw new InvalidArgumentException('research.model: entity_id required');
        $candidate = trim((string)($in['candidate'] ?? ''));
        $prev = (int)($this->mem->value('SELECT MAX(revision) FROM rita_research_model WHERE entity_id = ?', [$entityId]) ?? 0);
        $revision = $prev + 1;
        $prevSame = (int)($this->mem->value('SELECT MAX(revision) FROM rita_research_model WHERE entity_id = ? AND candidate = ?', [$entityId, $candidate]) ?? 0);
        $supersedes = array_key_exists('supersedes', $in)
            ? ($in['supersedes'] === null ? '' : (string)$in['supersedes'])
            : ($prevSame > 0 ? $entityId . '#' . $prevSame : '');
        $status = (string)($in['status'] ?? (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.default' AND version = 1 AND key_name = 'model_status'") ?? 'E2_CANDIDATE'));
        $schema = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.default' AND version = 1 AND key_name = 'schema'") ?? 'entity-model/1');

        $definition = self::definition((array)($in['definition'] ?? []), $entityId);
        $taxonomy = self::taxonomy((array)($in['taxonomy'] ?? []));
        $properties = self::props((array)($in['properties'] ?? []));
        $relations = self::relList((array)($in['relations'] ?? []));
        $ports = self::portList((array)($in['ports'] ?? []));
        $laws = self::lawList((array)($in['laws'] ?? []));
        $app = (array)($in['applicability'] ?? []);
        $applicability = ['domain' => (string)($app['domain'] ?? ''), 'conditions' => self::lines((array)($app['conditions'] ?? []))];
        $contraindications = self::lines((array)($in['contraindications'] ?? $app['contraindications'] ?? []));
        $failure = self::lines((array)($in['failure_modes'] ?? []));
        $behavior = self::lines((array)($in['behavior_rules'] ?? []));
        $unknowns = self::lines((array)($in['unknowns'] ?? []));
        $evidence = self::lines((array)($in['evidence_refs'] ?? []));
        $validation = self::validationList((array)($in['validation_plan'] ?? []));
        $at = self::now();

        $this->mem->exec(
            'INSERT INTO rita_research_model (entity_id, revision, candidate, supersedes, name_ru, essence_ru, difference_ru, parent_ref, class_kind, domain, conditions_ru, contraindications, failure_modes, behavior_rules, unknowns, evidence_refs, definition_json, taxonomy_json, applicability_json, properties_json, laws_json, validation_json, status, schema_version, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$entityId, $revision, $candidate, $supersedes, $definition['name'], $definition['essence'], $definition['difference'], $taxonomy['parent'], $taxonomy['class_kind'],
             $applicability['domain'], implode("\n", $applicability['conditions']), implode("\n", $contraindications), implode("\n", $failure), implode("\n", $behavior), implode("\n", $unknowns), implode("\n", $evidence),
             self::js($definition), self::js($taxonomy), self::js($applicability), self::js($properties), self::js($laws), self::js($validation),
             $status, $schema, $at, 'research-model']
        );
        foreach ($relations as $r) $this->mem->exec('INSERT INTO rita_research_model_relation (entity_id, revision, rel, target, cardinality, source) VALUES (?, ?, ?, ?, ?, ?)',
            [$entityId, $revision, $r['rel'], $r['target'], $r['cardinality'], 'research-model']);
        foreach ($ports as $p) $this->mem->exec('INSERT INTO rita_research_model_port (entity_id, revision, name, direction, medium, unit, source) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$entityId, $revision, $p['name'], $p['direction'], $p['medium'], $p['unit'], 'research-model']);

        // Конкурирующие кандидаты (30 §7): расхождения с последними ревизиями прочих ветвей сохраняются обе стороны.
        $model = $this->view($entityId, $revision);
        $conflicts = $this->detectConflicts($entityId, $candidate, $model);
        foreach ($conflicts as $c) $this->rememberConflict($entityId, $c);
        if ($conflicts !== []) $status = 'E3_HYPOTHESIS';

        (new RitaResearchIntake($this->mem))->move($entityId, $status, 'build', (string)($in['actor'] ?? 'rita'), 'model');
        if ($conflicts !== []) {
            $others = array_values(array_unique(array_map(static fn($c) => $c['candidate_a'] === $candidate ? $c['candidate_b'] : $c['candidate_a'], $conflicts)));
            foreach ($others as $oc) if ($oc !== $candidate)
                $this->mem->exec('UPDATE rita_research_model SET status = ? WHERE entity_id = ? AND candidate = ?', ['E3_HYPOTHESIS', $entityId, $oc]);
        }

        $model = $this->view($entityId, $revision);
        $missing = $this->missingSections($model);
        $model['conflicts'] = $conflicts;
        $model['missing'] = $missing;
        $model['research_gap'] = $missing === [] ? null : $this->openGap($entityId, $revision, $missing);
        return $model;
    }

    /** Ревизия модели (0 — последняя ревизия сущности) как entity-model/1. */
    public function view(string $entityId, int $revision = 0): ?array
    {
        $r = $revision > 0
            ? $this->mem->row('SELECT * FROM rita_research_model WHERE entity_id = ? AND revision = ?', [$entityId, $revision])
            : $this->mem->row('SELECT * FROM rita_research_model WHERE entity_id = ? ORDER BY revision DESC', [$entityId]);
        if ($r === null) return null;
        $rev = (int)$r['revision'];
        return ['schema' => (string)$r['schema_version'], 'schema_version' => (string)$r['schema_version'], 'entity_id' => (string)$r['entity_id'],
            'revision' => $rev, 'candidate' => (string)($r['candidate'] ?? ''),
            'supersedes' => (string)$r['supersedes'] === '' ? null : (string)$r['supersedes'],
            'definition' => self::decode((string)$r['definition_json']), 'taxonomy' => self::decode((string)$r['taxonomy_json']),
            'properties' => self::decode((string)$r['properties_json'], []), 'relations' => $this->relations($entityId, $rev),
            'ports' => $this->ports($entityId, $rev), 'laws' => self::decode((string)$r['laws_json'], []),
            'applicability' => self::decode((string)$r['applicability_json']),
            'contraindications' => self::lines(explode("\n", (string)($r['contraindications'] ?? ''))),
            'failure_modes' => self::lines(explode("\n", (string)$r['failure_modes'])),
            'behavior_rules' => self::lines(explode("\n", (string)($r['behavior_rules'] ?? ''))),
            'unknowns' => self::lines(explode("\n", (string)$r['unknowns'])), 'evidence_refs' => self::lines(explode("\n", (string)$r['evidence_refs'])),
            'validation_plan' => self::decode((string)$r['validation_json'], []), 'status' => (string)$r['status']];
    }

    /** Последняя ревизия именованного кандидата (или конкретная), как entity-model/1. */
    public function viewCandidate(string $entityId, string $candidate, int $revision = 0): ?array
    {
        $r = $revision > 0
            ? $this->mem->row('SELECT revision FROM rita_research_model WHERE entity_id = ? AND candidate = ? AND revision = ?', [$entityId, $candidate, $revision])
            : $this->mem->row('SELECT MAX(revision) AS revision FROM rita_research_model WHERE entity_id = ? AND candidate = ?', [$entityId, $candidate]);
        if ($r === null || ($r['revision'] ?? null) === null) return null;
        return $this->view($entityId, (int)$r['revision']);
    }

    /** Кандидатные ветви сущности: последняя ревизия и состояние каждой. */
    public function candidates(string $entityId): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT candidate, MAX(revision) AS r FROM rita_research_model WHERE entity_id = ? GROUP BY candidate ORDER BY candidate', [$entityId]) as $row) {
            $m = $this->view($entityId, (int)$row['r']);
            $out[] = ['candidate' => (string)$row['candidate'], 'revision' => (int)$row['r'], 'status' => (string)($m['status'] ?? '')];
        }
        return $out;
    }

    /**
     * Состязание кандидатов сущности: ветви, расхождения и общее состояние. Непримиримые кандидаты переводят
     * сущность в E3_HYPOTHESIS; усреднение запрещено — обе ветви сохраняются как есть.
     */
    public function competing(string $entityId): array
    {
        $cands = $this->candidates($entityId);
        $conflicts = $this->conflicts($entityId);
        $state = 'E2_CANDIDATE';
        if ($conflicts !== []) $state = 'E3_HYPOTHESIS';
        elseif (count($cands) === 1) $state = (string)$cands[0]['status'];
        return ['entity_id' => $entityId, 'state' => $state, 'candidates' => $cands, 'conflicts' => $conflicts, 'irreconcilable' => $conflicts !== []];
    }

    /** Расхождения между кандидатными ветвями сущности (обе стороны сохранены). */
    public function conflicts(string $entityId): array
    {
        return array_map(static fn($r) => ['candidate_a' => (string)$r['candidate_a'], 'candidate_b' => (string)$r['candidate_b'],
            'kind' => (string)$r['kind'], 'subject' => (string)$r['subject'], 'value_a' => (string)$r['value_a'], 'value_b' => (string)$r['value_b'],
            'why_ru' => (string)($r['why_ru'] ?? '')],
            $this->mem->rows('SELECT candidate_a, candidate_b, kind, subject, value_a, value_b, why_ru FROM rita_research_model_conflict WHERE entity_id = ? ORDER BY candidate_a, candidate_b, kind, subject', [$entityId]));
    }

    /**
     * Свести две кандидатные ветви. Непримиримые НЕ усредняются: возвращается отказ irreconcilable со списком
     * расхождений. Совместимые возвращают список общих свойств — сведение выполняет отдельный уполномоченный шаг.
     */
    public function reconcile(string $entityId, string $candidateA, string $candidateB): array
    {
        $a = $this->viewCandidate($entityId, $candidateA);
        $b = $this->viewCandidate($entityId, $candidateB);
        if ($a === null || $b === null) return ['ok' => false, 'code' => 'candidate-not-found', 'entity_id' => $entityId];
        $conflicts = self::pairConflicts($candidateA, $a, $candidateB, $b, $this->conflictNotes());
        if ($conflicts !== []) return ['ok' => false, 'code' => 'irreconcilable', 'entity_id' => $entityId, 'conflicts' => $conflicts];
        $common = array_values(array_intersect(array_column($a['properties'], 'name'), array_column($b['properties'], 'name')));
        return ['ok' => true, 'code' => 'reconcilable', 'entity_id' => $entityId, 'common_properties' => $common, 'conflicts' => []];
    }

    /** Обязательные разделы паспорта, которых не хватает модели (30 §8). */
    public function missingSections(array $model): array
    {
        $out = [];
        foreach ($this->requiredSections() as $code) if (!self::hasSection($code, $model)) $out[] = $code;
        return $out;
    }

    public function relations(string $entityId, int $revision): array
    {
        return array_map(static fn($r) => ['rel' => (string)$r['rel'], 'target' => (string)$r['target'], 'cardinality' => (string)$r['cardinality']],
            $this->mem->rows('SELECT rel, target, cardinality FROM rita_research_model_relation WHERE entity_id = ? AND revision = ? ORDER BY rel, target', [$entityId, $revision]));
    }

    public function ports(string $entityId, int $revision): array
    {
        return array_map(static fn($r) => ['name' => (string)$r['name'], 'direction' => (string)$r['direction'], 'medium' => (string)$r['medium'], 'unit' => (string)$r['unit']],
            $this->mem->rows('SELECT name, direction, medium, unit FROM rita_research_model_port WHERE entity_id = ? AND revision = ? ORDER BY name', [$entityId, $revision]));
    }

    /** Ревизии модели: список номеров. */
    public function revisions(string $entityId): array
    {
        return array_map('intval', array_column($this->mem->rows('SELECT revision FROM rita_research_model WHERE entity_id = ? ORDER BY revision', [$entityId]), 'revision'));
    }

    // --- Состязание и пробелы: чистая логика поверх нормализованных паспортов. ---

    /** Расхождения новой ветви с последними ревизиями прочих кандидатов сущности. */
    private function detectConflicts(string $entityId, string $candidate, array $model): array
    {
        $notes = $this->conflictNotes();
        $out = [];
        foreach ($this->mem->rows('SELECT candidate, MAX(revision) AS r FROM rita_research_model WHERE entity_id = ? AND candidate != ? GROUP BY candidate', [$entityId, $candidate]) as $row) {
            $other = (string)$row['candidate'];
            $om = $this->view($entityId, (int)$row['r']);
            if ($om === null) continue;
            foreach (self::pairConflicts($candidate, $model, $other, $om, $notes) as $c) $out[] = $c;
        }
        return $out;
    }

    /** Виды непримиримости двух паспортов; стороны упорядочены по имени ветви (устойчивый ключ записи). */
    private static function pairConflicts(string $ca, array $a, string $cb, array $b, array $notes): array
    {
        $swap = strcmp($ca, $cb) > 0;
        $x = $swap ? $cb : $ca; $y = $swap ? $ca : $cb;
        $mx = $swap ? $b : $a; $my = $swap ? $a : $b;
        $row = static fn(string $kind, string $subject, string $va, string $vb): array => ['candidate_a' => $x, 'candidate_b' => $y,
            'kind' => $kind, 'subject' => $subject, 'value_a' => $va, 'value_b' => $vb, 'why_ru' => (string)($notes[$kind] ?? '')];
        $out = [];

        $ea = mb_strtolower(trim((string)($mx['definition']['essence'] ?? '')));
        $eb = mb_strtolower(trim((string)($my['definition']['essence'] ?? '')));
        if ($ea !== '' && $eb !== '' && $ea !== $eb) $out[] = $row('premise', 'definition', $ea, $eb);

        $byName = [];
        foreach ((array)$my['properties'] as $p) $byName[(string)$p['name']] = $p;
        foreach ((array)$mx['properties'] as $p) {
            $name = (string)$p['name'];
            if ($name === '' || !isset($byName[$name])) continue;
            $q = $byName[$name];
            if ((string)$p['unit'] !== '' && (string)$q['unit'] !== '' && (string)$p['unit'] !== (string)$q['unit']) { $out[] = $row('unit', $name, (string)$p['unit'], (string)$q['unit']); continue; }
            if ($p['min'] !== null && $p['max'] !== null && $q['min'] !== null && $q['max'] !== null
                && ((float)$p['max'] < (float)$q['min'] || (float)$q['max'] < (float)$p['min'])) {
                $out[] = $row('range', $name, $p['min'] . '..' . $p['max'], $q['min'] . '..' . $q['max']); continue;
            }
            if ($p['value'] !== null && $q['value'] !== null && abs((float)$p['value'] - (float)$q['value']) > 1e-9) {
                $out[] = $row('value', $name, self::numStr($p['value']), self::numStr($q['value']));
            }
        }

        $byLaw = [];
        foreach ((array)$my['laws'] as $l) if ((string)$l['name'] !== '') $byLaw[(string)$l['name']] = $l;
        foreach ((array)$mx['laws'] as $l) {
            $name = (string)$l['name'];
            if ($name === '' || !isset($byLaw[$name])) continue;
            $fa = (string)$l['formula']; $fb = (string)$byLaw[$name]['formula'];
            if ($fa !== '' && $fb !== '' && $fa !== $fb) $out[] = $row('law', $name, $fa, $fb);
        }
        return $out;
    }

    private function rememberConflict(string $entityId, array $c): void
    {
        $this->mem->exec('REPLACE INTO rita_research_model_conflict (entity_id, candidate_a, candidate_b, kind, subject, value_a, value_b, why_ru, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$entityId, $c['candidate_a'], $c['candidate_b'], $c['kind'], $c['subject'], $c['value_a'], $c['value_b'], $c['why_ru'], self::now(), 'research-model']);
    }

    /** Открыть (или переиспользовать) пробел знания о нехватке обязательных разделов модели. */
    private function openGap(string $entityId, int $revision, array $missing): string
    {
        $existing = (string)($this->mem->value('SELECT id FROM rita_research_gap WHERE subject = ? ORDER BY opened_at DESC', [$entityId]) ?? '');
        if ($existing !== '') return $existing;
        $gap = (new RitaResearchIntake($this->mem))->open([
            'subject' => $entityId,
            'context' => 'candidate model revision ' . $revision . ' missing mandatory sections',
            'missing_claims' => $missing,
            'created_from' => ['kind' => 'model', 'ref' => $entityId . '#' . $revision],
            'actor' => 'rita',
        ]);
        return (string)($gap['id'] ?? '');
    }

    /** Обязательные разделы паспорта — ключи данных research.required. */
    private function requiredSections(): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'research.required' AND version = 1 ORDER BY n") as $r) $out[] = (string)$r['key_name'];
        return $out;
    }

    /** Виды расхождений → русская подпись: строки данных research.conflict. */
    private function conflictNotes(): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.conflict' AND version = 1 ORDER BY n") as $r) $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    private static function hasSection(string $code, array $m): bool
    {
        return match ($code) {
            'definition' => (string)($m['definition']['name'] ?? '') !== '' && (string)($m['definition']['essence'] ?? '') !== '',
            'taxonomy' => (string)($m['taxonomy']['parent'] ?? '') !== '' && (string)($m['taxonomy']['class_kind'] ?? '') !== '',
            'properties' => (array)($m['properties'] ?? []) !== [],
            'ports' => (array)($m['ports'] ?? []) !== [],
            'applicability' => (string)($m['applicability']['domain'] ?? '') !== '',
            'evidence' => (array)($m['evidence_refs'] ?? []) !== [],
            'validation' => (array)($m['validation_plan'] ?? []) !== [],
            default => true,
        };
    }

    private static function definition(array $d, string $entityId): array
    {
        return ['name' => (string)($d['name'] ?? $entityId), 'essence' => (string)($d['essence'] ?? ''), 'difference' => (string)($d['difference'] ?? '')];
    }

    private static function taxonomy(array $t): array
    {
        return ['parent' => (string)($t['parent'] ?? ''), 'class_kind' => (string)($t['class_kind'] ?? '')];
    }

    private static function props(array $list): array
    {
        $out = [];
        foreach ($list as $p) {
            if (!is_array($p)) continue;
            $out[] = ['name' => (string)($p['name'] ?? ''), 'kind' => (string)($p['kind'] ?? ''), 'unit' => (string)($p['unit'] ?? ''),
                'min' => self::num($p['min'] ?? null), 'max' => self::num($p['max'] ?? null), 'value' => self::num($p['value'] ?? null)];
        }
        return $out;
    }

    private static function relList(array $list): array
    {
        $out = [];
        foreach ($list as $r) {
            if (!is_array($r)) continue;
            $out[] = ['rel' => (string)($r['rel'] ?? ''), 'target' => (string)($r['target'] ?? ''), 'cardinality' => (string)($r['cardinality'] ?? '')];
        }
        return $out;
    }

    private static function portList(array $list): array
    {
        $out = [];
        foreach ($list as $p) {
            if (!is_array($p)) continue;
            $dir = (string)($p['direction'] ?? 'in');
            if (!in_array($dir, ['in', 'out'], true)) $dir = 'in';
            $out[] = ['name' => (string)($p['name'] ?? ''), 'direction' => $dir, 'medium' => (string)($p['medium'] ?? ''), 'unit' => (string)($p['unit'] ?? '')];
        }
        return $out;
    }

    private static function lawList(array $list): array
    {
        $out = [];
        foreach ($list as $l) {
            if (!is_array($l)) continue;
            $out[] = ['name' => (string)($l['name'] ?? ''), 'formula' => (string)($l['formula'] ?? ''), 'source_ref' => (string)($l['source_ref'] ?? '')];
        }
        return $out;
    }

    private static function validationList(array $list): array
    {
        $out = [];
        foreach ($list as $v) {
            if (!is_array($v)) continue;
            $out[] = ['test' => (string)($v['test'] ?? ''), 'expected' => (string)($v['expected'] ?? ''), 'method' => (string)($v['method'] ?? '')];
        }
        return $out;
    }

    private static function num(mixed $v): ?float
    {
        return is_numeric($v) ? (float)$v : null;
    }

    private static function numStr(mixed $v): string
    {
        $f = (float)$v;
        return $f === (float)(int)$f ? (string)(int)$f : (string)$f;
    }

    private static function decode(string $json, mixed $fallback = null): mixed
    {
        $d = json_decode($json, true);
        return is_array($d) ? $d : ($fallback ?? ['name' => '', 'essence' => '', 'difference' => '']);
    }

    private static function js(mixed $v): string { return (string)json_encode($v, JSON_UNESCAPED_UNICODE); }

    private static function lines(array $xs): array
    {
        $out = [];
        foreach ($xs as $x) { $x = trim((string)$x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return array_values($out);
    }

    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
