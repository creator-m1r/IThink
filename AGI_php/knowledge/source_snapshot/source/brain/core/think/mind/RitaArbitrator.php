<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/../../../language/understanding/RitaBoard.php';
require_once __DIR__ . '/../../../language/understanding/RitaReadingCandidate.php';

/**
 * Арбитр прочтений (Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md, раздел 1.2; 13-IMPL-LANGUAGE-AND-SPEC-ENGINE.md,
 * раздел 1): единое соревнование входных шлюзов вместо череды ранних выходов. Каждое чтение строится на пробе —
 * открывается SAVEPOINT, шлюз предлагает чтение, и любые его записи немедленно откатываются. Действие исполняется
 * только для победителя, поэтому мусора от проигравших шлюзов не остаётся даже у старого кода.
 *
 * Законы (веса — данные rita_order tbl = arbitrator.weight, шлюзы записи — tbl = arbitrator.learn_gate):
 *   1. запрет обучения на вопросе: шлюз записи в память при вопросе в реплике получает запретительный штраф;
 *   2. запрет самоцитирования: чтение, сославшееся на клаузы текущей реплики, не выбирается вовсе;
 *   3. минимум необъяснённых содержательных слов; при равном счёте — точнее предметная рамка (specificity);
 *   4. честная неоднозначность: два смысла одного понятия с близким счётом (порог ambig.delta) — вопрос человеку.
 *
 * Чистый порядок: ни одного русского слова в коде; числа и правила — из таблиц ветвлений.
 */
final class RitaArbitrator
{
    /** Имя пробы: пока открыта, побочные записи шлюза не сохраняются. */
    public const PROBE = 'rita_cand_probe';

    /** Веса счёта (данные). Порядок ключей — порядок строк rita_order. */
    private const WEIGHTS = ['cov', 'unexpl', 'spec_formal', 'spec_deduce', 'spec_world', 'learn_on_ask', 'ambig_delta'];
    /** Прочтение, отвергнутое законом самоцитирования, — ниже любого честного. */
    private const REJECT = -1.0e9;

    /** @var list<RitaReadingCandidate> */
    private array $candidates = [];
    /** @var array{gen?:string} кэш весов и шлюзов записи — один раз на поколение rita_order */
    private static array $wcache = [];
    private static array $lcache = [];
    private static array $gcache = [];

    public function __construct(private RitaMemory $mem) {}

    public function add(RitaReadingCandidate $c): void { $this->candidates[] = $c; }

    public function has(): bool { return $this->candidates !== []; }

    public function count(): int { return count($this->candidates); }

