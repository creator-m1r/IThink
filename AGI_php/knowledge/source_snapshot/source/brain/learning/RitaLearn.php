<?php
declare(strict_types=1);

require_once __DIR__ . '/../knowledge/world/RitaLearned.php';

/**
 * Обучение в общении (Rita/docs/24-WORLD-DOMAINS.md, раздел 11): каждое сообщение проходит через картину мира, и всё,
 * чего в ней нет или что с ней спорит, отмечается во временной памяти rita_learn с предложением, куда это разместить:
 *
 *   word         — слова нет в словаре («импасто»): предложение — область разговора и понятия рядом в реплике;
 *   concept      — слово есть в словаре, но понятия в картине мира нет («пейзаж»);
 *   construction — оборот не понят (ход none): само предложение — образец для разбора;
 *   claim        — новое утверждение «X — это Y» (status new) или спорящее с долговременной памятью (status conflict).
 *
 * Долговременная память не меняется: новое достраивает картину мира только после переноса людьми или руководителем.
 */
final class RitaLearn
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word) {}

    /** Сверить реплику с картиной мира и отметить новое. → число отметок */
    public function observe(array $sit, array $facts, string $query, string $text, array $domainPath, string $src, bool $understood = false): int
    {
        if (($facts['scope'] ?? 'in') !== 'in' || ($facts['mood'] ?? null) === 'mood:crisis') return 0;
        $domain = end($domainPath) ?: null;
        $near = array_values(array_unique(array_filter(array_map(fn($n) => is_string($n['concept']) && $this->world->concept($n['concept']) !== null
            ? (string)$this->world->concept($n['concept'])['head'] : null, $sit['nps']))));
        $where = trim(($domain !== null ? 'область ' . substr($domain, 4) : '') . ($near !== [] ? '; рядом: ' . implode(', ', array_slice($near, 0, 4)) : ''), '; ');
        $context = mb_substr(trim($text), 0, 400);
        $n = 0;
        foreach ($sit['unknown'] as $w) { $this->note('word', (string)$w, (string)$w, $context, $where, $domain, 'new', $src); $n++; }
        foreach ($sit['readings'] as $r) {
            $c = $r['concept'] ?? null;
            if (!is_string($c) || !str_starts_with($c, 'lex:') || ($r['pos'] ?? '') !== 'NOUN') continue;   // предметы и явления; служебное и оценки — шум
            $lemma = substr($c, 4);
            if ($this->world->findByName($lemma, []) !== null || mb_strlen($lemma) < 3) continue;
            $this->note('concept', $lemma, $lemma, $context, 'новое понятие; ' . $where, $domain, 'new', $src);
            $n++;
        }
        if (in_array($query, ['none', 'unknown_words'], true) && $sit['words'] > 2 && !$understood) { $this->note('construction', $context, null, $context, $where, $domain, 'new', $src); $n++; }
        return $n;
    }

    /**
     * Рассказанное о понятии: повествовательное предложение («Первый театр в Европе появился в Венеции») запоминается
     * целиком при понятии, о котором оно (первое понятие картины мира в реплике), — как знание со слов собеседника
     * (rita_essence, вид told, источник — разговор). Личное, вопросы, чужие алфавиты и спорящее — не запоминаются.
     * → понятие, при котором запомнено, или null
     */
    public function tell(array $sit, array $facts, string $text, string $src, ?string $about = null): ?string
    {
        if (($facts['scope'] ?? 'in') !== 'in' || ($facts['mood'] ?? null) !== null) return null;
        if ($sit['qmark'] === 'yes' || $sit['qword'] !== null || $sit['words'] < 4) return null;
        $text = trim($text);
        if (preg_match('/[^\p{Cyrillic}\p{N}\s.,;:!?«»"()—–\-%°]/u', $text) || mb_strlen($text) > 300) return null;
        foreach ($about === null ? $sit['nps'] : [] as $n) {
            $c = is_string($n['concept']) ? $n['concept'] : null;
            if ($c === null || str_starts_with($c, 'ptr:') || str_starts_with($c, 'person:')) { if (in_array($c, ['ptr:speaker', 'ptr:addressee'], true)) return null; continue; }
            if ($this->world->concept($c) !== null) { $about = $c; break; }
        }
        if ($about === null) return null;
        if ($this->mem->value("SELECT 1 FROM rita_essence WHERE concept = ? AND kind = 'told' AND note_ru = ?", [$about, $text])) { $this->note('told', $text, $about, $text, 'при понятии ' . $about, null, 'new', $src); return $about; }
        $n = (int)$this->mem->value("SELECT COALESCE(MAX(n), 1000) FROM rita_essence WHERE concept = ? AND n >= 1000", [$about]) + 1;
        RitaLearned::of($this->mem, 'told')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)", [$about, $n, $text, $src]);
        // В очередь пресортировки: рассказанное тоже раскладывается по полкам (RitaSort).
        $this->note('told', $text, $about, $text, 'при понятии ' . $about, null, 'new', $src);
        $this->mem->touch();
        return $about;
    }

    /**
     * Ответ из рассказанного: среди знаний со слов собеседника о понятиях вопроса — то, где больше всего слов вопроса
     * (кроме имени самого понятия и служебных): все такие слова (не больше двух нужных), чтобы не подменять обычные ответы.
     * → «понятие|n» или null
     */
    public function recall(array $sit): ?string
    {
        $stop = ['какой', 'когда', 'почему', 'зачем', 'сколько', 'кто', 'что', 'где', 'куда', 'откуда', 'быть', 'это', 'такой', 'как'];
        $stem = fn($w) => mb_substr(mb_strtolower((string)$w), 0, 4);   // основа: «хранятся» и «храниться» — «хран»
        $q = array_values(array_unique(array_map($stem, array_filter(array_column($sit['readings'], 'lemma'), fn($l) => is_string($l) && mb_strlen($l) > 2 && !in_array($l, $stop, true)))));
        $best = null; $bestHit = 0;
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept']) ? $n['concept'] : null;
            if ($c === null || ($cc = $this->world->concept($c)) === null) continue;
            $own = array_map($stem, array_filter(preg_split('/\s+/u', trim($cc['mods'] . ' ' . $cc['head'])) ?: []));
            foreach ($this->mem->rows("SELECT n, note_ru FROM rita_essence WHERE concept = ? AND kind = 'told'", [$c]) as $r) {
                $words = array_map($stem, preg_split('/[^\p{L}]+/u', (string)$r['note_ru'], -1, PREG_SPLIT_NO_EMPTY) ?: []);
                $content = array_diff($q, $own);
                $hit = count(array_intersect($content, $words));
                // Нужно совпасть всеми словами вопроса, кроме имени понятия, но не меньше чем одним; больше двух — достаточно двух.
                if ($hit >= max(1, min(2, count($content))) && $hit > $bestHit) { $bestHit = $hit; $best = "{$c}|{$r['n']}"; }
            }
        }
        return $best;
    }

    /** Новое утверждение «X — это Y»: спорит ли оно с долговременной памятью. → true — спорит (не записывать в картину мира) */
    public function claim(string $subj, string $genus, string $context, string $src): bool
    {
        $c = $this->world->concept($subj);
        // Противоречие — только с записанной несовместимостью родов (связь disjoint): «кошка — рыба» спорит с
        // «кошка — млекопитающее»; «кошка — хищник» — новая роль, не противоречие.
        $clash = null;
        if ($c !== null && !$this->world->isa($subj, $genus)) {
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'disjoint' AND status = 'kb'") as $d) {
                foreach ([[$d['subj'], $d['obj']], [$d['obj'], $d['subj']]] as [$x, $y]) {
                    if ($this->world->isa($subj, (string)$x) && $this->world->isa($genus, (string)$y)) { $clash = (string)$x; break 2; }
                }
            }
        }
        $conflict = $clash !== null;
        $text = "{$subj} is_a {$genus}";
        $this->note('claim', $text, (string)($c['head'] ?? ''), mb_substr($context, 0, 400),
            $conflict ? "спорит с картиной мира: {$subj} — {$clash}, а {$clash} несовместим с {$genus}" : 'достроить картину мира: новый род или роль', null, $conflict ? 'conflict' : 'new', $src);
        return $conflict;
    }

    /**
     * Обобщение из примеров: у трёх и больше видов одна и та же связь с тем же предметом («барсук, ёж и крот едят
     * червей»), и у них общий узкий род (до сорока видов) — гипотеза о роде («похоже, насекомоядные едят червей»),
     * связь со статусом hypothesis. → утверждение для ответа или null
     */
    public function generalize(string $rel, string $obj, string $src): ?array
    {
        $subs = array_values(array_unique(array_column($this->mem->rows('SELECT subj FROM rita_relation WHERE rel = ? AND obj = ?', [$rel, $obj]), 'subj')));
        $subs = array_values(array_filter($subs, fn($c) => $this->world->concept($c) !== null && !str_starts_with($c, 'new:') || $this->world->concept($c) !== null));
        if (count($subs) < 3) return null;
        // Общий род: пересечение родов всех; из общих — самый узкий (меньше видов), но не слишком общий.
        // Ближайший общий род (по месту в цепочке родов каждого вида), и он узкий: всех потомков не больше тридцати —
        // иначе обобщение пустое («эукариоты едят червей»).
        $common = null; $pos = [];
        foreach ($subs as $c) {
            $anc = array_keys($this->world->ancestors($c));
            foreach ($anc as $i => $a) $pos[$a] = max($pos[$a] ?? 0, $i);
            $common = $common === null ? $anc : array_values(array_intersect($common, $anc));
        }
        if ($common === null || $common === []) return null;
        usort($common, fn($a, $b) => $pos[$a] <=> $pos[$b]);
        // Род узкий (до тридцати потомков), и примеры покрывают не меньше половины его видов: три домашних животных из
        // семи — ещё не правило («кошка питается сеном»), три детёныша из пяти — уже догадка.
        $descOf = function (string $g): array {
            $out = []; $queue = [$g]; $seen = [$g => true];
            while ($queue !== [] && count($out) <= 30) { $cur = array_shift($queue); foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$cur]) as $r) if (!isset($seen[$r['subj']])) { $seen[$r['subj']] = true; $queue[] = (string)$r['subj']; $out[] = (string)$r['subj']; } }
            return $out;
        };
        $g = null;
        foreach ($common as $c) {
            if (in_array($c, $subs, true)) continue;
            $d = $descOf($c);
            if (count($d) > 30) continue;
            if (count(array_intersect($subs, $d)) * 2 < count($d)) break;   // ближайший узкий род, но примеров мало — молчать
            $g = $c; break;
        }
        if ($g === null) return null;
        if ($this->mem->row('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$g, $rel, $obj]) !== null) return null;
        $this->world->learn($g, $rel, $obj, 'hypothesis', $src);
        $this->proof("rel:{$g}|{$rel}|{$obj}", $src, 'learn.generalize', implode(', ', $subs));
        // Число — как было сказано в примерах: «червей» (мн.), «молоко» (ед.).
        $pl = $this->mem->value('SELECT 1 FROM rita_relation WHERE rel = ? AND obj = ? AND qty = 2 LIMIT 1', [$rel, $obj]) !== null;
        return ['genus' => $g, 'subs' => $subs, 'rel' => $rel, 'obj' => $obj, 'pl' => $pl];
    }

    /**
     * Записать понятое из текста (рамки RitaExtract) в живую память с метками: связь — со статусом ($status: given со
     * слов собеседника, self — вычитано самой) и источником; новое слово — лемма-гипотеза с угаданной по окончаниям
     * парадигмой; новое понятие — контейнер new:<лемма>; личное — в rita_personal (в SQL-ветку не уходит). Каждое
     * записанное знание — в rita_learn_proof с цитатой и схемой; пришедшее снова — счётчик seen.
     * → { claims: утверждения для ответа «запомнила», learned: адреса записанного, words: новые леммы }
     */
    public function store(array $frames, string $person, int $turn, string $status, string $src, string $quote, bool $neg = false): array
    {
        $retracted = []; $disputed = [];
        $claims = []; $learned = []; $words = []; $personal = []; $purpose = [];
        $quote = mb_substr(trim($quote), 0, 400);
        $byKey = [];
        foreach ($frames as $f) {
            if ($f['personal'] !== null) {
                $v = $f['obj'] === null ? null : ($f['obj']['kind'] === 'name' ? (string)$f['obj']['head'] : $this->lemmaOf($f['obj']));
                if ($v === null || $v === '') continue;
                $k = mb_substr(trim($f['personal'] . '.' . $f['rel'], '.'), 0, 40);
                $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, $k, $v, $turn]);
                $this->proof("personal:{$person}|{$k}", $src, $f['how'], $quote);
                $personal[$f['personal']][] = [$f['rel'], $v];
                continue;
            }
            $theme = $this->conceptOf($f['theme'], $status, $src, $quote, $learned, $words);
            if ($theme === null) continue;
            $act = $f['act'] !== null ? $this->actionOf((string)$f['act'], $status, $src, $quote, $learned, $f['act_obj'] ?? null) : null;
            [$subj, $rel, $obj] = match ($f['rel']) {
                // Орудие: «соединяет с помощью сварки» — сварку используют, чтобы соединять.
                'instrument' => [$this->conceptOf((array)$f['obj'], $status, $src, $quote, $learned, $words), 'used_for', $act],
                'can' => [$theme, 'can', $act],
                // «Повар жарит рыбу» — рыбу жарят. Действие, где дополнение уже часть имени («ловить мышей»), — не довод.
                'undergoes' => [$theme, 'undergoes', $act !== null && (string)($this->world->concept($act)['tail'] ?? '') === '' ? $act : null],
                'used_for' => $f['how'] === 'extract.purpose' ? [$theme, 'used_for', $act] : [$theme, 'used_for', $f['obj'] === null ? null : (RitaExtract::senseFor($this->mem, $this->world, 'used_for', (string)$f['obj']['head']) ?? $this->conceptOf($f['obj'], $status, $src, $quote, $learned, $words))],
                default => [$theme, $f['rel'], $f['obj'] === null ? null
                    : (RitaExtract::senseFor($this->mem, $this->world, $f['rel'], (string)$f['obj']['head']) ?? $this->conceptOf($f['obj'], $status, $src, $quote, $learned, $words))],
            };
            if ($subj === null || $obj === null || $subj === $obj) continue;
            // Питается живое: «Ворона ест зерно» с «ворона» в род. п. — не «зерно питается вороном».
            $alive = function (string $c): bool {
                if ($this->world->isa($c, 'obj:living')) return true;
                $h = (string)($this->world->concept($c)['head'] ?? '');
                return (int)($this->word->lemma($h)['anim'] ?? (($this->mem->row('SELECT anim FROM rita_lex WHERE lemma = ? LIMIT 1', [$h]) ?? [])['anim'] ?? 0)) === 1;
            };
            if ($rel === 'eats' && !$alive($subj) && $alive($obj)) [$subj, $obj] = [$obj, $subj];
            $addr = "rel:{$subj}|{$rel}|{$obj}";
            $had = $this->mem->row('SELECT status FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$subj, $rel, $obj]);
            // Отрицание («детёныши не питаются молоком»): не учить; догадку или сказанное в разговоре — снять, знание
            // картины мира — оставить и записать спор в очередь нового.
            if ($neg) {
                if ($had !== null && in_array((string)$had['status'], ['hypothesis', 'given', 'self'], true)) {
                    RitaLearned::of($this->mem, 'hypothesis')->write("DELETE FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status <> 'kb'", [$subj, $rel, $obj]);
                    $this->mem->touch();
                    $retracted[] = [$subj, $rel, $obj];
                } elseif ($had !== null) {
                    $this->note('claim', "{$subj} not {$rel} {$obj}", (string)($this->world->concept($subj)['head'] ?? ''), mb_substr($quote, 0, 400), 'спорит с картиной мира: собеседник отрицает', null, 'conflict', $src);
                    $disputed[] = [$subj, $rel, $obj];
                }
                continue;
            }
            if ($had === null && $rel === 'is_a' && $this->claim($subj, $obj, $quote, $src)) continue;   // спорит с картиной мира — только в очередь
            if ($had === null) {
                // У отсутствующего число — только «одно или несколько» (2): «нет ножек», «нет спинки».
                // «Одно или несколько» (2) — у отсутствующего и у нужного для цели: «нет ножек», «нужны дюбели».
                $this->world->learn($subj, $rel, $obj, $status, $src, $rel === 'lacks' || $rel === 'eats' || $f['how'] === 'extract.purpose' ? (!empty($f['plural']) ? 2 : null) : $f['qty']);
                $learned[] = "rita_relation:{$subj}|{$rel}|{$obj}";
            }
            $this->proof($addr, $src, $f['how'], $quote);
            // Цель с нужным — одним ответом: «Запомнила: чтобы повесить полку, нужны дрель и дюбели».
            if ($f['how'] === 'extract.purpose') { $purpose[$obj][$had !== null ? 'known' : 'new'][] = $subj; if (!empty($f['plural'])) $purpose[$obj]['qty'][$subj] = 2; continue; }
            // Уже знала — в ответе «да, это я знаю», а не «запомнила».
            $k = ($had !== null ? 'known|' : 'new|') . "{$subj}|{$rel}";
            $byKey[$k]['items'][] = $obj;
            $byKey[$k]['qty'][$obj] = $f['qty'] ?? (!empty($f['plural']) ? 2 : null);
        }
        $known = [];
        foreach ($byKey as $key => $g) {
            [$fresh, $key] = explode('|', $key, 2);
            [$subj, $rel] = explode('|', $key, 2);
            $proof = array_map(fn($o) => "rita_relation:{$subj}|{$rel}|{$o}", $g['items']);
            $item = fn(string $kind, array $roles, array $values = []) => ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $fresh === 'known' ? 'known' : ($status === 'self' ? 'given' : $status), 'proof' => $proof, 'fresh' => $fresh];
            $acts = array_values(array_filter($g['items'], fn($o) => ($this->world->concept($o)['class'] ?? '') === 'action'));
            $claims[] = match ($rel) {
                'has_part' => $item('has_part', ['theme' => $subj, 'items' => $g['items']], ['qty' => array_filter($g['qty'])]),
                'lacks' => $item('learned_lacks', ['theme' => $subj, 'items' => $g['items']], ['qty' => array_filter($g['qty'])]),
                'made_of' => $item('made_of', ['theme' => $subj, 'items' => $g['items']]),
                'used_for' => count($acts) === count($g['items']) ? $item('used_for', ['theme' => $subj, 'items' => $g['items']]) : $item('learned_for', ['theme' => $subj, 'items' => $g['items']]),
                'can' => $item('can', ['theme' => $subj, 'items' => $g['items']]),
                'is_a' => $item('learned_isa', ['theme' => $subj, 'genus' => $g['items'][0]]),
                'works_as' => $item('learned_works', ['theme' => $subj, 'role' => $g['items'][0]]),
                'lives_in' => $item('learned_lives', ['theme' => $subj, 'place' => $g['items'][0]]),
                'eats' => $item('learned_eats', ['theme' => $subj, 'items' => $g['items']], ['qty' => array_filter($g['qty'])]),
                'undergoes' => $item('learned_undergoes', ['theme' => $subj], ['verb' => (string)($this->world->concept($g['items'][0])['head'] ?? ''), 'count' => [max(array_map('intval', array_filter($g['qty'])) ?: [1])]]),
                default => null,
            };
        }
        $claims = array_values(array_filter($claims));
        foreach ($claims as $i => $c) if (($c['fresh'] ?? 'new') === 'known') { unset($c['fresh']); $known[] = $c; unset($claims[$i]); }
        $claims = array_values(array_map(function ($c) { unset($c['fresh']); return $c; }, $claims));
        foreach ($purpose as $act => $g) {
            $items = array_merge($g['new'] ?? [], $g['known'] ?? []);
            $g1 = $this->word->lemma((string)($this->world->concept($items[0])['head'] ?? ''))['gender'] ?? 'm';
            $need = count($items) > 1 ? 'нужны' : (['f' => 'нужна', 'n' => 'нужно'][$g1] ?? 'нужен');
            $need = count($items) === 1 && isset($g['qty'][$items[0]]) ? 'нужны' : $need;
            $c = ['kind' => 'learned_need', 'roles' => ['goal' => $act, 'items' => $items], 'values' => ['need' => $need, 'qty' => $g['qty'] ?? []], 'status' => ($g['new'] ?? []) === [] ? 'known' : $status,
                'proof' => array_map(fn($i) => "rita_relation:{$i}|used_for|{$act}", $items)];
            if (($g['new'] ?? []) === []) $known[] = $c; else $claims[] = $c;
        }
        foreach ($personal as $who => $facts) {
            // «брат — Олег, сварщик, завод»: о каждом близком — одной строкой из того, что сказано.
            $order = ['name' => 0, 'is' => 1, 'works_as' => 2, 'lives_in' => 3, 'place' => 4];
            usort($facts, fn($a, $b) => ($order[$a[0]] ?? 9) <=> ($order[$b[0]] ?? 9));
            $vals = array_values(array_unique(array_column($facts, 1)));
            $claims[] = ['kind' => 'learned_personal', 'roles' => [], 'values' => ['facts' => ($who === '' ? '' : $who . ' — ') . implode(', ', $vals)], 'status' => 'given', 'proof' => ["rita_personal:{$person}"]];
        }
        if ($learned !== []) $this->mem->touch();
        return ['claims' => $claims, 'known' => $known, 'learned' => $learned, 'words' => $words, 'retracted' => $retracted, 'disputed' => $disputed];
    }

    /**
     * Порядок действий (Rita/docs/28-THINKING-ROLES.md, раздел 2.3): «Чтобы повесить полку, сначала размечают стену,
     * потом сверлят отверстия, затем вставляют дюбели и вешают полку» — шаги при действии цели (rita_essence вида step,
     * по порядку; новый рассказ заменяет прежний). Шаг — словами человека, в нём должен быть глагол.
     * → {act, steps: list<string>} или null — это не рассказ о шагах
     */
    public function steps(array $sit, string $text, string $status, string $src): ?array
    {
        $low = mb_strtolower(trim($text));
        if (!preg_match('/(^|\s)чтобы\s/u', $low) || $sit['qmark'] === 'yes') return null;
        $verb = null;
        foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $verb = (string)$v['lemma']; break; }
        if ($verb === null) return null;
        $after = mb_substr($low, mb_strpos($low, 'чтобы'));
        $comma = mb_strpos($after, ',');
        if ($comma === false) return null;
        $rest = rtrim(mb_substr($after, $comma + 1), " .!;");
        $markers = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'steps.markers' AND version = 1"), 'key_name');
        usort($markers, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $marked = false;
        foreach ($markers as $m) {
            $rest = (string)preg_replace('/(^|[\s,])' . preg_quote($m, '/') . '(?=[\s,])/u', '$1|', $rest, -1, $c);
            if ($c > 0) $marked = true;
        }
        // Шаги — по меткам, запятым и «и» перед глаголом.
        $parts = preg_split('/\s*[|,;]\s*/u', $rest, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $isVerb = function (string $w): bool { foreach ($this->word->analyze($w) as $a) if ($a['pos'] === 'VERB' && $a['gram'] !== 'inf') return true; return false; };
        $steps = [];
        foreach ($parts as $p) {
            foreach (preg_split('/\s+и\s+(?=\S+)/u', trim($p)) ?: [] as $q) {
                $q = trim($q, " \t—-");
                if ($q === '') continue;
                $first = explode(' ', $q)[0];
                if ($isVerb($first) || $steps === []) $steps[] = $q; else $steps[count($steps) - 1] .= ' и ' . $q;
            }
        }
        $steps = array_values(array_filter($steps, fn($s) => array_filter(explode(' ', $s), $isVerb) !== []));
        if (count($steps) < 2 || (!$marked && count($steps) < 3)) return null;
        $obj = null;
        foreach ($sit['nps'] as $n) if ($n['prep'] === null && in_array('acc', (array)$n['cases'], true)) { $obj = $n; break; }
        $learned = [];
        $act = $this->actionOf($verb, $status, $src, $text, $learned, $obj);
        RitaLearned::of($this->mem, 'told')->write("DELETE FROM rita_essence WHERE concept = ? AND kind = 'step'", [$act]);
        foreach ($steps as $i => $s) {
            RitaLearned::of($this->mem, 'told')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'step', 'step', '', ?, ?)", [$act, 3001 + $i, $s, $src]);
            $this->proof("step:{$act}|" . ($i + 1), $src, 'extract.steps', $text);
        }
        $this->mem->touch();
        return ['act' => $act, 'verb' => $verb, 'obj' => $obj, 'steps' => $steps, 'learned' => array_merge($learned, ["rita_essence:{$act}#step"])];
    }

    /** Шаги словами: «сначала …, потом …, и наконец …». */
    public static function stepsText(array $steps): string
    {
        $n = count($steps);
        $out = [];
        foreach ($steps as $i => $s) $out[] = ($i === 0 ? 'сначала ' : ($i === $n - 1 ? 'и наконец ' : 'потом ')) . $s;
        return $n === 2 ? 'сначала ' . $steps[0] . ', потом ' . $steps[1] : implode(', ', array_slice($out, 0, -1)) . ' ' . end($out);
    }

    /** Лемма группы для личной памяти: понятие — его главное слово, незнакомое — угаданная лемма. */
    private function lemmaOf(array $np): string
    {
        if ($np['kind'] === 'unknown') return (string)($this->word->guessLemma((string)$np['head'], (array)$np['cases'])['lemma'] ?? $np['head']);
        $c = is_string($np['concept'] ?? null) ? $this->world->concept((string)$np['concept']) : null;
        return (string)($c['head'] ?? $np['head']);
    }

    /**
     * Понятие группы: известное — как есть (с признаками — точное имя, если есть: «небесное тело»); слово словаря без
     * понятия — новый контейнер new:<лемма>; незнакомое слово — лемма по окончаниям (RitaWord::guessLemma), гипотеза.
     * Указатели и имена — не понятия мира (null).
     */
    private function conceptOf(array $np, string $status, string $src, string $quote, array &$learned, array &$words): ?string
    {
        $c = is_string($np['concept'] ?? null) ? (string)$np['concept'] : null;
        if ($np['kind'] === 'name' || ($c !== null && preg_match('/^(ptr|person|self):/', $c))) return null;
        if ($c !== null && !str_starts_with($c, 'lex:') && $this->world->concept($c) !== null) {
            // Значение, выбранное связыванием («жарит рыбу» — рыба-еда), не подменяется первым по имени; точнее — только
            // понятие с признаками группы.
            $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $np['mods'] ?? [])));
            return $mods !== [] ? ($this->world->findByName((string)$np['head'], $mods) ?? $c) : $c;
        }
        if ($np['kind'] === 'unknown') {
            $g = $this->word->guessLemma((string)$np['head'], (array)$np['cases']);
            if ($g === null) return null;
            $lemma = $g['lemma'];
            if ($this->word->lemma($lemma) === null) {
                $this->word->learnLemma($lemma, 'NOUN', $g['paradigm'], $g['gender'], 0, 'hypothesis', 'guess:' . (isset($g['like']) ? 'like:' . $g['like'] : $g['paradigm']));
                $learned[] = "rita_lemma_cand:{$lemma}";
                $words[] = $lemma;
                $this->proof("lemma:{$lemma}", $src, 'word.guess:' . $np['head'] . '→' . $g['gram'], $quote);
            }
            $c = 'lex:' . $lemma;
        }
        if ($c === null || !str_starts_with($c, 'lex:')) return null;
        $lemma = substr($c, 4);
        $known = $this->world->findByName($lemma, []);
        if ($known !== null) return $known;
        $row = $this->word->lemma($lemma);
        $class = match ($row['pos'] ?? 'NOUN') { 'ADJ' => 'property', 'VERB' => 'action', default => 'object' };
        $id = 'new:' . $lemma;
        if ($this->world->concept($id) === null) {
            $this->world->newConcept($id, $class, $lemma, '', $row['gender'] ?? null, $status, $src);
            $this->word->learnSense($lemma, $id, $class, $status, $src);
            $learned[] = "rita_concept:{$id}";
            $this->proof("concept:{$id}", $src, 'extract.concept', $quote);
        }
        return $id;
    }

    /**
     * Действие по глаголу: понятие картины мира с этим главным словом (и видом: «сварить» — «варить») или новое
     * new:<глагол>; с дополнением цели («повесить полку») — действие с этим хвостом, иначе новое new:<глагол>_<слово>.
     */
    private function actionOf(string $verb, string $status, string $src, string $quote, array &$learned, ?array $obj = null): string
    {
        if ($obj !== null) {
            if (($a = RitaRoles::goalAction($this->world, $verb, $obj)) !== null && (string)($this->world->concept($a)['tail'] ?? '') !== '') return $a;
            $ol = $this->lemmaOf($obj);
            $id = 'new:' . $verb . '_' . $ol;
            if ($this->world->concept($id) === null) {
                $this->world->newConcept($id, 'action', $verb, '', null, $status, $src, $ol . ':acc_sg');
                $learned[] = "rita_concept:{$id}";
                $this->proof("concept:{$id}", $src, 'extract.action', $quote);
            }
            return $id;
        }
        $acts = $this->world->actionsOfVerb($verb);
        if ($acts !== []) return (string)$acts[0];
        $id = 'new:' . $verb;
        if ($this->world->concept($id) === null) {
            $this->world->newConcept($id, 'action', $verb, '', null, $status, $src);
            $this->word->learnSense($verb, $id, 'action', $status, $src);
            $learned[] = "rita_concept:{$id}";
            $this->proof("concept:{$id}", $src, 'extract.action', $quote);
        }
        return $id;
    }

    /** Метка знания: откуда, по какой схеме, цитата; то же знание из того же источника — счётчик. */
    public function proof(string $addr, string $src, string $how, string $quote): void
    {
        $now = gmdate('Y-m-d H:i:s');
        if ($this->mem->value('SELECT 1 FROM rita_learn_proof WHERE addr = ? AND src = ?', [$addr, $src])) {
            $this->mem->exec('UPDATE rita_learn_proof SET seen = seen + 1, at = ? WHERE addr = ? AND src = ?', [$now, $addr, $src]);
            return;
        }
        $this->mem->exec('INSERT INTO rita_learn_proof (addr, src, how, quote, seen, at) VALUES (?,?,?,?,1,?)', [$addr, $src, mb_substr($how, 0, 80), $quote, $now]);
    }

    /** @var ?array<string, true> слова, с которых предложение без названия понятия бессмысленно (learn.deictic) */
    private ?array $deictic = null;

    /** Начато ли предложение местоимением или указательным словом: «Он нужен…», «Такие объекты…». */
    private function deicticStart(string $text): bool
    {
        $this->deictic ??= array_fill_keys(array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'learn.deictic' AND version = 1"), 'key_name'), true);
        if (!preg_match('/^[^\p{L}]*(\p{L}+)/u', $text, $m)) return false;
        return isset($this->deictic[str_replace('ё', 'е', mb_strtolower($m[1]))]) || isset($this->deictic[mb_strtolower($m[1])]);
    }

    public function note(string $kind, string $text, ?string $lemma, string $context, string $suggest, ?string $domain, string $status, string $src): void
    {
        // Рассказ о понятии, начатый местоимением, не о чем: в самоизученное он не идёт (D-238p).
        if ($kind === 'told' && $this->deicticStart($text)) return;
        $now = gmdate('Y-m-d H:i:s');
        $row = $this->mem->row('SELECT seen FROM rita_learn WHERE kind = ? AND text = ?', [$kind, $text]);
        if ($row !== null) {
            $this->mem->exec('UPDATE rita_learn SET seen = seen + 1, last_at = ?, context = ? WHERE kind = ? AND text = ?', [$now, $context, $kind, $text]);
            return;
        }
        $this->mem->exec('INSERT INTO rita_learn (kind, text, lemma, context, suggest, domain, status, seen, first_at, last_at, source) VALUES (?,?,?,?,?,?,?,1,?,?,?)',
            [$kind, $text, $lemma, $context, $suggest, $domain, $status, $now, $now, $src]);
    }
}
