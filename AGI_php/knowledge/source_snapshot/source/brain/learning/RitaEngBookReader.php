<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/world/RitaLearned.php';

/**
 * Декодер конструкторского опыта из инженерных книг (Rita/ai-engineer/19-IMPL-SELF-LEARNING-BOOKS-AND-REVERSE.md, п. 1):
 * абзац Орлова «Неправильно → Правильно → Почему» раскладывается в кандидата приёма: понятие (obj:*), вид отказа,
 * код дефекта, код приёма исправления и причинная цепочка. Все слова языка — строки rita_order (tbl = eng_book.*),
 * в коде только порядок разбора. Кандидат живёт в rita_eng_book_candidate со ссылкой (book, chapter, quote) и
 * статусом candidate; приёмка переносит его в rita_repair_topology и rita_causal, расхождение приёмов одной темы
 * разных книг — в rita_doubt. Повторное чтение той же книги не плодит дублей (id — хеш книги, места и подписи).
 *
 * f5-4-2: тем же чтением извлекаются кинематические цепочки Артоболевского (ведущее звено и вид его движения, ведомое
 * звено и его движение, промежуточные пары; кандидат rita_eng_book_kinematic, приёмка — rita_eng_principle и
 * rita_eng_port) и эмпирические формулы книг (кандидат rita_eng_book_formula со статусом hypothesis; размерности
 * левой и правой части сверяет поданный анализатор — RitaDimsFull — через check(); приёмка — rita_design_calc).
 * Проверка размерностей подаётся снаружи (объект с методом check), чтобы слой обучения не зависел от навыков.
 */
final class RitaEngBookReader
{
    private RitaMemory $mem;
    /** @var object|null анализатор размерностей (RitaDimsFull): приходит от входа, слой обучения навык не зовёт */
    private ?object $dims;

    /** @var array<string,string> оборот запрета → wrong */
    private array $wrong = [];
    /** @var array<string,string> оборот совета → right */
    private array $right = [];
    /** @var array<string,string> корень понятия → obj:* */
    private array $subjects = [];
    /** @var array<string,string> оборот дефекта → код */
    private array $defects = [];
    /** @var array<string,string> оборот приёма → код */
    private array $remedies = [];
    /** @var array<string,string> понятие → вид отказа */
    private array $failure = [];
    /** @var list<string> признаки начала причины */
    private array $causeCue = [];
    /** @var list<string> разделители причинной цепочки */
    private array $causeSplit = [];
    /** @var array<string,string> пороги качества */
    private array $quality = [];
    /** @var array<string,string> корень звена → понятие obj:* */
    private array $links = [];
    /** @var array<string,string> оборот движения → код движения */
    private array $motions = [];
    /** @var array<string,string> оборот пары → код пары */
    private array $pairs = [];
    /** @var array<string,string> признак ведущего и ведомого звена */
    private array $lead = [];
    private array $driven = [];
    /** @var array<string,string> вид движения ведущего>ведомого → код функции */
    private array $mechFunc = [];
    /** @var array<string,string> подпись пар → закон/процесс */
    private array $mechLaw = [];
    /** @var array<string,string> ведущее|ведомое понятие → понятие механизма */
    private array $mechCarrier = [];
    /** @var array<string,string> понятие механизма → достоинство и недостаток словами */
    private array $mechPros = [];
    private array $mechCons = [];
    /** @var array<string,string> вид движения → «имя;род;стык;параметры» порта */
    private array $portMotion = [];
    /** @var array<string,string> «имя;направление;род;стык;параметры» опорного порта */
    private array $portMount = [];
    /** @var array<string,string> пороги качества кинематической цепочки */
    private array $mechQuality = [];
    /** @var array<string,string> оборот предела формулы → оператор */
    private array $limitCue = [];
    /** @var array<string,string> оборот оговорки формулы */
    private array $noteCue = [];
    /** @var array<string,string> корень понятия → имя величины формулы */
    private array $formulaVar = [];
    /** @var array<string,string> имя величины → единица */
    private array $formulaUnit = [];
    /** @var array<string,string> пороги качества формулы */
    private array $formulaQuality = [];
    /** @var list<string> единицы СИ из данных (длинные первыми) */
    private array $units = [];
    private string $gen = '';

    public function __construct(RitaMemory $mem, ?object $dims = null)
    {
        $this->mem = $mem;
        $this->dims = $dims;
        $this->schema();
        $this->load();
    }

    /** Перечитать правила ступени eng_book, если таблица порядка изменилась (закон кэша tableGen). */
    public function reload(): void
    {
        $this->gen = '';
        $this->load();
    }

    /**
     * Абзац → приём или null. Возвращает subject, failure_kind, defect, remedy_op, cause_chain, wrong_ru, right_ru, pair_key.
     * Нет понятия, дефекта или приёма в правилах — не выдумываем: null (честная находка, а не заглушка).
     */
    public function extract(string $text): ?array
    {
        $text = trim((string)preg_replace('/\s+/u', ' ', $text));
        if (!$this->clean($text)) return null;
        $clauses = $this->clauses($text);
        $wrongIdx = $this->findCue($clauses, $this->wrong);
        $rightIdx = $this->findCue($clauses, $this->right, $wrongIdx);
        if ($wrongIdx === null || $rightIdx === null) {
            $arrow = $this->arrow($text);
            if ($arrow === null) return null;
            $clauses = [$arrow[0], $arrow[1]];
            $wrongIdx = 0;
            $rightIdx = 1;
        } elseif ($wrongIdx === $rightIdx) {
            $split = $this->splitAtCue($clauses[$wrongIdx], $this->right);
            if ($split === null) return null;
            $clauses = [$split[0], $split[1]];
            $wrongIdx = 0;
            $rightIdx = 1;
        }
        $wrongText = $clauses[$wrongIdx];
        $rightText = $clauses[$rightIdx];
        $subject = $this->matchStem($wrongText, $this->subjects) ?? $this->matchStem($text, $this->subjects);
        if ($subject === null) return null;
        $defect = $this->matchPhrase($wrongText, $this->defects) ?? $this->matchPhrase($text, $this->defects);
        if ($defect === null) return null;
        $remedy = $this->matchPhrase($rightText, $this->remedies) ?? $this->matchPhrase($text, $this->remedies);
        if ($remedy === null) return null;
        return [
            'subject' => $subject,
            'failure_kind' => $this->failure[$subject] ?? 'design',
            'defect' => $defect,
            'remedy_op' => $remedy,
            'cause_chain' => $this->cause($wrongText),
            'wrong_ru' => $wrongText,
            'right_ru' => $rightText,
            'pair_key' => mb_substr($subject . '|' . $defect . '|' . $remedy, 0, 200),
        ];
    }

