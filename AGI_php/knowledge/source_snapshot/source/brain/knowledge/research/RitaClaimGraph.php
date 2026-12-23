<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Граф утверждений исследования (Rita/ai-engineer/30 §5–6, 33 §5, 34 §2.2–2.3). Атомарное утверждение —
 * самостоятельная единица исследования со стабильным id, условиями истинности, областью применимости,
 * допущениями и открытыми вопросами. Поддержка и опровержение вешаются на утверждение
 * (rita_research_claim_evidence), свидетельство несёт паспорт происхождения (rita_research_evidence), а
 * независимость источников выводится из графа происхождения (rita_research_source_link): перепечатки одного
 * каталога и модели одного семейства — один голос, а не несколько подтверждений (30 §6.2). Источник ответа
 * внешней модели — предложение, не доказательство: знак понижает шлюз, а не этот модуль.
 *
 * Переходы состояния утверждения выполняются только по критериям свидетельств (порог и знаки — данные
 * research.default и research.claim.sign) и только по разрешённым рёбрам; переходы назад разрешены (новое
 * свидетельство возвращает подтверждённое в спор), история не переписывается — append-only
 * rita_research_transition. Тем же журналом ведётся лестница сущности E0–E7 (30 §4): причина, автор, время.
 * Утверждения живут во временном исследовательском контуре поверх того же хранилища кандидатов: строка
 * кандидата даёт цитату и происхождение, а не переписывается заново (34 §2.2). В постоянную память сам
 * модуль не пишет. Слова и числа — строки данных; в PHP только порядок работы.
 */
final class RitaClaimGraph
{
    /** Запасные знаки, если строки данных research.claim.sign недоступны. */
    private const SIGNS = ['support', 'refute', 'context'];
    /** Состояния утверждения (34 §2.2: статус проверки). Русские подписи — в данных картины мира. */
    private const STATE_UNRESOLVED = 'unresolved';
    private const STATE_OPEN = 'open';
    private const STATE_CORROBORATED = 'corroborated';
    private const STATE_REFUTED = 'refuted';
    /** Разрешённые переходы состояния утверждения: прямо и назад по критериям, не по текстовой уверенности. */
    private const EDGES = [
        self::STATE_UNRESOLVED => [self::STATE_OPEN],
        self::STATE_OPEN => [self::STATE_CORROBORATED, self::STATE_REFUTED],
        self::STATE_CORROBORATED => [self::STATE_OPEN, self::STATE_REFUTED],
        self::STATE_REFUTED => [self::STATE_OPEN, self::STATE_CORROBORATED],
    ];

    public function __construct(private RitaMemory $mem) {}

    /** Строки-данные одного словаря: значение → подпись, в порядке n. */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    /** Знаки свидетельства из данных. */
    private function signs(): array
    {
        $out = array_keys($this->order('research.claim.sign'));
        return $out === [] ? self::SIGNS : $out;
    }