    /**
     * Фаза 1 — соревнование чтений. Каждое чтение — на пробе (SAVEPOINT), проигравшие откатываются.
     *
     * @param array $content      содержательные слова реплики (RitaFrame::content)
     * @param bool  $hasQuestion  реплика содержит вопрос (вопросительное слово или знак вопроса)
     * @return array{winner:int, proposal:array, score:float, scores:array<int,float>, coverage:array<int,float>,
     *               unexplained:array<int,list<string>>, ambiguous:bool, options:list<array>, probed:int,
     *               learn_blocked:list<string>}|null
     */
    public function decide(RitaBoard $board, array $content, bool $hasQuestion): ?array
    {
        if ($this->candidates === []) return null;
        $w = $this->weights();
        $proposals = [];
        $scored = [];
        $coverage = [];
        $unexplained = [];
        $scanned = 0;
        foreach ($this->candidates as $i => $c) {
            $scanned++;
            $p = $this->probe($board, $c);
            if ($p === null) continue;
            $p = $this->normalize($p);
            $proposals[$i] = $p;
            $scored[$i] = $this->score($p, $content, $hasQuestion, $w);
            $explained = $this->explained($p, $content);
            $coverage[$i] = RitaReadingCoverage::ratio($content, $explained);
            $unexplained[$i] = RitaReadingCoverage::unexplained($content, $explained);
            // Полное покрытие без неоднозначности и с точностью рамки не ниже всех оставшихся — соревнование решено:
            // поздние шлюзы уже не могут обогнать, их пробы (и побочные работы) не нужны. Шлюз записи на вопросе не
            // может остановить перебор: закон 1 отдаёт ответ шлюзу ответа, а не обучения.
            if (($hasQuestion && $this->isLearn($p['gate'])) || !$this->dominates($i, $scored[$i], $p, $w)) continue;
            break;
        }
        if ($proposals === []) return null;

        $idx = array_keys($proposals);
        usort($idx, function (int $a, int $b) use ($scored, $proposals): int {
            if ($scored[$a] !== $scored[$b]) return $scored[$a] < $scored[$b] ? 1 : -1;
            $sa = $proposals[$a]['specificity']; $sb = $proposals[$b]['specificity'];
            if ($sa !== $sb) return $sa < $sb ? 1 : -1;
            $ua = count($proposals[$a]['unexplained_serious']); $ub = count($proposals[$b]['unexplained_serious']);
            if ($ua !== $ub) return $ua <=> $ub;
            return $a <=> $b;
        });

        // Закон 1: на вопросе шлюз записи в память не главный ответ. Если других чтений нет — соревнование честно
        // уступает обычному пути мышления (winner = -1), а шлюз записи называется в learn_blocked.
        $learnBlocked = [];
        if ($hasQuestion) {
            foreach ($idx as $i) if ($this->isLearn($proposals[$i]['gate'])) $learnBlocked[] = $proposals[$i]['gate'];
            $idx = array_values(array_filter($idx, fn(int $i): bool => !$this->isLearn($proposals[$i]['gate'])));
            if ($idx === []) return ['winner' => -1, 'proposal' => [], 'score' => 0.0, 'scores' => $scored,
                'coverage' => $coverage, 'unexplained' => $unexplained, 'ambiguous' => false, 'options' => [],
                'probed' => $scanned, 'learn_blocked' => array_values(array_unique($learnBlocked))];
        }

        $win = $proposals[$idx[0]];
        [$ambiguous, $options] = $this->ambiguity($idx, $proposals, $scored, (float)$w['ambig_delta']);
        return ['winner' => $idx[0], 'proposal' => $win, 'score' => $scored[$idx[0]], 'scores' => $scored,
            'coverage' => $coverage, 'unexplained' => $unexplained, 'ambiguous' => $ambiguous, 'options' => $options,
            'probed' => $scanned, 'learn_blocked' => array_values(array_unique($learnBlocked))];
    }

    /**
     * Фаза 2 — исполнить действие победителя. → результат хода или пометка честной неоднозначности.
     * @return array<string, mixed>
     */
    public function commit(RitaBoard $board, array $decision): array
    {
        if (!empty($decision['ambiguous'])) return ['ambiguous' => true, 'options' => $decision['options'] ?? []];
        $i = (int)($decision['winner'] ?? -1);
        // На вопросе шлюз записи побеждён собственным законом: действия нет, обычный путь мышления решает дальше.
        if ($i < 0) return ['ambiguous' => false, 'blocked' => true, 'learn_blocked' => $decision['learn_blocked'] ?? [], 'options' => []];
        if (!isset($this->candidates[$i])) return ['ambiguous' => false, 'options' => []];
        return $this->candidates[$i]->execute($board, $decision['proposal']['payload'] ?? null);
    }

    /** Соревнование целиком: выбрать чтение и исполнить его. null — никто не признал реплику своей. */
    public function run(RitaBoard $board, array $content, bool $hasQuestion): ?array
    {
        $d = $this->decide($board, $content, $hasQuestion);
        if ($d === null) return null;
        return $this->commit($board, $d) + ['decision' => ['winner' => $d['winner'], 'score' => $d['score'], 'ambiguous' => $d['ambiguous']]];
    }

