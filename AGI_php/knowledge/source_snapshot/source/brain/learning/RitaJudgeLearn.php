<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaAlgoLearn.php';

/**
 * Среда суждений: проба (что видно) и правда судьи. Шахматы: ход и «можно / нельзя» от движка.
 */
interface RitaJudgeEnv
{
    public function name(): string;
    public function title(): string;
    /** @return list<string> возможные ответы судьи */
    public function verdicts(): array;
    /** Проба: ['sensors' => величины, 'truth' => ответ судьи, …]. */
    public function trial(): array;
    public function frame(): array;
}

/**
 * Самообучение суждениям пробами и ошибками (Rita/docs/47-GAMES.md, D-266t): Рита пробует, судья отвечает, Рита
 * строит алгоритм «если <блоки> → ответ», который угадывает ответ судьи заранее. Тот же порядок мышления, что у
 * RitaAlgoLearn (посмотреть → пробовать → гипотеза → проверка на новых пробах и повтор → обобщение → мера), те же
 * блоки и та же память; отличие одно — исход пробы: угадала Рита ответ или нет.
 *
 * Порядок правил — порядок открытия: правило проверяется на пробах, которые прежние правила не решили, и встаёт
 * в конец списка «иначе если…». Так исключения («на свою фигуру — нельзя») оказываются выше частных правил.
 */
final class RitaJudgeLearn
{
    /**
     * Методика суждений.
     *   1. Посмотреть: calibrate_trials проб — блоки (неменяющиеся и одинаковые — прочь).
     *   2. Пробовать: explore_trials проб за эпоху копятся в опыт (последние pool_max).
     *   3. Гипотеза: среди проб, которые алгоритм ещё не решает, условие из блоков, при котором судья почти всегда
     *      отвечает одно и то же (min_precision) и которое встречалось не реже min_support раз. Условие растёт по
     *      блоку (beam лучших на каждом шаге), не больше max_blocks блоков; при равной опоре — меньше блоков.
     *   4. Проверка — на новых пробах (test_trials): правило в конце списка угадывает не хуже min_precision и
     *      срабатывает не реже min_fire раз; повторить на других новых пробах.
     *   5. Обобщить: убрать из правила блок, если без него угадывает так же.
     *   6. Мера — доля угаданных ответов на новых пробах; где алгоритм молчит — догадка наугад (половина).
     */
    public const METHOD = [
        'calibrate_trials' => 600, 'near' => 0.05, 'constant' => 0.995,
        'explore_trials' => 600, 'pool_max' => 6000,
        'min_precision' => 0.97, 'min_support' => 25, 'max_blocks' => 4, 'beam' => 12, 'max_tests' => 4,
        'test_trials' => 600, 'min_fire' => 8, 'max_general' => 2, 'eval_trials' => 600,
    ];
    public const LIVE = ['calibrate_trials' => 300, 'explore_trials' => 300, 'test_trials' => 300, 'eval_trials' => 300, 'max_tests' => 3];

    public array $method;
    public RitaBlocks $blocks;
    public array $rules = [];
    public int $epoch = 0;
    public int $version = 0;
    public int $balls = 0;
    private array $pool = [];
    private array $log = [];
    private array $tried = [];
    private int $tmpId = 0;

    public function __construct(public readonly RitaJudgeEnv $env, public readonly ?RitaMemory $mem = null, array $method = [], bool $live = false)
    {
        $this->method = array_replace(self::METHOD, $live ? self::LIVE : [], $method);
        $this->blocks = new RitaBlocks();
        if ($mem) { RitaAlgoLearn::ensure($mem); $this->load(); }
        if (!$live || $this->epoch > 0) foreach ($this->calibrate() as $_) {}
    }