    /** Порог независимых подтверждений из данных (research.default/min_support). */
    private function minSupport(): int
    {
        return (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.default' AND version = 1 AND key_name = 'min_support'") ?? 2);
    }

    /** Получить состояния утверждения (порядок возрастания доказанности). */
    public function states(): array
    {
        return [self::STATE_UNRESOLVED, self::STATE_OPEN, self::STATE_CORROBORATED, self::STATE_REFUTED];
    }

    /** Переход состояния утверждения разрешён рёбрами (только по критериям, назад тоже). */
    public function canMove(string $from, string $to): bool
    {
        return $from !== $to && in_array($to, self::EDGES[$from] ?? [], true);
    }

    /** Паспорт утверждений пробела (30 §5). → список утверждений с id. */
    public function add(string $gapId, array $claims, string $actor = 'rita'): array
    {
        $out = [];
        foreach ($claims as $c) {
            if (!is_array($c)) throw new InvalidArgumentException('claim: объект с subject и predicate');
            $subject = trim((string)($c['subject'] ?? ''));
            $predicate = trim((string)($c['predicate'] ?? ''));
            if ($subject === '' || $predicate === '') throw new InvalidArgumentException('claim: нужны subject и predicate');
            $id = self::id('rclaim');
            $at = self::now();
            $this->mem->exec(
                'INSERT INTO rita_research_claim (id, gap_id, subject, predicate, value, unit, object_ref, kind, truth_conditions, applicability, assumptions, open_questions, status, revision, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$id, $gapId, $subject, $predicate, (string)($c['value'] ?? ''), (string)($c['unit'] ?? ''), (string)($c['object'] ?? ''),
                 (string)($c['kind'] ?? ''), (string)($c['truth_conditions'] ?? ''), (string)($c['applicability'] ?? ''),
                 implode("\n", self::lines((array)($c['assumptions'] ?? []))), implode("\n", self::lines((array)($c['open_questions'] ?? []))),
                 self::STATE_UNRESOLVED, 1, $at, 'research-claims']
            );
            $this->journal($id, '', self::STATE_UNRESOLVED, 'create', $actor);
            $out[] = $this->view($id);
        }
        return $out;
    }

    /**
     * Утверждение прямо из разобранной страницы (f10-2-3): паспорт свидетельства (локатор, происхождение, время,
     * целостность, карантин), само утверждение и связь со знаком. Цитата и место берутся из документа.
     * → паспорт утверждения с пересчётом состояния.
     */
    public function fromSource(string $gapId, array $claim, array $evidence, string $sign = 'support', string $actor = 'rita'): array
    {
        if (!in_array($sign, $this->signs(), true)) throw new InvalidArgumentException('claim_source: неизвестный знак свидетельства');
        $created = $this->add($gapId, [$claim], $actor);
        $id = (string)($created[0]['id'] ?? '');
        // Свидетельство уже записано (декодер передаёт его id с заголовком и хешем) — ссылка на него, а не безымянная
        // копия без заголовка (L-291m: источник в ответе назывался кодом src-…).
        $given = (string)($evidence['id'] ?? '');
        $evidenceId = $given !== '' && $this->mem->value('SELECT 1 FROM rita_research_evidence WHERE id = ?', [$given]) !== null
            ? $given : $this->addEvidence($evidence);
        return ['claim_id' => $id] + $this->linkEvidence($id, $evidenceId, $sign,
            (string)($evidence['source_id'] ?? ''), (string)($evidence['quote'] ?? ''), $actor);
    }