    /**
     * Проба чтения: шлюз строит кандидата, любые его записи в базу немедленно откатываются. Вложенный вызов
     * (уже открытая транзакция) использует SAVEPOINT; одиночный — свою транзакцию и откат.
     */
    private function probe(RitaBoard $board, RitaReadingCandidate $c): ?array
    {
        $pdo = $this->mem->pdo;
        $own = !$pdo->inTransaction();
        $snap = method_exists($board, 'snapshot') ? $board->snapshot() : null;
        try {
            if ($own) $pdo->beginTransaction();
            else $pdo->exec('SAVEPOINT ' . self::PROBE);
        } catch (\Throwable) { return null; }
        try { $v = $c->propose($board); }
        catch (\Throwable) { $v = null; }
        try {
            if ($own) { if ($pdo->inTransaction()) $pdo->rollBack(); }
            else { $pdo->exec('ROLLBACK TO SAVEPOINT ' . self::PROBE); $pdo->exec('RELEASE SAVEPOINT ' . self::PROBE); }
        } catch (\Throwable) { /* откат уже случился или база не в транзакции — чтение всё равно не сохраняется */ }
        if ($snap !== null && method_exists($board, 'restore')) $board->restore($snap);
        return is_array($v) ? $v : null;
    }

    /** Привести чтение к общей форме: обязательные поля, точные типы. Точность рамки — из данных arbitrator.gate. */
    private function normalize(array $p): array
    {
        $gate = (string)($p['gate'] ?? '');
        $cfg = $this->gates()[$gate] ?? null;
        $spec = (string)($p['spec'] ?? '');
        if ($spec === '') $spec = (string)($cfg['spec'] ?? 'world');
        $specificity = array_key_exists('specificity', $p) ? (float)$p['specificity'] : (float)($cfg['specificity'] ?? 0.0);
        return [
            'gate' => $gate,
            'act' => (string)($p['act'] ?? 'tell'),
            'explained_tokens' => array_map('intval', (array)($p['explained_tokens'] ?? [])),
            'covered_lemmas' => array_values(array_map('strval', (array)($p['covered_lemmas'] ?? []))),
            'unexplained_serious' => array_values(array_map('strval', (array)($p['unexplained_serious'] ?? []))),
            'specificity' => $specificity,
            'spec' => $spec,
            'subject' => $p['subject'] ?? null,
            'sense' => $p['sense'] ?? null,
            'self_citation' => !empty($p['self_citation']),
            'payload' => $p['payload'] ?? null,
        ];
    }

    /** Объяснённые токены чтения: номера разбора плюс леммы, названные шлюзом отдельно. */
    private function explained(array $p, array $content): array
    {
        return RitaReadingCoverage::explained($content, $p['explained_tokens'], $p['covered_lemmas']);
    }

    /**
     * Счёт чтения: доля покрытых содержательных токенов, штраф за необъяснённое, бонус точной рамки, запрет
     * обучения на вопросе. Все веса — данные (rita_order).
     */
    private function score(array $p, array $content, bool $hasQuestion, array $w): float
    {
        if ($p['self_citation']) return self::REJECT;
        $ratio = RitaReadingCoverage::ratio($content, $this->explained($p, $content));
        $s = (float)$w['cov'] * $ratio
            - (float)$w['unexpl'] * count($p['unexplained_serious'])
            + $this->specBonus($p['spec'], $w);
        if ($hasQuestion && $this->isLearn($p['gate'])) $s -= (float)$w['learn_on_ask'];
        return $s;
    }

    /** Бонус точной предметной рамки: formal | deduce | world — свои веса в данных. */
    private function specBonus(string $spec, array $w): float
    {
        $key = 'spec_' . $spec;
        return array_key_exists($key, $w) ? (float)$w[$key] : (float)$w['spec_world'];
    }