    private function load(): void
    {
        $name = $this->env->name();
        $q = $this->mem->pdo->prepare("SELECT id, cond, action, origin FROM rita_algo_rule WHERE env = ? AND status = 'confirmed' ORDER BY id");
        $q->execute([$name]);
        foreach ($q as $r) $this->rules[] = ['id' => (int)$r['id'], 'cond' => RitaAlgoLearn::parse($r['cond']), 'action' => $r['action'], 'origin' => $r['origin']];
        $q = $this->mem->pdo->prepare("SELECT cond, action FROM rita_algo_rule WHERE env = ? AND status = 'rejected'");
        $q->execute([$name]);
        foreach ($q as $r) $this->tried[$r['cond'] . '→' . $r['action']] = true;
        $q = $this->mem->pdo->prepare('SELECT MAX(epoch) e, MAX(balls) b FROM rita_algo_epoch WHERE env = ?'); $q->execute([$name]);
        $row = $q->fetch(); $this->epoch = (int)$row['e']; $this->balls = (int)$row['b'];
        $q = $this->mem->pdo->prepare('SELECT MAX(version) FROM rita_algo_version WHERE env = ?'); $q->execute([$name]);
        $this->version = (int)$q->fetchColumn();
    }

    private function say(string $t): void { $this->log[] = $t; }
    public function lastLog(): array { return $this->log; }

    /** Одна проба: судья отвечает, Рита сверяет свой ответ. Кадр — для окна. */
    private function probe(string $phase, ?array $rules = null): Generator
    {
        $t = $this->env->trial();
        $this->balls++;
        $fv = $this->blocks->read($t['sensors']);
        $guess = RitaAlgoLearn::decide($rules ?? $this->rules, $fv);
        yield ['view' => $this->env->frame() + ['guess' => $guess, 'truth' => $t['truth'], 'move' => $t['move'] ?? null], 'phase' => $phase,
            'event' => $guess === null ? null : ($guess === $t['truth'] ? 'success' : 'fail'), 'action' => $guess ?? 'не знаю', 'rule' => $guess !== null];
        return ['fv' => $fv, 'truth' => $t['truth']];
    }

    private function calibrate(): Generator
    {
        $samples = [];
        $n = (int)$this->method['calibrate_trials'];
        for ($i = 0; $i < $n; $i++) {
            $t = $this->env->trial();
            $this->balls++;
            $samples[] = $t['sensors'];
            yield ['view' => $this->env->frame() + ['truth' => $t['truth'], 'move' => $t['move'] ?? null], 'phase' => sprintf('смотрю: пробую и запоминаю, что вижу (%d из %d)', $i + 1, $n),
                'event' => null, 'action' => '—', 'rule' => false];
        }
        $this->blocks->calibrate($samples, (float)$this->method['near'], (float)$this->method['constant']);
    }

    /** Проверка списка правил на новых пробах. → [угадано (догадка — половина), проб, по правилу idx: [сработало, верно]] */
    private function judge(array $rules, int $n, string $phase): Generator
    {
        $right = 0.0; $fire = [];
        for ($i = 0; $i < $n; $i++) {
            $p = yield from $this->probe(sprintf('%s: проба %d из %d', $phase, $i + 1, $n), $rules);
            $hit = null;
            foreach ($rules as $k => $r) if (self::matches($r['cond'], $p['fv'])) { $hit = $k; break; }
            if ($hit === null) { $right += 0.5; continue; }
            $ok = $rules[$hit]['action'] === $p['truth'];
            $right += $ok ? 1 : 0;
            $fire[$hit][0] = ($fire[$hit][0] ?? 0) + 1;
            $fire[$hit][1] = ($fire[$hit][1] ?? 0) + ($ok ? 1 : 0);
        }
        return [$right, $n, $fire];
    }

    private static function matches(array $cond, array $fv): bool
    {
        foreach ($cond as $f => $v) if (($fv[$f] ?? null) !== $v) return false;
        return true;
    }

