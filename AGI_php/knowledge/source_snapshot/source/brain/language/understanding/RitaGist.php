<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaGistLinks.php';

/**
 * База смысла (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 7, D-295r). Слово владельца: не хранить произведение как оно
 * написано, а хранить суть — сжатие с сохранением смысла: кто герой, куда попал, что делал, зачем, чем кончилось, вывод;
 * коды сущностей, которые декодируются обратно через слои смысла и дерево картины мира — в текст на любом языке, в 3D,
 * в ответы на вопросы; смысловые коды — векторы, к ним применяется трансформер на сущностях.
 *
 * Кодирование (read): текст → сущности и события (RitaTextEntities) → факты-коды: деятель, действие (act:* или verb:*),
 *   объекты, место (с предлогом и падежом), цель (придаточное «чтобы» — word.purpose), отрицание; указание «он/его» —
 *   к герою; значимость сущностей (деятель вдвое) и фактов; герой — самая значимая сущность-деятель; суть — схемы
 *   процессов (proc:a_*) действий. Слова текста не хранятся.
 * Вектор факта (vector): разреженный по осям ролей — agent, act, patient, place, goal, schema; значения — код и его роды
 *   (система систем). Сходство — IDF-Жаккар по осям, как у RitaVector.
 * Внимание (attend): вопрос — частичный вектор; веса фактов — softmax сходства (температура tau); ответ — заполнитель
 *   нужной роли у факта с наибольшим весом.
 * Декодирование (tell, answer): коды → слова слоя языка (ru — RitaSpeak); слоя нет — честно сказано, коды отдаются как есть.
 */
final class RitaGist
{
    private const AXES = ['agent' => 1.0, 'act' => 1.0, 'patient' => 0.8, 'place' => 0.8, 'time' => 0.5, 'goal' => 0.5, 'schema' => 0.4];
    /** Роли места (вопрос «где», «куда», «откуда»). */
    private const WHERE = ['place', 'dir', 'from', 'path'];