    /**
     * Может ли найденное чтение уже не уступить ни одному из оставшихся: полное покрытие содержательных слов,
     * нет темы с двумя смыслами (иначе нужна проверка неоднозначности) и счёт не ниже верхней границы оставшихся.
     * Верхняя граница — полное покрытие без штрафов и точность рамки из данных arbitrator.gate.
     */
    private function dominates(int $at, float $score, array $p, array $w): bool
    {
        if ($p['subject'] !== null) return false;
        if ($p['unexplained_serious'] !== []) return false;
        $specif = (float)($p['specificity'] ?? 0.0);
        foreach ($this->candidates as $i => $c) {
            if ($i <= $at) continue;
            $cfg = $c instanceof RitaReadingNamed ? ($this->gates()[$c->gateName()] ?? null) : null;
            if ($cfg === null) return false;
            $max = (float)$w['cov'] + $this->specBonus((string)$cfg['spec'], $w);
            if ($max > $score) return false;
            if ($max === $score && (float)$cfg['specificity'] > $specif) return false;
        }
        return true;
    }

    /** Данные о шлюзах (arbitrator.gate): вид точной рамки и точность, кэш на поколение rita_order. */
    private function gates(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if ((self::$gcache['gen'] ?? null) === $gen) return self::$gcache;
        $t = ['gen' => $gen];
        $rows = [];
        try { $rows = $this->mem->rows("SELECT key_name, dir, n FROM rita_order WHERE version = 1 AND tbl = 'arbitrator.gate' ORDER BY n"); }
        catch (\Throwable) { /* таблицы ещё нет: порядок кандидатов и их собственные поля решают */ }
        $max = 1;
        foreach ($rows as $r) $max = max($max, (int)$r['n']);
        foreach ($rows as $r) $t[(string)$r['key_name']] = [
            'spec' => (string)$r['dir'],
            'specificity' => 1.0 - ((int)$r['n'] / ($max + 1.0)),
        ];
        return self::$gcache = $t;
    }

    /**
     * Закон 4: два смысла одного понятия с близким счётом — не угадывать, а спросить. → [есть ли, варианты].
     * @return array{0:bool, 1:list<array>}
     */
    private function ambiguity(array $idx, array $proposals, array $scored, float $delta): array
    {
        if (count($idx) < 2) return [false, []];
        $x = $proposals[$idx[0]]; $y = $proposals[$idx[1]];
        if ($x['subject'] === null || $x['subject'] !== $y['subject'] || $x['sense'] === $y['sense']) return [false, []];
        $sx = (float)$scored[$idx[0]]; $sy = (float)$scored[$idx[1]];
        if (abs($sx - $sy) > $delta * max(1.0, abs($sx))) return [false, []];
        return [true, [
            ['gate' => $x['gate'], 'subject' => $x['subject'], 'sense' => $x['sense']],
            ['gate' => $y['gate'], 'subject' => $y['subject'], 'sense' => $y['sense']],
        ]];
    }

    /** Веса счёта из rita_order (arbitrator.weight), кэш на поколение таблицы. */
    private function weights(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if ((self::$wcache['gen'] ?? null) === $gen) return self::$wcache;
        $t = ['gen' => $gen];
        foreach (self::WEIGHTS as $k) $t[$k] = 0.0;
        try {
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE version = 1 AND tbl = 'arbitrator.weight'") as $r) {
                $k = (string)$r['key_name'];
                if (in_array($k, self::WEIGHTS, true)) $t[$k] = (float)$r['dir'];
            }
        } catch (\Throwable) { /* таблицы ещё нет: нулевые веса — решение по точности рамки */ }
        return self::$wcache = $t;
    }

    /** Шлюзы записи в память (arbitrator.learn_gate): на вопросе им нельзя быть главным ответом. */
    private function isLearn(string $gate): bool
    {
        $gen = $this->mem->tableGen('rita_order');
        if ((self::$lcache['gen'] ?? null) !== $gen) {
            $t = ['gen' => $gen];
            try {
                foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE version = 1 AND tbl = 'arbitrator.learn_gate'") as $r)
                    $t[(string)$r['key_name']] = true;
            } catch (\Throwable) { /* таблицы ещё нет: считаем шлюз обычным */ }
            self::$lcache = $t;
        }
        return isset(self::$lcache[$gate]);
    }
}
