<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/infra/RitaTrace.php';
require_once dirname(__DIR__) . '/world/RitaWorld.php';
require_once __DIR__ . '/RitaClaimGraph.php';
require_once __DIR__ . '/RitaResearchConfidence.php';

/**
 * Сверка найденного (Rita/ai-engineer/37 §3, 30 §5–7; Ф10-L3, f10-3-1). Каждое утверждение исследовательского
 * контура проверяется с четырёх сторон, каждая — только чтение:
 *   1. картина мира: родовое знание (is_a / disjoint через RitaWorld) и числовая запись rita_measure;
 *   2. расчёт: найденное число против собственного вывода Риты (утверждение-родственник вида derived/computed
 *      или переданное вычисленное значение);
 *   3. независимые источники: сколько независимых голосов подтверждают и опровергают (RitaClaimGraph);
 *   4. нормы: границы величины rita_research_norm со ссылкой на документ (ГОСТ, СП, справочник).
 *
 * Конфликт не усредняется (30 §7): обе версии — найденная и та, что спорит, — сохраняются в rita_research_conflict
 * вместе с причиной. Утверждения живут во временном исследовательском контуре; в постоянную память модуль не пишет.
 * Слова, нормы, причины и пороги — строки данных rita_order; в PHP только порядок работы.
 */
final class RitaResearchVerify
{
    public const SCHEMA = 'research-verify/1';

    private ?array $order = null;
    private ?array $notes = null;
    private ?array $defaults = null;
    private RitaWorld $world;
    private RitaClaimGraph $graph;
    /** Уверенность (s, c), слова rita_confidence_say и срок годности знаний со временем (f10-3-2). */
    private RitaResearchConfidence $conf;
    /** @var array<string,float> доверие к источникам (rita_source_trust) по коду */
    private array $trust = [];

    public function __construct(private RitaMemory $mem)
    {
        $this->world = new RitaWorld($mem, new RitaTrace());
        $this->graph = new RitaClaimGraph($mem);
        $this->conf = new RitaResearchConfidence($mem);
    }

    /**
     * Вход порта/шлюза: { gap_id | claim_id, computed?, store? }. → research-verify/1.
     * Проверить можно одно утверждение или все утверждения пробела. Конфликты сохраняются (если store не ложь).
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function verify(array $in): array
    {
        $gapId = trim((string)($in['gap_id'] ?? ''));
        $claimId = trim((string)($in['claim_id'] ?? ''));
        $computed = is_array($in['computed'] ?? null) ? $in['computed'] : null;
        $store = array_key_exists('store', $in) ? (bool)$in['store'] : true;
        if ($claimId !== '') $ids = [$claimId];
        elseif ($gapId !== '') $ids = array_values(array_filter(array_map(
            static fn(array $c): string => (string)($c['id'] ?? ''), $this->graph->claims($gapId))));
        else throw new InvalidArgumentException('verify: need gap_id or claim_id');
        if ($ids === []) throw new InvalidArgumentException('verify: no claims to check');

        $claims = [];
        $conflicts = [];
        $stored = 0;
        foreach ($ids as $id) {
            $entry = $this->check($id, $computed);
            $claims[] = $entry;
            foreach ($entry['conflicts'] as $c) {
                $conflicts[] = $c;
                if ($store && $this->remember($entry['gap_id'] ?? $gapId, $id, $c)) $stored++;
            }
            if ($store) {
                $this->journal($entry['gap_id'] ?? $gapId, $id, $entry);
                if (($entry['shelf']['applies'] ?? false) === true) $this->rememberShelf($id, $entry['shelf']);
            }
        }
        $stale = count(array_filter($claims, static fn(array $c): bool => (string)($c['shelf']['status'] ?? '') === 'stale'));
        return ['schema' => self::SCHEMA, 'gap_id' => $gapId, 'checked' => count($claims),
            'verdict' => $this->overall(array_column($claims, 'verdict')), 'claims' => $claims,
            'conflicts' => $conflicts, 'stored' => $stored, 'stale' => $stale, 'at' => self::now()];
    }

    /**
     * Сверить одно утверждение по его id. → карточка утверждения с четырьмя проверками и списком конфликтов.
     * @return array<string,mixed>
     */
    public function check(string $claimId, ?array $computed = null): array
    {
        $claim = $this->graph->view($claimId);
        if ($claim === null) throw new InvalidArgumentException('verify: claim not found');
        $world = $this->worldCheck($claim);
        $calc = $this->calcCheck($claim, $computed);
        $sources = $this->sourceCheck($claim);
        $norms = $this->normCheck($claim);
        $conflicts = $this->collect($claim, $world, $calc, $sources, $norms);
        $verdict = $this->claimVerdict($world, $calc, $sources, $norms, $conflicts);
        $shelf = $this->conf->shelf($claim);
        $checks = ['world' => $world, 'calc' => $calc, 'sources' => $sources, 'norms' => $norms];
        $confidence = $this->conf->of($this->evidenceOf($claim, $checks, $shelf), $shelf['status'] === 'stale');
        return ['claim_id' => $claimId, 'gap_id' => (string)($claim['gap_id'] ?? ''),
            'subject' => (string)($claim['subject'] ?? ''), 'predicate' => (string)($claim['predicate'] ?? ''),
            'value' => (string)($claim['value'] ?? ''), 'unit' => (string)($claim['unit'] ?? ''),
            'kind' => (string)($claim['kind'] ?? ''), 'verdict' => $verdict,
            'checks' => $checks, 'conflicts' => $conflicts,
            'confidence' => $confidence, 'shelf' => $shelf];
    }