    /**
     * Книга (список [глава, предложение]) → сколько приёмов записано. Абзац может занимать до трёх предложений:
     * запрет и совет часто стоят соседними фразами. Повторный проход той же книги не дублирует строки.
     */
    public function read(string $bookId, string $title, array $sentences, string $author = ''): array
    {
        $n = count($sentences);
        $pairs = 0;
        $skipped = 0;
        $found = [];
        $i = 0;
        while ($i < $n) {
            $chapter = (string)($sentences[$i][0] ?? '');
            $matched = false;
            for ($span = 1; $span <= 3 && $i + $span <= $n; $span++) {
                $parts = [];
                $sameChapter = true;
                for ($j = 0; $j < $span; $j++) {
                    $c = (string)($sentences[$i + $j][0] ?? '');
                    if ($c !== $chapter) { $sameChapter = false; break; }
                    $parts[] = (string)($sentences[$i + $j][1] ?? '');
                }
                if (!$sameChapter) break;
                $text = implode(' ', $parts);
                $pair = $this->extract($text);
                if ($pair === null) continue;
                $id = substr(sha1($bookId . '|' . $i . '|' . $pair['pair_key']), 0, 40);
                $this->store($id, $bookId, $chapter, $pair, $text);
                $found[] = $id;
                $pairs++;
                $i += $span;
                $matched = true;
                break;
            }
            if (!$matched) { $i++; $skipped++; }
        }
        $kin = $this->readKinematics($bookId, $sentences);
        $fml = $this->readFormulas($bookId, $sentences);
        $this->mem->exec('REPLACE INTO rita_eng_book_source (id, title, author, sentences, pairs, at) VALUES (?, ?, ?, ?, ?, ?)', [
            $bookId, $title, $author !== '' ? $author : null, $n, $pairs, date('c'),
        ]);
        $this->promote();
        return ['book' => $bookId, 'title' => $title, 'sentences' => $n, 'pairs' => $pairs, 'skipped' => $skipped,
            'kinematics' => $kin, 'formulas' => $fml, 'candidates' => $found];
    }