    public function epochSteps(): Generator
    {
        $m = $this->method;
        if ($this->blocks->features === [] && $this->blocks->dropped === []) yield from $this->calibrate();
        if ($this->epoch === 0 && $this->rules === []) {
            $this->log = [];
            [$r0, $n0] = yield from $this->judge([], (int)$m['eval_trials'], 'мера до обучения');
            $this->say(sprintf('Мера до обучения (эпоха 0): правил нет, угадываю наугад — %d %% из %d проб.', (int)round($r0 / $n0 * 100), $n0));
            $this->save(['epoch' => 0, 'hit' => (int)round($r0), 'n' => $n0, 'rate' => $r0 / $n0, 'coverage' => 0.0, 'tested' => 0, 'accepted' => 0, 'rejected' => 0, 'changed' => false]);
        }
        $e = ++$this->epoch;
        $this->log = [];
        $tested = $accepted = $rejected = 0; $changed = false;
        if ($e === 1) $this->say('Блоки, которые различают пробы: ' . implode('; ', array_column($this->blocks->features, 'name')) . '. Отброшено: ' . count($this->blocks->dropped) . ' (не меняются или повторяют другие).');

        for ($i = 0; $i < $m['explore_trials']; $i++) $this->pool[] = yield from $this->probe(sprintf('эпоха %d, опыт: проба %d из %d', $e, $i + 1, $m['explore_trials']));
        $this->pool = array_slice($this->pool, -(int)$m['pool_max']);
        $this->say(sprintf('Эпоха %d. Сделала %d проб, в опыте %d.', $e, $m['explore_trials'], count($this->pool)));

        foreach ($this->propose() as $h => $c) {
            $tested++;
            $text = $this->text($c['cond'], $c['action']);
            $cand = [...$this->rules, ['id' => -1, 'cond' => $c['cond'], 'action' => $c['action'], 'origin' => 'self']];
            $k = count($cand) - 1;
            [, , $f1] = yield from $this->judge($cand, (int)$m['test_trials'], "проверяю «{$text}»");
            [$fire, $ok] = $f1[$k] ?? [0, 0];
            $why = sprintf('в опыте: %d проб, судья ответил «%s» в %d %%; на новых пробах сработало %d раз, верно %d', $c['n'], $c['action'], (int)round($c['prec'] * 100), $fire, $ok);
            $pass = $fire >= $m['min_fire'] && $ok / max(1, $fire) >= $m['min_precision'];
            if ($pass) {
                [, , $f2] = yield from $this->judge($cand, (int)$m['test_trials'], "повторяю проверку «{$text}»");
                [$fire2, $ok2] = $f2[$k] ?? [0, 0];
                $why .= sprintf('; повтор: сработало %d, верно %d', $fire2, $ok2);
                $pass = $fire2 === 0 || $ok2 / $fire2 >= $m['min_precision'];
            }
            if ($pass) {
                $id = $this->store($c['cond'], $c['action'], 'confirmed', 'judge', $why);
                $cand[$k]['id'] = $id;
                $this->rules = $cand;
                $accepted++; $changed = true;
                $this->say("Гипотеза «{$text}» — {$why}. Принимаю.");
            } else {
                $this->store($c['cond'], $c['action'], 'rejected', 'judge', $why);
                $this->tried[RitaAlgoLearn::key($c['cond']) . '→' . $c['action']] = true;
                $rejected++;
                $this->say("Гипотеза «{$text}» — {$why}. Отвергаю.");
            }
        }
        if ($tested === 0) $this->say('Новых гипотез нет: в опыте не видно условий, при которых судья отвечает одно и то же.');

        // Обобщение: убрать блок, если без него правило угадывает так же.
        $general = 0;
        foreach ($this->rules as $k => $r) {
            if ($general >= $m['max_general'] || count($r['cond']) < 2) continue;
            foreach (array_keys($r['cond']) as $drop) {
                $cond = $r['cond']; unset($cond[$drop]);
                $key = RitaAlgoLearn::key($cond) . '→' . $r['action'];
                if (isset($this->tried[$key])) continue;
                $general++;
                $cand = $this->rules; $cand[$k] = ['id' => -1, 'cond' => $cond, 'action' => $r['action'], 'origin' => 'self'];
                $text = $this->text($cond, $r['action']);
                [, , $f] = yield from $this->judge($cand, (int)$m['test_trials'], "проверяю обобщение «{$text}»");
                [$fire, $ok] = $f[$k] ?? [0, 0];
                if ($fire >= $m['min_fire'] && $ok / $fire >= $m['min_precision']) {
                    $id = $this->store($cond, $r['action'], 'confirmed', 'general', sprintf('обобщено из #%d без блока «%s»: сработало %d, верно %d', $r['id'], $drop, $fire, $ok), (string)$r['id']);
                    $this->retire($r['id'], "обобщено правилом #{$id}");
                    $cand[$k]['id'] = $id; $this->rules = $cand; $changed = true;
                    $this->say(sprintf('Обобщаю #%d: «%s» — без блока «%s» сработало %d раз, верно %d. Принимаю.', $r['id'], $text, $drop, $fire, $ok));
                } else {
                    $this->tried[$key] = true;
                    $this->say(sprintf('Обобщение #%d без блока «%s»: сработало %d, верно %d — хуже, оставляю как было.', $r['id'], $drop, $fire, $ok));
                }
                break;
            }
        }

        [$right, $n] = yield from $this->judge($this->rules, (int)$m['eval_trials'], "мера эпохи {$e}");
        if ($changed) $this->version++;
        $this->say(sprintf('Мера эпохи %d: угадано %d %% ответов судьи на %d новых пробах; правил %d — выведено мной %d, задано руками 0; всего проб: %d.',
            $e, (int)round($right / $n * 100), $n, count($this->rules), count($this->rules), $this->balls));
        $sum = ['epoch' => $e, 'hit' => (int)round($right), 'n' => $n, 'rate' => $right / $n, 'coverage' => 0.0, 'tested' => $tested, 'accepted' => $accepted,
            'rejected' => $rejected, 'changed' => $changed, 'idle' => !$changed && $tested === 0];
        $this->save($sum);
        return $sum + ['env' => $this->env->name()];
    }