    /** @param callable(string, string, string): string $phrase понятие, падеж, число → слова (слой русского языка) */
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTextEntities $reader, private RitaProcessAbstract $abs, private $phrase, private ?RitaWord $word = null) {}

    private function order(string $tbl): array
    {
        return array_column($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]), 'dir', 'key_name');
    }

    /* ───────── Кодирование ───────── */

    /** Текст → смысл в базе. → {work, hero, facts, schemas} */
    public function read(string $text, string $work, string $title, string $kind = 'text'): array
    {
        $r = $this->reader->read($text);
        $purpose = $this->order('word.purpose');
        $causeW = array_keys($this->order('word.cause'));
        // Эпизоды полного текста: абзац — эпизод (номер предложения → номер абзаца).
        $epOf = []; $k0 = 0;
        foreach (preg_split('/\n\s*\n/u', $text) ?: [$text] as $ep => $par) { $cnt = count(RitaTextEntities::sentences($par)); for ($i = 0; $i < $cnt; $i++) $epOf[$k0 + $i] = $ep; $k0 += $cnt; }
        $facts = []; $sal = []; $lastName = null;
        $nameMark = $this->order('name.marker');
        $objCtl = $this->order('verb.object_control');
        $stray = [];
        foreach ($r['sentences'] as $k => $s) {
            $low = ' ' . mb_strtolower((string)$s['text']) . ' ';
            $rootN = null;
            $this->refMap = $this->sentenceRefs($s['entities'] ?? []);
            $names = array_values(array_unique(array_map(fn($e) => $this->code('name:' . $e['head']), array_filter($s['entities'] ?? [], fn($e) => ($e['how'] ?? '') === 'name'))));
            // Имя-лицо — имя без предлога («Фалес»), имя с предлогом — место или источник («в Милете», «из Египта»).
            $bare = array_values(array_unique(array_map(fn($e) => $this->code('name:' . $e['head']), array_filter($s['entities'] ?? [], fn($e) => ($e['how'] ?? '') === 'name' && ($e['prep'] ?? null) === null))));
            // Местоимение с предлогом («о нём», «с ним») — не подлежащее.
            $oblPtr = array_flip(array_map(fn($e) => (string)$e['ref'], array_filter($s['entities'] ?? [], fn($e) => str_starts_with((string)($e['id'] ?? ''), 'ptr:') && isset($e['ref']) && ($e['prep'] ?? null) !== null)));
            $viaPtr = array_flip(array_map(fn($e) => (string)$e['ref'], array_filter($s['entities'] ?? [], fn($e) => str_starts_with((string)($e['id'] ?? ''), 'ptr:') && isset($e['ref']))));
            foreach ($s['frames'] ?? [] as $j => $f) {
                $act = ($f['id'] ?? null) ? (string)$f['id'] : 'verb:' . $f['action'];
                $act = str_starts_with($act, 'obj:') ? 'verb:' . $f['action'] : $act;   // «убеждать» — не понятие-процесс, а действие
                // Код действия-слова — сам глагол текста: «разбил» — не «бил» (значение слова сведено к основе — она идёт в
                // вектор как род действия, а смысл приставки не теряется).
                $base = '';
                if (str_starts_with($act, 'verb:') && $act !== 'verb:' . $f['action']) { $base = $act; $act = 'verb:' . $f['action']; }
                $a = $s['actions'][$j] ?? null;
                // Слово без предлога в косвенном падеже перед сказуемым без подлежащего, не согласованное с ним числом, —
                // подлежащее, которого нет в словаре («Пар поднимается»: словарь знает только «пара»): слово как сказано.
                $f = $this->frameFix($s, $f);
                // «Котёнок был голодный и дрожал»: признак при связке, прочитанный именем, — не подлежащее второго
                // сказуемого; подлежащее — то же, что у связки, а признак остаётся при ней.
                if ($rootN !== null && ($facts[$rootN]['k'] ?? -1) === $k && is_string($f['subj']) && str_starts_with($f['subj'], 'word:')
                    && in_array(mb_strtolower(substr($f['subj'], 5)), array_map(fn($w) => $this->adjLemma((string)$w), (array)($facts[$rootN]['detail']['pred'] ?? [])), true)) $f['subj'] = $facts[$rootN]['sref'];
                if ($f['subj'] === null && ($sw = $this->strayHead($s, $f, $a)) !== null) { $f['subj'] = $sw[0]; $f['obl'] = array_values(array_filter($f['obl'], fn($o) => $o !== $sw[1])); $stray[$k] = $sw[0]; }
                $fact = ['n' => count($facts), 'k' => $k, 'ep' => $epOf[$k] ?? 0, 'agent' => $this->code($f['subj']), 'act' => $act, 'lemma' => (string)$f['action'], 'gram' => (string)(($a['grams'] ?? [''])[0] ?? ''),
                    'how' => $f['subj'] !== null ? 'text' : '', 'ptr' => array_values(array_filter(array_map(fn($e) => str_starts_with((string)($e['id'] ?? ''), 'ptr:') ? (string)$e['id'] : null, $s['entities'] ?? []))),
                    'patient' => array_slice(array_values(array_unique(array_filter(array_map(fn($x) => $this->code($x), $f['obj'])))), 0, 2), 'place' => [], 'goal_of' => null, 'neg' => !empty($f['neg']) ? 1 : 0,
                    'base' => $base, 'form' => mb_strtolower((string)($a['word'] ?? '')), 'wi' => (int)($a['i'] ?? -1), 'sref' => $f['subj'], 'detail' => $this->detail($s, $f, $a, $act)];
                // «Когда пар остывает, он становится водой»: «он» — подлежащее предыдущей части того же предложения, если оно
                // восстановлено как слово вне словаря (разбор указаний его не видел).
                if (isset($stray[$k]) && $f['subj'] !== null && isset($viaPtr[(string)$f['subj']]) && $fact['agent'] !== $stray[$k]) { $fact['agent'] = $stray[$k]; $fact['how'] = 'ptr'; $f['subj'] = $stray[$k]; }
                foreach ($f['obl'] as $o) {
                    $c = $this->code($o);
                    if ($c === '') continue;
                    $e = $this->entity($s['entities'] ?? [], (string)$o, true);
                    // Роль — по предлогу и падежу (rita_case_role): «по Плутарху» — источник, «через год» — время, «у бабушки» —
                    // место, «бабушке» — получатель, «палкой» — инструмент, «о числах» — тема.
                    [$role, $case] = $this->caseRole((string)($e['prep'] ?? ''), (array)($e['cases'] ?? []), $c);
                    if ($role === 'patient' || ($role === 'of' && ($e['prep'] ?? null) === null)) { if (count($fact['patient']) < 2 && !in_array($c, $fact['patient'], true)) $fact['patient'][] = $c; continue; }
                    if (count($fact['place']) < 3) $fact['place'][] = ['ref' => $c, 'prep' => $e['prep'] ?? null, 'case' => $case, 'role' => $role];
                }
                // Имя вместо обобщения: «живёт человек по имени Фалес» — деятель Фалес; «он» после имени — это имя, а не
                // обобщённое «человек» (связывание имени, Т6: имя конкретнее любого рода).
                if ($f['subj'] !== null && isset($oblPtr[(string)$f['subj']]) && !isset($viaPtr[(string)$f['subj']])) { $f['subj'] = null; $fact['agent'] = ''; $fact['how'] = ''; }
                elseif ($f['subj'] !== null && isset($oblPtr[(string)$f['subj']])) {
                    // То же лицо названо и местоимением с предлогом, и без — без предлога важнее; иначе — не подлежащее.
                    $plain = array_filter($s['entities'] ?? [], fn($e) => ($e['ref'] ?? null) === $f['subj'] && ($e['prep'] ?? null) === null);
                    if ($plain === []) { $f['subj'] = null; $fact['agent'] = ''; $fact['how'] = ''; }
                }
                // Рамка рассказа (время) деятелем не бывает: «в семнадцатом веке вычислили» — деятель не «век».
                if ($fact['agent'] !== '' && $this->frameWeight($fact['agent']) < 1.0) { $fact['place'][] = ['ref' => $fact['agent'], 'prep' => null, 'case' => 'nom']; $fact['agent'] = ''; $fact['how'] = ''; }
                // Неопределённо-личное предложение («о нём рассказывают», «его называют»): глагол во множественном числе без
                // подлежащего — деятель «люди вообще»; это не действие героя (грамматика русского языка, Виноградов).
                if ($f['subj'] === null && preg_match('/(^|_)(3p|pl)$/', $fact['gram']) && ($a['link'] ?? '') === 'root') { $fact['how'] = 'indef'; $fact['indef'] = true; }
                $marker = array_filter([...$fact['patient'], ...array_column($fact['place'], 'ref')], fn($c) => isset($nameMark[mb_strtolower((string)preg_replace('/^[a-z]+:/', '', $c))])) !== [];
                $used = [...$fact['patient'], ...array_column($fact['place'], 'ref')];
                $free = array_values(array_filter($names, fn($nm) => !in_array($nm, $used, true) || $marker));
                if ($fact['agent'] !== '' && !str_starts_with($fact['agent'], 'name:') && $this->world->concept($fact['agent']) !== null && $this->spec($fact['agent']) < 0.5) {
                    $free = $marker ? array_values(array_intersect($bare, $free)) : $free;
                    if ($marker && $free !== []) {
                        $fact['agent'] = $free[0]; $fact['how'] = 'name';
                        $drop = fn($c) => $c === $free[0] || isset($nameMark[mb_strtolower((string)preg_replace('/^[a-z]+:/', '', $c))]);
                        $fact['patient'] = array_values(array_filter($fact['patient'], fn($c) => !$drop($c)));
                        $fact['place'] = array_values(array_filter($fact['place'], fn($p) => !$drop($p['ref'])));
                    } elseif (isset($viaPtr[(string)$f['subj']]) && $lastName !== null) { $fact['agent'] = $lastName; $fact['how'] = 'ptr'; }
                }
                // Пустой деятель: «он» — последнее имя; иначе свободное имя предложения («Фалес измерил высоту…»).
                if (!empty($fact['indef'])) { }
                elseif ($fact['agent'] === '' && isset($viaPtr[(string)$f['subj']]) && $lastName !== null) { $fact['agent'] = $lastName; $fact['how'] = 'ptr'; }
                elseif ($fact['agent'] === '' && ($a['link'] ?? '') === 'root' && ($fr = array_values(array_diff($bare, $used))) !== []) { $fact['agent'] = $fr[0]; $fact['how'] = 'name'; }
                // Придаточное цели: «поехал в Петербург, чтобы учиться» — «учиться» цель «поехал»; деятель — тот же.
                $isGoal = $a !== null && !in_array($a['link'] ?? '', ['root', 'conj'], true) && $rootN !== null
                    && array_filter(array_keys($purpose), fn($w) => str_contains($low, ' ' . $w . ' ')) !== [];
                // Придаточное причины: «спит, потому что устала» — «устала» причина «спит» (слова — word.cause); деятель без
                // своего подлежащего — тот же.
                $isCause = $a !== null && ($a['link'] ?? '') !== 'root' && $rootN !== null && ($facts[$rootN]['k'] ?? -1) === $k
                    && $this->between((array)($s['words'] ?? []), (int)$facts[$rootN]['wi'], (int)$a['i'], $causeW);
                // Следствие: «солнце греет, поэтому снег тает» — главный факт предложения — причина этого (word.effect);
                // оба остаются событиями, связь — в подробностях следствия.
                if (!$isCause && $a !== null && ($a['link'] ?? '') !== 'root' && $rootN !== null && ($facts[$rootN]['k'] ?? -1) === $k
                    && $this->between((array)($s['words'] ?? []), (int)$facts[$rootN]['wi'], (int)$a['i'], array_keys($this->order('word.effect')))) $fact['detail']['because'] = $rootN;
                if ($isCause) { $fact['goal_of'] = $rootN; if ($fact['agent'] === '') $fact['agent'] = $facts[$rootN]['agent']; $fact['how'] = 'cause'; }
                elseif ($isGoal) { $fact['goal_of'] = $rootN; if ($fact['agent'] === '') { $fact['agent'] = $facts[$rootN]['agent']; $fact['how'] = 'goal'; } }
                // Объектный контроль: «бабушка попросила кошку поймать мышь», «мастер научил Ивана делать часы» — деятель
                // зависимого инфинитива — дополнение управляющего глагола (Rosenbaum 1967; Chomsky 1981).
                // Субъектный контроль («Фалес стал ждать», «начал считать», «хотел узнать»): деятель — тот же, что у управляющего.
                elseif ($a !== null && !in_array($a['link'] ?? '', ['root', 'conj'], true) && $fact['agent'] === '' && $rootN !== null && ($facts[$rootN]['k'] ?? -1) === $k && !isset($objCtl[$facts[$rootN]['lemma']]) && $facts[$rootN]['agent'] !== '') {
                    $fact['agent'] = $facts[$rootN]['agent']; $fact['how'] = 'control'; $fact['goal_of'] = $rootN; }
                elseif ($a !== null && !in_array($a['link'] ?? '', ['root', 'conj'], true) && $fact['agent'] === '' && $rootN !== null && ($facts[$rootN]['k'] ?? -1) === $k && isset($objCtl[$facts[$rootN]['lemma']]) && ($ctl = $facts[$rootN]['patient'][0] ?? (array_values(array_filter($facts[$rootN]['place'], fn($p) => !$p['prep']))[0]['ref'] ?? null)) !== null) {
                    // Дополнение без предлога, которое разбор счёл обстоятельством («научил Ивана»), — тоже управляемое.
                    foreach ($facts[$rootN]['place'] as $pi => $p) if ($p['ref'] === $ctl && !$p['prep']) { $facts[$rootN]['patient'][] = $ctl; unset($facts[$rootN]['place'][$pi]); $facts[$rootN]['place'] = array_values($facts[$rootN]['place']); }
                    $fact['agent'] = $ctl; $fact['how'] = 'control'; $fact['goal_of'] = $rootN; }
                $isRoot = (($a['link'] ?? '') === 'root' || $rootN === null) && $fact['goal_of'] === null;
                if ($fact['agent'] === '' && $fact['patient'] === [] && $fact['place'] === [] && $fact['goal_of'] === null) continue;
                // Однородное сказуемое без подлежащего — деятель предыдущего факта того же предложения.
                if ($fact['agent'] === '' && ($a['link'] ?? '') === 'conj' && $facts !== [] && end($facts)['k'] === $k && end($facts)['agent'] !== '') { $fact['agent'] = end($facts)['agent']; $fact['how'] = 'conj'; }
                $procs = array_column($this->mem->rows('SELECT process FROM rita_process_verb WHERE verb = ?', [$fact['lemma']]), 'process');
                $fact['schema'] = $procs !== [] ? (string)($this->abs->schemas($procs[0])[0] ?? '') : '';
                $facts[] = $fact;
                // Главный факт предложения — только записанный (пустой отброшен выше и главным не становится).
                if ($isRoot) $rootN = $fact['n'];
                // Значимость: упоминание × конкретность (имя — 1; общий род со многими видами — меньше); деятель — вдвое.
                // Источник сведений («по Плутарху») — не участник события: в значимость не идёт.
                $part = [$fact['agent'], ...$fact['patient'], ...array_column(array_filter($fact['place'], fn($p) => ($p['role'] ?? '') !== 'source'), 'ref')];
                foreach ($part as $i => $c) if ($c !== '' && (!str_starts_with($c, 'ptr:') || isset($this->order('gist.person')[$c]))) $sal[$c] = ($sal[$c] ?? 0) + ($i === 0 && $c === $fact['agent'] ? 2 : 1) * $this->spec($c) * $this->frameWeight($c);
                // Последнее лицо для «он»: имя-деятель (место «в Милете» лицом не становится).
                if (str_starts_with($fact['agent'], 'name:') && empty($fact['indef'])) $lastName = $fact['agent'];
            }
        }
        // Одно имя в разных падежах («Египет», «Египта», «Египте»; «Пифагор», «Пифагора») — одна сущность: основа
        // кратчайшей формы без двух последних букв (беглая гласная и окончание), не короче четырёх.
        $alias = $this->nameAliases(array_keys($sal));
        if ($alias !== []) {
            $map = fn(string $c) => $alias[$c] ?? $c;
            foreach ($facts as &$f) {
                $f['agent'] = $map($f['agent']);
                $f['patient'] = array_values(array_unique(array_map($map, $f['patient'])));
                foreach ($f['place'] as &$p) $p['ref'] = $map($p['ref']);
                unset($p);
                if (isset($f['detail']['pl'])) $f['detail']['pl'] = array_values(array_unique(array_map($map, $f['detail']['pl'])));
                foreach (['mods', 'of', 'num'] as $dk) if (isset($f['detail'][$dk])) $f['detail'][$dk] = array_combine(array_map($map, array_keys($f['detail'][$dk])), array_values($f['detail'][$dk]));
            }
            unset($f);
            $s2 = [];
            foreach ($sal as $c => $v) $s2[$map($c)] = ($s2[$map($c)] ?? 0) + $v;
            $sal = $s2;
        }
        // Указание («он», «его») — к самому значимому деятелю: герою.
        arsort($sal);
        $hero = '';
        // Герой — действующее лицо: имя или живое существо, бывшее деятелем; нет такого — главная тема (самая значимая
        // сущность не из рамки рассказа). Время («год», «век») — рамка, не герой.
        $agents = array_flip(array_column($facts, 'agent'));
        // Рассказчик («я», «мы» — gist.person) — лицо текста: указание на него не уходит к герою, и героем он быть может.
        $person = $this->order('gist.person');
        foreach ($sal as $c => $_) if (isset($agents[$c]) && (str_starts_with($c, 'name:') || isset($person[$c]) || $this->animate($c))) { $hero = $c; break; }
        // Тема — то, о чём говорится (подлежащее), а не обстоятельство: «вода закипает при ста градусах» — о воде.
        if ($hero === '') foreach ($sal as $c => $_) if ($c !== '' && isset($agents[$c]) && !str_starts_with($c, 'ptr:') && $this->frameWeight($c) === 1.0) { $hero = $c; break; }
        if ($hero === '') foreach ($sal as $c => $_) if (!str_starts_with($c, 'ptr:') && $this->frameWeight($c) === 1.0) { $hero = $c; break; }
        foreach ($facts as &$f) {
            if (str_starts_with($f['agent'], 'ptr:') && !isset($person[$f['agent']])) $f['agent'] = $hero;
            $f['patient'] = array_map(fn($c) => str_starts_with($c, 'ptr:') && !isset($person[$c]) ? $hero : $c, $f['patient']);
        }
        unset($f);
        // Принцип B теории связывания (Chomsky 1981): личное местоимение не указывает на подлежащее своего предложения —
        // «бабушка дала ей молока»: «ей» — не бабушка. Указание уходит к ближайшей другой значимой сущности.
        foreach ($facts as $i => &$f) {
            if ($f['ptr'] === [] || $f['agent'] === '') continue;
            $other = null;
            for ($j = $i - 1; $j >= 0 && $other === null; $j--) foreach ([$facts[$j]['agent'], ...$facts[$j]['patient']] as $c) if ($c !== '' && $c !== $f['agent'] && !str_starts_with($c, 'ptr:')) { $other = $c; break; }
            if ($other === null) continue;
            $f['patient'] = array_map(fn($c) => $c === $f['agent'] ? $other : $c, $f['patient']);
            foreach ($f['place'] as &$p) if ($p['ref'] === $f['agent']) { $p['ref'] = $other; $p['prep'] = null; $p['case'] = 'dat'; $p['role'] = 'recipient'; }
            unset($p);
        }
        unset($f);
        // Скрытая роль: пустой деятель восстанавливается вниманием по фактам до него (трансформер на сущностях).
        $facts = $this->recover($facts, $sal);
        $n = count($r['sentences']);
        foreach ($facts as &$f) {
            $f['score'] = array_sum(array_map(fn($c) => $sal[$c] ?? 0, array_unique([$f['agent'], ...$f['patient'], ...array_column($f['place'], 'ref')])))
                + ($f['schema'] !== '' ? 2 : 0) + ($f['k'] === 0 || $f['k'] === $n - 1 ? 1.5 : 0) + ($f['goal_of'] !== null ? 1 : 0);
            // Доверие к факту: прямо из текста — полностью; выведенный вниманием — меньше (ключевым он становится реже).
            $f['score'] *= ['text' => 1.0, 'name' => 0.95, 'ptr' => 0.9, 'conj' => 0.9, 'control' => 0.85, 'goal' => 0.9, 'cause' => 0.9, 'attend' => 0.6, 'indef' => 0.3][$f['how']] ?? 0.8;
            $f['vec'] = $this->vector($f, $facts);
        }
        unset($f);
        // Ключевой факт эпизода — самый значимый: сжатый код эпизода; остальные раскрывают его.
        $best = [];
        // Событие эпизода — не связка («было», «означает» — описание) и не неопределённо-личное «рассказывают».
        $event = fn($f) => $f['goal_of'] === null && $f['agent'] !== '' && ($f['how'] ?? '') !== 'indef' && !str_starts_with((string)$f['act'], 'aux:') && !str_starts_with((string)$f['act'], 'rel:');
        foreach ($facts as $i => $f) if ($event($f) && (!isset($best[$f['ep']]) || $f['score'] > $facts[$best[$f['ep']]]['score'])) $best[$f['ep']] = $i;
        foreach ($facts as $i => &$f) $f['key'] = in_array($i, $best, true) ? 1 : 0;
        unset($f);
        $schemas = array_count_values(array_filter(array_column($facts, 'schema')));
        arsort($schemas);
        $links = (new RitaGistLinks($this->mem))->extract($facts, $r['sentences']);
        $this->store($work, $title, $kind, $hero, array_keys($schemas), $facts, $sal);
        return ['work' => $work, 'hero' => $hero, 'facts' => $facts, 'links' => $links, 'schemas' => array_keys($schemas), 'salience' => $sal, 'sentences' => array_column($r['sentences'], 'text'), 'parsed' => $r['sentences']];
    }

    /**
     * Восстановление пустого деятеля вниманием: кандидаты — деятели прошлых фактов и герой; вес — значимость × близость
     * (0,6^расстояние) × (1 + сходство действия с тем, что кандидат уже делал, по родам действия). Каждый выбор сверяется
     * с простым правилом «деятель предыдущего факта» (rita_gist_rule agent.prev): стабильное совпадение делает правило
     * самостоятельным — внимание порождает алгоритм.
     */
    private function recover(array $facts, array $sal): array
    {
        $rule = $this->mem->row("SELECT * FROM rita_gist_rule WHERE id = 'agent.prev'");
        $tries = (int)($rule['tries'] ?? 0); $hits = (int)($rule['hits'] ?? 0);
        $actUp = fn(string $a) => array_values(array_unique([$a, ...($this->world->concept($a) !== null ? $this->world->genera($a) : [])]));
        foreach ($facts as $i => &$f) {
            if ($f['agent'] !== '' || $i === 0 || ($f['how'] ?? '') === 'indef') continue;
            $prev = '';
            for ($j = $i - 1; $j >= 0; $j--) if ($facts[$j]['agent'] !== '') { $prev = $facts[$j]['agent']; break; }
            $best = null; $bs = -1.0;
            $mine = $actUp((string)$f['act']);
            for ($j = $i - 1, $d = 1; $j >= 0 && $d <= 6; $j--, $d++) {
                $c = $facts[$j]['agent'];
                if ($c === '' || in_array($c, $f['patient'], true)) continue;
                $did = array_merge(...array_map(fn($x) => $x['agent'] === $c ? $actUp((string)$x['act']) : [], array_slice($facts, 0, $i)));
                $sim = $mine === [] ? 0 : count(array_intersect($mine, $did)) / count($mine);
                $s = ($sal[$c] ?? 1) * (0.6 ** ($d - 1)) * (1 + $sim);
                if ($s > $bs) { $bs = $s; $best = $c; }
            }
            if ($best === null) continue;
            $tries++; if ($best === $prev) $hits++;
            $f['agent'] = $best; $f['how'] = 'attend';
        }
        unset($f);
        if ($tries > 0) $this->mem->exec('REPLACE INTO rita_gist_rule (id, tries, hits, active, note_ru) VALUES (?, ?, ?, ?, ?)', ['agent.prev', $tries, $hits, $tries >= 20 && $hits / $tries >= 0.9 ? 1 : 0,
            'пустой деятель — деятель предыдущего факта: доля совпадений с выбором внимания; при 90 % на 20 случаях правило применяется само']);
        return $facts;
    }

    /**
     * Правки рамки действия по смыслу предложения (классы ошибок разбора, E-111):
     *  1) подлежащее прочитано словом, у которого эта форма — не именительный падеж, хотя у формы есть чтение в
     *     именительном («Рыбак вышел»: не «рыбок», а «рыбак») — берётся чтение в именительном;
     *  2) подлежащим стал признак-сказуемое предыдущей части («Котёнок был голодный и дрожал») — подлежащее то, чей это признак;
     *  3) дополнение только в дательном падеже («налила ему») — не объект действия, а получатель.
     */
    private function frameFix(array $s, array $f): array
    {
        $ents = $s['entities'] ?? [];
        if (is_string($f['subj']) && ($e = $this->entity($ents, $f['subj'])) !== null && ($x = $this->treeWord($s, $e)) !== null && $this->word !== null && ($e['how'] ?? '') !== 'name') {
            $an = array_values(array_filter($this->word->analyze(mb_strtolower((string)$x['word'])), fn($a) => ($a['pos'] ?? '') === 'NOUN'));
            $mine = array_filter($an, fn($a) => (string)$a['lemma'] === (string)$e['head'] && str_starts_with((string)$a['gram'], 'nom'));
            $other = array_values(array_filter($an, fn($a) => (string)$a['lemma'] !== (string)$e['head'] && str_starts_with((string)$a['gram'], 'nom')));
            if ($an !== [] && $mine === [] && $other !== []) $f['subj'] = $this->world->findByName((string)$other[0]['lemma'], []) ?? 'word:' . $other[0]['lemma'];
        }
        if (is_string($f['subj']) && str_starts_with($f['subj'], 'word:')) {
            $w = substr($f['subj'], 5);
            foreach ($ents as $e) foreach ((array)($e['props'] ?? []) as $p) if (!empty($p['pred']) && (string)($p['word'] ?? '') === $w && ($e['id'] ?? null) !== null) { $f['subj'] = (string)$e['id']; break 2; }
        }
        foreach ($f['obj'] as $i => $o) {
            $e = $this->entity($ents, (string)$o);
            if ($e !== null && (array)($e['cases'] ?? []) === ['dat']) { unset($f['obj'][$i]); $f['obl'][] = $o; }
        }
        $f['obj'] = array_values($f['obj']);
        return $f;
    }

    /** Начальная форма слова как прилагательного (по словарю) или null. */
    private function adjLemma(string $word): ?string
    {
        if ($this->word === null) return null;
        foreach ($this->word->analyze(mb_strtolower($word)) as $an) if (($an['pos'] ?? '') === 'ADJ') return mb_strtolower((string)$an['lemma']);
        return null;
    }

    /** Есть ли между двумя словами предложения (по номерам) одно из выражений: «…, потому что …». */
    private function between(array $words, int $from, int $to, array $marks): bool
    {
        if ($from < 0 || $to <= $from) return false;
        $mid = ' ' . implode(' ', array_map(fn($x) => mb_strtolower((string)$x['word']), array_filter($words, fn($x) => (int)$x['i'] > $from && (int)$x['i'] < $to))) . ' ';
        foreach ($marks as $m) if (str_contains($mid, ' ' . $m . ' ')) return true;
        return false;
    }

    /** Слово дерева разбора для участника (по главному слову), которого ещё не брали. */
    private function treeWord(array $s, ?array $e): ?array
    {
        if ($e === null) return null;
        $head = mb_strtolower((string)($e['form'] ?? $e['head'] ?? ''));
        foreach ((array)($s['words'] ?? []) as $x) if (mb_strtolower((string)$x['lemma']) === mb_strtolower((string)($e['head'] ?? '')) || mb_strtolower((string)$x['word']) === $head) return $x;
        return null;
    }

    /**
     * Подлежащее вне словаря: → [ссылка-слово, прежняя ссылка] или null. Условия: у сказуемого нет подлежащего; перед
     * ним — имя без предлога, прочитанное только в косвенном падеже множественного числа, а сказуемое —
     * в единственном (несогласованность — признак неверного чтения слова).
     */
    private function strayHead(array $s, array $f, ?array $a): ?array
    {
        if ($a === null || preg_match('/(^|_)(3p|pl)$/', (string)(($a['grams'] ?? [''])[0] ?? ''))) return null;
        foreach ($f['obl'] as $o) {
            $e = $this->entity($s['entities'] ?? [], (string)$o);
            $x = $this->treeWord($s, $e);
            if ($e === null || $x === null || ($e['prep'] ?? null) !== null || (int)$x['i'] >= (int)$a['i']) continue;
            if (array_intersect((array)($e['cases'] ?? []), ['nom', 'acc']) !== [] || (array)($x['feats']['number'] ?? []) !== ['pl']) continue;
            return ['word:' . mb_strtolower((string)$x['word']), $o];
        }
        return null;
    }

    /**
     * Подробности смысла факта, которые не помещаются в код участника: число («осколки»), признаки и числительные
     * («полную корзину», «при ста градусах»), зависимое имя («корзину грибов»), обстоятельства-наречия при действии
     * («вернулся домой», «снова становится»; место наречия относительно глагола сохраняется).
     * → {pl: [код], mods: {код: [лемма]}, num: {код: [числительное, имя — как в тексте]}, of: {код: [код, мн.]}, adv: [[лемма, до глагола]]}
     */
    private function detail(array $s, array $f, ?array $a, string $act = ''): array
    {
        $d = ['pl' => [], 'mods' => [], 'num' => [], 'of' => [], 'adv' => [], 'pred' => []];
        $words = (array)($s['words'] ?? []);
        foreach ([$f['subj'], ...$f['obj'], ...$f['obl']] as $ref) {
            $c = $this->code($ref);
            if ($c === '') continue;
            $e = $this->entity($s['entities'] ?? [], (string)$ref);
            $x = $this->treeWord($s, $e);
            if ($e === null || $x === null || str_starts_with((string)($e['id'] ?? ''), 'ptr:')) continue;
            if ((array)($x['feats']['number'] ?? []) === ['pl']) $d['pl'][] = $c;
            // Количество при имени — словами текста: «двух окуней», «ста градусах» (управление числительного — в самом тексте).
            $numLemmas = [];
            foreach ($words as $y) if (($y['link'] ?? '') === 'nummod' && (int)($y['head'] ?? -1) === (int)$x['i']) { $d['num'][$c] = [mb_strtolower((string)$y['word']), mb_strtolower((string)$x['word'])]; $numLemmas[] = mb_strtolower((string)$y['lemma']); }
            $mods = array_values(array_diff(array_filter(array_map(fn($m) => is_array($m) ? (string)($m['lemma'] ?? '') : (string)$m, (array)($e['mods'] ?? []))), $numLemmas));
            // Признак, вошедший в имя понятия («простое число»), повторно не называется.
            $own = $this->world->concept($c) !== null ? explode(' ', (string)$this->world->concept($c)['mods']) : [];
            $mods = array_values(array_diff($mods, $own));
            if ($mods !== []) $d['mods'][$c] = $mods;
            foreach ($words as $y) if (($y['link'] ?? '') === 'nmod' && (int)($y['head'] ?? -1) === (int)$x['i']) {
                foreach ($s['entities'] ?? [] as $e2) if (mb_strtolower((string)($e2['head'] ?? '')) === mb_strtolower((string)$y['lemma'])) {
                    $c2 = $this->code($e2['id'] ?? ('word:' . $e2['head']));
                    if ($c2 !== '' && $c2 !== $c) $d['of'][$c] = [$c2, (array)($y['feats']['number'] ?? []) === ['pl'] ? 1 : 0];
                    break;
                }
                break;
            }
        }
        // Наречие — при своём глаголе; если между ним и глаголом союз («принесла домой и налила»), оно относится к
        // ближайшему глаголу до себя.
        if ($a !== null) foreach ($words as $y) {
            if (($y['pos'] ?? '') !== 'ADV' || ($y['link'] ?? '') !== 'advmod' || ($y['class'] ?? '') === 'question') continue;
            // Слова рамки рассказа («однажды», «как-то») содержания не несут: база хранит смысл, а не текст.
            if (isset($this->order('gist.adv_skip')[mb_strtolower((string)$y['lemma'])])) continue;
            $own = (int)($y['head'] ?? -1);
            [$lo, $hi] = [min((int)$y['i'], $own), max((int)$y['i'], $own)];
            if (array_filter($words, fn($z) => ($z['pos'] ?? '') === 'CONJ' && (int)$z['i'] > $lo && (int)$z['i'] < $hi) !== []) {
                $before = array_filter($words, fn($z) => ($z['pos'] ?? '') === 'VERB' && (int)$z['i'] < (int)$y['i']);
                if ($before !== []) $own = (int)end($before)['i'];
            }
            if ($own === (int)$a['i']) $d['adv'][] = [mb_strtolower((string)$y['lemma']), (int)$y['i'] < (int)$a['i'] ? 1 : 0];
        }
        // Признак-сказуемое при связке («был голодный», «стала большой») — словом текста: слово после связки, которое
        // словарь читает прилагательным (разбор мог счесть его именем), без другого глагола между ними.
        if ($a !== null && $f['obj'] === [] && ($act === 'act:be' || isset($this->order('verb.link')[(string)$f['action']]))) {
            $used = array_map(fn($r) => mb_strtolower((string)($this->entity($s['entities'] ?? [], (string)$r)['head'] ?? '')), array_filter([$f['subj'], ...$f['obl']], 'is_string'));
            foreach ($words as $y) {
                if ((int)$y['i'] <= (int)$a['i']) continue;
                if (($y['pos'] ?? '') === 'VERB') break;
                if (in_array(mb_strtolower((string)$y['lemma']), $used, true) || !in_array($y['pos'] ?? '', ['ADJ', 'NOUN'], true)) continue;
                if ($this->adjLemma((string)$y['word']) !== null) $d['pred'][] = mb_strtolower((string)$y['word']);
            }
        }
        $d['pl'] = array_values(array_unique($d['pl']));
        return array_filter($d);
    }

    /**
     * Конкретность сущности 0…1: имя и слово — 1; понятие — 1 / (1 + ln(1 + видов / 10)): у «человека» и «вещи»
     * много видов — они общие и в сжатом смысле весят мало.
     */
    private array $specCache = [];
    private function spec(string $c): float
    {
        if (!str_starts_with($c, 'obj:')) return str_starts_with($c, 'name:') ? 1.0 : 0.6;
        // Делитель 10: у понятия базового уровня (кошка, дом — Rosch 1976) несколько видов — оно остаётся конкретным;
        // у «человека» (38 видов) и «вещи» (143) — общее (опыт E-27: при делителе 1 героем сказки становилась мышь).
        return $this->specCache[$c] ??= 1 / (1 + log(1 + (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$c]) / 10));
    }

    /**
     * Роль и падеж участника по предлогу (rita_case_role): из падежей слова — первый, при котором у предлога есть
     * строка; среди строк — первая по порядку, чей признак (time, person, source) у сущности есть.
     * @return array{0: string, 1: ?string} роль и падеж
     */
    private ?array $caseRows = null;
    private function caseRole(string $prep, array $cases, string $code): array
    {
        if ($this->caseRows === null) { $this->caseRows = []; foreach ($this->mem->rows('SELECT * FROM rita_case_role ORDER BY n') as $r) $this->caseRows[mb_strtolower((string)$r['prep'])][] = $r; }
        $rows = $this->caseRows[mb_strtolower($prep)] ?? [];
        $head = mb_strtolower((string)preg_replace(['/^[a-z]+:/', '/:[a-z_]+$/'], '', $this->world->concept($code)['head'] ?? $code));
        $has = fn(string $kind) => match ($kind) {
            '' => true,
            'time' => $this->frameWeight($code) < 1.0,
            'person' => str_starts_with($code, 'name:') || $this->animate($code),
            'source' => isset($this->order('gist.source_word')[$head]),
            default => false,
        };
        $cases = array_map(fn($c) => (string)preg_replace('/_(sg|pl)$/', '', (string)$c), $cases ?: ['acc']);
        foreach ($rows as $r) foreach ($cases as $c) if ($r['gram'] === $c && $has((string)$r['kind'])) return [(string)$r['role'], $c];
        // Строки нет — роль места по умолчанию, падеж — первый у слова.
        return [$prep === '' ? 'patient' : 'place', $cases[0] ?? null];
    }

    /** Замены ссылок предложения: смысл слова без уточнения, составное имя. */
    private array $refMap = [];

    /**
     * (А) Слово без уточнения — общее понятие: «метод» в тексте не «бутстреп-метод», «закон» — не «закон больших чисел»;
     * выбранный контекстом вид с признаками, которых в тексте нет, заменяется понятием с тем же главным словом без
     * признаков, а нет такого — словом (смысл не сужается без основания).
     * (Г) Соседние имена — одно имя: «Джон Мэчин», «Ада Лавлейс», «Леонардо Пизанский».
     */
    private function sentenceRefs(array $ents): array
    {
        $map = [];
        foreach ($ents as $e) {
            $id = (string)($e['id'] ?? '');
            $c = $id !== '' ? $this->world->concept($id) : null;
            if ($c !== null && (trim((string)$c['mods']) !== '' || trim((string)$c['tail']) !== '') && ($e['mods'] ?? []) === [] && in_array($e['how'] ?? '', ['context', 'kinds', 'genus'], true)) {
                $plain = $this->world->findByName((string)$c['head'], []);
                $map[$id] = $plain ?? 'word:' . $c['head'];
            }
        }
        $byI = [];
        foreach ($ents as $e) if (($e['how'] ?? '') === 'name' && isset($e['i'])) $byI[(int)$e['i']] = $e;
        foreach ($byI as $i => $e) if (isset($byI[$i + 1]) && ($byI[$i + 1]['prep'] ?? null) === null && ($e['prep'] ?? null) === null) {
            $full = 'name:' . mb_convert_case((string)$e['head'], MB_CASE_TITLE) . ' ' . mb_convert_case((string)$byI[$i + 1]['head'], MB_CASE_TITLE);
            foreach ([$e, $byI[$i + 1]] as $x) { $map['name:' . $x['head']] = $full; $map['name:' . mb_strtolower((string)$x['head'])] = $full; $map[(string)$x['head']] = $full; }
        }
        return $map;
    }

    /** Имена одной основы → каноническое (кратчайшее). */
    private function nameAliases(array $codes): array
    {
        $names = array_values(array_filter($codes, fn($c) => str_starts_with($c, 'name:')));
        usort($names, fn($a, $b) => mb_strlen($a) <=> mb_strlen($b));
        $canon = []; $alias = [];
        foreach ($names as $n) {
            $w = mb_substr($n, 5);
            $hit = null;
            foreach ($canon as $c) { $cw = mb_substr($c, 5); $st = mb_substr($cw, 0, max(4, mb_strlen($cw) - 2)); if (mb_strlen($cw) >= 4 && str_starts_with($w, $st) && mb_strlen($w) - mb_strlen($cw) <= 3) { $hit = $c; break; } }
            if ($hit === null) $canon[] = $n; else $alias[$n] = $hit;
        }
        return $alias;
    }

    /** Живое существо (род obj:living) — может быть героем. */
    private function animate(string $c): bool
    {
        return $this->world->concept($c) !== null && ($c === 'obj:living' || in_array('obj:living', $this->world->genera($c), true));
    }

    /**
     * Рамка рассказа — время, мера, число (роды из rita_order gist.frame): «в 1600 году», «через час» — не тема текста;
     * вес такой сущности 0,2, остальных — 1.
     */
    private array $frameCache = [];
    private function frameWeight(string $c): float
    {
        if (str_starts_with($c, 'num:')) return 0.2;
        // Слово без понятия — по слову из того же списка (gist.frame: «век», «год»).
        if (!str_starts_with($c, 'obj:')) return isset($this->order('gist.frame')[mb_strtolower((string)preg_replace('/^[a-z]+:/', '', $c))]) ? 0.2 : 1.0;
        if (isset($this->frameCache[$c])) return $this->frameCache[$c];
        $frame = array_keys($this->order('gist.frame'));
        $g = [$c, ...$this->world->genera($c)];
        return $this->frameCache[$c] = array_intersect($frame, $g) !== [] ? 0.2 : 1.0;
    }

    /** Код участника: понятие (obj:*), имя (name:Соня — с большой буквы), слово (word:трос); служебное — ''. */
    private function code(mixed $x): string
    {
        if (is_string($x) && isset($this->refMap[$x])) $x = $this->refMap[$x];
        if (!is_string($x) || $x === '' || str_starts_with($x, 'idiom:')) return '';
        if (str_starts_with($x, 'name:')) return 'name:' . mb_convert_case(substr($x, 5), MB_CASE_TITLE);
        if (str_contains($x, ':')) return $x;
        return preg_match('/^\p{Lu}/u', $x) ? 'name:' . $x : '';
    }

    private function entity(array $ents, string $ref, bool $oblique = false): ?array
    {
        // Сначала — местоимение, указавшее на сущность («дала ей»): его падеж, а не падеж самой сущности в другом месте.
        // Два указания на одно лицо («принесла его и налила ему»): обстоятельству — то, что не в винительном падеже.
        $ptr = array_values(array_filter($ents, fn($e) => (($e['ref'] ?? null) === $ref || ($e['id'] ?? null) === $ref) && str_starts_with((string)($e['id'] ?? ''), 'ptr:')));
        if ($oblique) foreach ($ptr as $e) if (!in_array('acc', (array)($e['cases'] ?? []), true)) return $e;
        if ($ptr !== []) return $ptr[0];
        foreach ($ents as $e) if (($e['id'] ?? null) === $ref || ($e['head'] ?? null) === $ref || ('name:' . ($e['head'] ?? '')) === $ref || ('word:' . ($e['head'] ?? '')) === $ref || ($e['ref'] ?? null) === $ref) return $e;
        return null;
    }

    /** Вектор факта: ось роли → код и его роды (место сущности в картине мира). */
    public function vector(array $f, array $all = []): array
    {
        $up = fn(string $c) => $c === '' ? [] : array_values(array_unique([$c, ...($this->world->concept($c) !== null ? array_slice($this->world->genera($c), 0, 6) : [])]));
        $v = ['agent' => $up($f['agent']), 'act' => array_values(array_unique(array_filter([...$up($f['act']), (string)($f['base'] ?? '')]))), 'patient' => array_merge(...array_map($up, $f['patient'] ?: [''])),
            'place' => array_merge(...array_map(fn($p) => $up($p['ref']), array_values(array_filter($f['place'], fn($p) => in_array($p['role'] ?? 'place', self::WHERE, true))) ?: [['ref' => '']])),
            'time' => array_merge(...array_map(fn($p) => $up($p['ref']), array_values(array_filter($f['place'], fn($p) => ($p['role'] ?? '') === 'time')) ?: [['ref' => '']])), 'schema' => $f['schema'] !== '' ? [$f['schema'], ...$this->abs->ancestors($f['schema'])] : []];
        $v['goal'] = $f['goal_of'] !== null && isset($all[$f['goal_of']]) ? $up($all[$f['goal_of']]['act']) : [];
        return array_filter($v);
    }

    private function store(string $work, string $title, string $kind, string $hero, array $schemas, array $facts, array $sal): void
    {
        $this->mem->exec('DELETE FROM rita_gist_fact WHERE work = ?', [$work]);
        $this->mem->exec('DELETE FROM rita_gist_ent WHERE work = ?', [$work]);
        $this->mem->exec('REPLACE INTO rita_gist_work (work, title, kind, hero, schemas, facts, at) VALUES (?, ?, ?, ?, ?, ?, ?)', [$work, $title, $kind, $hero, implode(',', $schemas), count($facts), date('c')]);
        $i = 0;
        $person = $this->order('gist.person');
        foreach ($sal as $c => $s) {
            if (str_starts_with($c, 'ptr:') && !isset($person[$c])) continue;
            $this->mem->exec('REPLACE INTO rita_gist_ent (work, ref, sal, role) VALUES (?, ?, ?, ?)', [$work, $c, $s, $c === $hero ? 'hero' : ($i < 3 ? 'main' : 'other')]);
            $i++;
        }
        foreach ($facts as $f) $this->mem->exec('REPLACE INTO rita_gist_fact (work, n, ep, is_key, agent, act, patient, place, goal_of, neg, lex, gram, how, schema_id, score, vec, vform, detail) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $work, $f['n'], $f['ep'], $f['key'], $f['agent'], $f['act'], json_encode($f['patient'], JSON_UNESCAPED_UNICODE), json_encode($f['place'], JSON_UNESCAPED_UNICODE),
            $f['goal_of'], $f['neg'], str_starts_with($f['act'], 'verb:') ? '' : $f['lemma'], $f['gram'], $f['how'], $f['schema'], round($f['score'], 3), json_encode($f['vec'], JSON_UNESCAPED_UNICODE),
            (string)($f['form'] ?? ''), json_encode($f['detail'] ?? [], JSON_UNESCAPED_UNICODE)]);
    }

    /* ───────── Чтение базы ───────── */

    public function work(string $work): ?array { return $this->mem->row('SELECT * FROM rita_gist_work WHERE work = ?', [$work]); }

    /** Произведение по названию (без кавычек и регистра). */
    public function byTitle(string $title): ?array
    {
        $t = $this->norm($title);
        foreach ($this->mem->rows('SELECT * FROM rita_gist_work') as $w) if ($this->norm((string)$w['title']) === $t) return $w;
        return null;
    }

    public function norm(string $s): string { return trim((string)preg_replace('/\s+/u', ' ', str_replace('ё', 'е', mb_strtolower(trim($s, " «»\"'.,!?"))))); }

    public function facts(string $work): array
    {
        return array_map(function ($r) {
            $r['patient'] = json_decode((string)$r['patient'], true) ?: [];
            $r['place'] = json_decode((string)$r['place'], true) ?: [];
            $r['vec'] = json_decode((string)$r['vec'], true) ?: [];
            $r['detail'] = json_decode((string)($r['detail'] ?? ''), true) ?: [];
            $r['n'] = (int)$r['n']; $r['goal_of'] = $r['goal_of'] === null ? null : (int)$r['goal_of'];
            return $r;
        }, $this->mem->rows('SELECT * FROM rita_gist_fact WHERE work = ? ORDER BY n', [$work]));
    }

    /**
     * Внимание по фактам произведения: запрос — частичный вектор {ось: [значения]}; вес факта — softmax сходства
     * (IDF-Жаккар по осям запроса, IDF — по фактам этой работы). → [{n, w, sim}] по убыванию веса.
     */
    public function attend(string $work, array $query, float $tau = 0.15, ?callable $filter = null): array
    {
        $facts = array_values(array_filter($this->facts($work), $filter ?? fn() => true));
        if ($facts === []) return [];
        $df = [];
        foreach ($facts as $f) foreach ($f['vec'] as $ax => $vals) foreach (array_unique($vals) as $v) $df[$ax][$v] = ($df[$ax][$v] ?? 0) + 1;
        $N = count($facts);
        $idf = fn(string $ax, string $v) => log(($N + 1) / (($df[$ax][$v] ?? 0) + 0.5));
        $sims = [];
        foreach ($facts as $f) {
            $num = 0.0; $den = 0.0;
            foreach ($query as $ax => $vals) {
                $w = self::AXES[$ax] ?? 0.5;
                $have = $f['vec'][$ax] ?? [];
                $inter = 0.0; $uni = 0.0;
                foreach (array_unique(array_merge($vals, $have)) as $v) { $i = max(0.05, $idf($ax, $v)); $uni += $i; if (in_array($v, $vals, true) && in_array($v, $have, true)) $inter += $i; }
                $num += $w * ($uni > 0 ? $inter / $uni : 0); $den += $w;
            }
            $sims[] = ['n' => $f['n'], 'sim' => $den > 0 ? $num / $den : 0.0, 'score' => (float)$f['score']];
        }
        $mx = max(array_column($sims, 'sim'));
        $z = 0.0;
        foreach ($sims as &$s) { $s['w'] = exp(($s['sim'] - $mx) / $tau); $z += $s['w']; }
        unset($s);
        foreach ($sims as &$s) $s['w'] = round($s['w'] / $z, 4);
        unset($s);
        usort($sims, fn($a, $b) => [$b['w'], $b['score']] <=> [$a['w'], $a['score']]);
        return $sims;
    }

    /* ───────── Декодирование ───────── */

    /** Код → слова слоя языка; $mods — признаки при имени («полную корзину»), согласуются слоем языка. */
    public function name(string $c, string $case = 'nom', bool $pl = false, array $mods = []): string
    {
        if ($c === '') return '';
        // Лицо текста («я» рассказа) называется словом слоя языка: в пересказе «я» значило бы саму Риту.
        if (str_starts_with($c, 'ptr:') && ($pw = $this->order('gist.person')[$c] ?? null) !== null) $c = 'word:' . $pw;
        if ($this->world->concept($c) === null) {
            // Имя и слово без понятия — склонение словарём (слой языка); имя сохраняет большую букву.
            $base = (string)preg_replace(['/^[a-z]+:/', '/:[a-z_]+$/'], '', $c);
            if ($mods !== [] && !str_starts_with($c, 'name:')) { try { return ($this->phrase)('lex:' . mb_strtolower($base), $case, $pl ? 'pl' : 'sg', $mods); } catch (Throwable) { } }
            $g = $case === 'nom' && !$pl ? null : $case . ($pl ? '_pl' : '_sg');
            $form = $g !== null && $this->word !== null ? $this->word->inflect(mb_strtolower($base), $g) : null;
            if ($form === null) return $base;
            return str_starts_with($c, 'name:') ? mb_strtoupper(mb_substr($form, 0, 1)) . mb_substr($form, 1) : $form;
        }
        try { return ($this->phrase)($c, $case, $pl ? 'pl' : 'sg', $mods); } catch (Throwable) { return (string)$this->world->concept($c)['head']; }
    }

    /** Количественное числительное («сто», «пять») — по словарю. */
    private function isNum(string $lemma): bool
    {
        return $this->word !== null && array_filter($this->word->analyze($lemma), fn($a) => ($a['pos'] ?? '') === 'NUM') !== [];
    }

    /**
     * Участник факта словами со всеми подробностями смысла: число, признаки, числительное, зависимое имя. Предложный
     * падеж после предлогов места (prep.loc) — местный («в лесу»). Количество («при ста градусах», «двух окуней») —
     * словами текста.
     */
    private function part(string $c, string $case, array $f, ?string $prep = null, bool $pl = false): string
    {
        if ($c === '') return '';
        $d = (array)($f['detail'] ?? []);
        $pl = $pl || in_array($c, (array)($d['pl'] ?? []), true);
        if ($case === 'prep' && $prep !== null && isset($this->order('prep.loc')[mb_strtolower($prep)])) $case = 'loc';
        // Количество — словами текста: падеж участника в речи тот же, что был в тексте.
        if (isset($d['num'][$c])) $s = implode(' ', (array)$d['num'][$c]);
        else $s = $this->name($c, $case, $pl, array_values(array_filter((array)($d['mods'][$c] ?? []), fn($m) => !$this->isNum((string)$m))));
        // Зависимое имя и его зависимое («закон движения планет») — цепочкой, каждое со своими признаками.
        for ($o = $c, $i = 0; isset($d['of'][$o]) && $i < 3; $o = (string)$d['of'][$o][0], $i++)
            $s .= ' ' . $this->name((string)$d['of'][$o][0], 'gen', !empty($d['of'][$o][1]), array_values(array_filter((array)($d['mods'][(string)$d['of'][$o][0]] ?? []), fn($m) => !$this->isNum((string)$m))));
        return $s;
    }

    /** Действие словами: код verb:* — сам глагол; act:* — слово-подсказка слоя языка; форма — время и род факта. */
    private function verb(array $f): string
    {
        $lemma = str_starts_with((string)$f['act'], 'verb:') ? substr((string)$f['act'], 5) : ((string)($f['lex'] ?? '') ?: (string)preg_replace('/^[a-z]+:/', '', (string)$f['act']));
        $g = (string)($f['gram'] ?? '');
        // Сказуемое — в той форме, в какой оно было в тексте (вид, время, возвратность сохраняются); начальная форма — по слову.
        if ($g !== 'inf' && (string)($f['vform'] ?? '') !== '') return (string)$f['vform'];
        $form = $g !== '' && $g !== 'inf' && $this->word !== null ? $this->word->inflect($lemma, $g) : null;
        return $form ?? $lemma;
    }

    /** Был ли в последнем ответе факт с выведенной, а не прочитанной ролью (допущение — проговаривается). */
    public bool $assumed = false;

    /** Простое предложение факта: (деятель) (наречие) (не) действие (наречие) объекты, обстоятельства. → [слова, источники] */
    private function clause(array $f, bool $withAgent): array
    {
        $verb = $this->verb($f);
        $neg = (int)$f['neg'] === 1 ? (string)array_key_first($this->order('word.negation')) . ' ' : '';
        $adv = (array)($f['detail']['adv'] ?? []);
        $pre = implode(' ', array_column(array_filter($adv, fn($x) => !empty($x[1])), 0));
        $post = implode(' ', array_column(array_filter($adv, fn($x) => empty($x[1])), 0));
        $w = [$withAgent ? $this->part((string)$f['agent'], 'nom', $f, null, (bool)preg_match('/(^|_)(3p|pl)$/', (string)($f['gram'] ?? ''))) : '', $pre, $neg . $verb, implode(' ', (array)($f['detail']['pred'] ?? [])), $post];
        // Именная часть при связке («был купцом», «стал учителем») — творительный падеж (verb.link).
        $base = str_starts_with((string)$f['act'], 'verb:') ? substr((string)$f['act'], 5) : (string)($f['lex'] ?? '');
        $link = $base !== '' && ($this->mem->value("SELECT 1 FROM rita_order WHERE tbl = 'verb.link' AND version = 1 AND key_name = ?", [$base]) !== null || (string)$f['act'] === 'act:be');
        foreach ($f['patient'] as $p) $w[] = $this->part((string)$p, $link ? 'ins' : 'acc', $f);
        // Источник сведений — вводным оборотом в начале («По преданию, Фалес бывал в Египте»), остальные роли — после.
        $src = [];
        foreach ($f['place'] as $p) {
            $part = ($p['prep'] ? $p['prep'] . ' ' : '') . $this->part((string)$p['ref'], (string)($p['case'] ?: 'loc'), $f, $p['prep'] ?? null);
            if (($p['role'] ?? '') === 'source') $src[] = $part; else $w[] = $part;
        }
        return [trim(implode(' ', array_filter($w, fn($x) => $x !== ''))), $src];
    }

    /** Факт словами: деятель, (не) действие, объекты, обстоятельства, цель («чтобы …») и причина («потому что …»). */
    public function factText(array $f, array $byN = []): string
    {
        if (($f['how'] ?? '') === 'attend') $this->assumed = true;
        [$s, $src] = $this->clause($f, true);
        if ($src !== []) $s = implode(', ', $src) . ', ' . $s;
        $kids = array_values(array_filter($byN, fn($g) => $g['goal_of'] === (int)$f['n']));
        // Зависимое действие: цель — «, чтобы учиться»; причина — «, потому что устала»; содержание просьбы или обучения
        // (объектный контроль) — «поймать мышь».
        $seen = [];
        foreach ($kids as $g) {
            $kind = $g['how'] === 'cause' ? 'cause' : ($g['how'] === 'control' ? 'control' : 'goal');
            if (isset($seen[$kind])) continue;
            $seen[$kind] = true;
            if ($kind === 'cause') $s .= ', ' . (string)array_key_first($this->order('word.cause')) . ' ' . $this->clause($g, false)[0];
            else $s .= ($kind === 'control' ? ' ' : ', ' . (string)array_key_first($this->order('word.purpose')) . ' ') . $this->clause(['gram' => 'inf'] + $g, false)[0];
        }
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1) . '.';
    }

    /**
     * Пересказ из базы смысла: о ком (герой и главные), главные факты в порядке произведения, суть (схемы).
     * Язык — слой декодирования: ru — слова; codes — коды как есть (язык-независимое представление).
     */
    public function tell(string $work, int $size = 5, string $lang = 'ru'): string
    {
        $w = $this->work($work);
        if ($w === null) return '';
        $facts = $this->facts($work);
        $byN = array_column($facts, null, 'n');
        $main = $this->keyFacts($facts, max(1, $size - 1));
        if ($lang === 'codes') return implode("\n", array_map(fn($f) => "{$f['n']}: {$f['agent']} {$f['act']}" . ($f['neg'] ? ' NOT' : '') . ($f['patient'] ? ' → ' . implode(',', $f['patient']) : '') . ($f['place'] ? ' @ ' . implode(',', array_column($f['place'], 'ref')) : '') . ($f['goal_of'] !== null ? " (цель {$f['goal_of']})" : ''), $facts));
        if ($lang !== 'ru') return 'Слоя языка «' . $lang . '» у меня ещё нет — могу отдать смысл кодами.';
        $ents = $this->mem->rows("SELECT ref FROM rita_gist_ent WHERE work = ? AND role IN ('hero', 'main') ORDER BY sal DESC", [$work]);
        $lines = [];
        if ($w['hero'] !== '') $lines[] = 'Главный герой — ' . $this->name((string)$w['hero']) . (count($ents) > 1 ? '; ещё: ' . implode(', ', array_map(fn($e) => $this->name((string)$e['ref']), array_filter($ents, fn($e) => $e['ref'] !== $w['hero']))) : '') . '.';
        foreach ($main as $f) $lines[] = $this->factText($f, $byN);
        $sch = $this->essence($facts);
        if ($sch !== []) $lines[] = 'По сути — ' . implode(', ', array_map(fn($s) => $this->abs->name($s), array_slice($sch, 0, 2))) . '.';
        return implode(' ', array_slice($lines, 0, max(1, $size + 1)));
    }

    /**
     * Суть — схемы процессов, которыми описана заметная часть событий: не меньше двух фактов и пятой части событий
     * (одно слово с побочным значением не делает рассказ о разбитой вазе «перемещением»).
     */
    private function essence(array $facts): array
    {
        $cnt = array_count_values(array_filter(array_column($facts, 'schema_id')));
        arsort($cnt);
        $ev = max(1, count($this->events($facts)));
        return array_keys(array_filter($cnt, fn($n) => $n >= 2 && $n / $ev >= 0.2));
    }

    /**
     * Сжатие по эпизодам: эпизоды по сумме значимости фактов, у каждого — ключевой факт; эпизодов меньше, чем нужно, —
     * добираются самые значимые факты. Порядок — как в произведении.
     */
    private function keyFacts(array $facts, int $k): array
    {
        $epScore = [];
        foreach ($facts as $f) $epScore[(int)$f['ep']] = ($epScore[(int)$f['ep']] ?? 0) + (float)$f['score'];
        arsort($epScore);
        $keys = array_column(array_filter($facts, fn($f) => (int)$f['is_key'] === 1), null, 'ep');
        $pick = [];
        foreach (array_keys($epScore) as $ep) { if (count($pick) >= $k) break; if (isset($keys[$ep])) $pick[$keys[$ep]['n']] = $keys[$ep]; }
        if (count($pick) < $k) {
            $rest = array_values(array_filter($facts, fn($f) => $f['goal_of'] === null && $f['agent'] !== '' && $f['how'] !== 'indef' && !str_starts_with((string)$f['act'], 'aux:') && !isset($pick[$f['n']])));
            usort($rest, fn($a, $b) => [$b['score'], $a['n']] <=> [$a['score'], $b['n']]);
            foreach (array_slice($rest, 0, $k - count($pick)) as $f) $pick[$f['n']] = $f;
        }
        ksort($pick);
        return array_values($pick);
    }

    /** Раскрытие эпизода: все факты эпизода по порядку — полное содержание из кодов. */
    public function expand(string $work, int $ep): string
    {
        $facts = $this->facts($work);
        $byN = array_column($facts, null, 'n');
        return implode(' ', array_map(fn($f) => $this->factText($f, $byN), array_filter($facts, fn($f) => (int)$f['ep'] === $ep && $f['goal_of'] === null)));
    }

    /* ───────── Смысл текста: о чём, роли, вопросы по ролям (D-392p) ───────── */

    /** Шаблон речи о тексте (rita_mind_say, ключи text.*): слова — данные. */
    public function sayText(string $key, array $vars = []): string
    {
        $t = (string)($this->mem->value('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = 1', ['text.' . $key]) ?? '');
        return strtr($t, array_combine(array_map(fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []);
    }

    /** События текста: главные факты (не цель, не причина, не «рассказывают»), у которых есть деятель. */
    private function events(array $facts): array
    {
        return array_values(array_filter($facts, fn($f) => $f['goal_of'] === null && $f['agent'] !== '' && ($f['how'] ?? '') !== 'indef'));
    }

    /** Предложение для вставки в середину фразы: без точки, с малой буквы (имя собственное — с большой). */
    private function inner(array $f, array $byN): string
    {
        $t = rtrim($this->factText($f, $byN), '.');
        return str_starts_with((string)$f['agent'], 'name:') ? $t : mb_strtolower(mb_substr($t, 0, 1)) . mb_substr($t, 1);
    }

    /** Рассказ ли это: герой — лицо (имя, рассказчик) или живое существо, и он действует. Иначе — описание предмета. */
    public function story(string $work): bool
    {
        $hero = (string)($this->work($work)['hero'] ?? '');
        if ($hero === '' || array_filter($this->events($this->facts($work)), fn($f) => $f['agent'] === $hero) === []) return false;
        return str_starts_with($hero, 'name:') || isset($this->order('gist.person')[$hero]) || $this->animate($hero);
    }

    /**
     * О чём текст. Рассказ (герой — лицо или живое существо и он действует): «о том, как» + завязка — первое событие
     * героя, и другие главные сущности. Описание (предмет или явление): тема — главные сущности-подлежащие, и первое,
     * что о них сказано.
     */
    public function about(string $work): string
    {
        $w = $this->work($work);
        $facts = $this->facts($work);
        $ev = $this->events($facts);
        if ($w === null || $ev === []) return $this->sayText('none');
        $byN = array_column($facts, null, 'n');
        $hero = (string)$w['hero'];
        $mine = array_values(array_filter($ev, fn($f) => $f['agent'] === $hero));
        $agents = array_flip(array_column($ev, 'agent'));
        $ents = array_column($this->mem->rows("SELECT ref FROM rita_gist_ent WHERE work = ? AND role IN ('hero', 'main') ORDER BY sal DESC", [$work]), 'ref');
        if ($this->story($work)) {
            $out = $this->sayText('about_story', ['fact' => $this->inner($mine[0], $byN)]);
            // Другие действующие лица, которых завязка не назвала.
            $named = [$mine[0]['agent'], ...$mine[0]['patient'], ...array_column($mine[0]['place'], 'ref')];
            $more = array_values(array_filter($ents, fn($c) => !in_array($c, $named, true) && isset($agents[$c])));
            if ($more !== []) $out .= ' ' . $this->sayText('about_more', ['ents' => implode($this->sayText('and'), array_map(fn($c) => $this->name((string)$c), array_slice($more, 0, 2)))]);
            return $out;
        }
        $topic = array_values(array_filter($ents, fn($c) => isset($agents[$c]) && $this->frameWeight((string)$c) === 1.0));
        if ($topic === []) $topic = [$ev[0]['agent']];
        usort($topic, fn($a, $b) => array_search($a, array_column($ev, 'agent'), true) <=> array_search($b, array_column($ev, 'agent'), true));
        return $this->sayText('about_topic', ['ents' => implode($this->sayText('and'), array_map(fn($c) => $this->name((string)$c), array_slice($topic, 0, 2))), 'fact' => $this->factText($ev[0], $byN)]);
    }

    /**
     * Смысл предложения по ролям: кто — действие — над чем — где, когда, зачем, почему. Названия ролей — gist.role.
     * Текст из нескольких предложений — о чём он (about).
     */
    public function sense(string $work): string
    {
        $facts = $this->facts($work);
        $ev = $this->events($facts);
        if ($ev === []) return $this->sayText('none');
        if ((string)($this->work($work)['kind'] ?? '') !== 'sentence' && count($ev) > 2) return $this->about($work);
        $byN = array_column($facts, null, 'n');
        $label = $this->order('gist.role');
        $out = [];
        foreach (array_slice($ev, 0, 2) as $f) {
            $roles = [];
            $add = function (string $role, string $value) use (&$roles, $label) { if ($value !== '' && isset($label[$role])) $roles[] = $this->sayText('role', ['name' => $label[$role], 'value' => $value]); };
            $add('agent', $this->part((string)$f['agent'], 'nom', $f));
            $neg = (int)$f['neg'] === 1 ? (string)array_key_first($this->order('word.negation')) . ' ' : '';
            $add('act', $neg . $this->verb($f));
            foreach ($f['patient'] as $p) $add('patient', $this->part((string)$p, 'acc', $f));
            foreach ($f['place'] as $p) $add(isset($label[(string)($p['role'] ?? '')]) ? (string)$p['role'] : 'other', ($p['prep'] ? $p['prep'] . ' ' : '') . $this->part((string)$p['ref'], (string)($p['case'] ?: 'loc'), $f, $p['prep'] ?? null));
            foreach ((array)($f['detail']['adv'] ?? []) as $a) $add('manner', (string)$a[0]);
            foreach ($byN as $g) if ($g['goal_of'] === (int)$f['n']) $add($g['how'] === 'cause' ? 'cause' : 'goal', $this->clause(($g['how'] === 'cause' ? [] : ['gram' => 'inf']) + $g, false)[0]);
            $out[] = $this->sayText('sense', ['fact' => $this->factText($f, $byN), 'roles' => implode($this->sayText('role_sep'), $roles)]);
        }
        return implode(' ', $out);
    }

    /**
     * Вопрос о тексте по ролям (трансформер на сущностях: вопрос — частичный факт с пустой ролью). Глагол вопроса —
     * действие (слова «делать», «случиться» — любое действие, gist.verb_any); названные участники и наречия — известные
     * роли; ответ — факты текста с наибольшим совпадением, целиком: в предложении факта есть и спрошенная роль.
     * $why — вопрос о причине или цели: у найденного факта называется придаточное цели или причины, обстоятельство цели
     * или причины; нет их — предыдущее событие как предположение (сказано прямо, что в тексте причина не названа).
     * → текст ответа; '' — факта для ответа в тексте нет.
     */
    public function ask(string $work, string $question, bool $why = false): string
    {
        $facts = $this->facts($work);
        if ($facts === []) return '';
        $byN = array_column($facts, null, 'n');
        $hero = (string)($this->work($work)['hero'] ?? '');
        $q = $this->reader->read($question)['sentences'][0] ?? null;
        if ($q === null || isset($q['error'])) return '';
        $this->refMap = [];
        $frame = null; $act = null;
        foreach ($q['frames'] ?? [] as $j => $f) { if ($frame === null || (($q['actions'][$j]['link'] ?? '') === 'root')) { $frame = $f; $act = $q['actions'][$j] ?? null; } if (($q['actions'][$j]['link'] ?? '') === 'root') break; }
        // Разбор не нашёл действия, а слово вопроса читается глаголом, который есть в тексте («Кто спас рыбака?»: «спас» —
        // не имя): чтение слова выбирает текст. Иначе («Что такое сыр?») — вопрос о мире, а не о событиях текста.
        if ($frame === null && $this->word !== null) {
            $actsOf = [];
            foreach ($facts as $f) $actsOf[str_starts_with((string)$f['act'], 'verb:') ? substr((string)$f['act'], 5) : (string)$f['lex']] = true;
            foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower($question), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $qw) foreach ($this->word->analyze($qw) as $an)
                if (($an['pos'] ?? '') === 'VERB' && isset($actsOf[(string)$an['lemma']])) {
                    $frame = ['action' => (string)$an['lemma'], 'id' => null, 'subj' => null, 'obl' => [],
                        'obj' => array_values(array_map(fn($e) => $e['id'] ?? ('word:' . ($e['head'] ?? '')), array_filter($q['entities'] ?? [], fn($e) => mb_strtolower((string)($e['head'] ?? '')) !== $qw)))];
                    break 2;
                }
        }
        if ($frame === null) return '';
        $known = [];
        foreach ($facts as $f) foreach ([$f['agent'], ...$f['patient'], ...array_column($f['place'], 'ref'), ...array_column((array)($f['detail']['of'] ?? []), 0)] as $c) if ($c !== '') $known[$c] = true;
        // Участники вопроса: по рамке глагола; без глагола — все сущности вопроса. Указание («он») — герой.
        $parts = [];
        $refs = $frame !== null ? [[$frame['subj'], 'agent'], ...array_map(fn($x) => [$x, 'other'], [...$frame['obj'], ...$frame['obl']])]
            : array_map(fn($e) => [$e['id'] ?? ('word:' . ($e['head'] ?? '')), 'other'], $q['entities'] ?? []);
        foreach ($refs as [$ref, $role]) {
            $c = $this->code($ref);
            // Слово вне словаря в вопросе стоит в другой форме («паром») — ищем сущность текста по общей основе.
            if ($c !== '' && !isset($known[$c]) && preg_match('/^(word|name):(.+)$/u', $c, $m)) {
                $e = $this->entity($q['entities'] ?? [], (string)$ref);
                foreach ([mb_strtolower($m[2]), mb_strtolower((string)($this->treeWord($q, $e)['word'] ?? ''))] as $form)
                    foreach (array_keys($known) as $kc) if ($form !== '' && preg_match('/^(word|name):(.+)$/u', (string)$kc, $km) && mb_strlen($km[2]) >= 3 && str_starts_with($form, mb_strtolower($km[2]))) { $c = (string)$kc; break 2; }
            }
            if (str_starts_with($c, 'ptr:')) $c = $hero;
            if ($c !== '' && !str_starts_with($c, 'q:')) $parts[$c] = $role;
        }
        $adv = [];
        foreach ((array)($q['words'] ?? []) as $y) if (($y['pos'] ?? '') === 'ADV' && ($y['class'] ?? '') !== 'question') $adv[] = mb_strtolower((string)$y['lemma']);
        $lemma = $frame !== null ? (string)$frame['action'] : '';
        $generic = $frame === null || isset($this->order('gist.verb_any')[$lemma]);
        $qid = $frame !== null && ($frame['id'] ?? null) ? (string)$frame['id'] : null;
        if ($generic && array_intersect_key($parts, $known) === [] && $adv === []) return '';
        // Only enforce the subject role when the question itself has an explicit object gap.
        $subjectCertain = false;
        if ($act !== null && ($frame['subj'] ?? null) !== null) {
            $subject = $this->entity($q['entities'] ?? [], (string)$frame['subj']);
            $cases = (array)($subject['cases'] ?? []);
            foreach ((array)($q['words'] ?? []) as $y) {
                if (($y['class'] ?? '') === 'question' && ($y['link'] ?? '') === 'obj'
                    && ($y['head'] ?? null) === ($act['i'] ?? null) && $cases === ['nom']) $subjectCertain = true;
            }
        }
        $rows = [];
        foreach ($facts as $f) {
            $sc = 0.0;
            if (!$generic) {
                $fl = str_starts_with((string)$f['act'], 'verb:') ? substr((string)$f['act'], 5) : (string)$f['lex'];
                if ($fl === $lemma) $sc += 2;
                elseif ($qid !== null && ($qid === $f['act'] || in_array($qid, (array)($f['vec']['act'] ?? []), true))) $sc += 1.5;
                else continue;   // другое действие — не ответ на этот вопрос
            }
            $others = [...$f['patient'], ...array_column($f['place'], 'ref'), ...array_column((array)($f['detail']['of'] ?? []), 0)];
            $hit = 0;
            foreach ($parts as $c => $role) {
                if ($subjectCertain && $role === 'agent' && isset($known[$c]) && $c !== $f['agent']) continue 2;
                if ($c === $f['agent']) { $sc += $role === 'agent' ? 1.5 : 1; $hit++; }
                elseif (in_array($c, $others, true)) { $sc += $role === 'agent' ? 1 : 1.5; $hit++; }
                elseif (isset($known[$c])) continue 2;   // участник вопроса отсутствует в этом событии
            }
            foreach ($adv as $a) if (in_array($a, array_column((array)($f['detail']['adv'] ?? []), 0), true)) { $sc += 1; $hit++; }
            if ($generic && $hit === 0) continue;
            $rows[] = ['n' => (int)$f['n'], 'sc' => $sc];
        }
        if ($rows === []) return '';
        $max = max(array_column($rows, 'sc'));
        $top = array_values(array_filter($rows, fn($r) => $r['sc'] >= $max - 0.01));
        // Придаточное (цель, причина) отвечает своим главным фактом: в его предложении есть всё.
        $main = fn(int $n) => $byN[$n]['goal_of'] !== null && isset($byN[$byN[$n]['goal_of']]) ? (int)$byN[$n]['goal_of'] : $n;
        if ($why) {
            $ns = array_values(array_unique(array_map(fn($r) => $main($r['n']), $top)));
            $answers = [];
            foreach ($ns as $n) {
                $f = $byN[$n];
                $kids = array_filter($byN, fn($g) => $g['goal_of'] === (int)$f['n'] && in_array($g['how'], ['cause', 'goal'], true));
                $whyRole = $this->order('gist.why_role');
                if ($kids !== [] || array_filter($f['place'], fn($p) => isset($whyRole[(string)($p['role'] ?? '')])) !== []) $answers[] = $this->factText($f, $byN);
                else {
                    $prefix = count($ns) > 1 ? $this->factText($f, $byN) . ' ' : '';
                    if (isset($f['detail']['because'], $byN[(int)$f['detail']['because']])) $answers[] = $prefix . $this->sayText('why_because', ['fact' => $this->inner($byN[(int)$f['detail']['because']], $byN)]);
                    else {
                        $prev = array_values(array_filter($this->events($facts), fn($x) => (int)$x['n'] < (int)$f['n']));
                        $answers[] = $prefix . ($prev === [] ? $this->sayText('why_none') : $this->sayText('why_prev', ['fact' => $this->factText(end($prev), $byN)]));
                    }
                }
            }
            return implode(' ', $answers);
        }
        $ns = array_values(array_unique(array_map(fn($r) => $main($r['n']), $top)));
        sort($ns);
        return implode(' ', array_map(fn($n) => $this->factText($byN[$n], $byN), array_slice($ns, 0, 3)));
    }

    /** Ответ на вопрос о произведении из базы смысла: hero | where | why | what | end | lesson | tell. */
    public function answer(string $work, string $intent, int $size = 5, array $verbs = []): string
    {
        // Глаголы вопроса — ось «действие» запроса внимания: «куда он поехал?» ищет поездку, а не любое место.
        $actQ = [];
        foreach ($verbs as $v) { $m = $this->world->verbMeaning($v); $c = $m !== null && in_array($m['kind'], ['action', 'event'], true) ? (string)$m['id'] : 'verb:' . $v; $actQ = array_merge($actQ, [$c, 'verb:' . $v, ...($this->world->concept($c) !== null ? $this->world->genera($c) : [])]); }
        $w = $this->work($work);
        if ($w === null) return '';
        $hero = (string)$w['hero'];
        $facts = $this->facts($work);
        $byN = array_column($facts, null, 'n');
        $heroVec = $hero !== '' ? ['agent' => [$hero, ...($this->world->concept($hero) !== null ? $this->world->genera($hero) : [])]] : [];
        if ($actQ !== []) $heroVec['act'] = array_values(array_unique($actQ));
        switch ($intent) {
            case 'hero':
                if ($hero === '') return 'Героя я в этом не нашла.';
                $first = array_values(array_filter($facts, fn($f) => $f['agent'] === $hero))[0] ?? null;
                return 'Главный герой — ' . $this->name($hero) . ($first !== null ? '. ' . $this->factText($first, $byN) : '.');
            case 'where':
                $att = $this->attend($work, $heroVec, 0.15, fn($f) => array_filter($f['place'], fn($p) => in_array($p['role'] ?? 'place', self::WHERE, true)) !== []);
                if ($att === []) return 'О месте в нём ничего не сказано.';
                return $this->factText($byN[$att[0]['n']], $byN);
            case 'why':
                $g = array_values(array_filter($facts, fn($f) => $f['goal_of'] !== null));
                if ($g === []) return 'Зачем — в нём не сказано.';
                $att = $this->attend($work, $heroVec, 0.15, fn($f) => $f['goal_of'] === null && array_filter($g, fn($x) => $x['goal_of'] === $f['n']) !== []);
                return $this->factText($byN[$att[0]['n'] ?? $g[0]['goal_of']], $byN);
            case 'what':
                $mine = array_values(array_filter($facts, fn($f) => $f['agent'] === $hero && $f['goal_of'] === null));
                return $mine === [] ? 'Не знаю, что он делал.' : implode(' ', array_map(fn($f) => $this->factText($f, $byN), array_slice($mine, 0, $size)));
            case 'end':
                $last = array_values(array_filter($facts, fn($f) => $f['goal_of'] === null));
                return $last === [] ? 'Не знаю.' : 'Кончается так: ' . $this->factText(end($last), $byN);
            case 'lesson':
                // Вывод — дуга героя (с чего начал, к чему пришёл, ради чего) и схема процесса, если она есть.
                $mine = array_values(array_filter($facts, fn($f) => $f['agent'] === $hero && $f['goal_of'] === null));
                $out = [];
                if (count($mine) >= 2) $out[] = 'Путь героя: ' . rtrim($this->factText($mine[0], $byN), '.') . ' — и в итоге ' . (str_starts_with($hero, 'name:') ? ($t = rtrim($this->factText(end($mine), $byN), '.')) : mb_strtolower(mb_substr($t = rtrim($this->factText(end($mine), $byN), '.'), 0, 1)) . mb_substr($t, 1)) . '.';
                $sch = $this->essence($facts);
                if ($sch !== []) $out[] = 'По сути это ' . implode(', ', array_map(fn($s) => $this->abs->name($s) . ' (' . (string)($this->abs->process($s)['note_ru'] ?? '') . ')', array_slice($sch, 0, 2))) . '.';
                return $out === [] ? 'Вывода я пока не вижу.' : implode(' ', $out);
        }
        return $this->tell($work, $size);
    }
}
