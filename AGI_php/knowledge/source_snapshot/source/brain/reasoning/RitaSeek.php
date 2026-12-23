<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaHypothesis.php';
require_once dirname(__DIR__) . '/knowledge/rules/RitaDims.php';

/**
 * Поиск решения вместо «не знаю» (Rita/docs/70-SEEK-INSTEAD-OF-UNKNOWN.md, П-70…П-76, D-351r). Свободный контур:
 * найденная страница (Википедия, страница от человека, любой текст с источником) загружается в ДОПОЛНИТЕЛЬНУЮ память
 * поиска (своя база: rs_page, rs_fact, rs_journal), раскладывается на связи по оборотам-данным (rita_order seek.pattern:
 * часть, материал, назначение, род, причина → следствие), каждая связь сопоставляется с картиной мира:
 *   known      — такая связь уже есть в картине мира (страница подтверждает знание);
 *   hypothesis — новой связи нет, жёсткие проверки модуля гипотез пройдены (вариант с источником и цитатой);
 *   rejected   — не прошла проверки (код причины: range, kind_part, contradiction, self …);
 *   unmapped   — в предложении есть оборот, но сущности не найдены в картине мира (no-data: чего не хватает).
 * Общую базу только читает (через RitaHypothesis / RitaHypRead); в постоянную память не пишет ничего.
 * Ход — структура trace (шаги с числами), из неё инструмент делает файл для человека (Markdown и JSON).
 */
final class RitaSeek
{
    private PDO $own;
    private array $patterns = [];
    private array $stops = [];
    private array $deverbal = [];
    private array $near = [];
    private ?array $actHeads = null;
    /** Выбор смысла по странице (П-77) и отглагольное имя → действие (П-80): включаются параметрами для опыта. */
    public array $opt = ['sense' => false, 'deverbal' => true, 'senserel' => false, 'lca' => true, 'sentsense' => false, 'multi' => true];   // выбор смысла по соседям вредит (E-49) — выключен