    public function epoch(): array { $g = $this->epochSteps(); foreach ($g as $_) {} return $g->getReturn(); }

    /** Когда проверять нечего — пробовать дальше по алгоритму (окно показывает, как Рита угадывает). */
    public function play(int $seed): Generator { yield from $this->probe(sprintf('пробую по алгоритму версии %d', $this->version)); return null; }

    /** Гипотезы: рост условий по блоку на пробах, которые алгоритм ещё не решает. */
    private function propose(): array
    {
        $m = $this->method;
        $rest = array_values(array_filter($this->pool, fn($p) => RitaAlgoLearn::decide($this->rules, $p['fv']) === null));
        if (count($rest) < $m['min_support']) return [];
        $found = [];
        $beam = [[]];
        for ($depth = 1; $depth <= $m['max_blocks']; $depth++) {
            $grown = [];
            foreach ($beam as $cond) {
                $count = [];
                foreach ($rest as $p) {
                    if (!self::matches($cond, $p['fv'])) continue;
                    foreach ($p['fv'] as $f => $v) {
                        if (isset($cond[$f])) continue;
                        $c = $cond; $c[$f] = $v; $key = RitaAlgoLearn::key($c);
                        $count[$key][$p['truth']] = ($count[$key][$p['truth']] ?? 0) + 1;
                    }
                }
                foreach ($count as $key => $by) {
                    $all = array_sum($by);
                    if ($all < $m['min_support']) continue;
                    arsort($by);
                    $verdict = (string)array_key_first($by);
                    $prec = ($by[$verdict] + 1) / ($all + 2);
                    $grown[$key] = ['cond' => RitaAlgoLearn::parse($key), 'action' => $verdict, 'n' => $all, 'prec' => $prec, 'score' => $all * $prec];
                }
            }
            foreach ($grown as $key => $g) if ($g['prec'] >= $m['min_precision'] && !isset($this->tried[$key . '→' . $g['action']]) && !isset($found[$key])) $found[$key] = $g;
            // Растить дальше — самые многообещающие из неточных.
            $open = array_filter($grown, fn($g) => $g['prec'] < $m['min_precision']);
            uasort($open, static fn($a, $b) => $b['score'] <=> $a['score']);
            $beam = array_column(array_slice($open, 0, (int)$m['beam']), 'cond');
            if ($beam === []) break;
        }
        // Опора важнее, при равной — меньше блоков; одно и то же множество проб — одна гипотеза.
        uasort($found, static fn($a, $b) => [$b['n'], count($a['cond'])] <=> [$a['n'], count($b['cond'])]);
        return array_slice(array_values($found), 0, (int)$m['max_tests']);
    }