    /** Уверенность одного утверждения (порт research, действие verify.confidence): (s, c), слово и проценты. */
    public function confidence(string $claimId): array
    {
        return $this->check($claimId)['confidence'];
    }

    /** Срок годности одного утверждения (порт research, действие verify.shelf): дата, срок и состояние. */
    public function shelfOf(string $claimId): array
    {
        return ['schema' => 'research-shelf/1', 'claim_id' => $claimId] + $this->check($claimId)['shelf'];
    }

    /** Сохранённые конфликты сверки (по пробелу или все, свежие первыми). */
    public function conflicts(string $gapId = ''): array
    {
        $sql = 'SELECT id, gap_id, claim_id, kind, subject, param, value_a, value_b, unit, why_code, proof, at FROM rita_research_conflict';
        $args = [];
        if (trim($gapId) !== '') { $sql .= ' WHERE gap_id = ?'; $args[] = $gapId; }
        $sql .= ' ORDER BY at DESC, id';
        $rows = $this->mem->rows($sql, $args);
        foreach ($rows as &$r) { $r['why'] = $this->noteText((string)$r['why_code']); $r['proof'] = self::lines(explode("\n", (string)$r['proof'])); }
        unset($r);
        return ['schema' => 'research-conflicts/1', 'count' => count($rows), 'rows' => $rows];
    }

    // --- Проверки (только чтение; никакой записи в картину мира) ---