    public function __construct(private RitaHypothesis $hyp, private RitaHypRead $kb, private RitaTextEntities $reader, string $ownPath = ':memory:')
    {
        foreach ($kb->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'seek.pattern' AND version = 1 ORDER BY n") as $r)
            $this->patterns[] = [(string)$r['key_name'], mb_strtolower((string)$r['dir'])];
        foreach ($kb->rows("SELECT dir FROM rita_order WHERE tbl = 'seek.stop' AND version = 1 ORDER BY n") as $r) $this->stops[] = mb_strtolower((string)$r['dir']);
        foreach ($kb->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'seek.deverbal' AND version = 1 ORDER BY n") as $r) $this->deverbal[] = [(string)$r['key_name'], explode('|', (string)$r['dir'])];
        $this->own = new PDO('sqlite:' . $ownPath);
        $this->own->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->own->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->own->exec('CREATE TABLE IF NOT EXISTS rs_page (id INTEGER PRIMARY KEY, source TEXT, title TEXT, url TEXT, at TEXT, text TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rs_fact (page INTEGER, sentence TEXT, subj TEXT, rel TEXT, obj TEXT, cue TEXT, verdict TEXT, why TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rs_journal (id INTEGER PRIMARY KEY, at TEXT, question TEXT, pages TEXT, facts INTEGER, known INTEGER, hypothesis INTEGER, rejected INTEGER, unmapped INTEGER, answer TEXT)');
    }

    public function own(): PDO { return $this->own; }

    /**
     * Что Рита не знает (П-70): из ответа точного контура — утверждения со статусом unknown: [{subj, rel}] (связь не найдена:
     * no_relation с темой и связью) или [{word}] (слово без понятия: word_known). Пусто — знание было, поиск не нужен.
     */
    public static function unknownOf(array $reply): array
    {
        $out = [];
        foreach ($reply['claims'] ?? [] as $c) {
            if (($c['status'] ?? '') !== 'unknown') continue;
            $th = $c['roles']['theme'] ?? null;
            if (is_string($th) && isset($c['values']['rel'])) $out[] = ['subj' => $th, 'rel' => (string)$c['values']['rel']];
            elseif (is_string($th) && isset($c['kind'])) $out[] = ['subj' => $th, 'rel' => (string)$c['kind']];
            elseif (isset($c['values']['word'])) $out[] = ['word' => (string)$c['values']['word']];
        }
        return $out;
    }

    /**
     * Пример → расчёт (П-73, И-17): формулы «N = F·v» и числа примера «F = 200 Н» из текста. Формула принимается вариантом,
     * только если (1) сходится по размерности с единицами примера (RitaDims) и (2) расчёт по ней воспроизводит число
     * примера (RitaExpression, допуск tol). → [{formula, lhs, rhs, vars, dims, computed, stated, verdict, why}]
     */
    public function examples(string $text, float $tol = 0.01): array
    {
        $t = str_replace(['·', '×', '∙', '−', ','], ['*', '*', '*', '-', '.'], $text);
        $vals = []; $forms = [];
        if (preg_match_all('/\b([A-Za-z][A-Za-z0-9_]*)\s*=\s*(-?\d+(?:\.\d+)?)\s*([^\s;:()]*)/u', $t, $m, PREG_SET_ORDER))
            foreach ($m as $x) $vals[$x[1]] = ['v' => (float)$x[2], 'u' => rtrim($x[3], '.')];
        if (preg_match_all('/\b([A-Za-z][A-Za-z0-9_]*)\s*=\s*([A-Za-z0-9_.()*\/^+\- ]*[A-Za-z][A-Za-z0-9_.()*\/^+\- ]*?)(?=\s*(?:[;:]|\.\s|$|\n))/u', $t, $m, PREG_SET_ORDER))
            foreach ($m as $x) if (preg_match('/[A-Za-z]/', $x[2]) && !preg_match('/^\s*-?\d/', $x[2])) $forms[] = [$x[1], trim($x[2])];
        $dims = RitaDims::fromRows($this->kb->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"));
        $out = [];
        foreach ($forms as [$lhs, $rhs]) {
            $names = []; preg_match_all('/[A-Za-z_][A-Za-z0-9_]*/', $rhs, $nm); foreach ($nm[0] as $n) if (!in_array(strtolower($n), ['min', 'max', 'sqrt', 'abs', 'sin', 'cos', 'pi'], true)) $names[] = $n;
            $names = array_values(array_unique($names));
            $r = ['formula' => "$lhs = $rhs", 'lhs' => $lhs, 'rhs' => $rhs, 'vars' => $names, 'stated' => $vals[$lhs]['v'] ?? null, 'computed' => null, 'dims' => null, 'verdict' => 'no-data', 'why' => ''];
            $missing = array_values(array_filter($names, fn($n) => !isset($vals[$n])));
            if ($missing !== [] || !isset($vals[$lhs])) { $r['why'] = 'missing:' . implode(',', $missing ?: [$lhs]); $out[] = $r; continue; }
            $units = []; foreach ($names as $n) $units[$n] = $vals[$n]['u'];
            $dc = $dims->check($rhs, $units, $vals[$lhs]['u']);
            $r['dims'] = $dc['status'];
            try { $r['computed'] = RitaExpression::evaluate($rhs, array_map(fn($x) => $x['v'], array_intersect_key($vals, array_flip($names)))); }
            catch (Throwable) { $r['why'] = 'eval'; $r['verdict'] = 'no-algorithm'; $out[] = $r; continue; }
            $ok = abs($r['computed'] - $r['stated']) <= $tol * max(1e-9, abs($r['stated']));
            $dimOk = in_array($dc['status'], ['ok', 'unknown', 'no_unit'], true);
            $r['verdict'] = $ok && $dimOk ? 'variant' : 'rejected';
            $r['why'] = $ok ? ($dimOk ? ($dc['status'] === 'ok' ? 'reproduced,dims_ok' : 'reproduced,dims_' . $dc['status']) : 'dims_' . $dc['status']) : 'not_reproduced' . ($dimOk ? '' : ',dims_' . $dc['status']);
            $out[] = $r;
        }
        return $out;
    }

    /** Собственные тексты картины мира о понятии (суть и факты) — первый источник поиска, без сети. → страница или null */
    public function ownTexts(string $concept): ?array
    {
        $notes = array_column($this->kb->rows("SELECT note_ru, source FROM rita_essence WHERE concept = ? AND note_ru <> '' ORDER BY n", [$concept]), 'note_ru');
        if ($notes === []) return null;
        return ['source' => 'kb_texts', 'title' => $concept, 'url' => "kb:$concept", 'focus' => $concept,
            'text' => implode(' ', array_map(fn($n) => rtrim((string)$n, '. ') . '.', $notes))];
    }

    public function patterns(): array { return $this->patterns; }

    /** Страница → дополнительная память. $page: {source, title, url, text}. → номер страницы */
    public function ingest(array $page): int
    {
        $this->own->prepare('INSERT INTO rs_page (source, title, url, at, text) VALUES (?,?,?,?,?)')
            ->execute([(string)($page['source'] ?? ''), (string)($page['title'] ?? ''), (string)($page['url'] ?? ''), gmdate('c'), (string)($page['text'] ?? '')]);
        return (int)$this->own->lastInsertId();
    }

    /** Отглагольное имя → действие картины мира: «перекачка» → перекачивать → act:… (правила seek.deverbal). */
    public function deverbal(string $noun): ?string
    {
        $w = $this->reader->world();
        foreach ($this->deverbal as [$end, $verbEnds]) {
            if (!str_ends_with($noun, $end) || mb_strlen($noun) <= mb_strlen($end) + 1) continue;
            $stem = mb_substr($noun, 0, mb_strlen($noun) - mb_strlen($end));
            foreach ($verbEnds as $ve) { $m = $w->verbMeaning($stem . $ve); if (($m['kind'] ?? '') === 'action') return (string)$m['id']; }
            // Глагол другого вида («сравнение» → сравнивать, «изготовление» → изготавливать): основа ≥ 5 букв — начало
            // имени ровно одного действия картины мира.
            if (mb_strlen($stem) >= 5) {
                $this->actHeads ??= array_column($this->kb->rows("SELECT id, head FROM rita_concept WHERE id LIKE 'act:%' AND (tail IS NULL OR tail = '') AND (mods IS NULL OR mods = '')"), 'head', 'id');
                $hit = array_keys(array_filter($this->actHeads, fn($h) => str_starts_with((string)$h, $stem)));
                if (count($hit) === 1) return (string)$hit[0];
            }
        }
        return null;
    }

    /** Соседи понятия на два шага в картине мира (только чтение) — для выбора смысла по странице. */
    private function near(string $c): array
    {
        if (isset($this->near[$c])) return $this->near[$c];
        $g = $this->kb->graph(); $one = [];
        foreach ([$g['out'][$c] ?? [], $g['in'][$c] ?? []] as $rels) foreach ($rels as $ys) foreach ($ys as $y) $one[$y] = true;
        $two = $one;
        if (count($one) < 300) foreach (array_keys($one) as $z) foreach ([$g['out'][$z] ?? [], $g['in'][$z] ?? []] as $rels) foreach ($rels as $ys) { if (count($ys) > 200) continue; foreach ($ys as $y) $two[$y] = true; }
        return $this->near[$c] = $two;
    }

    /**
     * Смысл многозначного имени по странице (П-77): из смыслов имени — тот, у которого больше всего соседей среди понятий
     * страницы (и слов страницы), равенство — выбор разборщика. → понятие
     */
    private function sense(array $e, array $page): ?string
    {
        $id = $e['id'] ?? null;
        $cands = array_values(array_unique(array_merge($e['kinds'] ?? [], $this->reader->world()->findAllByName((string)($e['head'] ?? ''), array_values((array)($e['mods'] ?? []))))));
        if (count($cands) < 2) return is_string($id) ? $id : ($cands[0] ?? null);
        $best = is_string($id) && !str_starts_with($id, 'kinds:') ? $id : null; $bs = $best === null ? -1 : $this->score($best, $page);
        foreach ($cands as $c) { $sc = $this->score($c, $page); if ($sc > $bs) { $best = $c; $bs = $sc; } }
        return $best;
    }

    /**
     * Смысл значения по виду связи (П-82): профиль связи — как часто каждый род (до 4 шагов вверх) встречается среди значений
     * этой связи в картине мира; из смыслов имени — тот, чьи роды набирают больше (материал для made_of, деталь для
     * has_part). Равенство или нет смыслов — выбор разборщика. → понятие
     */
    public function senseByRel(array $e, string $rel): ?string
    {
        $id = $e['id'] ?? null;
        $cands = array_values(array_unique(array_filter(array_merge($e['kinds'] ?? [], $this->reader->world()->findAllByName((string)($e['head'] ?? ''), array_values((array)($e['mods'] ?? [])))), fn($c) => preg_match('/^(obj|act|prop):/', (string)$c))));
        if (is_string($id) && preg_match('/^(obj|act|prop):/', $id) && !in_array($id, $cands, true)) $cands[] = $id;
        if (count($cands) < 2) return $cands[0] ?? $id;
        $prof = $this->profile($rel);
        $best = null; $bs = 0.0;
        foreach ($cands as $c) {
            $sc = ($prof['self'][$c] ?? 0) * 2.0;
            foreach ($this->up($c) as $a => $d) $sc += ($prof['anc'][$a] ?? 0) / (1 + $d);
            if ($sc > $bs || ($sc === $bs && $c === $id)) { $best = $c; $bs = $sc; }
        }
        return $bs > 0 ? $best : $id;
    }

    /** Общий ближайший род видов (есть у всех, ближе всего в сумме шагов). → понятие или null */
    public function commonGenus(array $kinds): ?string
    {
        $kinds = array_values(array_filter($kinds, 'is_string'));
        if ($kinds === []) return null;
        $common = null;
        foreach ($kinds as $k) { $u = $this->up($k); $common = $common === null ? $u : array_intersect_key($common, $u); foreach ($common as $a => $d) $common[$a] += $u[$a] ?? 0; }
        if (!$common) return null;
        asort($common);
        $g = (string)array_key_first($common);
        return in_array($g, ['obj:thing', 'obj:object', 'obj:notion'], true) ? null : $g;
    }

    /**
     * Смысл по признакам самого предложения (П-84): из понятий с тем же главным словом — то, чьи признаки (mods) совпадают
     * с определениями слова в предложении (+2 за признак: «стихотворная стопа»), и чья суть содержит слова предложения
     * (+1 за слово: «сосуд для питья»). Берётся, только если очков строго больше, чем у выбора разборщика. → понятие
     */
    public function senseBySentence(array $e, string $sentence): ?string
    {
        $id = $e['id'] ?? null;
        $head = (string)($e['head'] ?? '');
        if ($head === '') return $id;
        $st = fn(string $w) => mb_substr(mb_strtolower($w), 0, 5);
        $mods = array_map($st, array_values((array)($e['mods'] ?? [])));
        preg_match_all('/\p{Cyrillic}{4,}/u', mb_strtolower($sentence), $m);
        $words = array_values(array_diff(array_unique(array_map($st, $m[0])), [$st($head)]));
        $cands = $this->kb->rows("SELECT id, mods FROM rita_concept WHERE head = ? AND (tail IS NULL OR tail = '') AND (id LIKE 'obj:%' OR id LIKE 'act:%')", [$head]);
        if (count($cands) < 2) return $id;
        $score = function (string $c, string $cm) use ($mods, $words, $st): int {
            $s = 0;
            foreach (array_filter(preg_split('/[\s,]+/u', mb_strtolower($cm)) ?: []) as $x) if (in_array($st($x), $mods, true)) $s += 2;
            $text = mb_strtolower(implode(' ', array_column($this->kb->rows('SELECT note_ru FROM rita_essence WHERE concept = ?', [$c]), 'note_ru')));
            foreach ($words as $w) if ($w !== '' && str_contains($text, $w)) $s++;
            return $s;
        };
        $cur = is_string($id) ? ($score($id, (string)($this->kb->value('SELECT mods FROM rita_concept WHERE id = ?', [$id]) ?? ''))) : -1;
        $best = $id; $bs = $cur;
        foreach ($cands as $c) { $sc = $score((string)$c['id'], (string)$c['mods']); if ($sc > $bs) { $best = (string)$c['id']; $bs = $sc; } }
        return $best;
    }

    private array $prof = [];
    private array $upc = [];

    /** Роды понятия до 4 шагов: [род => расстояние]. */
    private function up(string $c): array
    {
        if (isset($this->upc[$c])) return $this->upc[$c];
        $g = $this->kb->graph(); $out = []; $front = [$c];
        for ($d = 1; $d <= 4 && $front !== []; $d++) { $n = []; foreach ($front as $x) foreach ($g['out'][$x]['is_a'] ?? [] as $p) if (!isset($out[$p])) { $out[$p] = $d; $n[] = $p; } $front = $n; }
        return $this->upc[$c] = $out;
    }

    /** Профиль связи: доли значений (self) и их родов (anc) среди всех значений связи в картине мира. */
    private function profile(string $rel): array
    {
        if (isset($this->prof[$rel])) return $this->prof[$rel];
        $g = $this->kb->graph(); $self = []; $anc = []; $n = 0;
        foreach ($g['in'] as $o => $rels) foreach ($rels[$rel] ?? [] as $_) {
            $n++; $self[$o] = ($self[$o] ?? 0) + 1;
            foreach ($this->up((string)$o) as $a => $_d) $anc[$a] = ($anc[$a] ?? 0) + 1;
        }
        foreach ($self as &$v) $v /= max(1, $n); unset($v);
        foreach ($anc as &$v) $v /= max(1, $n); unset($v);
        return $this->prof[$rel] = ['self' => $self, 'anc' => $anc];
    }

    private function score(string $c, array $page): int
    {
        $n = $this->near($c); $s = 0;
        foreach ($page as $p => $_) if ($p !== $c && isset($n[$p])) $s++;
        return $s;
    }

    /** Первая позиция основы слова (без двух последних букв, не короче трёх) в тексте начиная с $from; -1 — нет. */
    private static function at(string $text, string $head, int $from): int
    {
        $h = mb_strtolower($head);
        $stem = mb_strlen($h) > 4 ? mb_substr($h, 0, mb_strlen($h) - 2) : $h;
        $p = mb_strpos($text, $stem, $from);
        return $p === false ? -1 : $p;
    }

    /**
     * Разложение страницы на связи: предложение → первый оборот из seek.pattern → сущности слева (подлежащее) и справа
     * (значения); обратный оборот (~) меняет стороны. Сущности — RitaTextEntities (картина мира). $focus — понятие
     * страницы: подлежащее по умолчанию, если слева от оборота сущностей нет («У него есть …»).
     * → [{sentence, subj, rel, obj, cue}] и [{sentence, cue, missing}] для несопоставленного
     */
    public function decompose(string $text, ?string $focus = null): array
    {
        $facts = []; $unmapped = [];
        $read = $this->reader->read($text);
        $page = [];
        foreach ($read['sentences'] ?? [] as $s0) foreach ($s0['entities'] ?? [] as $e0) if (is_string($e0['id'] ?? null)) $page[$e0['id']] = true;
        if ($focus !== null) $page[$focus] = true;
        foreach ($read['sentences'] ?? [] as $s) {
            $low = ' ' . mb_strtolower((string)$s['text']) . ' ';
            // Все обороты предложения (E-51): «батарейка — источник тока, предназначенный для …» — род и назначение. Оборот,
            // перекрытый более ранним по порядку seek.pattern, не берётся; правая часть кончается на следующем обороте.
            $hits = [];
            foreach ($this->patterns as [$rel0, $cue0]) {
                $p0 = mb_strpos($low, $cue0);
                if ($p0 === false) continue;
                $e0 = $p0 + mb_strlen($cue0);
                foreach ($hits as [, , $hp, $he]) if ($p0 < $he && $e0 > $hp) continue 2;
                $hits[] = [$rel0, $cue0, $p0, $e0];
                if (!$this->opt['multi']) break;
            }
            if ($hits === []) continue;
            usort($hits, fn($x, $y) => $x[2] <=> $y[2]);
            $sentSubj = null;
            foreach ($hits as $hi => [$rel, $cue, $cp]) {
            $ce = $cp + mb_strlen($cue);
            // Правая сторона кончается на придаточном (seek.stop: «которая», «что» …): «насос — машина, которая перемещает
            // жидкость» — род «машина», не «жидкость»; и на следующем обороте.
            $stop = isset($hits[$hi + 1]) ? $hits[$hi + 1][2] : -1;
            foreach ($this->stops as $w) { $sp = mb_strpos($low, $w, $ce); if ($sp !== false && ($stop < 0 || $sp < $stop)) $stop = $sp; }
            $left = []; $right = []; $pos = 0; $how = []; $blocked = false;
            foreach ($s['entities'] ?? [] as $e) {
                $q = self::at($low, (string)($e['head'] ?? ''), $pos);
                if ($q >= 0) $pos = $q + 1;
                $id = $e['id'] ?? null;
                if ($this->opt['sense'] && $q >= $ce) $id = $this->sense($e, $page) ?? $id;
                if ($this->opt['sentsense'] && $q >= $ce) $id = $this->senseBySentence($e, (string)$s['text']) ?? $id;
                if ($this->opt['senserel'] && $q >= $ce) $id = $this->senseByRel($e, str_ends_with($rel, '~') ? substr($rel, 0, -1) : $rel) ?? $id;
                // Назначение и умение — действия: имя после оборота сначала пробуется как отглагольное («для измерения»).
                if ((!is_string($id) || $id === '' || !str_starts_with((string)$id, 'act:')) && $this->opt['deverbal'] && $q >= $ce && in_array($rel, ['used_for', 'can'], true))
                    $id = $this->deverbal(mb_strtolower((string)($e['head'] ?? ''))) ?? $id;
                if (!is_string($id) || $id === '') { if ($q >= $ce && ($stop < 0 || $q < $stop)) $unmapped[] = ['sentence' => $s['text'], 'cue' => $cue, 'missing' => (string)($e['head'] ?? '')]; continue; }
                // Общее имя видов («прибор» → виды приборов) — их общий род, если он есть; число, указатель — не понятие, но
                // место занимает (род — первое понятие справа, следующее слово не становится родом).
                if ($this->opt['lca'] && is_string($id) && str_starts_with($id, 'kinds:')) $id = $this->commonGenus($e['kinds'] ?? []) ?? $id;
                if (is_string($id) && !preg_match('/^(obj|act|prop):/', $id)) { if ($q >= $ce) { $unmapped[] = ['sentence' => $s['text'], 'cue' => $cue, 'missing' => (string)($e['head'] ?? '')]; if ($right === []) $blocked = true; } continue; }
                $how[$id] = (string)($e['how'] ?? '');
                if ($q >= 0 && $q < $cp) $left[] = $id; elseif ($q >= $ce && ($stop < 0 || $q < $stop)) $right[] = $id;
            }
            foreach ($s['actions'] ?? [] as $a) {
                $id = is_array($a) ? ($a['id'] ?? null) : null;
                $q = is_array($a) ? self::at($low, (string)($a['word'] ?? $a['lemma'] ?? ''), $cp) : -1;
                // Глагол — значение, только если стоит сразу за оборотом (не дальше 25 знаков): «служит для того, чтобы …».
                if (is_string($id) && $q >= $ce && $q - $ce <= 25 && ($stop < 0 || $q < $stop)) $right[] = $id;
            }
            // Подлежащее предложения — для всех его оборотов (причастный оборот относится к нему).
            $subj = $hi === 0 ? ($left[0] ?? $focus) : ($sentSubj ?? $focus);
            if ($hi === 0) $sentSubj = $subj;
            if (str_ends_with($rel, '~')) { $rel = substr($rel, 0, -1); $obj0 = $subj; $subjs = $right; $right = $obj0 !== null ? [$obj0] : []; }
            else $subjs = $subj !== null ? [$subj] : [];
            // Род — одно понятие (голова определения), не перечень.
            if ($rel === 'is_a') $right = $blocked ? [] : array_slice($right, 0, 1);
            if ($subjs === [] || $right === []) { $unmapped[] = ['sentence' => $s['text'], 'cue' => $cue, 'missing' => $subjs === [] ? 'subject' : 'value']; continue; }
            foreach ($subjs as $sb) foreach (array_unique($right) as $o) if ($o !== $sb) $facts[] = ['sentence' => $s['text'], 'subj' => $sb, 'rel' => $rel, 'obj' => $o, 'cue' => $cue, 'how' => $how[$o] ?? 'action'];
            }
        }
        return [$facts, $unmapped];
    }

    /**
     * Сопоставление с картиной мира: каждая связь — known / hypothesis / rejected (через жёсткие проверки модуля гипотез
     * в сеансе $sid: скрытое в сеансе считается неизвестным). → факты с полями verdict, why
     */
    public function compare(int $sid, array $facts): array
    {
        foreach ($facts as &$f) {
            [$state, $cat, $checks] = $this->hyp->check($sid, $f['subj'], $f['rel'], $f['obj'], 'seek', 0.5);
            $f['hint'] = $checks['part_whole_hint'] ?? null;
            $f['verdict'] = $state === 'KNOWN' ? 'known' : ($state === 'REJECTED' ? 'rejected' : 'hypothesis');
            $f['why'] = $state === 'REJECTED' ? implode(',', array_keys(array_filter($checks, fn($c) => !$c))) : $cat;
        }
        unset($f);
        // Противоречие внутри найденного: «A состоит из B» и «B состоит из A» на одной странице — обе стороны под сомнением
        // (выбрать нельзя, отвергаются обе с причиной page_conflict), если одну не подтверждает картина мира.
        $asym = ['has_part', 'part_of', 'made_of', 'made_from', 'is_a'];
        $key = [];
        foreach ($facts as $i => $f) $key["{$f['subj']}|{$f['rel']}|{$f['obj']}"] = $i;
        foreach ($facts as $i => &$f) {
            if (!in_array($f['rel'], $asym, true) || $f['verdict'] === 'known') continue;
            $j = $key["{$f['obj']}|{$f['rel']}|{$f['subj']}"] ?? null;
            // Порядок «часть — целое» решает спор, если может; иначе — обе под сомнением.
            if ($j === null || $facts[$j]['verdict'] === 'known') continue;
            if ($f['hint'] === true && $facts[$j]['hint'] === false) continue;           // эта сторона согласна с порядком
            $f['verdict'] = 'rejected';
            $f['why'] = $f['hint'] === false && $facts[$j]['hint'] === true ? 'page_conflict,part_whole_hint' : 'page_conflict';
        }
        unset($f);
        return $facts;
    }

    /**
     * Полный ход поиска по вопросу: страницы → память поиска → связи → сопоставление → ответ-вариант и ход.
     * $pages: [{source, title, url, text, focus?}]. $sid — сеанс модуля гипотез (в нём скрытое — неизвестно).
     * → {found: bool, answer: [{subj, rel, obj, verdict, source, url, quote}], trace: [шаги], counts}
     */
    public function seek(int $sid, string $question, array $pages, array $want = []): array
    {
        $trace = [['step' => 'state', 'what' => 'no_knowledge', 'question' => $question]];
        $all = []; $un = []; $ids = []; $formulas = [];
        foreach ($pages as $pg) {
            $pid = $this->ingest($pg); $ids[] = $pid;
            [$facts, $unmapped] = $this->decompose((string)$pg['text'], $pg['focus'] ?? null);
            $facts = $this->compare($sid, $facts);
            $ins = $this->own->prepare('INSERT INTO rs_fact (page, sentence, subj, rel, obj, cue, verdict, why) VALUES (?,?,?,?,?,?,?,?)');
            foreach ($facts as &$f) { $f += ['source' => $pg['source'] ?? '', 'title' => $pg['title'] ?? '', 'url' => $pg['url'] ?? '']; $ins->execute([$pid, $f['sentence'], $f['subj'], $f['rel'], $f['obj'], $f['cue'], $f['verdict'], $f['why']]); }
            unset($f);
            $ex = $this->examples((string)$pg['text']);
            foreach ($ex as $e) $formulas[] = $e + ['source' => $pg['source'] ?? '', 'url' => $pg['url'] ?? ''];
            if ($ex !== []) $trace[] = ['step' => 'examples', 'page' => $pid, 'formulas' => array_map(fn($e) => [$e['formula'], $e['verdict'], $e['why'], $e['computed'], $e['stated']], $ex)];
            $trace[] = ['step' => 'read', 'page' => $pid, 'source' => $pg['source'] ?? '', 'title' => $pg['title'] ?? '', 'url' => $pg['url'] ?? '',
                'sentences' => count(RitaTextEntities::sentences((string)$pg['text'])), 'facts' => count($facts), 'unmapped' => count($unmapped)];
            array_push($all, ...$facts); array_push($un, ...array_map(fn($u) => $u + ['url' => $pg['url'] ?? ''], $unmapped));
        }
        $cnt = ['known' => 0, 'hypothesis' => 0, 'rejected' => 0];
        foreach ($all as $f) $cnt[$f['verdict']]++;
        $trace[] = ['step' => 'compare', 'counts' => $cnt, 'rejected' => array_values(array_map(fn($f) => [$f['subj'], $f['rel'], $f['obj'], $f['why']], array_filter($all, fn($f) => $f['verdict'] === 'rejected')))];
        // Имена одной связи (seek.rel_alias): вопрос «из чего делают» — made_from, оборот — made_of.
        if (isset($want['rel'])) foreach ($this->kb->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'seek.rel_alias' AND version = 1") as $al) {
            if (in_array($al['key_name'], $want['rel'], true)) $want['rel'][] = (string)$al['dir'];
            if (in_array($al['dir'], $want['rel'], true)) $want['rel'][] = (string)$al['key_name'];
        }
        $answer = array_values(array_filter($all, fn($f) => $f['verdict'] !== 'rejected' && ($want === [] || (in_array($f['subj'], $want['subj'] ?? [$f['subj']], true) && in_array($f['rel'], $want['rel'] ?? [$f['rel']], true)))));
        $answer = array_map(fn($f) => ['subj' => $f['subj'], 'rel' => $f['rel'], 'obj' => $f['obj'], 'verdict' => $f['verdict'], 'source' => $f['source'], 'title' => $f['title'], 'url' => $f['url'], 'quote' => $f['sentence'], 'cue' => $f['cue']], $answer);
        $trace[] = ['step' => 'answer', 'variants' => count($answer), 'status' => 'hypothesis', 'unmapped' => array_slice($un, 0, 20)];
        $this->own->prepare('INSERT INTO rs_journal (at, question, pages, facts, known, hypothesis, rejected, unmapped, answer) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([gmdate('c'), $question, implode(',', $ids), count($all), $cnt['known'], $cnt['hypothesis'], $cnt['rejected'], count($un), json_encode($answer, JSON_UNESCAPED_UNICODE)]);
        $okF = array_values(array_filter($formulas, fn($f) => $f['verdict'] === 'variant'));
        return ['found' => $answer !== [] || $okF !== [], 'answer' => $answer, 'formulas' => $formulas, 'trace' => $trace, 'counts' => $cnt + ['unmapped' => count($un), 'formulas' => count($okF)], 'facts' => $all];
    }
}
