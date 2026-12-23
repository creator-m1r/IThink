<?php
declare(strict_types=1);

/**
 * Текст → сущности (Т6 трансформера на сущностях, Rita/docs/57-ENTITY-TRANSFORMER.md, раздел 9, D-291r): готовый результат
 * чтения — для каждого предложения граф сущностей: именные группы → понятия картины мира (с ролью, предлогом, числом,
 * определителями и признаками-свойствами), глаголы → действия, кто что делает с чем (по дереву зависимостей).
 *
 * Два прохода, как два слоя внимания: первый находит однозначные сущности и область текста (самая частая область найденных
 * понятий), второй — выбирает смысл многозначных имён и голых слов с видами в контексте всего текста (RitaWorld::setContext:
 * область, понятия, слова — Т5). Каждая сущность несёт, как найдена (how): exact — по имени с признаками, context — смысл
 * выбран контекстом текста, genus — главное слово (признаки — свойства), kinds — общее имя видов, word — только слово,
 * name — имя собственное, unknown — не знаю.
 */
final class RitaTextEntities
{
    private RitaWord $word;
    private RitaWorld $world;
    private RitaSentence $parser;
    private RitaAdjective $adj;
    private ?array $orderCache = null;
    private array $capitals = [];
    private array $textCaps = [];

    public function __construct(private RitaMemory $mem, ?RitaWorld $world = null, ?RitaWord $word = null)
    {
        $tr = new RitaTrace();
        $this->word = $word ?? new RitaWord($mem);
        $this->world = $world ?? new RitaWorld($mem, $tr);
        $w = $this->word; $W = $this->world;
        $this->parser = new RitaSentence($w, $mem, $tr, fn($l) => $w->senses($l) !== [] || $W->findByName($l, []) !== null || $W->hasHead($l));
        $this->adj = new RitaAdjective($mem, $this->world, $this->word);
    }

    public function world(): RitaWorld { return $this->world; }