    /** 1. Картина мира: родовое знание (is_a / disjoint) и числовая запись rita_measure. */
    private function worldCheck(array $claim): array
    {
        $base = ['verdict' => 'unknown', 'subject' => '', 'param' => '', 'stated' => null, 'world' => null,
            'unit' => '', 'proof' => [], 'why' => ''];
        $subject = $this->resolve((string)($claim['subject'] ?? ''));
        if ($subject === null) return $base;
        $base['subject'] = $subject;
        $predicate = (string)($claim['predicate'] ?? '');
        $rel = $this->relOf($predicate);
        if ($rel !== null) {
            $obj = $this->resolve((string)($claim['object'] ?? '') !== '' ? (string)$claim['object'] : (string)($claim['value'] ?? ''));
            if ($obj === null || $obj === $subject) return $base;
            if ($this->world->isa($subject, $obj)) {
                $ev = $this->world->isaEvidence($subject, $obj);
                return ['verdict' => 'agree', 'subject' => $subject, 'param' => $rel, 'stated' => $obj, 'world' => $obj,
                    'unit' => '', 'proof' => (array)($ev['proof'] ?? []), 'why' => ''];
            }
            $genus = $this->world->genus($subject);
            if ($genus !== null && $genus !== $obj) {
                $d = $this->world->disjointEvidence($obj, $genus);
                if ($d !== null) return ['verdict' => 'conflict', 'subject' => $subject, 'param' => $rel, 'stated' => $obj,
                    'world' => $genus, 'unit' => '', 'proof' => (array)$d['proof'], 'why' => 'world.genus'];
            }
            return array_merge($base, ['stated' => $obj, 'world' => $genus]);
        }
        // Числовая запись: параметр берётся из словаря синонимов, иначе из самого предиката.
        $param = $this->paramOf($predicate);
        $row = $this->mem->row('SELECT num, den, unit, title_ru FROM rita_measure WHERE concept = ? AND param = ?', [$subject, $param]);
        if ($row === null) return array_merge($base, ['param' => $param]);
        $value = self::number((string)($claim['value'] ?? ''));
        if ($value === null) return array_merge($base, ['param' => $param]);
        $worldVal = (int)$row['num'] / max(1, (int)$row['den']);
        $conv = $this->convert($value, (string)($claim['unit'] ?? ''), (string)$row['unit']);
        $base = array_merge($base, ['param' => $param, 'unit' => (string)$row['unit'], 'stated' => $value, 'world' => $worldVal]);
        if ($conv === null) return $base;
        $base['stated'] = $conv;
        $proof = ["rita_measure:{$subject}|{$param}"];
        if (abs($conv - $worldVal) <= $this->tol('world_tolerance', 0.01) * max(1.0, abs($worldVal)))
            return ['verdict' => 'agree', 'subject' => $subject, 'param' => $param, 'stated' => $conv, 'world' => $worldVal,
                'unit' => (string)$row['unit'], 'proof' => $proof, 'why' => ''];
        return ['verdict' => 'conflict', 'subject' => $subject, 'param' => $param, 'stated' => $conv, 'world' => $worldVal,
            'unit' => (string)$row['unit'], 'proof' => $proof, 'why' => 'world.measure'];
    }

    /** 2. Расчёт: найденное число против собственного вывода Риты (родственник derived/computed или computed). */
    private function calcCheck(array $claim, ?array $computed): array
    {
        $base = ['verdict' => 'unknown', 'stated' => null, 'computed' => null, 'unit' => '', 'proof' => [], 'why' => ''];
        $ref = null; $refUnit = ''; $proof = [];
        if ($computed !== null) {
            $ref = self::number((string)($computed['value'] ?? ''));
            $refUnit = (string)($computed['unit'] ?? '');
            $proof = ['derived:computed'];
        } else {
            $kinds = array_keys($this->order('research.verify.derived'));
            if ($kinds === []) return $base;
            $ph = implode(',', array_fill(0, count($kinds), '?'));
            $row = $this->mem->row('SELECT id, value, unit FROM rita_research_claim WHERE gap_id = ? AND subject = ? AND predicate = ? ' .
                "AND kind IN ($ph) ORDER BY at, id", [(string)($claim['gap_id'] ?? ''), (string)($claim['subject'] ?? ''),
                (string)($claim['predicate'] ?? ''), ...$kinds]);
            if ($row === null) return $base;
            $ref = self::number((string)$row['value']);
            $refUnit = (string)$row['unit'];
            $proof = ['research_claim:' . (string)$row['id']];
        }
        if ($ref === null) return $base;
        $base['computed'] = $ref; $base['unit'] = $refUnit; $base['proof'] = $proof;
        $value = self::number((string)($claim['value'] ?? ''));
        if ($value === null) return $base;
        $conv = $this->convert($value, (string)($claim['unit'] ?? ''), $refUnit);
        if ($conv === null) return $base;
        $base['stated'] = $conv;
        if (abs($conv - $ref) <= $this->tol('calc_tolerance', 0.05) * max(1.0, abs($ref)))
            return array_merge($base, ['verdict' => 'agree']);
        return array_merge($base, ['verdict' => 'conflict', 'why' => 'calc.value']);
    }

    /** 3. Независимые источники: сколько независимых голосов подтверждают и опровергают (30 §6.2). */
    private function sourceCheck(array $claim): array
    {
        $count = $this->graph->support((string)$claim['id']);
        $support = (int)$count['support']; $refute = (int)$count['refute']; $context = (int)$count['context'];
        $sources = array_values(array_filter(array_map(static fn(array $e): string => (string)($e['source_id'] ?? ''),
            (array)($claim['evidence'] ?? [])), static fn(string $s): bool => $s !== ''));
        $independent = count($this->graph->independence($sources));
        $min = (int)($this->defaults()['min_support'] ?? 2);
        if ($refute > 0 && $refute >= $support) $verdict = 'refuted';
        elseif ($support >= $min && $refute === 0) $verdict = 'corroborated';
        elseif ($support + $refute + $context > 0) $verdict = 'open';
        else $verdict = 'insufficient';
        return ['verdict' => $verdict, 'independent' => $independent, 'support' => $support, 'refute' => $refute, 'context' => $context];
    }