    /** Записать паспорт свидетельства исследования (идемпотентно по источнику, локатору и целостности) → id. */
    public function addEvidence(array $ev): string
    {
        $sourceId = (string)($ev['source_id'] ?? '');
        $locator = (string)($ev['locator'] ?? '');
        $hash = (string)($ev['integrity_hash'] ?? '');
        $id = 'revd-' . substr(hash('sha1', $sourceId . '|' . $locator . '|' . $hash), 0, 24);
        $this->mem->exec(
            'REPLACE INTO rita_research_evidence (id, package_id, source_id, locator, kind, title, author, published_at, retrieved_at, origin_kind, trusted, license_status, quarantine_status, integrity_hash, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, (string)($ev['package_id'] ?? 'decode'), $sourceId, $locator, (string)($ev['kind'] ?? ''),
             (string)($ev['title'] ?? ''), (string)($ev['author'] ?? ''), (string)($ev['published_at'] ?? ''),
             (string)($ev['retrieved_at'] ?? self::now()), (string)($ev['origin_kind'] ?? 'secondary'),
             !empty($ev['trusted']) ? 1 : 0, (string)($ev['license_status'] ?? 'unknown'),
             (string)($ev['quarantine_status'] ?? 'clean'), $hash, 'research-decode']
        );
        return $id;
    }

    /**
     * Привязать свидетельство к утверждению со знаком (30 §5). Знак проверяется по данным, затем состояние
     * утверждения пересчитывается по критериям; при смене статуса пишется append-only переход.
     */
    public function linkEvidence(string $claimId, string $evidenceId, string $sign, string $sourceId, string $quote = '', string $actor = 'rita'): array
    {
        if (!in_array($sign, $this->signs(), true)) throw new InvalidArgumentException('claim_evidence: неизвестный знак свидетельства');
        if ($this->mem->value('SELECT id FROM rita_research_claim WHERE id = ?', [$claimId]) === null)
            throw new InvalidArgumentException('claim_evidence: утверждение не найдено');
        $this->mem->exec(
            'REPLACE INTO rita_research_claim_evidence (claim_id, evidence_id, sign, source_id, quote, at, source) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$claimId, $evidenceId, $sign, $sourceId, $quote, self::now(), 'research-claims']
        );
        return $this->recheck($claimId, $actor);
    }

    /** Пересчитать состояние утверждения по свидетельствам и перевести, если ребро разрешено. */
    public function recheck(string $claimId, string $actor = 'rita'): array
    {
        $current = (string)($this->mem->value('SELECT status FROM rita_research_claim WHERE id = ?', [$claimId]) ?? '');
        if ($current === '') throw new InvalidArgumentException('claim: утверждение не найдено');
        $count = $this->support($claimId);
        $target = (string)$count['status'];
        $res = ['claim_id' => $claimId, 'support' => $count['support'], 'refute' => $count['refute'],
            'context' => $count['context'], 'status' => $current, 'target' => $target, 'moved' => false];
        if ($target === $current) return $res;
        if (!$this->canMove($current, $target)) return $res + ['blocked' => $target];
        $this->journal($claimId, $current, $target, 'evidence', $actor);
        $this->mem->exec('UPDATE rita_research_claim SET status = ?, revision = revision + 1 WHERE id = ?', [$target, $claimId]);
        return $res + ['status' => $target, 'moved' => true];
    }

    /**
     * Подсчёт подтверждений, опровержений и уточнений утверждения по НЕЗАВИСИМЫМ источникам (30 §6.2) и вывод
     * состояния по критериям. Связанные зависимостью источники — один голос: перепечатки и модели одного
     * семейства не удваивают счёт. Опровержение в голосе перевешивает поддержку этого же голоса.
     */
    public function support(string $claimId): array
    {
        $count = ['support' => 0, 'refute' => 0, 'context' => 0];
        foreach ($this->components($this->claimSources($claimId)) as $group) {
            $stance = $this->stance($claimId, $group);
            if ($stance !== '') $count[$stance]++;
        }
        return ['claim_id' => $claimId] + $count + ['status' => $this->verdict($count)];
    }

    /** Состояние утверждения по критериям свидетельств; порог независимых подтверждений — из данных. */
    private function verdict(array $count): string
    {
        $min = $this->minSupport();
        if ($count['refute'] > 0 && $count['refute'] >= $count['support']) return self::STATE_REFUTED;
        if ($count['support'] >= $min && $count['refute'] === 0) return self::STATE_CORROBORATED;
        if ($count['support'] > 0 || $count['refute'] > 0 || $count['context'] > 0) return self::STATE_OPEN;
        return self::STATE_UNRESOLVED;
    }

    /** Паспорт утверждения по id с доказательствами и сводкой (research-claim/1). */
    public function view(string $id): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_research_claim WHERE id = ?', [$id]);
        if ($r === null) return null;
        $count = $this->support($id);
        return ['schema' => 'research-claim/1', 'id' => (string)$r['id'], 'gap_id' => (string)$r['gap_id'], 'subject' => (string)$r['subject'],
            'predicate' => (string)$r['predicate'], 'value' => (string)$r['value'], 'unit' => (string)$r['unit'],
            'object' => (string)$r['object_ref'], 'kind' => (string)$r['kind'], 'truth_conditions' => (string)$r['truth_conditions'],
            'applicability' => (string)$r['applicability'], 'assumptions' => self::lines(explode("\n", (string)$r['assumptions'])),
            'open_questions' => self::lines(explode("\n", (string)$r['open_questions'])), 'status' => (string)$r['status'],
            'verdict' => (string)$count['status'], 'support' => (int)$count['support'], 'refute' => (int)$count['refute'],
            'context' => (int)$count['context'], 'revision' => (int)$r['revision'], 'at' => (string)$r['at'],
            'evidence' => $this->evidence($id)];
    }

    /** Утверждения пробела. */
    public function claims(string $gapId): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT id FROM rita_research_claim WHERE gap_id = ? ORDER BY at, id', [$gapId]) as $r) {
            $v = $this->view((string)$r['id']);
            if ($v !== null) $out[] = $v;
        }
        return $out;
    }

    /** Паспорта свидетельств утверждения: знак, происхождение, локатор, лицензия, целостность, карантин (30 §5). */
    public function evidence(string $claimId): array
    {
        $out = [];
        foreach ($this->mem->rows(
            'SELECT ce.evidence_id, ce.sign, ce.source_id, ce.quote, ce.at, e.locator, e.origin_kind, e.title, e.author, ' .
            'e.published_at, e.retrieved_at, e.integrity_hash, e.license_status, e.quarantine_status, e.trusted ' .
            'FROM rita_research_claim_evidence ce LEFT JOIN rita_research_evidence e ON e.id = ce.evidence_id ' .
            'WHERE ce.claim_id = ? ORDER BY ce.at, ce.evidence_id, ce.sign', [$claimId]) as $r) {
            $out[] = ['evidence_id' => (string)$r['evidence_id'], 'sign' => (string)$r['sign'], 'source_id' => (string)$r['source_id'],
                'quote' => (string)($r['quote'] ?? ''), 'locator' => (string)($r['locator'] ?? ''), 'origin_kind' => (string)($r['origin_kind'] ?? ''),
                'title' => (string)($r['title'] ?? ''), 'author' => (string)($r['author'] ?? ''), 'published_at' => (string)($r['published_at'] ?? ''),
                'retrieved_at' => (string)($r['retrieved_at'] ?? ''), 'integrity_hash' => (string)($r['integrity_hash'] ?? ''),
                'license_status' => (string)($r['license_status'] ?? ''), 'quarantine_status' => (string)($r['quarantine_status'] ?? ''),
                'trusted' => (int)($r['trusted'] ?? 0), 'at' => (string)$r['at']];
        }
        return $out;
    }

    /** Рёбра графа происхождения источников (30 §6.2): кто кого цитирует, общий первоисточник, общая ошибка. */
    public function provenance(array $sourceIds = []): array
    {
        $set = $sourceIds === [] ? null : array_fill_keys(array_map('strval', $sourceIds), true);
        $out = [];
        foreach ($this->mem->rows('SELECT source_a, source_b, kind FROM rita_research_source_link ORDER BY source_a, source_b, kind') as $r) {
            $a = (string)$r['source_a'];
            $b = (string)$r['source_b'];
            if ($set !== null && !isset($set[$a]) && !isset($set[$b])) continue;
            $out[] = ['source_a' => $a, 'source_b' => $b, 'kind' => (string)$r['kind']];
        }
        return $out;
    }

    /**
     * Независимые голоса среди источников: связанные зависимостью попадают в одну группу (30 §6.2).
     * → список групп, внутри каждой — источники одного информационного потока.
     */
    public function independence(array $sourceIds = []): array
    {
        return array_map(static fn(array $g) => ['sources' => array_values($g), 'size' => count($g)], $this->components($sourceIds));
    }

    /** История переходов состояния утверждения (append-only, по порядку записи). */
    public function history(string $claimId): array
    {
        return $this->transitions($claimId);
    }

    /**
     * Утверждение из строки общего хранилища кандидатов (34 §2.2): цитата и происхождение берутся из кандидата,
     * а не переписываются заново, — утверждение живёт поверх того же хранилища, а не параллельно ему.
     */
    public function fromCandidate(string $gapId, array $candidate, array $claim, string $actor = 'rita'): array
    {
        $candId = trim((string)($candidate['id'] ?? ''));
        $quote = trim((string)($candidate['quote'] ?? ''));
        if ($candId === '' || $quote === '') throw new InvalidArgumentException('claim: кандидат без id или цитаты');
        $source = (array)($candidate['source'] ?? []);
        if (!isset($claim['object'])) $claim['object'] = 'candidate:' . $candId;
        $created = $this->add($gapId, [$claim], $actor);
        $id = (string)($created[0]['id'] ?? '');
        $evidenceId = 'cev-' . substr(hash('sha1', $candId), 0, 24);
        $this->mem->exec(
            'REPLACE INTO rita_research_evidence (id, package_id, source_id, locator, kind, title, author, published_at, retrieved_at, origin_kind, trusted, license_status, quarantine_status, integrity_hash, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$evidenceId, 'candidate', $candId, (string)($source['finalUrl'] ?? $source['url'] ?? ''), 'candidate',
             (string)($source['title'] ?? ''), (string)($source['author'] ?? ''), '', self::now(), 'secondary', 0, 'unknown', 'clean',
             (string)($candidate['fingerprint'] ?? ''), 'research-claims']
        );
        return ['claim_id' => $id] + $this->linkEvidence($id, $evidenceId, (string)($claim['sign'] ?? 'context'), $candId, $quote, $actor);
    }

    // --- Лестница сущности E0–E7 (30 §4): тем же журналом, с причиной, автором и временем. ---

    /** Лестница состояний E0–E7 по порядку n: коды из данных. */
    public function ladder(): array
    {
        return array_keys($this->order('research.state.map'));
    }

    /**
     * Перевести сущность в новое состояние E0–E7: проверка кода, обязательная причина, запрет молчаливого
     * допуска E5 при низком полномочии, append-only запись. Переходы назад разрешены: критерии те же.
     */
    public function moveLifecycle(string $entityRef, string $toState, string $grounds, string $actor, string $kind = 'gap', string $authority = 'A0'): array
    {
        if (!in_array($toState, $this->ladder(), true)) return ['ok' => false, 'code' => 'unknown-state', 'to_state' => $toState];
        if (trim($grounds) === '') return ['ok' => false, 'code' => 'no-grounds', 'to_state' => $toState];
        $from = $kind === 'model'
            ? (string)($this->mem->value('SELECT status FROM rita_research_model WHERE entity_id = ? ORDER BY revision DESC', [$entityRef]) ?? '')
            : (string)($this->mem->value('SELECT state FROM rita_research_gap WHERE id = ?', [$entityRef]) ?? '');
        $need = (string)($this->order('research.default')['authority_e5'] ?? '');
        if ($toState === 'E5_QUALIFIED' && !$this->authorized($authority, $need))
            return ['ok' => false, 'code' => 'authority-too-low', 'need' => $need, 'authority' => $authority];
        $at = self::now();
        $this->journal($entityRef, $from, $toState, $grounds, $actor, $kind);
        if ($kind === 'model') {
            $rev = (int)($this->mem->value('SELECT MAX(revision) FROM rita_research_model WHERE entity_id = ?', [$entityRef]) ?? 0);
            $this->mem->exec('UPDATE rita_research_model SET status = ? WHERE entity_id = ? AND revision = ?', [$toState, $entityRef, $rev]);
        } else $this->mem->exec('UPDATE rita_research_gap SET state = ? WHERE id = ?', [$toState, $entityRef]);
        return ['ok' => true, 'entity_ref' => $entityRef, 'entity_kind' => $kind, 'from_state' => $from, 'to_state' => $toState, 'at' => $at];
    }

    /** Журнал переходов сущности (append-only, по порядку записи). */
    public function transitions(string $entityRef): array
    {
        return $this->mem->rows('SELECT id, entity_ref, entity_kind, from_state, to_state, grounds, actor, at FROM rita_research_transition WHERE entity_ref = ? ORDER BY seq, at, id', [$entityRef]);
    }

    /**
     * Записать переход состояния без изменения строки модели (30 §8.2): откат и подобные события меняют указатель
     * действующей ревизии, а содержимое строк остаётся неизменным — журнал append-only.
     */
    public function note(string $entityRef, string $from, string $to, string $grounds, string $actor, string $kind = 'model'): void
    {
        $this->journal($entityRef, $from, $to, $grounds, $actor, $kind);
    }

    /** Уровень полномочий authority не ниже требуемого (A0…A4). */
    private function authorized(string $authority, string $need): bool
    {
        if ($need === '') return false;
        $rank = static fn(string $a): int => (int)substr($a, 1);
        return $rank($authority) >= $rank($need);
    }

    /** Источники, привязанные к утверждению. */
    private function claimSources(string $claimId): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT DISTINCT source_id FROM rita_research_claim_evidence WHERE claim_id = ? ORDER BY source_id', [$claimId]) as $r) {
            $s = (string)$r['source_id'];
            if ($s !== '') $out[] = $s;
        }
        return $out;
    }

    /** Группы источников одного информационного потока: связь из графа происхождения объединяет голоса. */
    private function components(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('strval', $ids), static fn(string $x): bool => $x !== '')));
        if ($ids === []) return [];
        $parent = array_fill_keys($ids, null);
        foreach ($ids as $id) $parent[$id] = $id;
        $find = function (string $x) use (&$find, &$parent): string {
            return $parent[$x] === $x ? $x : ($parent[$x] = $find($parent[$x]));
        };
        foreach ($this->provenance() as $e) {
            $a = $e['source_a']; $b = $e['source_b'];
            if (isset($parent[$a], $parent[$b])) $parent[$find($a)] = $find($b);
        }
        $groups = [];
        foreach ($ids as $id) $groups[$find($id)][] = $id;
        return array_values($groups);
    }

    /** Голос группы источников: опровержение перевешивает поддержку, поддержка — уточнение. */
    private function stance(string $claimId, array $ids): string
    {
        if ($ids === []) return '';
        $ph = implode(',', array_fill(0, count($ids), '?'));
        $signs = [];
        foreach ($this->mem->rows("SELECT source_id, sign FROM rita_research_claim_evidence WHERE claim_id = ? AND source_id IN ($ph)", array_merge([$claimId], $ids)) as $r)
            $signs[(string)$r['source_id']][(string)$r['sign']] = true;
        $has = ['support' => false, 'refute' => false, 'context' => false];
        foreach ($ids as $id) foreach (array_keys($signs[$id] ?? []) as $s) if (isset($has[$s])) $has[$s] = true;
        if ($has['refute']) return 'refute';
        if ($has['support']) return 'support';
        if ($has['context']) return 'context';
        return '';
    }

    /** Append-only запись перехода в общий журнал исследования. */
    private function journal(string $entityRef, string $from, string $to, string $grounds, string $actor, string $kind = 'claim'): void
    {
        $seq = (int)$this->mem->value('SELECT COALESCE(MAX(seq), 0) + 1 FROM rita_research_transition WHERE entity_ref = ?', [$entityRef]);
        $this->mem->exec(
            'INSERT INTO rita_research_transition (id, seq, entity_ref, entity_kind, from_state, to_state, grounds, actor, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rtr'), $seq, $entityRef, $kind, $from, $to, $grounds, $actor, self::now(), 'research-claims']
        );
    }

    private static function lines(array $xs): array
    {
        $out = [];
        foreach ($xs as $x) { $x = trim((string)$x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return array_values($out);
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
