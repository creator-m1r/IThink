<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaProse.php';

require_once __DIR__ . '/RitaActivation.php';
require_once __DIR__ . '/RitaLearned.php';
require_once __DIR__ . '/../lexicon/RitaWord.php';

/**
 * Граф осознания мира (06-WORLD-GRAPH): контейнеры rita_concept, связи rita_relation со статусом знания, сущность
 * rita_essence. Наследование идёт вниз по is_a только для типов связей с inherit = 1; унаследованное получает статус
 * derived и доказательство — цепочку адресов. Статус вывода — худший из статусов посылок (07-THINKING, раздел 6).
 */
final class RitaWorld
{
    /** Порядок статусов от сильного к слабому. */
    public const STATUS = ['kb' => 0, 'confirmed' => 0, 'known' => 0, 'derived' => 1, 'computed' => 1, 'given' => 2, 'candidate' => 2, 'assumed' => 3, 'hypothesis' => 4, 'unknown' => 5];

    /** @var array<string, array<string, mixed>> */
    private array $concepts = [];
    /** @var array<string, array<string, mixed>> */
    private array $relTypes = [];
    /** @var ?array<string, array<string, mixed>> */
    private ?array $events = null;
    /** @var ?list<string> связи, у которых своё заменяет родовое (rita_order rel.override) */
    private ?array $override = null;
    /** @var ?list<string> связи строения, которые в разговоре наследуются только от ближайшего рода (rita_order rel.near) */
    private ?array $near = null;
    private ?array $aspectPrefixes = null;
    /** @var array<string, list<array<string, mixed>>> событие → строки его причин */
    private array $causeRows = [];
    /** @var ?list<string> общие корни фундамента, чьё строение в разговоре не наследуется (rita_order rel.generic_roots) */
    private ?array $genericRoots = null;
    /** Статусы весов связей (RitaEvidence): адрес → doubtful | rejected. */
    private ?array $evidence = null;
    /** @var ?list<string> глаголы появления (rita_order lineage.verbs) */
    private ?array $originVerbs = null;
    private ?array $verbKin = null;

    public function __construct(private RitaMemory $mem, private RitaTrace $trace)
    {
        // Понятия и виды связей — из общего кэша процесса, пока таблицы не менялись (D-292r): мир создаётся на каждую реплику
        // и в каждом модуле, а перечитывать всю картину мира каждый раз — время, растущее с объёмом данных.
        $key = spl_object_id($mem);
        $stamp = $mem->tableGen('rita_concept') . '|' . $mem->tableGen('rita_rel_type') . '|' . (string)$mem->value('SELECT COUNT(*) FROM rita_concept');
        $hit = self::$shared[$key] ?? null;
        if ($hit !== null && $hit['stamp'] === $stamp && $hit['mem'] === $mem) {
            [$this->concepts, $this->headIdx, $this->nameWords, $this->relTypes] = [$hit['concepts'], $hit['head'], $hit['words'], $hit['rel']];
            return;
        }
        foreach ($mem->rows('SELECT * FROM rita_concept ORDER BY id') as $r) { $this->concepts[$r['id']] = $r; $this->indexConcept((string)$r['id'], $r); }
        foreach ($mem->rows('SELECT * FROM rita_rel_type ORDER BY ord') as $r) $this->relTypes[$r['id']] = $r;
        if (count(self::$shared) > 4) self::$shared = [];
        self::$shared[$key] = ['stamp' => $stamp, 'mem' => $mem, 'concepts' => $this->concepts, 'head' => $this->headIdx, 'words' => $this->nameWords, 'rel' => $this->relTypes];
    }

    public function concept(string $id): ?array { return $this->concepts[$id] ?? null; }

    /**
     * Индекс по главному слову (мышление не зависит от объёма данных): поиск имени — по своему главному слову, а не обходом
     * всей картины мира. Порядок внутри слова — порядок загрузки (по адресу), как у прежнего обхода. Слова имени — для hasHead.
     */
    private array $headIdx = [];
    /** Общий кэш процесса: память → {отметка поколений, понятия, индексы, виды связей, события}. */
    private static array $shared = [];
    private array $nameWords = [];

    private function indexConcept(string $id, array $c): void
    {
        $this->headIdx[(string)$c['head']][$id] = true;
        $this->nameWords[(string)$c['head']] = true;
        foreach (explode(' ', (string)$c['mods']) as $m) if ($m !== '') $this->nameWords[$m] = true;
    }

    /** Понятия с этим главным словом. → [id => строка] */
    private function ofHead(string $head): array
    {
        $out = [];
        foreach (array_keys($this->headIdx[$head] ?? []) as $id) $out[$id] = $this->concepts[$id];
        return $out;
    }

    /** Контейнер по имени-словосочетанию: «небесное тело» → obj:celestial_body (главная лемма и согласуемые слова). */
    public function findByName(string $head, array $mods): ?string
    {
        // Контекст реплики задан (setContext) — значение многозначного имени выбирается по нему.
        if ($this->ctx !== null) return $this->senseInContext($head, $mods);
        $want = implode(' ', $mods);
        foreach ($this->ofHead($head) as $id => $c) {
            if ($c['head'] === $head && (string)$c['mods'] === $want && (string)$c['tail'] === '') { $this->trace->read("rita_concept:{$id}"); return (string)$id; }
        }
        return null;
    }

    /**
     * Понятие по всей фразе (E-98): «микроволновая печь», «Мировой океан», «договор аренды». Слово фразы — само слово
     * и затем возможные леммы (все разборы: «печь» — и глагол, и существительное); имя понятия — признаки, главное слово и хвост
     * (леммы без граммем) — должно совпасть со словами фразы полностью: каждое слово имени — своему слову фразы, лишних
     * слов нет. Несколько понятий — нет ответа (многозначно). → id или null
     * @param list<list<string>> $words
     */
    public function findByPhrase(array $words, ?callable $via = null): ?string
    {
        if (count($words) < 2) return null;
        $heads = array_values(array_unique(array_merge(...$words)));
        // Основа прилагательного по связи (E-100): «генный» — «ген»; запоминается на вызов.
        $base = []; $viaOf = function (string $l) use ($via, &$base): ?string { if ($via === null) return null; $b = $base[$l] ??= ($via($l) ?? ''); return $b === '' ? null : $b; };
        // Сначала полное имя; нет — без хвоста («гласный звук» — понятие «гласный звук речи»); потом — то же, но слово
        // имени-прилагательное равно существительному фразы по основе и наоборот («экспрессия гена» — «генная экспрессия»).
        foreach ([[true, false], [false, false], [true, true], [false, true]] as [$withTail, $bySyn]) {
        if ($bySyn && $via === null) continue;
        if ($bySyn && $withTail) {
            // Главное слово имени может быть основой прилагательного фразы («след углерода» — «углеродный след»).
            foreach ($words as $alts) foreach (array_slice($alts, 1) as $l) if (($b = $viaOf((string)$l)) !== null) $heads[] = $b;
            $heads = array_values(array_unique($heads));
        }
        $found = [];
        foreach ($heads as $h) foreach ($this->ofHead((string)$h) as $id => $c) {
            $name = [(string)$c['head']];
            foreach (preg_split('/\s+/u', trim((string)$c['mods'] . ($withTail ? ' ' . (string)$c['tail'] : ''))) ?: [] as $t) if ($t !== '') $name[] = mb_strtolower(explode(':', $t)[0]);
            if (count($name) !== count($words)) continue;
            $free = $words; $ok = true;
            foreach ($name as $n) {
                $hit = null;
                // Слово имени — лемма: совпадение только словоформой («ребёнка» в признаках «ребёнка | рост») — имя
                // записано неверно (L-164), такое понятие поиском по фразе не берётся. Первый в наборе — само слово.
                foreach ($free as $wi => $alts) {
                    $ls = count($alts) > 1 ? array_slice($alts, 1) : $alts;
                    $ok = in_array(mb_strtolower($n), $ls, true);
                    if (!$ok && $bySyn) {
                        $ok = ($b = $viaOf(mb_strtolower($n))) !== null && in_array($b, $ls, true);
                        if (!$ok) foreach ($ls as $l) if ($viaOf((string)$l) === mb_strtolower($n)) { $ok = true; break; }
                    }
                    if ($ok) { $hit = $wi; break; }
                }
                if ($hit === null) { $ok = false; break; }
                unset($free[$hit]);
            }
            if ($ok) $found[(string)$id] = true;
        }
        if (count($found) > 1) return null;
        if (count($found) === 1) {
            $id = (string)array_key_first($found);
            $this->trace->read("rita_concept:{$id}");
            return $id;
        }
        }
        return null;
    }