    /** 4. Нормы: границы величины rita_research_norm со ссылкой на документ. */
    private function normCheck(array $claim): array
    {
        $base = ['verdict' => 'unknown', 'norm_id' => '', 'min' => null, 'max' => null, 'unit' => '', 'doc_ref' => '',
            'stated' => null, 'proof' => [], 'why' => ''];
        $subject = $this->resolve((string)($claim['subject'] ?? ''));
        $param = $this->paramOf((string)($claim['predicate'] ?? ''));
        $value = self::number((string)($claim['value'] ?? ''));
        if ($value === null) return $base;
        $rows = $this->normRows($subject, (string)($claim['subject'] ?? ''), $param);
        if ($rows === []) return $base;
        $row = $rows[0];
        $min = $row['min_value'] === null ? null : (float)$row['min_value'];
        $max = $row['max_value'] === null ? null : (float)$row['max_value'];
        $base = ['verdict' => 'unknown', 'norm_id' => (string)$row['id'], 'min' => $min, 'max' => $max,
            'unit' => (string)$row['unit'], 'doc_ref' => (string)$row['doc_ref'], 'stated' => $value,
            'proof' => ['rita_research_norm:' . (string)$row['id']], 'why' => ''];
        $unit = (string)$row['unit'];
        $conv = $this->convert($value, (string)($claim['unit'] ?? ''), $unit);
        if ($conv === null) return $base;
        $base['stated'] = $conv;
        $tol = $this->tol('norm_tolerance', 0.0);
        if ($max !== null && $conv > $max + $tol * max(1.0, abs($max)))
            return array_merge($base, ['verdict' => 'violates', 'why' => 'norm.bounds']);
        if ($min !== null && $conv < $min - $tol * max(1.0, abs($min)))
            return array_merge($base, ['verdict' => 'violates', 'why' => 'norm.bounds']);
        return array_merge($base, ['verdict' => 'agree']);
    }

    // --- Сборка конфликтов и итога ---

    /** Список конфликтов утверждения: обе версии и причина (код). Ничего не усредняется. */
    private function collect(array $claim, array $world, array $calc, array $sources, array $norms): array
    {
        $out = [];
        $gapId = (string)($claim['gap_id'] ?? '');
        if ($world['verdict'] === 'conflict')
            $out[] = $this->conflict('world', $gapId, $claim, (string)$world['subject'], (string)$world['param'],
                self::show($world['stated']), self::show($world['world']), (string)$world['unit'], (string)$world['why'], (array)$world['proof']);
        if ($calc['verdict'] === 'conflict')
            $out[] = $this->conflict('calc', $gapId, $claim, (string)($claim['subject'] ?? ''), (string)($claim['predicate'] ?? ''),
                self::show($calc['stated']), self::show($calc['computed']), (string)$calc['unit'], (string)$calc['why'], (array)$calc['proof']);
        if ($norms['verdict'] === 'violates')
            $out[] = $this->conflict('norm', $gapId, $claim, (string)($claim['subject'] ?? ''), (string)($claim['predicate'] ?? ''),
                self::show($norms['stated']), self::show($norms['max'] ?? $norms['min']), (string)$norms['unit'], (string)$norms['why'],
                array_merge((array)$norms['proof'], (string)$norms['doc_ref'] !== '' ? ['standard:' . (string)$norms['doc_ref']] : []));
        if ((int)$sources['support'] > 0 && (int)$sources['refute'] > 0)
            $out[] = $this->conflict('source', $gapId, $claim, (string)($claim['subject'] ?? ''), (string)($claim['predicate'] ?? ''),
                (string)$sources['support'], (string)$sources['refute'], '', 'source.disagree', []);
        return $out;
    }