    public function text(array $cond, string $action): string
    {
        $p = [];
        foreach ($cond as $f => $v) $p[] = RitaBlocks::say($f, $v);
        return ($p ? 'если ' . implode(' и ', $p) : 'всегда') . " → {$action}";
    }

    public function algorithmText(): string
    {
        $lines = [sprintf('Алгоритм «%s», версия %d (правил %d: выведено Ритой %d, задано руками 0)', $this->env->title(), $this->version, count($this->rules), count($this->rules))];
        foreach ($this->rules as $i => $r) $lines[] = sprintf('%d. %s%s   [#%d]', $i + 1, $i ? 'иначе ' : '', $this->text($r['cond'], $r['action']), $r['id']);
        $lines[] = sprintf('%d. иначе → не знаю (догадка)', count($this->rules) + 1);
        return implode("\n", $lines);
    }

    public function algorithm(): array
    {
        return ['format' => 'rita-algo/1', 'env' => $this->env->name(), 'version' => $this->version, 'kind' => 'judge',
            'rules' => array_map(static fn($r) => ['id' => $r['id'], 'when' => $r['cond'], 'answer' => $r['action']], $this->rules), 'else' => 'не знаю'];
    }

    public function view(array $f): array { return $f['view']; }

    private function store(array $cond, string $verdict, string $status, string $kind, string $why, ?string $parent = null): int
    {
        if (!$this->mem) return ++$this->tmpId;
        $this->mem->pdo->prepare('INSERT INTO rita_algo_rule (env, cond, action, blocks, origin, status, kind, n, why, parent, epoch, decided, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$this->env->name(), RitaAlgoLearn::key($cond), $verdict, count($cond), 'self', $status, $kind, 0, $why, $parent, $this->epoch, $this->epoch, date('c')]);
        return (int)$this->mem->pdo->lastInsertId();
    }

    private function retire(int $id, string $why): void
    {
        $this->mem?->pdo->prepare("UPDATE rita_algo_rule SET status = 'retired', why = why || ' | снято: ' || ?, decided = ? WHERE id = ?")->execute([$why, $this->epoch, $id]);
    }

    private function save(array $s): void
    {
        if (!$this->mem) return;
        $pdo = $this->mem->pdo; $name = $this->env->name();
        $pdo->beginTransaction();
        $pdo->prepare('REPLACE INTO rita_algo_epoch (env, epoch, hit, n, rate, coverage, rules, self_rules, hand_rules, tested, accepted, rejected, version, balls, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$name, $s['epoch'], $s['hit'], $s['n'], $s['rate'], $s['coverage'], count($this->rules), count($this->rules), 0, $s['tested'], $s['accepted'], $s['rejected'], $this->version, $this->balls, date('c')]);
        $q = $pdo->prepare('INSERT INTO rita_algo_log (env, epoch, at, text) VALUES (?, ?, ?, ?)');
        foreach ($this->log as $t) $q->execute([$name, $s['epoch'], date('c'), $t]);
        if ($s['changed']) $pdo->prepare('REPLACE INTO rita_algo_version (env, version, epoch, algo, text, at) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$name, $this->version, $s['epoch'], json_encode($this->algorithm(), JSON_UNESCAPED_UNICODE), $this->algorithmText(), date('c')]);
        $pdo->commit();
    }
}