    /** Все контейнеры с этим главным словом без уточнений: «сила» → физическая сила, силы человека (многозначность). */
    public function byHead(string $head): array
    {
        $out = [];
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && (string)$c['mods'] === '' && (string)$c['tail'] === '' && $c['class'] === 'object') $out[] = (string)$id;
        return $out;
    }

    /** Входит ли слово в имя какого-либо контейнера — главным словом или уточнением: «отрезок» (времени), «дикий» (животное). */
    public function hasHead(string $lemma): bool
    {
        return isset($this->nameWords[$lemma]);
    }

    /** Первый контейнер-предмет с этим главным словом, с уточнениями или без: «полка» → мебельная полка. */
    public function anyByHead(string $head): ?string
    {
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && $c['class'] === 'object' && (string)$c['tail'] === '') return (string)$id;
        return null;
    }

    /** Все предметы с этим главным словом — с уточнениями и без («мышь» — животное и компьютерная). */
    public function allByHead(string $head): array
    {
        $out = [];
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && $c['class'] === 'object' && (string)$c['tail'] === '') $out[] = (string)$id;
        return $out;
    }

    /** Действия с этим главным словом: «хранить» → act:store (хранить вещи). */
    public function actionsByHead(string $head): array
    {
        $out = [];
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && $c['class'] === 'action') $out[] = (string)$id;
        return $out;
    }

    /**
     * Действия глагола с учётом вида: нет своих — у глагола без приставки совершенного вида («сварить» → «варить»;
     * приставки — rita_order aspect.prefixes).
     */
    public function actionsOfVerb(string $verb): array
    {
        $acts = $this->actionsByHead($verb);
        return $acts !== [] ? $acts : $this->actionsOfBase($verb);
    }

    /**
     * Одно действие в разных глаголах: «летать» и «лететь» — act:fly. Свои действия — сразу, иначе видовая пара
     * (verb.aspect_pair: «лететь» → «летать») и глагол без приставки. → id действия или null.
     *
     * Нужно рассуждению по условиям: посылка и вопрос об одном действии, сказанном другим видом («Все птицы летают.
     * Летит ли воробей?»), должны сходиться по общему ключу, а не по форме слова (L-309m).
     */
    public function verbActionKey(string $verb): ?string
    {
        $acts = $this->actionsOfVerb($verb);
        if ($acts !== []) return (string)$acts[0];
        $this->aspectPairs ??= array_map(fn($x) => [(string)$x['key_name'], (string)$x['dir']], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'verb.aspect_pair' AND version = 1 ORDER BY n"));
        foreach ($this->aspectPairs as [$from, $to]) {
            if (!str_ends_with($verb, $from) || mb_strlen($verb) <= mb_strlen($from) + 2) continue;
            $cand = mb_substr($verb, 0, -mb_strlen($from)) . $to;
            $a = $this->actionsOfVerb($cand);
            if ($a !== []) return (string)$a[0];
        }
        return null;
    }

    /**
     * Что значит глагол в картине мира (Т6, D-291r) — сущность, а не только слово:
     *   action   — действие act:* (понятие или значение слова), в т. ч. от основы без приставки;
     *   relation — глагол связи (rita_extract_rule: «является» — is_a, «состоит из» — has_part);
     *   aux      — вспомогательный (extract.aux: «стать», «начать», «мочь» + инфинитив);
     *   event    — глагол известных событий мира (rita_event: «таять» — у снега, льда…).
     * Не нашлось — видовая пара (verb.aspect_pair: «вычислить» → «вычислять») и возвратная форма без -ся. → {kind, id, via} | null
     */
    private array $verbMeaningCache = [];
    private ?array $aspectPairs = null;
    private ?array $nominalRules = null;

    public function verbMeaning(string $verb, int $depth = 0): ?array
    {
        if (array_key_exists($verb, $this->verbMeaningCache)) return $this->verbMeaningCache[$verb];
        $this->verbMeaningCache[$verb] = null;   // от зацикливания
        $acts = $this->actionsOfVerb($verb);
        $r = null;
        if ($acts !== []) $r = ['kind' => 'action', 'id' => (string)$acts[0], 'via' => $verb];
        elseif (($s = $this->mem->value("SELECT concept FROM rita_sense WHERE lemma = ? AND concept LIKE 'act:%' ORDER BY n LIMIT 1", [$verb])) !== null) $r = ['kind' => 'action', 'id' => (string)$s, 'via' => $verb];
        elseif (($rel = $this->mem->value("SELECT rel FROM rita_extract_rule WHERE head = ? ORDER BY ord LIMIT 1", [$verb])) !== null) $r = ['kind' => 'relation', 'id' => 'rel:' . $rel, 'via' => $verb];
        elseif ($this->mem->value("SELECT 1 FROM rita_order WHERE tbl IN ('extract.aux', 'learn.kind') AND version = 1 AND key_name = ?", [$verb]) !== null) $r = ['kind' => 'aux', 'id' => 'aux:' . $verb, 'via' => $verb];
        // Связка (verb.link): «оказался простым», «кажется трудным», «получилось число» — признак или род подлежащего.
        elseif (($lk = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'verb.link' AND version = 1 AND key_name = ?", [$verb])) !== null) $r = ['kind' => 'relation', 'id' => 'rel:' . $lk, 'via' => $verb, 'link' => true];
        elseif (($n = (int)$this->mem->value('SELECT COUNT(*) FROM rita_event WHERE verb = ?', [$verb])) > 0) $r = ['kind' => 'event', 'id' => 'verb:' . $verb, 'via' => $verb, 'events' => $n];
        if ($r === null && $depth < 2) {
            $cands = [];
            if (preg_match('/(ся|сь)$/u', $verb)) $cands[] = mb_substr($verb, 0, -2);
            $this->aspectPairs ??= array_map(fn($x) => [(string)$x['key_name'], (string)$x['dir']], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'verb.aspect_pair' AND version = 1 ORDER BY n"));
            foreach ($this->aspectPairs as [$from, $to]) if (str_ends_with($verb, $from) && mb_strlen($verb) > mb_strlen($from) + 2) $cands[] = mb_substr($verb, 0, -mb_strlen($from)) . $to;
            $this->aspectPrefixes ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'aspect.prefixes' AND version = 1 ORDER BY n"), 'key_name');
            $pre = [];
            foreach ($this->aspectPrefixes as $p) if (str_starts_with($verb, $p) && mb_strlen($verb) - mb_strlen($p) >= 4) $pre[] = mb_substr($verb, mb_strlen($p));
            foreach ($cands as $c) if (($m = $this->verbMeaning($c, 2)) !== null) { $r = ['via' => $verb] + $m + ['pair' => $c]; $r['via'] = $verb; break; }
            // Без приставки — только действие или событие: приставка меняет смысл связки («остановиться» — не «становиться»);
            // и без цепочки правил подряд («разметить» → «метить» → «метать»).
            if ($r === null) foreach ($pre as $c) if (($m = $this->verbMeaning($c, 2)) !== null && in_array($m['kind'], ['action', 'event'], true) && !isset($m['pair'])) { $r = ['via' => $verb] + $m + ['pair' => $c]; $r['via'] = $verb; break; }
        }
        // Отглагольное понятие (verb.nominal): «вычислить» — вычисление, «открыть» — открытие, «существовать» — существование.
        // — после видовой пары и основы без приставки: «решить» — решать (действие), а не «решение».
        if ($r === null && $depth === 0) {
            $this->nominalRules ??= array_map(fn($x) => [(string)$x['key_name'], explode('|', (string)$x['dir'])], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'verb.nominal' AND version = 1 ORDER BY n"));
            $v = preg_replace('/(ся|сь)$/u', '', $verb);
            foreach ($this->nominalRules as [$from, $tos]) {
                if (!str_ends_with($v, $from) || mb_strlen($v) - mb_strlen($from) < 2) continue;
                foreach ($tos as $to) {
                    $noun = mb_substr($v, 0, -mb_strlen($from)) . $to;
                    $c = $this->findAllByName($noun, [])[0] ?? null;
                    if ($c !== null) { $r = ['kind' => 'process', 'id' => $c, 'via' => $noun]; break 2; }
                }
            }
        }
        return $this->verbMeaningCache[$verb] = $r;
    }

    /** Действия глагола без приставки совершенного вида: «сварить» → действия «варить». */
    public function actionsOfBase(string $verb): array
    {
        $this->aspectPrefixes ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'aspect.prefixes' AND version = 1 ORDER BY n"), 'key_name');
        foreach ($this->aspectPrefixes as $p) if (str_starts_with($verb, $p) && mb_strlen($verb) - mb_strlen($p) >= 3 && ($acts = $this->actionsByHead(mb_substr($verb, mb_strlen($p)))) !== []) return $acts;
        return [];
    }

    /** Контекст реплики для выбора значений: {domain?, concepts?: [id], lemmas?: [слово]}; null — без контекста. */
    private ?array $ctx = null;
    private array $senseCache = [];

    public function setContext(?array $ctx): void { $this->ctx = $ctx; $this->senseCache = []; }

    /**
     * Имя в контексте реплики: одно значение — оно; несколько с теми же признаками — по контексту (senseByContext);
     * голое имя («площадь») при понятиях с признаками («городская площадь») — понятие с признаком берётся, только
     * если контекст говорит за него явно (на два очка больше), иначе — голое, как прежде.
     */
    private function senseInContext(string $head, array $mods): ?string
    {
        $key = $head . '|' . implode(' ', $mods);
        if (array_key_exists($key, $this->senseCache)) return $this->senseCache[$key];
        $exact = $this->findAllByName($head, $mods);
        $pick = count($exact) > 1 ? $this->senseByContext($head, $mods, $this->ctx) : ($exact[0] ?? null);
        if ($mods === []) {
            $others = [];
            // Вид голого понятия («бильярдный стол» — стол) не отнимает у него имя: голое слово называет род.
            foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && (string)$c['mods'] !== '' && (string)$c['tail'] === '' && ($pick === null || !$this->isa((string)$id, $pick))) $others[] = (string)$id;
            // Только по области знаний: понятие с признаком лежит в ветви разговора, а голое — нет («площадь» в
            // разговоре о городе). Соседи и слова не в счёт: «уголь — это топливо?» — голое «топливо», не «ископаемое».
            if ($others !== [] && (string)($this->ctx['domain'] ?? '') !== '') {
                $domOnly = ['domain' => $this->ctx['domain']];
                $scores = $this->senseScores(array_merge($pick !== null ? [$pick] : [], $others), $domOnly);
                $base = $pick !== null ? $scores[$pick] : 0;
                arsort($scores);
                $top = array_key_first($scores);
                if ($top !== $pick && $scores[$top] >= 10 && $base < 10) $pick = $top;
            }
        }
        if ($pick !== null) $this->trace->read("rita_concept:{$pick}");
        return $this->senseCache[$key] = $pick;
    }

    /**
     * Виды главного слова (Т6, контейнер имени, 55-CONTAINERS): понятия, чьё имя — это слово с признаками или дополнением
     * («геометрическая точка», «точка перегиба»), когда самого голого понятия нет. Порядок — по укоренённости (числу связей).
     * → [id]
     */
    public function kindsByHead(string $head): array
    {
        $out = [];
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && ((string)$c['mods'] !== '' || (string)$c['tail'] !== '') && in_array($c['class'], ['object', 'process'], true)) $out[] = (string)$id;
        if (count($out) < 2) return $out;
        $deg = [];
        foreach ($out as $id) $deg[$id] = (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? OR obj = ?', [$id, $id]);
        usort($out, fn($a, $b) => [$deg[$b], $a] <=> [$deg[$a], $b]);
        return $out;
    }

    /** Все понятия с таким именем (у многозначного — несколько: «площадь» — в геометрии и в городе). */
    public function findAllByName(string $head, array $mods): array
    {
        $want = implode(' ', $mods);
        $out = [];
        foreach ($this->ofHead($head) as $id => $c) if ($c['head'] === $head && (string)$c['mods'] === $want && (string)$c['tail'] === '') $out[] = (string)$id;
        return $out;
    }

    /**
     * Значение многозначного имени по контексту (Rita/docs/26-ALICE-PROPOSALS.md): у каждого понятия-кандидата
     * считается совпадение с контекстом —
     *   область: кандидат в той же ветви дерева областей, что тема (+3), в той же сфере (+1);
     *   соседи: понятие текста — род кандидата или связано с ним любой связью (+2), в одной области с ним (+1);
     *   суть: слова текста (по основе из четырёх букв) в сути и рассказах кандидата (+1 за слово).
     * Равенство — первое по порядку (как прежде findByName). $ctx = {domain?, concepts?: [id], lemmas?: [слово]}.
     * → адрес понятия или null
     */
    private ?RitaActivation $activation = null;

    public function senseByContext(string $head, array $mods, array $ctx): ?string
    {
        $all = $this->findAllByName($head, $mods);
        if (count($all) < 2) return $all[0] ?? null;
        $scores = $this->senseScores($all, $ctx);
        $top = max($scores);
        $tied = array_values(array_filter($all, fn($c) => $scores[$c] === $top));
        if (count($tied) === 1) return $tied[0];
        // Равенство очков — по активации сущности (ACT-R: укоренённость + растекание от контекста), а не по порядку загрузки
        // (D-281r, L-10).
        $this->activation ??= new RitaActivation($this->mem);
        return $this->activation->best($tied, (array)($ctx['concepts'] ?? []));
    }

    /**
     * Т5 (Rita/docs/57-ENTITY-TRANSFORMER.md, D-291r): очки смысла — одна формула Σ w_f · f по признакам (senseFeatures) с
     * весами из данных `sense.weight` (обучение — `php Rita/tools/sense-train.php`). Начальные веса — прежние правила
     * (область 1, зависимость 1, соседи 1…), внимание к понятиям реплики (attn) и активация (act) — 0, пока не выучены.
     * Строгий режим: кандидаты — только смыслы, допустимые правилами (имя, признаки), формула лишь выбирает из них.
     * → [id => очки]
     */
    private ?array $senseW = null;
    private ?RitaVector $senseVec = null;

    public function senseWeights(): array
    {
        if ($this->senseW !== null) return $this->senseW;
        $w = ['dom' => 1.0, 'unit' => 1.0, 'dep' => 1.0, 'nbr' => 1.0, 'nbrdom' => 1.0, 'stem' => 1.0, 'attn' => 0.0, 'act' => 0.0];
        try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'sense.weight' AND version = 1") as $r) $w[(string)$r['key_name']] = (float)$r['dir']; }
        catch (Throwable) {}
        return $this->senseW = $w;
    }

    public function setSenseWeights(array $w): void { $this->senseW = array_merge($this->senseWeights(), $w); $this->senseCache = []; }

    private function senseScores(array $cands, array $ctx): array
    {
        $w = $this->senseWeights();
        $out = [];
        foreach ($this->senseFeatures($cands, $ctx, $w['attn'] != 0.0, $w['act'] != 0.0) as $cand => $f) {
            $s = 0.0;
            foreach ($f as $k => $v) $s += ($w[$k] ?? 0.0) * $v;
            // Целые очки прежних правил сохраняют прежние сравнения (равенство → активация, senseByContext).
            $out[$cand] = abs($s - round($s)) < 1e-9 ? (int)round($s) : $s;
        }
        return $out;
    }

    /**
     * Внимание к понятиям реплики (Т5): запрос — кандидат-смысл, ключи — понятия контекста (и зависимые главного слова),
     * сходство — вектор сущности с названными осями (RitaVector::sim); softmax по контексту с температурой sense.method.tau
     * взвешивает, итог — взвешенное сходство (0…1). Связанные напрямую понятия считает признак nbr, здесь — сходство.
     */
    public function senseAttention(string $cand, array $ctxConcepts): float
    {
        if ($ctxConcepts === []) return 0.0;
        $this->senseVec ??= new RitaVector($this->mem, $this);
        $tau = 0.2;
        try { $tau = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'sense.method' AND key_name = 'tau' AND version = 1") ?? 0.2) ?: 0.2; } catch (Throwable) {}
        $sims = array_map(fn($c) => $this->senseVec->sim($cand, (string)$c), $ctxConcepts);
        $mx = max($sims); $z = 0.0; $acc = 0.0;
        foreach ($sims as $s) { $e = exp(($s - $mx) / $tau); $z += $e; $acc += $e * $s; }
        return $z > 0 ? $acc / $z : 0.0;
    }

    /**
     * Признаки смысла-кандидата в контексте (см. senseByContext): dom — область (10 / 3 / 0), unit — единица измерения вне
     * разговора об измерениях (−2), dep — зависимое подходит под роль рамки (4), nbr — связь с понятием реплики (2 за
     * понятие), nbrdom — общая область с понятием реплики (1), stem — слова реплики в сути (1 за слово), attn — внимание
     * к понятиям реплики по вектору (0…1), act — активация сущности (ACT-R). → [id => [признак => значение]]
     */
    public function senseFeatures(array $cands, array $ctx, bool $withAttn = true, bool $withAct = true): array
    {
        $domOf = function (string $id): array {
            static $cache = [];
            return $cache[$id] ??= array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$id]), 'domain');
        };
        $stem = fn(string $w) => mb_substr(mb_strtolower($w), 0, 4);
        $heads = array_map(fn($c) => (string)($this->concepts[$c]['head'] ?? ''), $cands);
        $ctxStems = array_unique(array_map($stem, array_filter((array)($ctx['lemmas'] ?? []), fn($l) => is_string($l) && mb_strlen($l) > 3 && !in_array($l, $heads, true))));
        $ctxDom = (string)($ctx['domain'] ?? '');
        $ctxConcepts = array_values(array_filter((array)($ctx['concepts'] ?? []), fn($c) => is_string($c) && !in_array($c, $cands, true)));
        $depConcepts = [];
        foreach ($heads as $h) foreach ((array)($ctx['deps'][$h] ?? []) as $l) foreach ($this->ofHead($l) as $id => $c) if ($c['head'] === $l && (string)$c['mods'] === '' && (string)$c['tail'] === '') $depConcepts[] = (string)$id;
        $depConcepts = array_values(array_unique($depConcepts));
        $out = [];
        foreach ($cands as $cand) {
            $f = ['dom' => 0, 'unit' => 0, 'dep' => 0, 'nbr' => 0, 'nbrdom' => 0, 'stem' => 0, 'attn' => 0.0, 'act' => 0.0];
            $doms = $domOf($cand);
            // Область знаний — главное (D-157): значение из ветви области разговора побеждает значения из других
            // ветвей без вариантов (+10), той же сферы — +3; соседи и слова только добирают при равенстве.
            $domScore = 0;
            foreach ($doms as $d) {
                if ($ctxDom === '') break;
                if ($d === $ctxDom || str_starts_with($ctxDom, $d . '.') || str_starts_with($d, $ctxDom . '.')) { $domScore = 10; break; }
                if (implode('.', array_slice(explode('.', $d), 0, 2)) === implode('.', array_slice(explode('.', $ctxDom), 0, 2))) $domScore = max($domScore, 3);
            }
            $f['dom'] = $domScore;
            // Единица измерения — значение голого слова только в разговоре об измерениях («атмосфера» — оболочка,
            // а не единица давления, если не сказано «измеряют», «давление», «единица»).
            if ($this->isa($cand, 'obj:measurement_unit') && !array_intersect($ctxStems, ['изме', 'един', 'давл', 'вели', 'равн', 'сост'])) $f['unit'] = -2;
            // Голова зависимости (этап 16): зависимое главного слова («растяжение металла») подходит под роль рамки смысла
            // (с чем, где, чем) — этот смысл. Только грамматически зависимое: любое понятие реплики сбивало выбор (D-271r).
            foreach ($depConcepts as $d) {
                try { $frame = array_column($this->mem->rows("SELECT value FROM rita_cross_frame WHERE concept = ? AND role IN ('object', 'medium', 'agent')", [$cand]), 'value'); }
                catch (Throwable) { $frame = []; }
                foreach ($frame as $v) if ($this->fitsRole($d, (string)$v)) { $f['dep'] += 4; break; }
            }
            foreach ($ctxConcepts as $c) {
                if ($this->isa($cand, $c) || $this->mem->value('SELECT 1 FROM rita_relation WHERE (subj = ? AND obj = ?) OR (subj = ? AND obj = ?)', [$cand, $c, $c, $cand])) $f['nbr'] += 2;
                elseif (array_intersect($doms, $domOf($c)) !== []) $f['nbrdom'] += 1;
            }
            if ($ctxStems !== []) {
                $c = $this->concepts[$cand] ?? [];
                $text = mb_strtolower(($c['mods'] ?? '') . ' ' . implode(' ', array_column($this->mem->rows('SELECT note_ru FROM rita_essence WHERE concept = ?', [$cand]), 'note_ru')));
                foreach ($ctxStems as $st) if ($st !== '' && str_contains($text, $st)) $f['stem']++;
            }
            if ($withAttn) $f['attn'] = $this->senseAttention($cand, array_values(array_unique(array_merge($ctxConcepts, $depConcepts))));
            if ($withAct) { $this->activation ??= new RitaActivation($this->mem); $f['act'] = $this->activation->activation($cand, $ctxConcepts); }
            $out[$cand] = $f;
        }
        return $out;
    }

    /**
     * Поля понятия (D-159): поля всех его родов, ближний род переопределяет поле того же имени (у хищника питание —
     * животные, у животного — живое и пища). → [slot => строка rita_class_slot + 'class'], по порядку n
     */
    public function slots(string $id): array
    {
        $out = [];
        // Порядок классов — по кратчайшей дистанции, но доказательство каждого класса — самое надёжное
        // из путей в бюджете. Состояния разных глубин нужны: более короткий путь может пройти дальше.
        $level = [$id]; $order = [$id]; $links = [];
        $initial = ['status' => 'known', 'proof' => []];
        $paths = [$id => [0 => $initial]]; $evidence = [$id => $initial];
        for ($d = 0; $d < 8 && $level !== []; $d++) {
            $next = [];
            foreach ($level as $x) {
                $links[$x] ??= $this->mem->rows("SELECT obj, status FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY n, obj", [$x]);
                foreach ($links[$x] as $r) {
                    $g = (string)$r['obj']; $previous = $paths[$x][$d];
                    $candidate = ['status' => self::worst(self::worst($previous['status'], 'derived'), self::norm((string)$r['status'])),
                        'proof' => [...$previous['proof'], "rita_relation:{$x}|is_a|{$g}"]];
                    $rank = self::STATUS[$candidate['status']] ?? self::STATUS['unknown'];
                    $atDepth = $paths[$g][$d + 1] ?? null;
                    if ($atDepth !== null && $rank >= (self::STATUS[$atDepth['status']] ?? self::STATUS['unknown'])) continue;
                    $paths[$g][$d + 1] = $candidate; $next[$g] = true;
                    if (!isset($evidence[$g])) { $order[] = $g; $evidence[$g] = $candidate; }
                    elseif ($rank < (self::STATUS[$evidence[$g]['status']] ?? self::STATUS['unknown'])) $evidence[$g] = $candidate;
                }
            }
            $level = array_keys($next);
        }
        foreach ($order as $c) foreach ($this->mem->rows('SELECT * FROM rita_class_slot WHERE class = ? ORDER BY n', [$c]) as $s) {
            $out[$s['slot']] ??= $s + ['_status' => $evidence[$c]['status'], '_proof' => [...$evidence[$c]['proof'], "rita_class_slot:{$c}|{$s['slot']}"]];
        }
        uasort($out, fn($a, $b) => (int)$a['n'] <=> (int)$b['n']);
        return $out;
    }

    /** Значения поля: связи (с наследованием вида связи) или параметр из rita_measure. → [['obj'|'value', …]] */
    public function fieldValues(string $id, array $slot): array
    {
        if (!empty($slot['rel'])) return array_map(fn($r) => ['obj' => $r['obj']], $this->relations($id, (string)$slot['rel']));
        if (!empty($slot['param'])) {
            $r = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND param = ?', [$id, $slot['param']]);
            if ($r === null) return [];
            $v = (int)$r['den'] === 1 ? (string)$r['num'] : str_replace('.', ',', (string)round((int)$r['num'] / (int)$r['den'], 3));
            return [['value' => $v, 'unit' => (string)$r['unit'], 'note' => (string)($r['note_ru'] ?? '')]];
        }
        return [];
    }

    /** Проверка типа значения поля: true — вид нужного рода, false — нет, null — у значения нет рода (не проверить). */
    public function fieldTypeOk(array $slot, string $value): ?bool
    {
        $ranges = array_filter(array_map('trim', explode(',', (string)($slot['range_ids'] ?? ''))));
        if ($ranges === []) return true;
        if ($this->genus($value) === null && !str_starts_with($value, 'act:')) return null;
        foreach ($ranges as $r) if ($this->isa($value, $r)) return true;
        return false;
    }

    /**
     * Годится ли связь по смыслу. Место (lives_in, «живёт в», «находится в») — не род самой темы («кенгуру живёт в
     * млекопитающем») и не разряд организмов («живёт в виде»): это классификация, а не место; живое — не в живом
     * («каракал живёт в млекопитающем»; паразиты пока не различаются). Часть или вещество в живом — годится
     * («диафрагма находится в организме»). Поля класса для проверки не годятся — диапазон узок и отсекает верное
     * («ламинария живёт в море»).
     */
    public function linkTypeOk(string $subj, string $rel, string $obj): bool
    {
        // Вид не часть своего рода и род не часть своего вида: «альбатрос — часть птицы» — ошибка уровня (вид ↔ часть);
        // вывод обратной связи такой посылкой размножил бы ошибку («у птицы есть часть альбатрос»).
        if (in_array($rel, ['has_part', 'part_of', 'made_of', 'made_from'], true) && ($this->isa($subj, $obj) || $this->isa($obj, $subj))) return false;
        if ($rel !== 'lives_in') return true;
        return !($this->isa($subj, $obj) || $this->isa($obj, 'obj:taxon') || ($this->isa($subj, 'obj:living') && $this->isa($obj, 'obj:living')));
    }

    /** Назначение с ролями (rita_purpose, D-160): act → role → [value, num]; своего нет — у ближнего рода. */
    public function purposeOf(string $id): array
    {
        for ($i = 0, $x = $id; $i < 3 && $x !== null; $i++, $x = $this->genus($x)) {
            $rows = $this->mem->rows('SELECT act, role, value, num FROM rita_purpose WHERE concept = ?', [$x]);
            if ($rows === []) continue;
            $out = [];
            foreach ($rows as $r) $out[$r['act']][$r['role']] = [$r['value'], $r['num'] === null ? null : (int)$r['num']];
            return $out;
        }
        return [];
    }

    /**
     * Контейнер по главному слову и цепочке зависимых в родительном (L-295m): «закон сохранения энергии» →
     * obj:energy_conservation_law. $seq — леммы цепочки по порядку фразы (признаки перед своим словом), сверка — со всеми
     * словами хвоста имени понятия; совпадение полное, иначе null.
     */
    public function findByChain(string $head, array $seq): ?string
    {
        if (count($seq) < 2) return null;
        $want = array_map(fn($x) => mb_strtolower((string)$x), $seq);
        foreach ($this->ofHead($head) as $id => $c) {
            if ($c['head'] !== $head || (string)$c['tail'] === '' || (string)$c['mods'] !== '') continue;
            $got = array_map(fn($t) => mb_strtolower(explode(':', $t)[0]), preg_split('/\s+/u', trim((string)$c['tail'])) ?: []);
            if ($got === $want) { $this->trace->read("rita_concept:{$id}"); return (string)$id; }
        }
        return null;
    }

    /** Контейнер по главному слову и зависимому в родительном: «температура тела» → obj:body_temperature. */
    public function findByTail(string $head, string $tailHead, array $tailMods = [], ?string $tailWord = null): ?string
    {
        // Дополнение с признаками («метод неподвижной точки»: неподвижный:gen_sg_f точка:gen_sg) и имя собственное как
        // есть («метод Ньютона»: Ньютона) — Т6, D-291r. Признаки дополнения совпали — точное; дополнение без признаков — запасное.
        $fallback = null;
        $low = mb_strtolower($tailWord ?? $tailHead);
        foreach ($this->ofHead($head) as $id => $c) {
            if ($c['head'] !== $head || (string)$c['tail'] === '') continue;
            $tok = explode(' ', (string)$c['tail']);
            $last = (string)array_pop($tok);
            // Имя как есть — в косвенной форме («Ньютона»): совпадает начало с леммой («ньютон») и разница — окончание.
            $ll = mb_strtolower($last);
            $ok = str_contains($last, ':') ? (bool)preg_match('/^' . preg_quote($tailHead, '/') . ':gen_(sg|pl)$/u', $last) : ($ll === $low || (str_starts_with($ll, $low) && mb_strlen($ll) - mb_strlen($low) <= 2));
            if (!$ok) continue;
            $mods = array_map(fn($x) => explode(':', $x)[0], $tok);
            if ($tok === [] && $tailMods === []) { $this->trace->read("rita_concept:{$id}"); return (string)$id; }
            if ($tok !== [] && array_diff($mods, $tailMods) === [] && array_diff($tailMods, $mods) === []) { $this->trace->read("rita_concept:{$id}"); return (string)$id; }
            if ($tok === []) $fallback ??= (string)$id;
        }
        if ($fallback !== null) $this->trace->read("rita_concept:{$fallback}");
        return $fallback;
    }

    /** Интересные факты о понятии — строки rita_essence вида fact, по порядку n. */
    public function facts(string $id): array
    {
        $rows = $this->mem->rows("SELECT * FROM rita_essence WHERE concept = ? AND kind = 'fact' ORDER BY n", [$id]);
        if ($rows) $this->trace->read("rita_essence:{$id}");
        return $rows;
    }

    /** Соседи по роду: понятия с тем же ближайшим родом, по порядку n и адресу. */
    public function siblings(string $id, int $limit): array
    {
        $g = $this->genus($id);
        if ($g === null) return [];
        $out = [];
        foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND subj <> ? AND status IN ('kb', 'confirmed') ORDER BY n, subj", [$g, $id]) as $r) {
            // Свой же второй род (кошка — домашнее животное) соседом по роду не считается.
            if (isset($this->concepts[$r['subj']]) && !$this->isa($id, (string)$r['subj'])) $out[] = $r['subj'];
            if (count($out) >= $limit) break;
        }
        return $out;
    }

    /**
     * Роды понятия (is_a по порядку n, obj) — из графа родов в памяти процесса (D-292r): все связи is_a читаются одним
     * запросом на поколение таблицы связей, обход родов не ходит в базу. → [obj]
     */
    private function parents(string $id): array
    {
        $key = spl_object_id($this->mem);
        $stamp = $this->mem->tableGen('rita_relation');
        $g = self::$isaGraph[$key] ?? null;
        if ($g === null || $g['stamp'] !== $stamp || $g['mem'] !== $this->mem) {
            $adj = [];
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a' ORDER BY subj, n, obj") as $r) $adj[(string)$r['subj']][] = (string)$r['obj'];
            if (count(self::$isaGraph) > 4) self::$isaGraph = [];
            $g = self::$isaGraph[$key] = ['stamp' => $stamp, 'mem' => $this->mem, 'adj' => $adj, 'isa' => []];
        }
        return $g['adj'][$id] ?? [];
    }

    private static array $isaGraph = [];

    /** Род понятия: первая связь is_a по порядку n. */
    public function genus(string $id): ?string
    {
        $g = $this->parents($id)[0] ?? null;
        if ($g !== null) $this->trace->read("rita_relation:{$id}|is_a|{$g}");
        return $g;
    }

    /** Цепочка родов вверх: [род, род рода, …] без повторов, в бюджете глубины. */
    public function genera(string $id, int $depth = 12): array
    {
        $out = [];
        $cur = $id;
        while ($depth-- > 0 && ($g = $this->genus($cur)) !== null && !in_array($g, $out, true) && $g !== $id) { $out[] = $g; $cur = $g; }
        return $out;
    }

    /** a есть вид b (или само b). Обход всех связей is_a в ширину, порядок — по первичному ключу. */
    public function isa(string $a, string $b): bool
    {
        if ($a === $b) return true;
        $seen = [$a => true];
        $queue = [$a];
        $budget = 200;
        while ($queue && $budget-- > 0) {
            $cur = array_shift($queue);
            foreach ($this->parents($cur) as $o) {
                if ($o === $b) { $this->trace->read("rita_relation:{$cur}|is_a|{$b}"); return true; }
                if (!isset($seen[$o])) { $seen[$o] = true; $queue[] = $o; }
            }
        }
        return false;
    }

    /** Надёжный путь родства для ответа: только подтверждённые связи и доказанные выводы. */
    public function isaEvidence(string $a, string $b): ?array
    {
        if ($a === $b) return ['status' => 'known', 'proof' => []];
        $paths = $this->trustedIsaPaths($a, $b);
        if (!isset($paths[$b])) return null;
        foreach ($paths[$b] as $p) $this->trace->read($p);
        return ['status' => 'derived', 'proof' => $paths[$b]];
    }

    /** Отпечаток точного содержимого правила: границы строк заданы JSON, порядок фиксирован. */
    public static function inferRuleRevision(string $body, string $head): string
    {
        return hash('sha256', json_encode([$body, $head], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    /** Доказанный вывод годится только пока его правило и все посылки остаются подтверждёнными. */
    private function validDerived(string $subj, string $rel, string $obj, array $path, int &$budget): bool
    {
        if ($budget-- <= 0) return false;
        $key = "{$subj}|{$rel}|{$obj}";
        if (isset($path[$key])) return false;
        $path[$key] = true;
        $row = $this->mem->row('SELECT status, rule, proof FROM rita_derived WHERE subj = ? AND rel = ? AND obj = ?', [$subj, $rel, $obj]);
        if ($row === null || $row['status'] !== 'derived') return false;
        $rule = $this->mem->row("SELECT body, head FROM rita_infer_rule WHERE id = ? AND status = 'kb'", [$row['rule']]);
        if ($rule === null) return false;
        $proof = array_filter(explode(';', (string)$row['proof']), fn($p) => $p !== '');
        $revision = 'rule_revision:' . self::inferRuleRevision((string)$rule['body'], (string)$rule['head']);
        if (count(array_filter($proof, fn($p) => $p === $revision)) !== 1 || count($proof) < 2) return false;
        foreach ($proof as $p) {
            if ($p === $revision) continue;
            if (!preg_match('/^(rita_relation|rita_derived):([^|]+)\|([^|]+)\|([^|]+)$/D', $p, $m)) return false;
            if ($m[1] === 'rita_derived') {
                if (!$this->validDerived($m[2], $m[3], $m[4], $path, $budget)) return false;
            } elseif ($this->mem->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status IN ('kb', 'confirmed')", [$m[2], $m[3], $m[4]]) === null) return false;
        }
        return true;
    }

    /** Пути до подтверждённых предков, включая самого себя. */
    private function trustedIsaPaths(string $a, ?string $target = null): array
    {
        $paths = [$a => []];
        $seen = [$a => true]; $queue = [[$a, []]]; $budget = 200;
        while ($queue && $budget-- > 0) {
            [$cur, $proof] = array_shift($queue);
            $edges = [];
            foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND status IN ('kb', 'confirmed') ORDER BY n, obj", [$cur]) as $r) {
                $edges[] = [(string)$r['obj'], "rita_relation:{$cur}|is_a|{$r['obj']}"];
            }
            foreach ($this->mem->rows("SELECT obj FROM rita_derived WHERE subj = ? AND rel = 'is_a' AND status = 'derived' ORDER BY obj", [$cur]) as $r) {
                $proofBudget = 200;
                if (!$this->validDerived($cur, 'is_a', (string)$r['obj'], [], $proofBudget)) continue;
                $edges[] = [(string)$r['obj'], "rita_derived:{$cur}|is_a|{$r['obj']}"];
            }
            foreach ($edges as [$next, $address]) {
                if (isset($seen[$next])) continue;
                $path = [...$proof, $address];
                $paths[$next] = $path;
                if ($next === $target) return $paths;
                $seen[$next] = true; $queue[] = [$next, $path];
            }
        }
        return $paths;
    }

    /** Доказанная несовместимость с путями до обеих её сторон. */
    public function disjointEvidence(string $a, string $b): ?array
    {
        $left = $this->trustedIsaPaths($a); $right = $this->trustedIsaPaths($b);
        foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'disjoint' AND status IN ('kb', 'confirmed') ORDER BY subj, obj") as $r) {
            foreach ([[$r['subj'], $r['obj']], [$r['obj'], $r['subj']]] as [$x, $y]) {
                if (!isset($left[$x], $right[$y])) continue;
                $proof = array_values(array_unique([...$left[$x], ...$right[$y], "rita_relation:{$r['subj']}|disjoint|{$r['obj']}"]));
                foreach ($proof as $p) $this->trace->read($p);
                return ['status' => 'derived', 'proof' => $proof];
            }
        }
        return null;
    }

    /** Есть ли путь любой надёжности: для распознавания неопределённости, а не для утверждения. */
    public function isaPossible(string $a, string $b): bool
    {
        if ($a === $b) return true;
        $seen = [$a => true]; $queue = [$a]; $budget = 200;
        while ($queue && $budget-- > 0) {
            $cur = array_shift($queue);
            $edges = array_merge(
                $this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY n, obj", [$cur]),
                $this->mem->rows("SELECT obj FROM rita_derived WHERE subj = ? AND rel = 'is_a' AND status IN ('derived', 'hypothesis') ORDER BY obj", [$cur])
            );
            foreach ($edges as $edge) {
                $next = (string)$edge['obj'];
                if ($next === $b) return true;
                if (!isset($seen[$next])) { $seen[$next] = true; $queue[] = $next; }
            }
        }
        return $queue !== []; // Исчерпан бюджет: отсутствие пути не доказано.
    }

    /**
     * Все роды понятия тем же обходом, что isa (в ширину, тот же бюджет): род → через какое понятие найден первым. Чтобы
     * проверить много родов подряд (события понятия), не обходя связи заново для каждого.
     * @return array<string, string>
     */
    public function ancestors(string $a): array
    {
        $out = [];
        $seen = [$a => true];
        $queue = [$a];
        $budget = 200;
        while ($queue && $budget-- > 0) {
            $cur = array_shift($queue);
            foreach ($this->parents($cur) as $o) {
                $out[$o] ??= $cur;
                if (!isset($seen[$o])) { $seen[$o] = true; $queue[] = $o; }
            }
        }
        return $out;
    }

    /**
     * Понятие подходит под значение роли рамки: оно само, его вид или часть того, что им является (мышца — часть
     * человека, человек — организм: «растяжение мышцы» подходит под «растяжение организма»). Один шаг «часть — целое».
     */
    private function fitsRole(string $d, string $v): bool
    {
        if ($d === $v || $this->isa($d, $v)) return true;
        foreach ($this->mem->rows("SELECT subj w FROM rita_relation WHERE rel = 'has_part' AND obj = ? UNION SELECT obj w FROM rita_relation WHERE rel = 'part_of' AND subj = ?", [$d, $d]) as $r)
            if ($r['w'] === $v || $this->isa((string)$r['w'], $v)) return true;
        return false;
    }

    /** Статусы весов связей (rita_evidence): адрес → doubtful | rejected; таблицы нет (старая база) — пусто. */
    private function evidenceStatus(): array
    {
        if ($this->evidence !== null) return $this->evidence;
        try { $rows = $this->mem->rows("SELECT addr, status FROM rita_evidence WHERE status IN ('doubtful', 'rejected') AND addr LIKE 'rita_relation:%'"); }
        catch (Throwable) { $rows = []; }
        return $this->evidence = array_column($rows, 'status', 'addr');
    }

    private ?bool $proseFlag = null;
    private static array $relRules = [];

    /** Правила отношений (rita_order rel.default, rel.neg): общность по умолчанию и отношение-исключение. */
    private function relRules(): array
    {
        $gen = spl_object_id($this->mem) . '|' . $this->mem->tableGen('rita_order');
        if ((self::$relRules['gen'] ?? null) !== $gen) {
            $q = []; $neg = [];
            foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('rel.default', 'rel.neg')") as $r) {
                if ($r['tbl'] === 'rel.default') $q[(string)$r['key_name']] = (string)$r['dir']; else $neg[(string)$r['dir']] = (string)$r['key_name'];
            }
            self::$relRules = ['gen' => $gen, 'quant' => $q, 'neg' => $neg];
        }
        return self::$relRules;
    }

    /** Общность отношения по умолчанию: all — закон, typical — обычно. */
    public function relQuant(string $rel): string { return $this->relRules()['quant'][$rel] ?? 'typical'; }

    /** Отношение-исключение → положительное отношение: cannot → can, lacks → has_part. */
    private function relNeg(): array { return $this->relRules()['neg']; }

    /**
     * Связь со знаком (fable-vsemogushchiy/08-ALGORITHMS.md, А5): есть ли у понятия связь rel с obj — от частного к общему.
     * Своя строка (или исключение) сильнее рода; унаследованное от «обычно» — допущение (assumed), от закона — вывод.
     * @return array{answer: string, quant: string, status: string, via: ?string, inherited: bool, proof: list<string>}
     */
    public function holds(string $subj, string $rel, string $obj): array
    {
        $negRel = array_search($rel, $this->relNeg(), true);
        if ($negRel !== false) foreach ($this->relations($subj, (string)$negRel) as $r) if ($r['obj'] === $obj) {
            return ['answer' => 'no', 'quant' => 'all', 'status' => $r['status'], 'via' => $r['from'], 'inherited' => $r['from'] !== $subj, 'proof' => $r['proof']];
        }
        foreach ($this->relations($subj, $rel) as $r) if ($r['obj'] === $obj) {
            $inherited = $r['from'] !== $subj;
            $quant = (string)($r['quant'] ?? $this->relQuant($rel));
            $status = $r['status'];
            if ($inherited && $quant !== 'all' && in_array($status, ['known', 'derived'], true)) $status = 'assumed';
            return ['answer' => 'yes', 'quant' => $quant, 'status' => $status, 'via' => $r['from'], 'inherited' => $inherited, 'proof' => $r['proof']];
        }
        return ['answer' => 'unknown', 'quant' => '', 'status' => 'unknown', 'via' => null, 'inherited' => false, 'proof' => []];
    }
    private static array $holders = [];

    /** Понятия, у которых есть исключение из умения: строка cannot или отрицание в сути (кэш по поколению данных). */
    private function cannotHolders(): array
    {
        $gen = spl_object_id($this->mem) . '|' . $this->mem->tableGen('rita_relation') . '|' . $this->mem->tableGen('rita_essence');
        if ((self::$holders['gen'] ?? null) !== $gen) {
            $set = array_fill_keys(RitaProse::candidates($this->mem), true);
            foreach ($this->mem->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel = 'cannot' OR polarity = '-'") as $r) $set[(string)$r['subj']] = true;
            self::$holders = ['gen' => $gen, 'set' => $set];
        }
        return self::$holders['set'];
    }

    /** Включено ли чтение знака связи из прозы (rita_order guard holds). */
    private function proseOn(): bool
    {
        return $this->proseFlag ??= $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'guard' AND version = 1 AND key_name = 'holds'") === 'on';
    }

    /**
     * Связи понятия с наследованием: свои — со своим статусом, от рода — derived (или худший статус посылок).
     * @return list<array{subj: string, rel: string, obj: string, qty: ?int, status: string, from: string, proof: list<string>}>
     */
    public function relations(string $id, string $rel, bool $deep = false): array
    {
        // Исключение наследуется по роду, как и умение: императорский пингвин не летает, потому что не летает пингвин.
        if ($rel === 'cannot' && $this->proseOn()) {
            if (!isset($this->relTypes['cannot'])) $this->relTypes['cannot'] = ['id' => 'cannot', 'inherit' => 1];
            // Быстрый выход: ни у понятия, ни у его родов исключений нет — запросов не делаем (исключения редки).
            $holders = $this->cannotHolders();
            if (!isset($holders[$id]) && array_filter($this->genera($id), fn($g) => isset($holders[$g])) === []) return [];
        }
        $type = $this->relTypes[$rel] ?? null;
        // Строение (rita_order rel.near) от общих корней фундамента (rel.generic_roots: изделие, материал, живое…) в
        // разговоре не наследуется: у собаки — лапы и шерсть, а не «клетки» всякого живого. Глубокое наследование
        // просит разбор до неделимого ($deep).
        $this->near ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rel.near' AND version = 1"), 'key_name');
        $this->genericRoots ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rel.generic_roots' AND version = 1"), 'key_name');
        // Своё заменяет родовое для связей из списка rel.override (материал, состав): молоток — из стали, а не «из стали
        // или материала вообще».
        $this->override ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rel.override' AND version = 1"), 'key_name');
        $chain = [$id];
        if ($type !== null && (int)$type['inherit'] === 1) {
            $gen = $this->genera($id);
            $chain = array_merge($chain, $gen);
        }
        $out = [];
        $seen = [];
        $uncertainExceptions = [];
        $proof = [];
        $pathStatus = 'derived';
        // «Без части»: непроверенное отсутствие не стирает часть, но делает её предположительной.
        if ($rel === 'has_part' && count($chain) > 1) foreach ($this->mem->rows("SELECT obj, status FROM rita_relation WHERE subj = ? AND rel = 'lacks'", [$id]) as $r) {
            if (in_array($r['status'], ['kb', 'confirmed', 'given'], true)) $seen[$r['obj']] = true;
            else $uncertainExceptions[$r['obj']] = ["rita_relation:{$id}|lacks|{$r['obj']}"];
        }
        // Подтверждённое или сообщённое исключение отменяет наследование; гипотеза делает его сомнительным.
        if ($rel === 'can') {
            foreach ($this->relations($id, 'cannot', $deep) as $r) {
                $uncertain = !in_array($r['status'], ['known', 'derived', 'given'], true);
                foreach ($r['proof'] as $addr) {
                    // Исключение прочитано из сути понятия — запись проверенная.
                    if (str_starts_with((string)$addr, 'rita_essence:')) continue;
                    if (!preg_match('/^rita_relation:([^|]+)\|([^|]+)\|([^|]+)$/D', $addr, $m)) { $uncertain = true; continue; }
                    $raw = $this->mem->value('SELECT status FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$m[1], $m[2], $m[3]]);
                    if (!in_array($raw, ['kb', 'confirmed', 'given'], true)) $uncertain = true;
                }
                if ($uncertain) $uncertainExceptions[$r['obj']] = $r['proof']; else $seen[$r['obj']] = true;
            }
        }
        foreach ($chain as $k => $c) {
            if ($k > 0) {
                $proof[] = "rita_relation:{$chain[$k - 1]}|is_a|{$c}";
                $parentStatus = $this->mem->value("SELECT status FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND obj = ?", [$chain[$k - 1], $c]);
                $pathStatus = self::worst($pathStatus, $parentStatus === 'self' ? 'hypothesis' : self::norm((string)$parentStatus));
                if (!$deep && in_array($rel, $this->near, true) && in_array($c, $this->genericRoots, true)) continue;
            }
            if ($k > 0 && $out !== [] && in_array($rel, $this->override, true)) break;
            // Знак связи (D-391p): строка «X can A» со знаком '-' — то же исключение, что строка «X cannot A».
            if ($this->proseOn() && ($pos = $this->relNeg()[$rel] ?? null) !== null) foreach ($this->mem->rows("SELECT obj, status FROM rita_relation WHERE subj = ? AND rel = ? AND polarity = '-' ORDER BY n, obj", [$c, $pos]) as $r) {
                if (isset($seen[$r['obj']])) continue;
                $seen[$r['obj']] = true;
                $st = self::norm((string)$r['status']);
                $out[] = ['subj' => $id, 'rel' => $rel, 'obj' => $r['obj'], 'qty' => null, 'status' => $k > 0 ? self::worst($st, $pathStatus) : $st,
                    'from' => $c, 'quant' => 'all', 'proof' => array_merge($proof, ["rita_relation:{$c}|{$pos}|{$r['obj']}"])];
            }
            // Исключения из прозы (fable-vsemogushchiy, А8): «Пингвины не летают» в сути понятия читается как cannot,
            // «бескрылая» — как lacks; доказательство — адрес строки сути. В таблицы не пишется.
            if (($rel === 'cannot' || $rel === 'lacks') && $this->proseOn()) foreach (RitaProse::negatives($this->mem, $this, $c) as $pn) {
                if ($pn['rel'] !== $rel || isset($seen[$pn['obj']])) continue;
                $seen[$pn['obj']] = true;
                $this->trace->read($pn['proof']);
                $out[] = ['subj' => $id, 'rel' => $rel, 'obj' => $pn['obj'], 'qty' => null, 'status' => $k > 0 ? self::worst('known', $pathStatus) : 'known',
                    'from' => $c, 'proof' => array_merge($proof, [$pn['proof']])];
            }
            foreach ($this->mem->rows('SELECT * FROM rita_relation WHERE subj = ? AND rel = ? ORDER BY n, obj', [$c, $rel]) as $r) {
                if (isset($seen[$r['obj']])) continue;
                // Вид — не часть своего рода, и живое не «живёт» в таксоне: единый фильтр уровня в чтении связей.
                if ($rel !== 'is_a' && !$this->linkTypeOk($c, $rel, (string)$r['obj'])) continue;
                $seen[$r['obj']] = true;
                // Строка со знаком '-' — исключение: связи у понятия нет, и от рода она не наследуется.
                if (($r['polarity'] ?? '+') === '-') continue;
                $addr = "rita_relation:{$c}|{$rel}|{$r['obj']}";
                // Вес-доказательство (RitaEvidence, D-273r): отвергнутое проверками не используется, сомнительное — гипотеза.
                $ev = $this->evidenceStatus()[$addr] ?? null;
                if ($ev === 'rejected') continue;
                $this->trace->read($addr);
                $status = self::norm((string)$r['status']);
                if ($ev === 'doubtful') $status = self::worst($status, 'hypothesis');
                if ($k > 0) $status = self::worst($status, $pathStatus);
                $evidence = array_merge($proof, [$addr]);
                if (isset($uncertainExceptions[$r['obj']])) {
                    $status = self::worst($status, 'hypothesis');
                    $evidence = array_values(array_unique([...$evidence, ...$uncertainExceptions[$r['obj']]]));
                }
                $out[] = ['subj' => $id, 'rel' => $rel, 'obj' => $r['obj'], 'qty' => $r['qty'] === null ? null : (int)$r['qty'],
                    'status' => $status, 'from' => $c, 'quant' => (string)($r['quant'] ?? '') !== '' ? (string)$r['quant'] : $this->relQuant($rel), 'proof' => $evidence];
            }
        }
        // Записанного нет — выведенное правилами (RitaInfer, D-227l): по правилу человека — derived, по найденному
        // Ритой — hypothesis; доказательство — правило и посылки.
        if ($out === []) {
            foreach ($this->mem->rows('SELECT obj, status, rule, proof FROM rita_derived WHERE subj = ? AND rel = ? ORDER BY obj', [$id, $rel]) as $r) {
                if (isset($seen[$r['obj']])) continue;
                if ($rel !== 'is_a' && !$this->linkTypeOk($id, $rel, (string)$r['obj'])) continue;
                if ($r['status'] === 'derived') {
                    $budget = 200;
                    if (!$this->validDerived($id, $rel, (string)$r['obj'], [], $budget)) continue;
                }
                $this->trace->read("rita_derived:{$id}|{$rel}|{$r['obj']}");
                $status = (string)$r['status']; $evidence = ["rita_derived:{$id}|{$rel}|{$r['obj']}"];
                if (isset($uncertainExceptions[$r['obj']])) {
                    $status = self::worst($status, 'hypothesis');
                    $evidence = array_values(array_unique([...$evidence, ...$uncertainExceptions[$r['obj']]]));
                }
                $out[] = ['subj' => $id, 'rel' => $rel, 'obj' => $r['obj'], 'qty' => null, 'status' => $status, 'from' => $id, 'proof' => $evidence];
            }
        }
        return $out;
    }

    /**
     * Признаки сущности понятия (свои или ближайшего рода) — не выше одного рода: суть
     * верхних уровней картины мира («изделие — вещь, сделанная человеком») слишком общая, чтобы говорить её о тракторе.
     */
    public function essence(string $id): array
    {
        foreach (array_merge([$id], array_slice($this->genera($id), 0, 1)) as $c) {
            // Рассказанное собеседником (told) — не суть: «трактор — мощная машина» не заслоняет суть рода.
            $rows = $this->mem->rows("SELECT * FROM rita_essence WHERE concept = ? AND kind <> 'told' ORDER BY n", [$c]);
            if ($rows) { $this->trace->read("rita_essence:{$c}"); return $rows; }
        }
        return [];
    }

    /**
     * Место понятия в единой картине мира: роды по is_a до корня, затем сферы по part_of до мира
     * (кошка → животное → живое существо → живая природа → природа → мир). → { genera, spheres }
     */
    public function place(string $id): array
    {
        $genera = $this->genera($id);
        $cur = $genera === [] ? $id : end($genera);
        $spheres = [];
        for ($i = 0; $i < 12; $i++) {
            $r = $this->mem->row("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'part_of' ORDER BY n, obj", [$cur]);
            if (!$r || in_array($r['obj'], $spheres, true)) break;
            $this->trace->read("rita_relation:{$cur}|part_of|{$r['obj']}");
            $spheres[] = $cur = (string)$r['obj'];
        }
        return ['genera' => $genera, 'spheres' => $spheres];
    }

    /** Роли — дополнительные роды (is_a не первым): кошка — животное и ещё питомец. */
    public function roles(string $id): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY n, obj", [$id]) as $k => $r) {
            if ($k > 0) { $this->trace->read("rita_relation:{$id}|is_a|{$r['obj']}"); $out[] = (string)$r['obj']; }
        }
        return $out;
    }

    /** Событие картины мира (rita_event). */
    public function event(string $id): ?array
    {
        if ($this->events === null) {
            $key = spl_object_id($this->mem);
            $stamp = $this->mem->tableGen('rita_event') . '|' . (string)$this->mem->value('SELECT COUNT(*) FROM rita_event');
            $ev = self::$shared[$key]['events'] ?? null;
            if ($ev !== null && $ev[0] === $stamp && (self::$shared[$key]['mem'] ?? null) === $this->mem) $this->events = $ev[1];
            else { $this->events = array_column($this->mem->rows('SELECT * FROM rita_event ORDER BY id'), null, 'id'); if (isset(self::$shared[$key])) self::$shared[$key]['events'] = [$stamp, $this->events]; }
        }
        return $this->events[$id] ?? null;
    }

    /** Участник события (понятие или слово). */
    public function subjOf(string $ev): ?string { return isset($this->event($ev)['subj']) ? (string)$this->event($ev)['subj'] : null; }

    /** Подходит ли участник события к понятию: то же понятие или его род («животное бегает» — и кошка бегает). */
    public function fits(string $theme, string $subj): bool { return $theme === $subj || $this->wordIs($subj, $theme) || $this->isa($theme, $subj); }

    /**
     * Участник события, записанный словом («word:стружка»), — понятие с тем же именем (П-152, E-80): иначе такие события
     * (12 % всех) не находились по понятию вопроса. Сравнивается имя понятия со словом — без поиска понятия по каждому
     * слову: поиск 410 имён на каждую реплику удваивал время ответа (57 → 103 мс).
     */
    public function wordIs(string $subj, string $id): bool
    {
        if (!str_starts_with($subj, 'word:') || !isset($this->concepts[$id])) return false;
        $c = $this->concepts[$id];
        $norm = static fn(string $s): string => RitaWord::norm((string)preg_replace('/\s+/u', ' ', $s));
        $w = $norm(substr($subj, 5));
        return $w === $norm((string)$c['head']) || $w === $norm(trim(($c['mods'] ?? '') . ' ' . $c['head'] . ' ' . ($c['tail'] ?? '')));
    }

    /**
     * События с участием понятия: его собственные (или его рода) и события его частей (шерсть кошки).
     * @return list<array{id: string, part: ?string}>
     */
    public function eventsOf(string $id, bool $parts = true): array
    {
        $this->event('');
        // Только свои части: часть, унаследованная от рода («у водоёма есть вода» → у реки), не даёт реке событий воды
        // («вода течёт из крана» — не ответ на «почему река течёт?», L-107).
        $partIds = $parts ? array_map(fn($r) => $r['obj'], array_filter($this->relations($id, 'has_part'), fn($r) => ($r['from'] ?? $id) === $id)) : [];
        $out = []; $late = [];
        $anc = $this->ancestors($id);
        foreach ($this->events as $e) {
            // Слово-подлежащее — только точное понятие, без наследования: «вещество», «тело» — общие и многозначные слова,
            // их события не переходят к видам (песок не «всасывается в кровь», П-152, E-80).
            $word = str_starts_with((string)$e['subj'], 'word:');
            $subj = $word && $this->wordIs((string)$e['subj'], $id) ? $id : (string)$e['subj'];
            $fit = $subj === $id || (!$word && isset($anc[$subj]));
            if ($fit && $subj !== $id) $this->trace->read("rita_relation:{$anc[$subj]}|is_a|{$subj}");
            // События, записанные словом, — после событий самого понятия: у понятия они полнее (с причинами).
            if ($fit && $word) { $late[] = ['id' => (string)$e['id'], 'part' => null]; continue; }
            if ($fit) $out[] = ['id' => (string)$e['id'], 'part' => null];
            elseif (in_array($subj, $partIds, true)) $out[] = ['id' => (string)$e['id'], 'part' => $subj];
        }
        return [...$out, ...$late];
    }

    /** Событие, которое оставляет у понятия (или его части) признак: кошка грязная ← шерсть пачкается. */
    public function eventByState(string $theme, array $adjLemmas): ?string
    {
        foreach ($this->eventsOf($theme) as $e) if (!$this->genusOrigin($e['id'], $theme) && in_array($this->events[$e['id']]['state'], $adjLemmas, true)) return $e['id'];
        return null;
    }

    /** Событие понятия по глаголу в любом виде: «почему шерсть шевелится?» → ev:fur_moves; «почему человек замёрз?» → ev:human_cold. */
    public function eventByVerb(string $theme, string $verb): ?string
    {
        // Сначала свои события и события рода, потом — частей: «почему наступает прилив?» — прилив наступает, а не отлив
        // (отлив записан частью прилива, и его событие шло раньше по порядку).
        $evs = $this->eventsOf($theme);
        usort($evs, fn($a, $b) => (int)($a['part'] !== null) <=> (int)($b['part'] !== null));
        foreach ($evs as $e) if (!$this->genusOrigin($e['id'], $theme) && in_array($verb, explode('/', (string)$this->events[$e['id']]['verb']), true)) return $e['id'];
        // Нет точного глагола — родственный по смыслу (rita_verb_kin): «воздух остывает» — то же, что «воздух охлаждается»;
        // «фундамент треснул» — «фундамент трескается». Только после точного совпадения, чтобы не перебить его (D-470r).
        $kin = $this->verbKin($verb);
        if ($kin !== []) foreach ($evs as $e) if (!$this->genusOrigin($e['id'], $theme) && array_intersect($kin, explode('/', (string)$this->events[$e['id']]['verb'])) !== []) return $e['id'];
        return null;
    }

    /** Родственные глаголы (та же группа rita_verb_kin, без самого глагола); таблицы нет — пусто. */
    public function verbKin(string $verb): array
    {
        if ($this->verbKin === null) {
            $this->verbKin = [];
            try {
                $grp = [];
                foreach ($this->mem->rows('SELECT lemma, grp FROM rita_verb_kin ORDER BY grp, lemma') as $r) $grp[(string)$r['grp']][] = (string)$r['lemma'];
                foreach ($grp as $list) foreach ($list as $l) $this->verbKin[$l] = array_values(array_unique(array_merge($this->verbKin[$l] ?? [], array_diff($list, [$l]))));
            } catch (Throwable) {}
        }
        return $this->verbKin[$verb] ?? [];
    }

    /**
     * Все события с глаголом — точным или родственным по смыслу (rita_verb_kin), в порядке id. Нужно сверке
     * утверждения: «Солнце вращается вокруг Земли» ищет событие не только у Солнца, но и обратное — у Земли.
     * @return list<string>
     */
    public function eventsByVerb(string $verb): array
    {
        $this->event('');
        $kin = $this->verbKin($verb);
        $out = [];
        foreach ($this->events as $id => $e) {
            $verbs = explode('/', (string)$e['verb']);
            if (in_array($verb, $verbs, true) || array_intersect($kin, $verbs) !== []) $out[] = (string)$id;
        }
        return $out;
    }

    /**
     * Событие появления рода (глагол из rita_order lineage.verbs, участник — род, а не само понятие): о виде его не
     * говорят — «понятия появляются, когда появляется человек», но число появляется от измерения.
     */
    public function genusOrigin(string $ev, string $theme): bool
    {
        if (($this->events[$ev]['subj'] ?? null) === $theme) return false;
        $this->originVerbs ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.verbs' AND version = 1"), 'key_name');
        return in_array(explode('/', (string)($this->events[$ev]['verb'] ?? ''))[0], $this->originVerbs, true);
    }

    /** Причины события (rita_causal), по порядку n. → list<id> */
    public function causes(string $ev): array
    {
        // Причинные связи в ходе реплики не меняются — один запрос на событие.
        $rows = $this->causeRows[$ev] ??= $this->mem->rows('SELECT cause FROM rita_causal WHERE effect = ? ORDER BY n, cause', [$ev]);
        foreach ($rows as $r) $this->trace->read("rita_causal:{$r['cause']}|{$ev}");
        return array_map(fn($r) => (string)$r['cause'], $rows);
    }

    /** Следствия события, по порядку n. → list<id> */
    public function effects(string $ev): array
    {
        $rows = $this->mem->rows('SELECT effect FROM rita_causal WHERE cause = ? ORDER BY n, effect', [$ev]);
        foreach ($rows as $r) $this->trace->read("rita_causal:{$ev}|{$r['effect']}");
        return array_map(fn($r) => (string)$r['effect'], $rows);
    }

    /** Основание записи выученного по его статусу (ворота RitaLearned): сама — self, догадка — hypothesis, иначе — сказано. */
    private static function basisOf(string $status): string { return match ($status) { 'self' => 'self', 'hypothesis' => 'hypothesis', default => 'told' }; }

    /** Записать связь, узнанную в разговоре. Общей она станет только после подтверждения (10-LEARNING). */
    public function learn(string $subj, string $rel, string $obj, string $status, string $source, ?int $qty = null): string
    {
        $n = (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ?', [$subj, $rel]) + 1;
        RitaLearned::of($this->mem, self::basisOf($status))->write('REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?,?,?,?,?,?,?,?)',
            [$subj, $rel, $obj, $qty, $n, $status, $source, $this->mem->revision()]);
        $this->mem->touch();
        return "rita_relation:{$subj}|{$rel}|{$obj}";
    }

    /** Новый контейнер из слова, которого не было в памяти. */
    public function newConcept(string $id, string $class, string $head, string $mods, ?string $gender, string $status, string $source, string $tail = ''): void
    {
        if (isset($this->concepts[$id])) return;
        $row = ['id' => $id, 'class' => $class, 'head' => $head, 'mods' => $mods, 'tail' => $tail, 'gender' => $gender,
            'status' => $status, 'source' => $source, 'rev' => $this->mem->revision(), 'note_ru' => null];
        RitaLearned::of($this->mem, self::basisOf($status))->write('REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?,?,?,?,?,?,?,?,?)',
            [$id, $class, $head, $mods, $tail, $gender, $status, $source, $row['rev']]);
        $this->concepts[$id] = $row;
        $this->indexConcept($id, $row);
    }

    public static function norm(string $s): string { return in_array($s, ['kb', 'confirmed'], true) ? 'known' : (in_array($s, ['candidate', 'self'], true) ? 'hypothesis' : $s); }

    public static function worst(string $a, string $b): string { return (self::STATUS[$a] ?? 5) >= (self::STATUS[$b] ?? 5) ? $a : $b; }
}