    /** Карточка конфликта: обе версии, единица, вид и причина. */
    private function conflict(string $kind, string $gapId, array $claim, string $subject, string $param,
        string $valueA, string $valueB, string $unit, string $whyCode, array $proof): array
    {
        return ['kind' => $kind, 'claim_id' => (string)($claim['id'] ?? ''), 'gap_id' => $gapId, 'subject' => $subject,
            'param' => $param, 'value_a' => $valueA, 'value_b' => $valueB, 'unit' => $unit, 'why_code' => $whyCode,
            'why' => $this->noteText($whyCode), 'proof' => array_values(array_unique(array_filter(array_map('strval', $proof),
                static fn(string $p): bool => $p !== '')))];
    }

    /** Итог утверждения: опровержение перевешивает, конфликт — подтверждение, иначе по свидетельствам и сторонам. */
    private function claimVerdict(array $world, array $calc, array $sources, array $norms, array $conflicts): string
    {
        if ($sources['verdict'] === 'refuted') return 'refuted';
        if ($conflicts !== []) return 'conflict';
        if ($sources['verdict'] === 'corroborated') return 'confirmed';
        $known = $world['verdict'] === 'agree' || $calc['verdict'] === 'agree' || $norms['verdict'] === 'agree'
            || (int)$sources['support'] + (int)$sources['refute'] + (int)$sources['context'] > 0;
        return $known ? 'insufficient' : 'unknown';
    }

    /** Общий итог набора: самое строгое из утверждений. */
    private function overall(array $verdicts): string
    {
        foreach (['refuted', 'conflict', 'confirmed', 'insufficient', 'unknown'] as $v)
            if (in_array($v, $verdicts, true)) return $v;
        return 'unknown';
    }

    // --- Уверенность (s, c) и свежесть как свидетельства (f10-3-2) ---

    /**
     * Свидетельства уверенности утверждения: независимые источники (одна связная группа — один голос, доверие из
     * rita_source_trust, предложение модели — половинный вес), согласие каждой из четырёх сторон сверки отдельным
     * независимым семейством и свежесть знания со временем. Согласие — «за», конфликт/нарушение — «против».
     * @param array<string,mixed> $claim
     * @param array<string,array<string,mixed>> $checks
     * @param array<string,mixed> $shelf
     * @return list<array<string,mixed>>
     */
    private function evidenceOf(array $claim, array $checks, array $shelf): array
    {
        $ev = [];
        $sources = [];
        foreach ((array)($claim['evidence'] ?? []) as $e)
            if (is_array($e) && (string)($e['source_id'] ?? '') !== '') $sources[(string)$e['source_id']] = true;
        $fam = [];
        foreach ($this->graph->independence(array_keys($sources)) as $i => $g)
            foreach ((array)($g['sources'] ?? []) as $s) $fam[(string)$s] = 'src' . $i;
        foreach ((array)($claim['evidence'] ?? []) as $e) {
            if (!is_array($e)) continue;
            $sid = (string)($e['source_id'] ?? '');
            $sign = (string)($e['sign'] ?? 'context');
            $ev[] = ['family' => $fam[$sid] ?? ($sid !== '' ? 'src.' . $sid : 'unknown'),
                'strength' => $sign === 'support' ? 1.0 : ($sign === 'refute' ? 0.0 : 0.5),
                'weight' => $this->trustWeight($sid, $e)];
        }
        foreach ($this->sideEvidence($checks) as $x) $ev[] = $x;
        if (($shelf['applies'] ?? false) === true)
            $ev[] = ['family' => 'check.fresh', 'strength' => ($shelf['status'] ?? '') === 'fresh' ? 1.0 : 0.0];
        return $ev;
    }

    /**
     * Стороны сверки как независимые семейства свидетельств: картина мира, расчёт Риты и норма — разные
     * происхождения. Согласие — «за», расхождение или выход за границы — «против»; сомнительный итог не голосует.
     * @param array<string,array<string,mixed>> $checks
     * @return list<array<string,mixed>>
     */
    private function sideEvidence(array $checks): array
    {
        $out = [];
        $map = ['world' => ['check.world', 'agree', 'conflict'],
            'calc' => ['check.calc', 'agree', 'conflict'],
            'norms' => ['check.norm', 'agree', 'violates']];
        foreach ($map as $side => [$family, $ok, $bad]) {
            $v = (string)(($checks[$side] ?? [])['verdict'] ?? '');
            if ($v === $ok) $out[] = ['family' => $family, 'strength' => 1.0];
            elseif ($v === $bad) $out[] = ['family' => $family, 'strength' => 0.0];
        }
        return $out;
    }