    /** Предложения текста (по . ! ? …), без ударений. */
    public static function sentences(string $text): array
    {
        // Ударение — знаком U+0301 или «+» перед гласной («м+уку»): для чтения не нужно.
        $text = preg_replace('/\+(?=[аеёиоуыэюяАЕЁИОУЫЭЮЯ])/u', '', str_replace("\u{0301}", '', $text));
        return array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?…])\s+/u', $text) ?: []), fn($x) => mb_strlen($x) > 1));
    }

    /** → {domain, sentences: [{text, entities, actions, frames}], stats} */
    public function read(string $text): array
    {
        $parsed = [];
        foreach (self::sentences($text) as $s) {
            try { $parsed[] = [$s, $this->parser->understand((new RitaPerceive())->units($s))]; }
            catch (Throwable $e) { $parsed[] = [$s, null]; }
        }
        // Проход 1: однозначные сущности текста и его область.
        $this->world->setContext(null);
        $found = []; $lemmas = [];
        foreach ($parsed as [, $u]) foreach ((array)($u['nps'] ?? []) as $np) {
            if (($np['kind'] ?? '') !== 'word') continue;
            $lemmas[] = (string)$np['head'];
            if (count($this->world->findAllByName((string)$np['head'], $this->mods($np))) === 1 && ($c = $this->world->findByName((string)$np['head'], $this->mods($np))) !== null) $found[$c] = ($found[$c] ?? 0) + 1;
        }
        $domain = $this->dominantDomain(array_keys($found));
        // Слова текста с заглавной не в начале предложения — имена (для первого слова предложения — по другим местам текста).
        $this->textCaps = [];
        foreach ($parsed as [, $u]) foreach ((array)($u['tree']['words'] ?? []) as $k => $x) if ($k > 0 && preg_match('/^\p{Lu}/u', (string)$x['word'])) $this->textCaps[mb_strtolower((string)$x['word'])] = true;
        // Проход 2: смысл в контексте всего текста.
        $this->world->setContext(['domain' => $domain ?? '', 'concepts' => array_slice(array_keys($found), 0, 40), 'lemmas' => array_values(array_unique($lemmas))]);
        $out = []; $st = ['entities' => 0, 'known' => 0, 'props' => 0, 'props_known' => 0, 'actions' => 0, 'actions_known' => 0];
        foreach ($parsed as [$s, $u]) {
            if ($u === null) { $out[] = ['text' => $s, 'error' => 'разбор']; continue; }
            $ents = [];
            $sentStart = count($this->history);
            // Слово с заглавной не в начале предложения, незнакомое словарю, — имя собственное («Эйлер нашёл…» — тоже,
            // если слово есть в тексте ещё раз с заглавной).
            $this->capitals = [];
            foreach ((array)($u['tree']['words'] ?? []) as $k => $x) if (preg_match('/^\p{Lu}/u', (string)$x['word']) && ($k > 0 || isset($this->textCaps[mb_strtolower((string)$x['word'])]))) $this->capitals[mb_strtolower((string)($x['lemma'] ?: $x['word']))] = true;
            foreach ((array)$u['nps'] as $i => $np) {
                $e = $this->entity($np);
                $e['i'] = $i;
                // Роль имени собственного — по дереву (разбор даёт ему роль «name»): подлежащее важно для указаний.
                if ($e['how'] === 'name') foreach ((array)($u['tree']['words'] ?? []) as $x) if (mb_strtolower((string)$x['word']) === mb_strtolower((string)($e['form'] ?? $e['head'])) && ($x['link'] ?? '') === 'nsubj') { $e['role'] = 'subj'; break; }
                // Указание («он», «она», «это») — на сущность до него: род и число совпадают, ближайшая, подлежащее важнее.
                if ($e['how'] === 'pointer' && ($ref = $this->antecedent($e['head'], $sentStart)) !== null) $e['ref'] = $ref;
                elseif (!in_array($e['how'], ['pointer', 'idiom', 'number', 'unknown'], true) && $e['id'] !== null) $this->history[] = ['id' => $e['id'], 'head' => $e['head'], 'role' => $e['role'], 'gender' => $this->gender($e['head'])];
                $ents[] = $e;
                $st['entities']++;
                if ($e['how'] !== 'unknown') $st['known']++;
                if ($e['how'] === 'pointer') { $st['pointers'] = ($st['pointers'] ?? 0) + 1; if (isset($e['ref'])) $st['pointers_ref'] = ($st['pointers_ref'] ?? 0) + 1; }
                foreach ($e['props'] as $p) { $st['props']++; if ($p['kind'] !== 'unknown') $st['props_known']++; }
            }
            $acts = [];
            foreach ((array)($u['tree']['words'] ?? []) as $x) {
                if (($x['pos'] ?? '') !== 'VERB') continue;
                $m = $this->world->verbMeaning((string)$x['lemma']);
                $acts[] = ['word' => $x['word'], 'lemma' => $x['lemma'], 'kind' => $m['kind'] ?? 'unknown', 'id' => $m['id'] ?? null, 'i' => $x['i'], 'link' => $x['link'] ?? null,
                    'grams' => array_values(array_unique(array_column(array_filter($this->word->analyze(mb_strtolower((string)$x['word'])), fn($a) => ($a['pos'] ?? '') === 'VERB'), 'gram')))];
                $st['actions']++;
                if ($m !== null) $st['actions_known']++;
            }
            // Сказуемое-признак — свойство подлежащего: «число оказалось простым», «город был большим и богатым»,
            // «вода холодная», «задача решена».
            foreach ($this->predicates((array)($u['tree']['words'] ?? [])) as [$subjLemma, $adjLemma]) {
                foreach ($ents as &$e) if ($e['head'] === $subjLemma) {
                    // Признак с именем вида («число оказалось простым» — простое число): сущность — этого вида.
                    $kind = $this->world->findByName($subjLemma, [$adjLemma]);
                    $am = $kind !== null && $kind !== $e['id'] ? ['kind' => 'class', 'id' => $kind, 'via' => $adjLemma] : $this->adj->meaning($adjLemma);
                    $e['props'][] = ['word' => $adjLemma, 'pred' => true] + ($am ?? ['kind' => 'unknown', 'id' => null]);
                    $st['props']++; if ($am !== null) $st['props_known']++;
                    break;
                }
                unset($e);
            }
            $out[] = ['text' => $s, 'entities' => $ents, 'actions' => $acts, 'frames' => $this->frames((array)($u['tree']['words'] ?? []), $ents, $acts), 'words' => (array)($u['tree']['words'] ?? [])];
        }
        $this->world->setContext(null);
        $this->history = [];
        return ['domain' => $domain, 'sentences' => $out, 'stats' => $st];
    }

    private array $history = [];
    private ?array $demonymRules = null;

    /** Основа названия жителя или последователя: «египтянин» → Египет, «вавилонянин» → Вавилон, «пифагореец» → Пифагор. */
    private function demonym(string $head): ?string
    {
        $this->demonymRules ??= array_map(fn($r) => [(string)$r['key_name'], explode('|', (string)$r['dir'])], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.demonym' AND version = 1 ORDER BY n"));
        foreach ($this->demonymRules as [$suf, $ends]) {
            if (!str_ends_with($head, $suf) || mb_strlen($head) - mb_strlen($suf) < 3) continue;
            $stem = mb_substr($head, 0, -mb_strlen($suf));
            // Беглая гласная основы: «египт-» — Египет.
            $stems = [$stem, mb_substr($stem, 0, -1) . 'е' . mb_substr($stem, -1)];
            foreach ($stems as $s) foreach ($ends as $e) {
                $base = $s . $e;
                if ($this->world->findByName($base, []) !== null) return $base;
                foreach ($this->word->analyze($base) as $a) if (($a['pos'] ?? '') === 'NOUN' && $a['lemma'] === $base && ($a['kind'] ?? '') === 'name') return $base;
            }
        }
        return null;
    }

    private function gender(string $head): ?string
    {
        foreach ($this->word->analyze($head) as $a) if (($a['pos'] ?? '') === 'NOUN' && !empty($a['gender'])) return (string)$a['gender'];
        return null;
    }

    /** Антецедент указания: он — м. р., она — ж. р., оно — ср. р., они — любое (мн.), это/этот/тот — последняя сущность. */
    private function antecedent(string $pron, int $sentStart): ?string
    {
        $want = ['он' => 'm', 'она' => 'f', 'оно' => 'n', 'его' => 'm', 'её' => 'f', 'ему' => 'm', 'ей' => 'f', 'им' => 'm', 'ним' => 'm', 'ней' => 'f'][$pron] ?? null;
        $any = in_array($pron, ['это', 'этот', 'эта', 'тот', 'та', 'они', 'их', 'им', 'такой'], true);
        if ($want === null && !$any) return null;
        // Сначала прошлое предложение (подлежащее важнее), затем раньше; сущности своего предложения — тоже кандидаты.
        $best = null; $bestScore = -INF;
        foreach ($this->history as $k => $h) {
            if ($want !== null && $h['gender'] !== null && $h['gender'] !== $want) continue;
            if ($want !== null && $h['gender'] === null) continue;
            $score = $k / 10 + ($h['role'] === 'subj' ? 1 : 0) + ($k >= $sentStart ? -0.5 : 0);
            if ($score > $bestScore) { $bestScore = $score; $best = $h['id']; }
        }
        return $best;
    }

    private function mods(array $np): array
    {
        return array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, (array)($np['mods'] ?? []))));
    }

    /** Сущность именной группы: понятие, как найдено, признаки-свойства, определители, роль. */
    private function entity(array $np): array
    {
        $head = (string)$np['head'];
        $mods = $this->mods($np);
        $e = ['head' => $head, 'mods' => $mods, 'role' => $np['role'] ?? null, 'prep' => $np['prep'] ?? null, 'num' => $np['num'] ?? null, 'cases' => (array)($np['cases'] ?? []),
            'det' => array_column((array)($np['det'] ?? []), 'role', 'lemma'), 'id' => null, 'how' => 'unknown', 'props' => []];
        if (($np['kind'] ?? '') === 'name') {
            // Имя в косвенном падеже («Александрией», «Евклида») — начальная форма по словарю: «Александрия», «Евклид».
            $an = array_values(array_filter($this->word->analyze(mb_strtolower($head)), fn($a) => ($a['pos'] ?? '') === 'NOUN'));
            if ($an !== []) { $l = (string)$an[0]['lemma']; $e['form'] = $head; $e['head'] = $head = mb_strtoupper(mb_substr($l, 0, 1)) . mb_substr($l, 1); }
            // Имя, которое есть в картине мира понятием («Египет» — страна), — сущность картины мира.
            $c = $this->world->findByName(mb_strtolower($head), []);
            $e['how'] = 'name'; $e['id'] = $c ?? 'name:' . $head;
            return $e;
        }
        // Местоимение во главе группы («тот», «весь», «никто», «он») — указание на сущность (кого — решает связь с прошлым
        // предложением), а не неизвестное слово.
        if (($np['pos'] ?? '') === 'PRON' || str_starts_with((string)($np['concept'] ?? ''), 'ptr:') || in_array((string)($np['class'] ?? ''), ['pointer'], true)) { $e['how'] = 'pointer'; $e['id'] = str_starts_with((string)($np['concept'] ?? ''), 'ptr:') ? (string)$np['concept'] : 'ptr:' . $head; return $e; }
        // Существительное-число и устойчивый оборот (данные word.number_noun, word.idiom).
        $this->orderCache ??= (function () { $o = []; foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE tbl IN ('word.number_noun', 'word.idiom') AND version = 1") as $r) $o[(string)$r['tbl']][(string)$r['key_name']] = (string)$r['dir']; return $o; })();
        if (isset($this->orderCache['word.number_noun'][$head])) { $e['how'] = 'number'; $e['id'] = 'num:' . $this->orderCache['word.number_noun'][$head]; return $e; }
        if (($np['prep'] ?? null) !== null && isset($this->orderCache['word.idiom'][$np['prep'] . ' ' . $head])) { $e['how'] = 'idiom'; $e['id'] = 'idiom:' . $this->orderCache['word.idiom'][$np['prep'] . ' ' . $head]; return $e; }
        // Наречие или определитель во главе группы («дальше», «какова», «остальные») — указание или обстоятельство.
        $an = $this->word->analyze($head);
        if (in_array((string)($np['pos'] ?? ''), ['ADV'], true) || ($an !== [] && array_filter($an, fn($x) => !in_array($x['pos'] ?? '', ['ADV', 'PART', 'CONJ'], true)) === [])) { $e['how'] = 'idiom'; $e['id'] = 'manner:' . $head; return $e; }
        $isDet = (bool)$this->mem->value("SELECT 1 FROM rita_order WHERE tbl = 'word.determiner' AND version = 1 AND key_name = ?", [$head]);
        if ($isDet) { $e['how'] = 'pointer'; $e['id'] = 'ptr:' . $head; return $e; }
        $all = $this->world->findAllByName($head, $mods);
        $exact = $this->world->findByName($head, $mods);
        // Голое слово без своего понятия, которому контекст текста выбрал вид («сумма» в тексте о рядах — частичная сумма), —
        // догадка контекста, а не точное имя.
        if ($exact !== null) { $e['id'] = $exact; $e['how'] = count($all) === 1 ? 'exact' : 'context'; if ($all === []) $e['kinds'] = array_slice($this->world->kindsByHead($head), 0, 5); return $e; }
        $bare = $this->world->findByName($head, []);
        if ($bare !== null) { $e['id'] = $bare; $e['how'] = count($this->world->findAllByName($head, [])) > 1 ? 'context' : 'genus'; }
        // Общее имя видов — контейнер, а не один из видов: какой именно — скажет контекст или человек.
        elseif (($kinds = $this->world->kindsByHead($head)) !== []) { $e['id'] = 'kinds:' . $head; $e['how'] = 'kinds'; $e['kinds'] = array_slice($kinds, 0, 5); }
        elseif (($bh = $this->world->byHead($head)) !== []) { $e['id'] = $bh[0]; $e['how'] = 'genus'; }
        elseif ($this->word->senses($head) !== []) { $e['id'] = (string)$this->word->senses($head)[0]['concept']; $e['how'] = 'word'; }
        // Житель или последователь (word.demonym): «египтянин» — человек из Египта, «пифагореец» — последователь Пифагора.
        elseif (($dm = $this->demonym($head)) !== null) { $e['id'] = 'obj:human'; $e['how'] = 'genus'; $e['of'] = $dm; }
        // Имя собственное из словаря имён («Эйлер», «Гильберт», «Аль-Хорезми»), не узнанное разбором как имя.
        elseif (array_filter($this->word->analyze($head), fn($x) => ($x['kind'] ?? '') === 'name') !== [] || preg_match('/^(аль|ибн|ван|фон|де)-/u', $head) || isset($this->capitals[$head])) { $e['id'] = 'name:' . $head; $e['how'] = 'name'; }
        // Признаки, не вошедшие в имя понятия, — свойства сущности.
        foreach ($mods as $m) {
            $a = $this->adj->meaning($m);
            $e['props'][] = ['word' => $m] + ($a ?? ['kind' => 'unknown', 'id' => null]);
        }
        return $e;
    }

    /** Пары (подлежащее, признак-сказуемое) по дереву: признак при глаголе-связке, однородный ему, или после существительного без глагола. */
    private function predicates(array $words): array
    {
        $by = [];
        foreach ($words as $x) $by[$x['i']] = $x;
        $hasVerb = array_filter($words, fn($x) => ($x['pos'] ?? '') === 'VERB') !== [];
        $subjOf = function (int $verb) use ($words): ?string { foreach ($words as $x) if (($x['head'] ?? null) === $verb && ($x['link'] ?? '') === 'nsubj') return (string)$x['lemma']; return null; };
        $out = []; $predAdj = [];
        foreach ($words as $x) {
            if (($x['pos'] ?? '') !== 'ADJ' || !is_int($x['head'] ?? null) || !isset($by[$x['head']])) continue;
            // Определитель («который», «каждый», «самый») — не признак-сказуемое.
            if ($this->mem->value("SELECT 1 FROM rita_order WHERE tbl = 'word.determiner' AND version = 1 AND key_name = ?", [(string)$x['lemma']])) continue;
            $h = $by[$x['head']];
            $s = null;
            if (($h['pos'] ?? '') === 'VERB') $s = $subjOf((int)$h['i']);
            elseif (($x['link'] ?? '') === 'conj' && isset($predAdj[$h['i']])) $s = $predAdj[$h['i']];
            elseif (!$hasVerb && ($h['pos'] ?? '') === 'NOUN' && $h['i'] < $x['i']) $s = (string)$h['lemma'];
            if ($s === null) continue;
            $predAdj[$x['i']] = $s;
            $out[] = [$s, (string)$x['lemma']];
        }
        return $out;
    }

    /** Кто — что делает — с чем: сказуемое и его зависимые-группы по дереву (nsubj, obj, obl). */
    private function frames(array $words, array $ents, array $acts): array
    {
        $byHeadWord = [];
        foreach ($words as $x) $byHeadWord[$x['i']] = $x;
        $entByLemma = [];
        foreach ($ents as $e) { $entByLemma[mb_strtolower((string)$e['head'])][] = $e; if (isset($e['form'])) $entByLemma[mb_strtolower((string)$e['form'])][] = $e; }
        $frames = [];
        $prevAct = null;
        foreach ($acts as $a) {
            $f = ['action' => $a['lemma'], 'kind' => $a['kind'], 'id' => $a['id'], 'subj' => null, 'obj' => [], 'obl' => []];
            $late = null;
            $subjAt = null;
            $ccAt = null;
            foreach ($words as $wx) {
                if (($wx['head'] ?? null) === $a['i'] && $wx['link'] === 'nsubj' && ($wx['i'] ?? 0) < $a['i']) $subjAt = (int)$wx['i'];
                if (($wx['head'] ?? null) === $a['i'] && ($wx['link'] ?? '') === 'cc') $ccAt = (int)$wx['i'];
            }
            foreach ($words as $x) {
                if (($x['head'] ?? null) !== $a['i']) continue;
                // Отрицание при глаголе (rita_order word.negation): «не появлялись» — смысл обратный.
                if ($this->mem->value("SELECT 1 FROM rita_order WHERE tbl = 'word.negation' AND version = 1 AND key_name = ?", [mb_strtolower((string)($x['lemma'] ?: $x['word']))])) { $f['neg'] = true; continue; }
                $ent = $entByLemma[mb_strtolower((string)($x['lemma'] ?: $x['word']))][0] ?? null;
                // Незнакомая сущность — по слову (word:камень): она всё равно участник события.
                $ref = $ent !== null ? ($ent['ref'] ?? ($ent['how'] === 'name' ? $ent['head'] : ($ent['id'] ?? 'word:' . $ent['head']))) : $x['lemma'];
                if ($x['link'] === 'nsubj') {
                    // В «изобрёл маятниковые часы и сформулировал принцип» имя между первым сказуемым и союзом второго —
                    // прямое дополнение первого сказуемого, а не подлежащее второго.
                    if (($a['link'] ?? '') === 'conj' && $prevAct !== null && $ccAt !== null && ($x['i'] ?? 0) > (int)$prevAct['i'] && ($x['i'] ?? 0) < $ccAt
                        && ($ent['prep'] ?? null) === null && in_array('acc', (array)($ent['cases'] ?? []), true)
                        && $frames !== [] && $frames[count($frames) - 1]['obj'] === []) {
                        $frames[count($frames) - 1]['obj'][] = $ref;
                        continue;
                    }
                    $f['subj'] = $ref;
                    if (($x['i'] ?? 0) > $a['i'] && in_array('acc', (array)($ent['cases'] ?? []), true)) $late = $ref;
                }
                elseif ($x['link'] === 'obj') $f['obj'][] = $ref;
                elseif (in_array($x['link'], ['obl', 'iobj'], true)) {
                    // Однородное именное подлежащее («физик и математик изобрёл»): слово без предлога после союза перед
                    // глаголом, у формы которого есть именительный падеж, — не косвенное дополнение сказуемого.
                    if ($subjAt !== null && ($x['i'] ?? 0) > $subjAt && ($x['i'] ?? 0) < $a['i'] && ($ent['prep'] ?? null) === null
                        && array_filter($words, fn($z) => ($z['pos'] ?? '') === 'CONJ' && (int)$z['i'] > $subjAt && (int)$z['i'] < (int)$x['i']) !== []
                        && array_filter($this->word->analyze(mb_strtolower((string)$x['word'])), fn($an) => ($an['pos'] ?? '') === 'NOUN' && str_starts_with((string)$an['gram'], 'nom')) !== []) {
                        continue;
                    }
                    $f['obl'][] = $ref;
                }
            }
            // Однородное сказуемое («кошка прыгнула и поймала мышь»): своего подлежащего нет — оно у первого глагола; имя
            // после глагола, которое может быть винительным, — дополнение, а не подлежащее (D-295r).
            $prev = $frames !== [] ? end($frames) : null;
            if (($a['link'] ?? '') === 'conj' && $prev !== null && $prev['subj'] !== null && ($f['subj'] === null || $late !== null)) {
                if ($late !== null) $f['obj'][] = $late;
                $f['subj'] = $prev['subj'];
            }
            $frames[] = $f;
            $prevAct = $a;
        }
        return $frames;
    }

    /** Самая частая область понятий текста (самая глубокая при равенстве). */
    private function dominantDomain(array $concepts): ?string
    {
        if ($concepts === []) return null;
        $cnt = [];
        foreach (array_slice($concepts, 0, 200) as $c) foreach ($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$c]) as $r) $cnt[(string)$r['domain']] = ($cnt[(string)$r['domain']] ?? 0) + 1;
        if ($cnt === []) return null;
        uksort($cnt, fn($a, $b) => [$cnt[$b], substr_count($b, '.')] <=> [$cnt[$a], substr_count($a, '.')]);
        $top = array_key_first($cnt);
        return $cnt[$top] >= 2 ? $top : null;
    }
}