    /** Кинематические цепочки книги (ведущее→ведомое звено, пары) → сколько кандидатов записано. */
    private function readKinematics(string $bookId, array $sentences): int
    {
        $k = 0;
        foreach ($sentences as $i => [$chapter, $text]) {
            $m = $this->extractMechanism((string)$text);
            if ($m === null) continue;
            $id = substr(sha1($bookId . '|' . $i . '|k|' . $m['pair_key']), 0, 40);
            $this->mem->exec('REPLACE INTO rita_eng_book_kinematic (id, book, chapter, quote, in_concept, in_motion, out_concept, out_motion, pairs, carrier, func_id, law_or_proc, applicability, pair_key, status, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id, $bookId, (string)$chapter !== '' ? (string)$chapter : null, $m['quote'], $m['in_concept'], $m['in_motion'],
                $m['out_concept'], $m['out_motion'], $m['pairs'], $m['carrier'], $m['func_id'], $m['law_or_proc'],
                $m['applicability'], $m['pair_key'], 'candidate', date('c'),
            ]);
            $k++;
        }
        return $k;
    }

    /** Эмпирические формулы книги → сколько кандидатов записано. */
    private function readFormulas(string $bookId, array $sentences): int
    {
        $f = 0;
        foreach ($sentences as $i => [$chapter, $text]) {
            $p = $this->extractFormula((string)$text);
            if ($p === null) continue;
            $id = substr(sha1($bookId . '|' . $i . '|f|' . $p['pair_key']), 0, 40);
            $this->storeFormula($id, $bookId, (string)$chapter, $p);
            $f++;
        }
        return $f;
    }

    /** Кандидаты приёмов: status = candidate | stage | conflict | accepted | all. */
    public function candidates(string $status = 'candidate', int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $sql = 'SELECT * FROM rita_eng_book_candidate';
        $args = [];
        if ($status !== 'all') { $sql .= ' WHERE status = ?'; $args[] = $status; }
        $sql .= ' ORDER BY book, chapter, id LIMIT ' . $limit;
        return array_map(function (array $r): array {
            $r['cause_chain'] = json_decode((string)$r['cause_chain'], true) ?: [];
            return $r;
        }, $this->mem->rows($sql, $args));
    }

    /** Кандидаты кинематических цепочек: status = candidate | stage | accepted | all. */
    public function kinematics(string $status = 'candidate', int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $sql = 'SELECT * FROM rita_eng_book_kinematic';
        $args = [];
        if ($status !== 'all') { $sql .= ' WHERE status = ?'; $args[] = $status; }
        $sql .= ' ORDER BY book, chapter, id LIMIT ' . $limit;
        return $this->mem->rows($sql, $args);
    }

    /** Кандидаты формул: status = hypothesis | candidate | stage | accepted | all. */
    public function formulas(string $status = 'hypothesis', int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $sql = 'SELECT * FROM rita_eng_book_formula';
        $args = [];
        if ($status !== 'all') { $sql .= ' WHERE status = ?'; $args[] = $status; }
        $sql .= ' ORDER BY book, chapter, id LIMIT ' . $limit;
        return $this->mem->rows($sql, $args);
    }

    /** Сводка: сколько книг, приёмов по статусам, понятий. */
    public function stats(): array
    {
        $by = array_column($this->mem->rows('SELECT status, COUNT(*) AS n FROM rita_eng_book_candidate GROUP BY status'), 'n', 'status');
        return [
            'books' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_eng_book_source'),
            'pairs' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_eng_book_candidate'),
            'kinematics' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_eng_book_kinematic'),
            'formulas' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_eng_book_formula'),
            'subjects' => (int)$this->mem->value('SELECT COUNT(DISTINCT subject) FROM rita_eng_book_candidate'),
            'by_status' => $by,
        ];
    }

    /**
     * Приёмка кандидата: строка rita_repair_topology (приём Орлова) и причинная цепочка rita_causal.
     * asRule = true дополнительно кладёт правило в rita_draw_rule (topic auto) для чертёжной подсказки.
     */
    public function accept(string $id, bool $verified = false, bool $asRule = false): array
    {
        $c = $this->mem->row('SELECT * FROM rita_eng_book_candidate WHERE id = ?', [$id]);
        if (!$c) return ['ok' => false, 'reason' => 'candidate.missing'];
        if (!in_array((string)$c['status'], ['candidate', 'stage'], true)) {
            return ['ok' => false, 'reason' => 'candidate.not_open', 'status' => (string)$c['status']];
        }
        $chain = json_decode((string)$c['cause_chain'], true) ?: [];
        $params = [
            'group' => 'orlov_wrong_to_right',
            'wrong_ru' => (string)$c['wrong_ru'],
            'right_ru' => (string)$c['right_ru'],
            'cause_chain' => $chain,
            'book' => (string)$c['book'],
            'quote' => (string)$c['quote'],
        ];
        $rid = 'book:' . substr(sha1($id), 0, 32);
        $why = (string)$c['wrong_ru'] . ' -> ' . (string)$c['right_ru'];
        $this->mem->exec('REPLACE INTO rita_repair_topology (id, failure_kind, guard_cond, op_code, params_json, why_ru, source) VALUES (?, ?, ?, ?, ?, ?, ?)', [
            $rid, (string)$c['failure_kind'], '', (string)$c['remedy_op'], json_encode($params, JSON_UNESCAPED_UNICODE), $why, (string)$c['book'],
        ]);
        $prev = null;
        $links = 0;
        $learned = RitaLearned::of($this->mem, 'self');
        foreach ($chain as $step) {
            if ($prev !== null) {
                $learned->write('REPLACE INTO rita_causal (cause, effect, n, source) VALUES (?, ?, ?, ?)', [
                    mb_substr($prev, 0, 60), mb_substr((string)$step, 0, 60), 1, (string)$c['book'],
                ]);
                $links++;
            }
            $prev = (string)$step;
        }
        if ($asRule) {
            $did = 'bk-' . substr(sha1($id), 0, 32);
            $this->mem->exec('REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, action, system, standard, sure, verified, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $did, 'eng_book.remedy', 'auto', 'rule', (string)$c['subject'], (string)$c['right_ru'], 'BOTH', (string)$c['book'], 0, $verified ? 1 : 0, '',
            ]);
        }
        $this->mem->exec("UPDATE rita_eng_book_candidate SET status = 'accepted' WHERE id = ?", [$id]);
        return ['ok' => true, 'id' => $id, 'repair' => $rid, 'causal' => $links, 'status' => 'accepted'];
    }

    /**
     * Абзац о механизме → кинематическая цепочка или null: ведущее звено и вид его движения, ведомое звено и его
     * движение, промежуточные пары, понятие механизма, функция и закон. Нет понятия, движения, пары или правила
     * соответствия — не выдумываем: null (честная находка).
     */
    public function extractMechanism(string $text): ?array
    {
        $text = trim((string)preg_replace('/\s+/u', ' ', $text));
        if (!$this->ok($text, $this->mechQuality)) return null;
        $lp = $this->earliest($text, $this->lead);
        $dp = $this->earliest($text, $this->driven);
        if ($lp === null || $dp === null || $dp <= $lp) return null;
        $inText = mb_substr($text, $lp, $dp - $lp);
        $outText = mb_substr($text, $dp);
        $inConcept = $this->matchStem($inText, $this->links) ?? $this->matchStem($text, $this->links);
        $inMotion = $this->matchPhrase($inText, $this->motions) ?? $this->matchPhrase($text, $this->motions);
        $outConcept = $this->matchStem($outText, $this->links) ?? $this->matchStem($text, $this->links);
        $outMotion = $this->matchPhrase($outText, $this->motions) ?? $this->matchPhrase($text, $this->motions);
        if ($inConcept === null || $inMotion === null || $outConcept === null || $outMotion === null) return null;
        $carrier = $this->mechCarrier[$inConcept . '|' . $outConcept] ?? null;
        if ($carrier === null) return null;
        $pairs = [];
        foreach ($this->pairs as $ph => $code) if (mb_stripos($text, $ph) !== false && !in_array($code, $pairs, true)) $pairs[] = $code;
        if ($pairs === []) return null;
        sort($pairs);
        $sig = implode(',', $pairs);
        $law = $this->mechLaw[$sig] ?? ($this->mechLaw['default'] ?? 'law:linkage_kinematics');
        $func = $this->mechFunc[$inMotion . '>' . $outMotion] ?? '';
        if ($func === '') return null;
        return [
            'in_concept' => $inConcept, 'in_motion' => $inMotion,
            'out_concept' => $outConcept, 'out_motion' => $outMotion,
            'pairs' => $sig, 'carrier' => $carrier, 'func_id' => $func, 'law_or_proc' => $law,
            'applicability' => '', 'quote' => $text,
            'pair_key' => mb_substr($carrier . '|' . $inMotion . '>' . $outMotion . '|' . $sig, 0, 200),
        ];
    }

    /** Приёмка кинематической цепочки: носитель в rita_eng_principle и его порты в rita_eng_port. */
    public function acceptMechanism(string $id): array
    {
        $c = $this->mem->row('SELECT * FROM rita_eng_book_kinematic WHERE id = ?', [$id]);
        if (!$c) return ['ok' => false, 'reason' => 'candidate.missing'];
        if (!in_array((string)$c['status'], ['candidate', 'stage'], true)) {
            return ['ok' => false, 'reason' => 'candidate.not_open', 'status' => (string)$c['status']];
        }
        $func = (string)$c['func_id'];
        $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 0) + 1 FROM rita_eng_principle WHERE func_id = ?', [$func]);
        $eff = (float)($this->mechQuality['efficiency'] ?? 0.9);
        $carrier = (string)$c['carrier'];
        $this->mem->exec('REPLACE INTO rita_eng_principle (func_id, n, law_or_proc, carrier_concept, applicability, efficiency_typ, pros_ru, cons_ru, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $func, $n, (string)$c['law_or_proc'], $carrier, (string)$c['applicability'], $eff,
            $this->mechPros[$carrier] ?? '', $this->mechCons[$carrier] ?? '', (string)$c['book'],
        ]);
        $ports = 0;
        foreach ([[(string)$c['in_motion'], 'in'], [(string)$c['out_motion'], 'out']] as [$motion, $dir]) {
            $spec = $this->portMotion[$motion] ?? null;
            if ($spec === null) continue;
            $p = explode(';', $spec);
            if (count($p) < 4) continue;
            $this->mem->exec('REPLACE INTO rita_eng_port (concept, port_name, direction, port_kind, interface, params_csv, source) VALUES (?, ?, ?, ?, ?, ?, ?)', [
                $carrier, $dir . '_' . $p[0], $dir, $p[1], $p[2], $p[3], (string)$c['book'],
            ]);
            $ports++;
        }
        $mount = $this->portMount['mount'] ?? null;
        if ($mount !== null) {
            $p = explode(';', $mount);
            if (count($p) >= 5) {
                $this->mem->exec('REPLACE INTO rita_eng_port (concept, port_name, direction, port_kind, interface, params_csv, source) VALUES (?, ?, ?, ?, ?, ?, ?)', [
                    $carrier, $p[0], $p[1], $p[2], $p[3], $p[4], (string)$c['book'],
                ]);
                $ports++;
            }
        }
        $this->mem->exec("UPDATE rita_eng_book_kinematic SET status = 'accepted' WHERE id = ?", [$id]);
        return ['ok' => true, 'id' => $id, 'func_id' => $func, 'n' => $n, 'carrier' => $carrier, 'ports' => $ports, 'status' => 'accepted'];
    }

    /**
     * Абзац с формулой → кандидат расчётного правила или null. Левая часть (имя величины), правая — выражение;
     * размерность правой части в единице величины сверяет поданный анализатор (check). Не сошлась или нет
     * анализатора — не правило: null (а не тихое прощение). Единица величины и её имя — строки данных.
     */
    public function extractFormula(string $text): ?array
    {
        $raw = trim((string)preg_replace('/\s+/u', ' ', $text));
        if (!$this->ok($raw, $this->formulaQuality)) return null;
        if (mb_strpos($raw, '=') === false) return null;
        $t = $this->normalizeFormula($raw);
        $eq = mb_strpos($t, '=');
        if ($eq === false) return null;
        $lhs = trim(mb_substr($t, 0, $eq));
        $rhs = trim(mb_substr($t, $eq + 1));
        if ($lhs === '' || $rhs === '') return null;
        $var = '';
        if (preg_match_all('/[A-Za-z_]\w*/', $lhs, $m) && $m[0] !== []) $var = (string)end($m[0]);
        if ($var === '') $var = $this->matchStem($lhs, $this->formulaVar) ?? '';
        if ($var === '') return null;
        $op = ''; $lim = ''; $cut = mb_strlen($rhs);
        foreach ($this->limitCue as $cue => $o) {
            $p = mb_stripos($rhs, $cue);
            if ($p !== false && $p < $cut) {
                $cut = $p; $op = $o;
                if (preg_match('/(-?\d+(?:\.\d+)?)/', mb_substr($rhs, $p + mb_strlen($cue)), $mm)) $lim = $mm[1];
            }
        }
        $expr = mb_substr($rhs, 0, $cut);
        foreach ($this->noteCue as $cue => $_) {
            $p = mb_stripos($expr, $cue);
            if ($p !== false && $p > 0) $expr = mb_substr($expr, 0, $p);
        }
        $unit = $this->findUnit($rhs);
        if ($unit === '') $unit = $this->formulaUnit[$var] ?? '';
        $expr = trim($this->stripUnits($expr), " \t\n\r\0\x0B.,;:");
        if ($expr === '' || !preg_match('/[A-Za-z_]/', $expr)) return null;
        $vars = [];
        if (preg_match_all('/[A-Za-z_]\w*/', $expr, $vm)) {
            foreach (array_unique($vm[0]) as $name) if (isset($this->formulaUnit[$name])) $vars[$name] = $this->formulaUnit[$name];
        }
        $dims = ['status' => 'unchecked', 'got' => '', 'want' => '', 'inferred' => ''];
        if ($this->dims !== null && $unit !== '') {
            $res = $this->dims->check($expr, $vars, $unit);
            $dims['status'] = (string)($res['status'] ?? 'unknown');
            $dims['got'] = $this->dimStr($res['got'] ?? null);
            $dims['want'] = $this->dimStr($res['want'] ?? null);
            $inf = [];
            foreach (($res['inferred'] ?? []) as $nm => $d) $inf[] = $nm . ':' . $this->dimStr($d);
            $dims['inferred'] = implode(', ', $inf);
            if ($dims['status'] !== 'ok') return null;
        }
        return [
            'var' => mb_substr($var, 0, 40), 'expr' => mb_substr($expr, 0, 300), 'unit' => mb_substr($unit, 0, 20),
            'limit_op' => $op, 'limit_rhs' => mb_substr($lim, 0, 60),
            'dims_status' => $dims['status'], 'dims_got' => $dims['got'], 'dims_want' => $dims['want'],
            'inferred' => mb_substr($dims['inferred'], 0, 200),
            'status' => $dims['status'] === 'ok' ? 'hypothesis' : 'candidate',
            'quote' => $raw,
            'pair_key' => mb_substr($var . '|' . $expr . '|' . $unit, 0, 200),
        ];
    }

    /** Приёмка формулы: область, величина и строка расчёта rita_design_calc (статус hypothesis, sure = 0). */
    public function acceptFormula(string $id, string $domain = ''): array
    {
        $c = $this->mem->row('SELECT * FROM rita_eng_book_formula WHERE id = ?', [$id]);
        if (!$c) return ['ok' => false, 'reason' => 'candidate.missing'];
        if (!in_array((string)$c['status'], ['hypothesis', 'candidate', 'stage'], true)) {
            return ['ok' => false, 'reason' => 'candidate.not_open', 'status' => (string)$c['status']];
        }
        if ($domain === '') $domain = (string)($this->formulaQuality['domain'] ?? 'book_formulas');
        if ((int)$this->mem->value('SELECT COUNT(*) FROM rita_design_domain WHERE domain = ?', [$domain]) === 0) {
            $this->mem->exec('INSERT INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES (?, ?, ?, ?, ?, ?)', [
                $domain, 'node', (string)($this->formulaQuality['domain_title'] ?? $domain), (string)$c['var'], '', '',
            ]);
        }
        if ((int)$this->mem->value('SELECT COUNT(*) FROM rita_design_var WHERE domain = ? AND var = ?', [$domain, (string)$c['var']]) === 0) {
            $this->mem->exec('INSERT INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [
                $domain, (string)$c['var'], 'calc', (string)$c['var'], (string)$c['unit'], '', '', '',
            ]);
        }
        $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 0) + 1 FROM rita_design_calc WHERE domain = ?', [$domain]);
        $cid = 'bkf-' . substr(sha1($id), 0, 32);
        $why = (string)($this->formulaQuality['why'] ?? '');
        $cond = (string)$c['limit_op'] !== '' ? (string)$c['limit_op'] . (string)$c['limit_rhs'] : '';
        $this->mem->exec('REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $cid, $domain, (string)$c['var'], $n, (string)$c['expr'], '', '', '', $cond, $why, (string)$c['book'], 0, 0,
        ]);
        $this->mem->exec("UPDATE rita_eng_book_formula SET status = 'accepted' WHERE id = ?", [$id]);
        return ['ok' => true, 'id' => $id, 'calc' => $cid, 'domain' => $domain, 'var' => (string)$c['var'], 'n' => $n, 'status' => 'accepted'];
    }

    /** Закрепление по числу независимых книг и сомнение при расхождении приёмов одной темы. */
    public function promote(): void
    {
        $stage = (int)($this->quality['stage_books'] ?? 2);
        foreach ($this->mem->rows('SELECT pair_key, COUNT(DISTINCT book) AS books FROM rita_eng_book_candidate GROUP BY pair_key') as $r) {
            $status = (int)$r['books'] >= $stage ? 'stage' : 'candidate';
            $this->mem->exec("UPDATE rita_eng_book_candidate SET status = ? WHERE pair_key = ? AND status IN ('candidate', 'stage')", [$status, (string)$r['pair_key']]);
        }
        foreach ($this->mem->rows('SELECT pair_key, COUNT(DISTINCT book) AS books FROM rita_eng_book_kinematic GROUP BY pair_key') as $r) {
            $status = (int)$r['books'] >= $stage ? 'stage' : 'candidate';
            $this->mem->exec("UPDATE rita_eng_book_kinematic SET status = ? WHERE pair_key = ? AND status IN ('candidate', 'stage')", [$status, (string)$r['pair_key']]);
        }
        foreach ($this->mem->rows('SELECT pair_key, COUNT(DISTINCT book) AS books FROM rita_eng_book_formula GROUP BY pair_key') as $r) {
            $status = (int)$r['books'] >= $stage ? 'stage' : 'hypothesis';
            $this->mem->exec("UPDATE rita_eng_book_formula SET status = ? WHERE pair_key = ? AND status IN ('hypothesis', 'candidate', 'stage')", [$status, (string)$r['pair_key']]);
        }
        if (($this->quality['doubt_on_conflict'] ?? '1') !== '1') return;
        foreach ($this->mem->rows('SELECT subject, defect, COUNT(DISTINCT remedy_op) AS ops FROM rita_eng_book_candidate GROUP BY subject, defect HAVING ops > 1') as $c) {
            $rows = $this->mem->rows('SELECT book, remedy_op, quote FROM rita_eng_book_candidate WHERE subject = ? AND defect = ? ORDER BY book', [(string)$c['subject'], (string)$c['defect']]);
            $id = 'd:f5:' . substr(sha1((string)$c['subject'] . '|' . (string)$c['defect']), 0, 24);
            $this->mem->exec('REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id, 'contradiction', (string)$c['subject'] . '|' . (string)$c['defect'], json_encode($rows, JSON_UNESCAPED_UNICODE),
                'kept', 'rita_eng_book_candidate', null, 'open', null, 'f5-4-1', date('Y-m-d'), 'Rita/kb/99-eng-books.sql',
            ]);
            $this->mem->exec("UPDATE rita_eng_book_candidate SET status = 'conflict' WHERE subject = ? AND defect = ? AND status IN ('candidate', 'stage')", [(string)$c['subject'], (string)$c['defect']]);
        }
    }

    private function store(string $id, string $bookId, string $chapter, array $pair, string $quote): void
    {
        $this->mem->exec('REPLACE INTO rita_eng_book_candidate (id, book, chapter, page, quote, subject, failure_kind, defect, remedy_op, cause_chain, wrong_ru, right_ru, pair_key, status, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $id, $bookId, $chapter !== '' ? $chapter : null, null, $quote, $pair['subject'], $pair['failure_kind'], $pair['defect'],
            $pair['remedy_op'], json_encode($pair['cause_chain'], JSON_UNESCAPED_UNICODE), $pair['wrong_ru'], $pair['right_ru'],
            $pair['pair_key'], 'candidate', date('c'),
        ]);
    }

    private function clean(string $text): bool
    {
        $len = mb_strlen($text);
        if ($len < (int)($this->quality['min_chars'] ?? 24) || $len > (int)($this->quality['max_chars'] ?? 600)) return false;
        $words = preg_split('/[^\p{L}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return count($words) >= (int)($this->quality['min_words'] ?? 4);
    }

    /** Общая проверка пригодности текста по порогам своей таблицы (формулы и механизмы — свои пороги). */
    private function ok(string $text, array $q): bool
    {
        $len = mb_strlen($text);
        if ($len < (int)($q['min_chars'] ?? 8) || $len > (int)($q['max_chars'] ?? 800)) return false;
        $words = preg_split('/[^\p{L}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return count($words) >= (int)($q['min_words'] ?? 1);
    }

    /** Самое раннее вхождение одного из оборотов (метка — данные). */
    private function earliest(string $text, array $cues): ?int
    {
        $best = null;
        foreach ($cues as $cue => $_) {
            $p = mb_stripos($text, (string)$cue);
            if ($p !== false && ($best === null || $p < $best)) $best = $p;
        }
        return $best;
    }

    /** Приведение текста формулы: десятичная запятая, диапазон «a…b» → середина, знак умножения перед величиной. */
    private function normalizeFormula(string $t): string
    {
        $t = str_replace("\xC2\xA0", ' ', $t);
        $t = str_replace(["\xE2\x80\xA6", "\xE2\x80\x93", "\xE2\x80\x94", "...", ".."], ' ~ ', $t);
        $t = preg_replace('/(\d),(\d)/u', '$1.$2', (string)$t) ?? (string)$t;
        $t = preg_replace('/\(?\s*(-?\d+(?:\.\d+)?)\s*~\s*(-?\d+(?:\.\d+)?)\s*\)?/u', '((($1+$2)/2))', $t) ?? $t;
        $t = str_replace('~', ' ', $t);
        $t = preg_replace('/\)\s*(?=[A-Za-z_(])/u', ')*', $t) ?? $t;
        $t = preg_replace('/(\d)\s*(?=[A-Za-z_(])/u', '$1*', $t) ?? $t;
        return trim($t);
    }

    /** Единица СИ, приписанная значению (стоит за числом, скобкой или запятой; регистр значим). */
    private function findUnit(string $t): string
    {
        $best = '';
        $bestPos = -1;
        foreach ($this->units as $u) {
            if ($u === '') continue;
            $re = '/(?<=[\d\)]|,)\s*(' . preg_quote($u, '/') . ')(?![\p{L}\d])/u';
            if (preg_match($re, $t, $m, PREG_OFFSET_CAPTURE)) {
                $pos = (int)$m[1][1];
                if ($pos > $bestPos) { $bestPos = $pos; $best = $u; }
            }
        }
        return $best;
    }

    /** Убрать из выражения имена единиц, стоящие за числом или скобкой (они уже отражены в единице величины). */
    private function stripUnits(string $t): string
    {
        foreach ($this->units as $u) {
            if ($u === '') continue;
            $q = preg_quote($u, '/');
            $t = preg_replace('/(?<=[\d\)])\s*' . $q . '(?![\p{L}\d])/u', '', $t) ?? $t;
            $t = preg_replace('/,\s*' . $q . '(?![\p{L}\d])/u', '', $t) ?? $t;
        }
        return $t;
    }

    /** Размерность (M1 L2 …) словами для хранения в кандидате. */
    private function dimStr($d): string
    {
        if ($d === null) return '?';
        if ($d === 'any' || $d === []) return '1';
        if (!is_array($d)) return (string)$d;
        $o = [];
        foreach (['M', 'L', 'T', 'K', 'A'] as $b) {
            if (isset($d[$b])) $o[] = $b . (((float)$d[$b]) === (float)(int)$d[$b] ? (string)(int)$d[$b] : (string)$d[$b]);
        }
        return $o === [] ? '1' : implode(' ', $o);
    }

    private function storeFormula(string $id, string $bookId, string $chapter, array $p): void
    {
        $this->mem->exec('REPLACE INTO rita_eng_book_formula (id, book, chapter, quote, var, expr, unit, limit_op, limit_rhs, dims_status, dims_got, dims_want, inferred, status, pair_key, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $id, $bookId, $chapter !== '' ? $chapter : null, $p['quote'], $p['var'], $p['expr'], $p['unit'], $p['limit_op'],
            $p['limit_rhs'], $p['dims_status'], $p['dims_got'], $p['dims_want'], $p['inferred'], $p['status'], $p['pair_key'], date('c'),
        ]);
    }

    /** @return list<string> */
    private function clauses(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?;])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: []), fn(string $s): bool => $s !== ''));
    }

    /** @param array<string,string> $cues */
    private function findCue(array $clauses, array $cues, ?int $skip = null): ?int
    {
        foreach ($clauses as $i => $clause) {
            if ($i === $skip) continue;
            foreach ($cues as $cue => $_) {
                if (preg_match('/(?<!\p{L})' . preg_quote($cue, '/') . '(?!\p{L})/iu', $clause)) return $i;
            }
        }
        return null;
    }

    /** @return array{0:string,1:string}|null */
    private function arrow(string $text): ?array
    {
        foreach (['→', '->'] as $sep) {
            $pos = mb_strpos($text, $sep);
            if ($pos === false) continue;
            $left = trim(mb_substr($text, 0, $pos));
            $right = trim(mb_substr($text, $pos + mb_strlen($sep)));
            if (mb_strlen($left) >= 8 && mb_strlen($right) >= 8) return [$left, $right];
        }
        return null;
    }

    /** @param array<string,string> $cues @return array{0:string,1:string}|null */
    private function splitAtCue(string $clause, array $cues): ?array
    {
        foreach ($cues as $cue => $_) {
            if (preg_match('/(?<!\p{L})' . preg_quote($cue, '/') . '(?!\p{L})/iu', $clause, $m, PREG_OFFSET_CAPTURE)) {
                $pos = (int)$m[0][1];
                $left = trim(mb_substr($clause, 0, $pos));
                $right = trim(mb_substr($clause, $pos));
                if (mb_strlen($left) >= 8 && mb_strlen($right) >= 8) return [$left, $right];
            }
        }
        return null;
    }

    /** @param array<string,string> $map */
    private function matchStem(string $text, array $map): ?string
    {
        foreach ($map as $stem => $value) {
            if (preg_match('/(?<!\p{L})' . preg_quote($stem, '/') . '\p{L}*/iu', $text)) return $value;
        }
        return null;
    }

    /** @param array<string,string> $map */
    private function matchPhrase(string $text, array $map): ?string
    {
        foreach ($map as $phrase => $value) {
            if (mb_stripos($text, $phrase) !== false) return $value;
        }
        return null;
    }

    /** @return list<string> причинная цепочка из части после двоеточия или оборота причины */
    private function cause(string $wrongText): array
    {
        $cause = '';
        $pos = mb_strrpos($wrongText, ':');
        if ($pos !== false) {
            $cause = mb_substr($wrongText, $pos + 1);
        } else {
            foreach ($this->causeCue as $cue) {
                if (preg_match('/(?<!\p{L})' . preg_quote($cue, '/') . '\s+/iu', $wrongText, $m, PREG_OFFSET_CAPTURE)) {
                    $cause = mb_substr($wrongText, (int)$m[0][1]);
                    break;
                }
            }
        }
        $cause = trim($cause, " \t\n\r\0\x0B.,;:");
        if ($cause === '') return [];
        $parts = [$cause];
        foreach ($this->causeSplit as $sep) {
            $next = [];
            foreach ($parts as $p) {
                foreach (explode($sep, $p) as $q) {
                    $q = trim($q, " \t\n\r\0\x0B.,;:");
                    if (mb_strlen($q) >= 3) $next[] = $q;
                }
            }
            $parts = $next;
        }
        return array_values(array_unique($parts));
    }

    private function load(): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($gen === $this->gen) return;
        $this->gen = $gen;
        $this->wrong = $this->right = $this->subjects = $this->defects = $this->remedies = $this->failure = $this->quality = [];
        $this->causeCue = $this->causeSplit = [];
        $this->links = $this->motions = $this->pairs = $this->lead = $this->driven = [];
        $this->mechFunc = $this->mechLaw = $this->mechCarrier = $this->mechPros = $this->mechCons = $this->mechQuality = [];
        $this->portMotion = $this->portMount = $this->limitCue = $this->noteCue = $this->formulaVar = $this->formulaUnit = $this->formulaQuality = [];
        $this->units = [];
        $rows = $this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('eng_book.wrong_cue', 'eng_book.right_cue', 'eng_book.subject', 'eng_book.defect', 'eng_book.remedy', 'eng_book.failure', 'eng_book.cause_cue', 'eng_book.cause_split', 'eng_book.quality', 'eng_book.link', 'eng_book.motion', 'eng_book.pair', 'eng_book.lead_cue', 'eng_book.driven_cue', 'eng_book.mech_func', 'eng_book.mech_law', 'eng_book.mech_carrier', 'eng_book.mech_pros', 'eng_book.mech_cons', 'eng_book.port_motion', 'eng_book.port_mount', 'eng_book.mech_quality', 'eng_book.limit_cue', 'eng_book.note_cue', 'eng_book.formula_var', 'eng_book.formula_unit', 'eng_book.formula_quality') ORDER BY tbl, n");
        foreach ($rows as $r) {
            $k = (string)$r['key_name'];
            $v = (string)$r['dir'];
            switch ((string)$r['tbl']) {
                case 'eng_book.wrong_cue': $this->wrong[$k] = $v; break;
                case 'eng_book.right_cue': $this->right[$k] = $v; break;
                case 'eng_book.subject': $this->subjects[$k] = $v; break;
                case 'eng_book.defect': $this->defects[$k] = $v; break;
                case 'eng_book.remedy': $this->remedies[$k] = $v; break;
                case 'eng_book.failure': $this->failure[$k] = $v; break;
                case 'eng_book.cause_cue': $this->causeCue[] = $k; break;
                case 'eng_book.cause_split': $this->causeSplit[] = $k; break;
                case 'eng_book.quality': $this->quality[$k] = $v; break;
                case 'eng_book.link': $this->links[$k] = $v; break;
                case 'eng_book.motion': $this->motions[$k] = $v; break;
                case 'eng_book.pair': $this->pairs[$k] = $v; break;
                case 'eng_book.lead_cue': $this->lead[$k] = $v; break;
                case 'eng_book.driven_cue': $this->driven[$k] = $v; break;
                case 'eng_book.mech_func': $this->mechFunc[$k] = $v; break;
                case 'eng_book.mech_law': $this->mechLaw[$k] = $v; break;
                case 'eng_book.mech_carrier': $this->mechCarrier[$k] = $v; break;
                case 'eng_book.mech_pros': $this->mechPros[$k] = $v; break;
                case 'eng_book.mech_cons': $this->mechCons[$k] = $v; break;
                case 'eng_book.port_motion': $this->portMotion[$k] = $v; break;
                case 'eng_book.port_mount': $this->portMount[$k] = $v; break;
                case 'eng_book.mech_quality': $this->mechQuality[$k] = $v; break;
                case 'eng_book.limit_cue': $this->limitCue[$k] = $v; break;
                case 'eng_book.note_cue': $this->noteCue[$k] = $v; break;
                case 'eng_book.formula_var': $this->formulaVar[$k] = $v; break;
                case 'eng_book.formula_unit': $this->formulaUnit[$k] = $v; break;
                case 'eng_book.formula_quality': $this->formulaQuality[$k] = $v; break;
            }
        }
        foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'dim.unit' AND version = 1") as $r) $this->units[] = (string)$r['key_name'];
        uksort($this->wrong, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->right, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->subjects, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->defects, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->remedies, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->links, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->motions, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->pairs, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->formulaVar, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->limitCue, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        uksort($this->noteCue, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        usort($this->causeCue, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        usort($this->units, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
    }

    private function schema(): void
    {
        $this->mem->pdo->exec('CREATE TABLE IF NOT EXISTS rita_eng_book_source (id VARCHAR(80) PRIMARY KEY, title VARCHAR(300) NOT NULL, author VARCHAR(200) DEFAULT NULL, sentences INTEGER NOT NULL DEFAULT 0, pairs INTEGER NOT NULL DEFAULT 0, at VARCHAR(30) NOT NULL)');
        $this->mem->pdo->exec('CREATE TABLE IF NOT EXISTS rita_eng_book_candidate (id VARCHAR(60) PRIMARY KEY, book VARCHAR(80) NOT NULL, chapter VARCHAR(120) DEFAULT NULL, page INTEGER DEFAULT NULL, quote TEXT NOT NULL, subject VARCHAR(60) NOT NULL, failure_kind VARCHAR(40) NOT NULL, defect VARCHAR(60) NOT NULL, remedy_op VARCHAR(60) NOT NULL, cause_chain TEXT NOT NULL, wrong_ru TEXT NOT NULL, right_ru TEXT NOT NULL, pair_key VARCHAR(200) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT \'candidate\', at VARCHAR(30) NOT NULL)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_candidate_status ON rita_eng_book_candidate (status)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_candidate_key ON rita_eng_book_candidate (pair_key)');
        $this->mem->pdo->exec('CREATE TABLE IF NOT EXISTS rita_eng_book_kinematic (id VARCHAR(60) PRIMARY KEY, book VARCHAR(80) NOT NULL, chapter VARCHAR(120) DEFAULT NULL, quote TEXT NOT NULL, in_concept VARCHAR(60) NOT NULL, in_motion VARCHAR(30) NOT NULL, out_concept VARCHAR(60) NOT NULL, out_motion VARCHAR(30) NOT NULL, pairs VARCHAR(120) NOT NULL, carrier VARCHAR(60) NOT NULL, func_id VARCHAR(50) NOT NULL, law_or_proc VARCHAR(60) NOT NULL, applicability VARCHAR(200) NOT NULL DEFAULT \'\', pair_key VARCHAR(200) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT \'candidate\', at VARCHAR(30) NOT NULL)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_kinematic_status ON rita_eng_book_kinematic (status)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_kinematic_key ON rita_eng_book_kinematic (pair_key)');
        $this->mem->pdo->exec('CREATE TABLE IF NOT EXISTS rita_eng_book_formula (id VARCHAR(60) PRIMARY KEY, book VARCHAR(80) NOT NULL, chapter VARCHAR(120) DEFAULT NULL, quote TEXT NOT NULL, var VARCHAR(40) NOT NULL, expr VARCHAR(300) NOT NULL, unit VARCHAR(20) NOT NULL, limit_op VARCHAR(4) NOT NULL DEFAULT \'\', limit_rhs VARCHAR(60) NOT NULL DEFAULT \'\', dims_status VARCHAR(16) NOT NULL, dims_got VARCHAR(40) NOT NULL DEFAULT \'\', dims_want VARCHAR(40) NOT NULL DEFAULT \'\', inferred VARCHAR(200) NOT NULL DEFAULT \'\', status VARCHAR(20) NOT NULL DEFAULT \'hypothesis\', pair_key VARCHAR(200) NOT NULL, at VARCHAR(30) NOT NULL)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_formula_status ON rita_eng_book_formula (status)');
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_eng_book_formula_key ON rita_eng_book_formula (pair_key)');
    }
}