    /** Доверие к источнику: из опыта rita_source_trust, иначе 1; предложение модели — половинный вес. */
    private function trustWeight(string $sid, array $e): float
    {
        if ((string)($e['origin_kind'] ?? '') === 'model_proposal') return 0.5;
        if ($sid === '') return 1.0;
        if (!array_key_exists($sid, $this->trust)) {
            $t = $this->mem->value('SELECT trust FROM rita_source_trust WHERE source = ?', [$sid]);
            $this->trust[$sid] = $t === null ? 1.0 : max(0.05, min(1.0, (float)$t));
        }
        return $this->trust[$sid];
    }

    // --- Хранилище временного контура (не постоянная память) ---

    /** Записать конфликт (идемпотентно по утверждению, виду, величине и значению) → true, если строка новая. */
    private function remember(string $gapId, string $claimId, array $c): bool
    {
        $id = 'rconf-' . substr(hash('sha1', $claimId . '|' . $c['kind'] . '|' . $c['param'] . '|' . $c['value_a'] . '|' . $c['value_b']), 0, 26);
        $exists = $this->mem->value('SELECT id FROM rita_research_conflict WHERE id = ?', [$id]) !== null;
        $this->mem->exec('REPLACE INTO rita_research_conflict (id, gap_id, claim_id, kind, subject, param, value_a, value_b, unit, why_code, proof, at, source) ' .
            'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $gapId !== '' ? $gapId : (string)$c['gap_id'], $claimId, (string)$c['kind'], (string)$c['subject'],
             (string)$c['param'], (string)$c['value_a'], (string)$c['value_b'], (string)$c['unit'], (string)$c['why_code'],
             implode("\n", (array)$c['proof']), self::now(), 'research-verify']);
        return !$exists;
    }

    /** Записать итог сверки в append-only журнал (по одному пробелу и утверждению на свежий прогон). */
    private function journal(string $gapId, string $claimId, array $entry): void
    {
        $c = (array)$entry['checks'];
        $conf = (array)($entry['confidence'] ?? []);
        $shelf = (array)($entry['shelf'] ?? []);
        $this->mem->exec('INSERT INTO rita_research_verify_run (id, gap_id, claim_id, verdict, world, calc, sources, norms, conflicts, s, c, say, fresh, at, source) ' .
            'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rvr'), $gapId, $claimId, (string)$entry['verdict'], (string)$c['world']['verdict'],
             (string)$c['calc']['verdict'], (string)$c['sources']['verdict'], (string)$c['norms']['verdict'],
             count((array)$entry['conflicts']), (float)($conf['s'] ?? 0), (float)($conf['c'] ?? 0),
             (string)($conf['code'] ?? ''), (string)($shelf['status'] ?? ''), self::now(), 'research-verify']);
    }

    /** Записать срок годности знания со временем (по одному утверждению одна строка: REPLACE INTO). */
    private function rememberShelf(string $claimId, array $s): void
    {
        $this->mem->exec('REPLACE INTO rita_research_shelf (claim_id, kind, ttl_days, obtained_at, valid_until, status, checked_at, source) ' .
            'VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$claimId, (string)$s['kind'], (int)$s['ttl_days'], (string)$s['obtained_at'], (string)$s['valid_until'],
             (string)$s['status'], self::now(), 'research-verify']);
    }

    /** Нормы для пары (понятие, параметр): по понятию, по сырому имени и по звёздочке — без повторов. */
    private function normRows(?string $subject, string $raw, string $param): array
    {
        $out = [];
        $seen = [];
        $add = function (array $rows) use (&$out, &$seen): void {
            foreach ($rows as $r) { $id = (string)$r['id']; if (!isset($seen[$id])) { $seen[$id] = true; $out[] = $r; } }
        };
        if ($subject !== null) $add($this->mem->rows('SELECT * FROM rita_research_norm WHERE subject_ref = ? AND param = ? ORDER BY id', [$subject, $param]));
        if ($raw !== '' && $raw !== $subject) $add($this->mem->rows('SELECT * FROM rita_research_norm WHERE subject_ref = ? AND param = ? ORDER BY id', [$raw, $param]));
        $add($this->mem->rows("SELECT * FROM rita_research_norm WHERE subject_ref = '*' AND param = ? ORDER BY id", [$param]));
        return $out;
    }

    // --- Словарь и мелочи ---

    /** Понятие картины мира по адресу или имени (уточнения отбрасываются): адрес или null. */
    private function resolve(string $s): ?string
    {
        $s = trim($s);
        if ($s === '') return null;
        if ($this->world->concept($s) !== null) return $s;
        $head = mb_strtolower($s);
        $c = $this->world->findByName($head, []);
        if ($c === null) $c = $this->world->anyByHead($head);
        return is_string($c) && $c !== '' ? $c : null;
    }

    /** Связь картины мира по предикату утверждения (словарь research.verify.rel). */
    private function relOf(string $predicate): ?string
    {
        $rel = $this->order('research.verify.rel')[trim($predicate)] ?? null;
        return is_string($rel) && $rel !== '' ? $rel : null;
    }

    /** Параметр rita_measure по предикату: синоним из словаря, иначе сам предикат. */
    private function paramOf(string $predicate): string
    {
        $predicate = trim($predicate);
        $alias = $this->order('research.verify.param')[$predicate] ?? null;
        return is_string($alias) && $alias !== '' ? $alias : $predicate;
    }

    /** Строки-данные одного словаря: ключ → значение, в порядке записи. */
    private function order(string $tbl): array
    {
        if ($this->order === null) {
            $this->order = [];
            foreach ($this->mem->rows('SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 ORDER BY tbl, n') as $r)
                $this->order[(string)$r['tbl']][(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->order[$tbl] ?? [];
    }

    /** Причины конфликтов: код → русская фраза (данные research.verify.note). */
    private function notes(): array
    {
        if ($this->notes === null) {
            $this->notes = [];
            foreach ($this->mem->rows("SELECT key_name, note_ru FROM rita_order WHERE tbl = 'research.verify.note' AND version = 1 ORDER BY n") as $r)
                $this->notes[(string)$r['key_name']] = (string)$r['note_ru'];
        }
        return $this->notes;
    }

    private function noteText(string $code): string { return $this->notes()[$code] ?? $code; }

    /** Пороги и умолчания сверки (research.verify.default и research.default). */
    private function defaults(): array
    {
        if ($this->defaults === null) {
            $this->defaults = $this->order('research.verify.default');
            $min = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.default' AND version = 1 AND key_name = 'min_support'");
            if ($min !== null) $this->defaults['min_support'] = (string)$min;
        }
        return $this->defaults;
    }

    private function tol(string $key, float $fallback): float
    {
        $v = $this->defaults()[$key] ?? null;
        return $v === null || !is_numeric($v) ? $fallback : (float)$v;
    }

    /** Точное число из записи («16», «16,5») или null, если записи нет. */
    private static function number(string $value): ?float
    {
        $value = trim(str_replace([',', ' '], ['.', ''], $value));
        return $value !== '' && preg_match('/^[+-]?\d+(?:\.\d+)?$/', $value) ? (float)$value : null;
    }

    /** Приведение единицы к основной: [base, num, den] из rita_si_unit или null. */
    private function toBase(string $unit): ?array
    {
        $unit = trim($unit);
        if ($unit === '') return null;
        $r = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$unit]);
        return $r === null ? null : [(string)$r['base'], (int)$r['num'], (int)$r['den']];
    }

    /** Перевод величины из одной единицы в другую через основную; при равных единицах — как есть. */
    private function convert(float $value, string $from, string $to): ?float
    {
        if (trim($from) === trim($to)) return $value;
        $f = $this->toBase($from); $t = $this->toBase($to);
        if ($f === null || $t === null || $f[0] !== $t[0] || $f[2] === 0 || $t[1] === 0) return null;
        return $value * ($f[1] / $f[2]) / ($t[1] / $t[2]);
    }

    /** Число для показа в конфликте: коротко и без лишних нулей; строку-адрес возвращаем как есть. */
    private static function show(mixed $v): string
    {
        if ($v === null) return '';
        if (is_string($v)) return $v;
        if (is_int($v)) return (string)$v;
        $f = (float)$v;
        return rtrim(rtrim(sprintf('%.6F', $f), '0'), '.');
    }

    private static function lines(array $xs): array
    {
        $out = [];
        foreach ($xs as $x) { $x = trim((string)$x); if ($x !== '') $out[] = $x; }
        return array_values($out);
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
