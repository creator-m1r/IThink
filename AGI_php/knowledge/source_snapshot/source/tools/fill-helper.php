<?php
declare(strict_types=1);

/**
 * Помощник прямой записи картины мира учителем-моделью (Rita/tools/alice-fill.mjs, Rita/docs/25-READING.md, раздел 7).
 * Система предлагает — модель выбирает — Рита проверяет и записывает. Команда и данные — JSON:
 *
 *   php Rita/tools/fill-helper.php <команда> '<json>' [--db=Rita/var/lab/brain.sqlite]
 *   php Rita/tools/fill-helper.php serve [--db=…]   — постоянный процесс: запросы строками JSON {id, cmd, data}
 *
 *   domains                   — дерево областей с примерами понятий: [{id, parent, name, examples}]
 *   lookup  {name}            — есть ли понятие: {id|null, name, head, mods, known (слово в словаре), genus, where}
 *   nouns   {text, self}      — понятия картины мира, названные в тексте (кандидаты связей): [{id, name}]
 *   genera  {domain, hint}    — кандидаты рода: названный в определении, его роды, роды членов области
 *   survey  {domain, sample}   — обзор области: сколько понятий, примеры, частые роды
 *   filter  {names}           — отбор тем: новые (слово в словаре, понятия нет), известные, незнакомые слова
 *   thin    {limit}           — тонкие понятия: есть, но без связей и рассказа
 *   story   {text}            — Рита читает рассказ: что поняла и список непонятного (слова, понятия, предложения)
 *   unclear {save}            — что Рите непонятно: недостающие роды, незнакомые слова, понятия без места, обороты
 *   examset {limit, skip}     — экзамен: записанное Алисой — понятие, род и связи готовыми утверждениями
 *   flag    {item, reason}    — замечание экзамена к записи (видно во вкладке «Самоизученное»)
 *   outliers {limit}          — непохожие архитектуры с причиной (задания учителю)
 *   archbuild                 — перестроить иерархию архитектурных моделей
 *   cross_pick {n, seed} · cross_layout {words} · cross_solve {clue, pattern} — кроссворд (RitaCrossword)
 *   cloze_make {text, k, seed} · cloze_solve {words, slots} — восстановление предложения со спрятанными словами
 *   curious {text, unclear, limit} — вопросы Риты по самым бедным местам понимания (RitaCurious)
 *   answer_learn {concept, rel, range, answer, run} · qa_save {...} · qa_topics {limit} — ответ учителя и база вопросов
 *   quiz_new {question, answer} · quiz_answer {question, options} · quiz_save {…} · quiz_stats — тест с вариантами (RitaQuiz)
 *   gaps    {limit}           — пробелы Риты: слова, которые она встречала, а понятия нет (задания учителю)
 *   check   {name, text}      — Рита читает определение режимом чтения: {status, claims} (conflict — спорит с картиной мира)
 *   guard-test                — самопроверка защиты: попытки испортить базу, каждая должна быть отклонена
 *   translit {name}           — запасной адрес: «чёрная дыра» → chernaya_dyra
 *   write   {run, id, name, genus, domain, text, links:[[rel, obj]]}   — новое понятие;
 *           {run, enrich: <id существующего>, text, links}            — дополнить существующее: только новые связи и рассказ.
 *
 * Защита записанного (D-154): запись — одна транзакция; модель только добавляет строки со своей меткой источника
 * alice:<запуск>. На время записи в соединении стоят временные триггеры: любое изменение (UPDATE) и удаление (DELETE,
 * в том числе через REPLACE) любой таблицы памяти, вставка вне разрешённых таблиц и вставка без метки — отказ, и
 * транзакция откатывается целиком. Связи — только от своего понятия к существующим; род и область — только из
 * существующих. Удалить и утвердить может только человек или руководитель (RitaSelf).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$cmd = $argv[1] ?? ''; $in = json_decode($argv[2] ?? '{}', true) ?: [];
$db = null; foreach ($argv as $a) if (str_starts_with($a, '--db=')) $db = substr($a, 5);
$root = dirname(__DIR__);
$m = RitaMemory::open($db ?? $root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: $root . '/var/lab/memory');

/** Картина мира, словарь, разбор и речь — заново (при запуске и когда база изменилась: data_version). */
function boot(): void
{
    global $m, $t, $w, $word, $b, $parser, $speak, $name, $where, $np, $rejected, $modsOf, $find, $learnable;
    $t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
    $b = new RitaBranch($m, $t); $b->setIsa(fn($x, $y) => $w->isa($x, $y));
    $parser = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
    $speak = new RitaSpeak($word, $w, $b, $m, $t);
    // Имя понятия в именительном с согласованием («небесное тело», а не «небесный тело»).
    $name = function (string $id) use ($w, $speak): string {
        if ($w->concept($id) === null) return $id;
        try { return $speak->phrase($id, 'nom'); } catch (Throwable) { $c = $w->concept($id); return trim($c['mods'] . ' ' . $c['head']); }
    };
    $where = function (string $id) use ($w, $name): string {
        $path = [$name($id)];
        for ($i = 0, $x = $id; $i < 4 && ($g = $w->genus($x)) !== null && $g !== 'obj:world'; $i++, $x = $g) $path[] = $name($g);
        return implode(' ← ', $path);
    };
    /** Именная группа из короткого имени: «чёрная дыра» → главное слово и согласуемые. */
    $np = function (string $text) use ($parser): ?array {
        $sit = $parser->understand((new RitaPerceive())->units($text));
        foreach ($sit['nps'] as $n) if (in_array($n['kind'], ['word', 'unknown'], true)) return $n;
        return null;
    };
    // Извлечённое человеком или руководителем не пишется снова: имена убранных понятий из журнала rita_self_mark.
    $rejected = function () use ($m): array {
        static $r = null;
        if ($r !== null) return $r;
        $r = [];
        foreach ($m->rows("SELECT what FROM rita_self_mark WHERE action = 'remove' AND item LIKE 'concept:%'") as $x) { $j = json_decode((string)$x['what'], true); if (!empty($j['what'])) $r[mb_strtolower((string)$j['what'])] = true; }
        return $r;
    };
    $modsOf = fn(?array $n) => array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods'] ?? [])));
    // Что можно изучать как понятие (D-225a): нарицательное существительное, у которого нет прочтения прилагательным,
    // местоимением или служебным словом — «котор» (город Котор по словарю имён) из «который» и «том» из «в том числе» — нет.
    $learnable = function (string $head) use ($word): bool {
        $a = $word->analyze(mb_strtolower($head));
        if (!array_filter($a, fn($x) => $x['pos'] === 'NOUN' && ($x['kind'] ?? 'common') !== 'name')) return false;
        if (array_filter($a, fn($x) => in_array($x['pos'], ['ADJ', 'PRON', 'NPRO', 'ADV', 'PREP', 'CONJ', 'PART', 'NUM'], true))) return false;
        return !preg_match('/^(котор|кажд|сам|тот|том|весь|всё|все|друг|один|свой|себ)/u', mb_strtolower($head));
    };
    $find = fn(?array $n) => $n === null ? null : $w->findByName((string)$n['head'], $modsOf($n));
}
boot();

/** Выполнить команду. */
function handle(string $cmd, array $in): mixed
{
    global $m, $t, $w, $word, $b, $parser, $speak, $name, $where, $np, $rejected, $modsOf, $find, $db, $root, $learnable;
    $out = null;
switch ($cmd) {
    case 'domains':
        $out = [];
        foreach ($m->rows('SELECT id, parent, concept FROM rita_domain ORDER BY parent, n') as $d) {
            // Примеры — понятия поддерева области: модели легче понять, что в ней лежит.
            $ex = $m->rows("SELECT concept FROM rita_domain_member WHERE (domain = ? OR domain LIKE ?) AND concept LIKE 'obj:%' AND source NOT LIKE 'alice:%' ORDER BY concept LIMIT 400", [$d['id'], $d['id'] . '.%']);
            $ex = array_column($ex, 'concept');
            $pick = [];
            foreach ([0.1, 0.4, 0.7, 0.9] as $f) if ($ex !== []) $pick[] = $name($ex[(int)floor($f * (count($ex) - 1))]);
            $out[] = ['id' => $d['id'], 'parent' => $d['parent'], 'name' => $d['concept'] ? $name((string)$d['concept']) : $d['id'], 'examples' => array_values(array_unique($pick))];
        }
        break;
    case 'claims_unverified':
        // Утверждения «X — вид Y», записанные чтением и ещё не проверенные вторым независимым вопросом учителю (alice-story.mjs).
        $out = [];
        foreach ($m->rows("SELECT text, context FROM rita_learn WHERE kind = 'claim' AND status = 'new' AND text LIKE '% is_a %' AND suggest NOT LIKE '✓%' AND suggest NOT LIKE '✗%' ORDER BY first_at LIMIT " . max(1, min(50, (int)($in['limit'] ?? 12)))) as $r) {
            [$a, $b] = explode(' is_a ', (string)$r['text'], 2) + [1 => ''];
            $label = fn(string $x): string => str_starts_with($x, 'new:') ? str_replace('_', ' ', substr($x, 4)) : ($w->concept($x) !== null ? $name($x) : $x);
            $out[] = ['text' => (string)$r['text'], 'subject' => $label($a), 'genus' => $label($b), 'context' => (string)$r['context']];
        }
        break;
    case 'claim_mark':
        // Итог проверки: подтверждено двумя вопросами — остаётся на утверждение человеку; нет — отклонено.
        $ok = (bool)($in['ok'] ?? false);
        $m->exec("UPDATE rita_learn SET status = ?, suggest = ? WHERE kind = 'claim' AND text = ?", [$ok ? 'new' : 'rejected', ($ok ? '✓ ' : '✗ ') . mb_substr((string)($in['why'] ?? ''), 0, 300), (string)$in['text']]);
        $out = ['ok' => true];
        break;
    case 'lookup':
        $n = $np((string)$in['name']);
        $id = $find($n);
        $out = ['id' => $id, 'name' => $id ? $name($id) : null, 'head' => $n['head'] ?? null, 'mods' => $modsOf($n),
            'known' => $n !== null && $word->analyze((string)$n['head']) !== [], 'rejected' => isset($rejected()[mb_strtolower(trim((string)$in['name']))]), 'genus' => $id ? $w->genus($id) : null, 'where' => $id ? $where($id) : null];
        break;
    case 'nouns':
        // Два прохода: однозначные имена — сразу; многозначные («площадь», «атмосфера») — по контексту текста
        // (RitaWorld::senseByContext: область темы, соседи по тексту, слова в сути).
        $seen = []; $out = []; $amb = []; $ctxIds = []; $lemmas = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', (string)$in['text']) as $s1) {
            $sit = $parser->understand((new RitaPerceive())->units($s1));
            foreach ($sit['readings'] as $r) if (is_string($r['lemma'] ?? null)) $lemmas[] = $r['lemma'];
            foreach ($sit['nps'] as $n) {
                if ($n['kind'] !== 'word') continue;
                $mods = $modsOf($n);
                $all = $w->findAllByName((string)$n['head'], $mods);
                if ($all === [] && $mods !== []) { $mods = []; $all = $w->findAllByName((string)$n['head'], []); }
                if (count($all) === 1) $ctxIds[] = $all[0];
                elseif (count($all) > 1) $amb[] = [(string)$n['head'], $mods];
                foreach ($all as $id) if (count($all) === 1 && !isset($seen[$id])) { $seen[$id] = true; $out[] = $id; }
            }
        }
        foreach ($amb as [$h, $mods]) {
            $id = $w->senseByContext($h, $mods, ['domain' => (string)($in['domain'] ?? ''), 'concepts' => $ctxIds, 'lemmas' => $lemmas]);
            if ($id !== null && !isset($seen[$id])) { $seen[$id] = true; $out[] = $id; }
        }
        $out = array_values(array_map(fn($id) => ['id' => $id, 'name' => $name($id)],
            array_filter($out, fn($id) => $id !== ($in['self'] ?? '') && str_starts_with($id, 'obj:') && $id !== 'obj:world')));
        break;
    case 'sense':
        // Значение имени по контексту: {name, text, domain} → {id, all}
        $n = $np((string)$in['name']);
        $lem = [];
        foreach ($parser->understand((new RitaPerceive())->units((string)($in['text'] ?? '')))['readings'] as $r) if (is_string($r['lemma'] ?? null)) $lem[] = $r['lemma'];
        $out = ['id' => $n ? $w->senseByContext((string)$n['head'], $modsOf($n), ['domain' => (string)($in['domain'] ?? ''), 'lemmas' => $lem]) : null,
            'all' => $n ? array_map(fn($id) => ['id' => $id, 'where' => $where($id)], $w->findAllByName((string)$n['head'], $modsOf($n))) : []];
        break;
    case 'genera':
        $cand = [];
        $hn = $np((string)($in['hint'] ?? ''));
        if (($h = $find($hn) ?? ($hn ? $w->findByName((string)$hn['head'], []) : null)) !== null) {
            for ($i = 0, $x = $h; $i < 4 && $x !== null; $i++, $x = $w->genus($x)) if ($x !== 'obj:world') $cand[$x] = true;
        }
        // Роды членов области (с подобластями) — самые частые первыми.
        $rows = $m->rows("SELECT r.obj, COUNT(*) AS k FROM rita_domain_member d JOIN rita_relation r ON r.subj = d.concept AND r.rel = 'is_a'
            WHERE (d.domain = ? OR d.domain LIKE ?) AND r.obj LIKE 'obj:%' GROUP BY r.obj ORDER BY k DESC LIMIT 14", [(string)$in['domain'], $in['domain'] . '.%']);
        foreach ($rows as $r) if ($r['obj'] !== 'obj:world') $cand[$r['obj']] = true;
        // Род — только из долговременной памяти (kb, утверждённое): временные понятия new:* родом не предлагаются.
        $cand = array_filter($cand, fn($v, $id) => in_array($w->concept((string)$id)['status'] ?? '', ['kb', 'confirmed'], true), ARRAY_FILTER_USE_BOTH);
        $out = array_map(fn($id) => ['id' => $id, 'name' => $name($id), 'where' => $where($id)], array_slice(array_keys($cand), 0, 12));
        break;
    case 'domain_of':
        // Область понятия по его месту в картине мира (ускоренный режим, D-221a): у самого понятия или у ближайшего
        // рода с областью; самые частые первыми. {id} → [{id, name}]
        $out = [];
        for ($i = 0, $x = (string)$in['id']; $i < 5 && $x !== '' && $x !== 'obj:world' && $out === []; $i++, $x = (string)($w->genus($x) ?? '')) {
            foreach ($m->rows("SELECT domain, COUNT(*) AS k FROM rita_domain_member WHERE concept = ? AND domain <> 'dom:world' GROUP BY domain ORDER BY k DESC, domain LIMIT 3", [$x]) as $r) {
                $d = $m->value('SELECT concept FROM rita_domain WHERE id = ?', [$r['domain']]);
                $out[] = ['id' => $r['domain'], 'name' => $d ? $name((string)$d) : $r['domain']];
            }
        }
        break;
    case 'linkopts':
        // Связи готовыми утверждениями в нужных падежах: модели легче судить «туманность состоит из газа — верно?»,
        // чем выбирать отношение по меню; род кандидата различает значения («атмосфера — единица давления»).
        $X = (string)$in['name'];
        $ph = function (string $id, string $case) use ($speak, $name) { try { return $speak->phrase($id, $case); } catch (Throwable) { return $name($id); } };
        $out = [];
        $self = (string)($in['self'] ?? ''); $genus = (string)($in['genus'] ?? '');
        foreach ((array)$in['cands'] as $id) {
            if ($w->concept((string)$id) === null) continue;
            // Род и разновидности самого понятия — не части и не место: «галактика входит в состав Млечного Пути»,
            // когда Млечный Путь сам галактика, — нелепость.
            if ($self !== '' && ($w->isa((string)$id, $self) || $w->isa($self, (string)$id))) continue;
            if ($genus !== '' && ($w->isa((string)$id, $genus) && $w->isa($genus, (string)$id) || $w->isa($genus, (string)$id))) continue;
            $g = $w->genus((string)$id);
            $chain = $where((string)$id);
            $sent = [
                ['has_part', "в составе «{$X}» есть часть: " . $name((string)$id)],
                ['made_of', "{$X} состоит из " . $ph($id, 'gen')],
                ['part_of', "{$X} входит в состав " . $ph($id, 'gen')],
            ];
            // «Находится в» — только для вещей и тел (не для отвлечённого: «расположение находится в пространстве»).
            $selfChain = $self !== '' ? $where($self) : ($genus !== '' ? $where($genus) : '');
            if ($selfChain === '' || preg_match('/предмет|изделие|тело|существо|вещество|устройство|организм|растение|животное|явление/u', $selfChain)) $sent[] = ['lives_in', "{$X} находится в " . $ph($id, 'prep')];
            // «Нужен для» — только для деятельности и действий: «скафандр — средство для работы», а не «для человека».
            if (preg_match('/деятельност|действи|процесс|занятие|работа/u', $chain)) $sent = [['used_for', "{$X} — средство для " . $ph($id, 'gen')]];
            $out[] = ['id' => $id, 'name' => $name((string)$id), 'genus' => $g ? $name($g) : null, 'sentences' => $sent];
            // Величины и единицы — только для кандидатов-величин и единиц (по цепочке родов); у величины частей и
            // материала не бывает — только «имеет величину».
            if (str_contains($chain, 'величин')) $out[count($out) - 1]['sentences'] = [];
            if (str_contains($chain, 'величин')) $out[count($out) - 1]['sentences'][] = ['has_quality', "у понятия «{$X}» есть величина: " . $name((string)$id)];
            if (str_contains($chain, 'единиц')) $out[count($out) - 1]['sentences'][] = ['measured_in', "{$X} измеряют в единицах: " . $name((string)$id)];
        }
        break;
    case 'name':
        $out = ['id' => $in['id'], 'name' => $w->concept((string)$in['id']) ? $name((string)$in['id']) : null, 'where' => $w->concept((string)$in['id']) ? $where((string)$in['id']) : null];
        break;
    case 'survey':
        // Что Рита знает в области (с подобластями): число понятий, примеры, частые роды — Алисе для обзора.
        $d = (string)$in['domain'];
        $ids = array_column($m->rows("SELECT DISTINCT concept FROM rita_domain_member WHERE (domain = ? OR domain LIKE ?) AND concept LIKE 'obj:%'", [$d, $d . '.%']), 'concept');
        $ids = array_values(array_filter($ids, fn($id) => $w->concept($id) !== null));
        $step = max(1, intdiv(count($ids), (int)($in['sample'] ?? 60)));
        $ex = [];
        for ($i = 0; $i < count($ids); $i += $step) $ex[] = $name($ids[$i]);
        $g = $m->rows("SELECT r.obj, COUNT(*) AS k FROM rita_domain_member d JOIN rita_relation r ON r.subj = d.concept AND r.rel = 'is_a'
            WHERE (d.domain = ? OR d.domain LIKE ?) GROUP BY r.obj ORDER BY k DESC LIMIT 8", [$d, $d . '.%']);
        $out = ['domain' => $d, 'name' => $name((string)$m->value('SELECT concept FROM rita_domain WHERE id = ?', [$d]) ?: $d), 'count' => count($ids),
            'examples' => array_values(array_unique($ex)), 'genera' => array_map(fn($r) => $name((string)$r['obj']), array_filter($g, fn($r) => $w->concept((string)$r['obj']) !== null))];
        break;
    case 'filter':
        // Отбор тем: существительное из словаря Риты, понятия ещё нет. → {new: [...], known: [{name, id}], unknown: [...]}
        $out = ['new' => [], 'known' => [], 'unknown' => []];
        foreach (array_unique(array_map(fn($x) => mb_strtolower(trim((string)$x)), (array)$in['names'])) as $nm) {
            if (!preg_match('/^[а-яё][а-яё -]{1,58}$/u', $nm)) { $out['unknown'][] = $nm; continue; }
            $n = $np($nm);
            if ($n === null || !$learnable((string)$n['head'])) { $out['unknown'][] = $nm; continue; }
            $id = $find($n);
            if ($id !== null) $out['known'][] = ['name' => $nm, 'id' => $id];
            elseif (isset($rejected()[$nm])) $out['unknown'][] = $nm;
            else $out['new'][] = $nm;
        }
        break;
    case 'thin':
        // Тонкие понятия: в картине мира есть, а связей, кроме рода, почти нет и рассказа нет — дополнить.
        $out = [];
        foreach ($m->rows("SELECT c.id FROM rita_concept c WHERE c.id LIKE 'obj:%' AND c.status = 'kb' AND c.tail = ''
            AND (SELECT COUNT(*) FROM rita_relation r WHERE r.subj = c.id AND r.rel <> 'is_a') = 0
            AND NOT EXISTS (SELECT 1 FROM rita_essence e WHERE e.concept = c.id AND e.kind IN ('told', 'fact')) ORDER BY c.id") as $r) {
            $out[] = $name((string)$r['id']);
            if (count($out) >= (int)($in['limit'] ?? 50)) break;
        }
        break;
    case 'story':
        // Рита читает рассказ: по предложениям — что поняла; список непонятного — незнакомые слова (нет в словаре),
        // существительные без понятия в картине мира, непонятые предложения (нет подлежащего или сказуемого).
        $reader = new RitaRead($m, $word, false);
        $learner = new RitaLearn($m, $w, $word);
        $sents = []; $unknownWords = []; $noConcept = []; $prev = null;
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim((string)$in['text'])) as $s1) {
            if (mb_strlen($s1) < 4) continue;
            $sit = $parser->understand((new RitaPerceive())->units($s1));
            foreach ($sit['unknown'] as $u) if (preg_match('/^[а-яё-]{3,}$/u', mb_strtolower((string)$u))) $unknownWords[mb_strtolower((string)$u)] = true;
            foreach ($sit['nps'] as $n) {
                if ($n['kind'] !== 'word' || ($n['pos'] ?? '') !== 'NOUN' || mb_strlen((string)$n['head']) < 3) continue;
                if ($find($n) === null && $w->findByName((string)$n['head'], []) === null && $learnable((string)$n['head'])) $noConcept[trim(implode(' ', $modsOf($n)) . ' ' . $n['head'])] = (string)$n['head'];
            }
            $r = $reader->readSentence($parser, $w, $learner, $s1, $prev, 'story');
            $prev = $r['subject'];
            $sid = is_string($r['subject']) && $w->concept($r['subject']) !== null ? $r['subject'] : null;
            $sents[] = ['text' => $s1, 'status' => $r['status'], 'subject' => $sid ? $name($sid) : null, 'subject_id' => $sid];
        }
        // Без признаков: «древняя библиотека» → спрашивать «библиотека» (признак — не новое понятие).
        $ask = array_values(array_unique(array_values($noConcept)));
        $out = ['sentences' => $sents, 'unknown_words' => array_keys($unknownWords), 'no_concept' => $ask,
            'unclear' => array_values(array_map(fn($x) => $x['text'], array_filter($sents, fn($x) => in_array($x['status'], ['not_understood', 'unbound'], true))))];
        break;
    case 'parse_pick':
        // Разбор в три варианта (D-183m): понятие с рассказами Алисы, ещё не разобранное. → {concept, name, text}
        $c = $m->value("SELECT e.concept FROM rita_essence e WHERE e.kind = 'told' AND e.source LIKE 'alice:%'
            AND NOT EXISTS (SELECT 1 FROM rita_parse p WHERE p.concept = e.concept) GROUP BY e.concept ORDER BY RANDOM() LIMIT 1");
        if (!is_string($c) || $w->concept($c) === null) { $out = ['concept' => null]; break; }
        $text = '';
        foreach ($m->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'told' ORDER BY n", [$c]) as $r) { if (mb_strlen($text) > 700) break; $text .= trim((string)$r['note_ru']) . ' '; }
        $out = ['concept' => $c, 'name' => $name($c), 'text' => trim($text)];
        break;
    case 'parse_compare':
        // Разбор Риты, сравнение с псевдокодом Алисы и третий вариант. → {alice, rita, both, alice_only, rita_only, unbound, rejected, third}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w);
        $c = (string)$in['concept'];
        $alice = $P->read((string)($in['code'] ?? ''), $c);
        $rita = $P->rita($c, (string)$in['text']);
        $hyp = !empty($in['hyp']) ? $P->hypotheses($c) : [];
        $out = ['alice' => array_map(fn($x) => $x[3], $alice), 'rita' => array_map(fn($x) => $x[3], $rita), 'hyp' => array_map(fn($x) => $x[3], $hyp)] + $P->compare($alice, $rita, $V, $hyp);
        // Ловушки в третьем варианте: учитель, принявший ложную строку, проверяет невнимательно — разбору не верим.
        if ($out['third'] !== []) foreach ($V->decoysFor($c, 2) as [$ds, $drel, $do]) array_splice($out['third'], random_int(0, count($out['third'])), 0, [[$ds, $drel, $do, $P->line($ds, $drel, $do), 'ловушка']]);
        break;
    case 'parse_cipher':
        // Незнакомое из псевдокода — заводится по шифру Алисы (род, область, связи) защищённой записью. → {made, failed}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $made = []; $failed = [];
        foreach ($P->ciphers((string)($in['reply'] ?? ''), $in['concept'] ?? null, isset($in['topic']) ? (string)$in['topic'] : null) as $c) {
            // «Уже есть» — по точному имени: похожее («спинка» при «спина») — другое понятие.
            if ($c['why'] === null && $c['genus'] !== null && in_array($w->concept($c['genus'])['head'] ?? '', ['понятие', 'предмет', 'объект', 'вещь', 'явление', 'сущность'], true)) $c['why'] = 'род слишком общий: ' . $name($c['genus']);
            if ($c['why'] !== null || $w->findByName($c['name'], []) !== null) { $failed[] = ['name' => $c['name'], 'why' => $c['why'] ?? 'уже есть']; continue; }
            $id = trim(strtr($c['name'], ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',' '=>'_','-'=>'_']), '_');
            $r = write($m, $w, $word, $np, $find, $modsOf, ['run' => (string)($in['run'] ?? 'parse') . '-cipher', 'name' => $c['name'], 'id' => $id, 'genus' => $c['genus'], 'domain' => $c['domain'], 'links' => $c['links'], 'text' => '']);
            if ($r['ok'] ?? false) { $made[] = ['name' => $c['name'], 'id' => $r['id'] ?? "obj:{$id}", 'genus' => $name($c['genus']), 'domain' => $c['domain'], 'links' => count($c['links'])]; boot(); }
            else $failed[] = ['name' => $c['name'], 'why' => implode('; ', (array)($r['errors'] ?? ['не записано']))];
        }
        $out = ['made' => $made, 'failed' => $failed];
        break;
    case 'parse_apply':
        // Проверка Алисы по строкам третьего варианта: «да» — запись и утверждение, «нет» — урок; исправление Алисы
        // (строка псевдокода в пояснении) — привязать, проверить правилами, записать. → {written, wrong, fixed, lessons}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w); $S = new RitaSelf($m, $w);
        $c = (string)$in['concept']; $run = (string)($in['run'] ?? 'parse'); $src = "alice:parse:{$run}"; $by = 'auto:alice-parse';
        $third = (array)($in['third'] ?? []); $vs = RitaParse::verdicts((string)($in['reply'] ?? ''));
        $res = ['written' => 0, 'confirmed' => 0, 'wrong' => 0, 'fixed' => 0, 'lessons' => [], 'by_origin' => [], 'trusted' => true, 'decoys' => 0, 'decoys_caught' => 0, 'patterns' => [], 'recheck' => 0];
        foreach ($third as $i => $t) if (($t[4] ?? '') === 'ловушка') { $res['decoys']++; if (($vs[$i + 1]['ok'] ?? true) === true) $res['trusted'] = false; else $res['decoys_caught']++; }
        // Предлагается супервизору (П-246: сам перенос — RitaSelf::approve владельцем или Claude, L-148) только то, что
        // подтверждено двумя разными сторонами: совпало у обеих или выделила Рита, а
        // Алиса проверила. Выделенное Алисой и ею же проверенное — самоизученным, на перепроверку отдельным пакетом
        // с ловушками (D-185m): одна модель, проверяющая себя, своих ошибок толкования не видит.
        $write = function (string $s, string $rel, string $o, bool $approve = true) use ($m, $w, $S, $src, $by, &$res): void {
            $id = "rel:{$s}|{$rel}|{$o}";
            if (!$m->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $o])) { $w->learn($s, $rel, $o, 'self', $approve ? $src : "{$src}:recheck"); $res['written']++; }
            elseif ($m->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status = 'self'", [$s, $rel, $o])) $res['confirmed']++;
            if ($approve) $S->approve($id, $by); else $res['recheck']++;
        };
        foreach ($third as $i => $tr) {
            [$s, $rel, $o, $line, $from] = $tr; $frag = (string)($tr[5] ?? ''); $inferred = (bool)($tr[6] ?? false);
            $v = $vs[$i + 1] ?? null;
            if ($from === 'ловушка' || !$res['trusted']) continue;   // ловушку приняли — ничего не пишем
            $res['by_origin'][$from] ??= ['ok' => 0, 'no' => 0];
            if ($v === null) continue;
            if ($v['ok']) {
                $write((string)$s, (string)$rel, (string)$o, $from !== 'Алиса'); $res['by_origin'][$from]['ok']++;
                // Пропуск Риты, подтверждённый учителем, — пример для правила разбора (D-184m).
                // Отрывок разметки — точнее всего предложения; вывод учителя — не пример для чтения (D-189m).
                if ($from === 'Алиса' && !$inferred && ($pt = $P->pattern($frag !== '' ? $frag : (string)($in['text'] ?? ''), (string)$s, (string)$rel, (string)$o)) !== null) $res['patterns'][] = $pt[1] . ($pt[2] !== '' ? " {$pt[2]}" : '') . " +{$pt[3]} → {$pt[4]}: " . $P->learnPattern($pt, $c, true);
                continue;
            }
            // Своя строка отвергнута — против правила, которым она выведена.
            if ($from === 'моё' && ($pt = $P->pattern((string)($in['text'] ?? ''), (string)$s, (string)$rel, (string)$o)) !== null) $P->learnPattern($pt, $c, false);
            $res['wrong']++; $res['by_origin'][$from]['no']++;
            $m->exec('REPLACE INTO rita_parse_lesson (concept, n, line, origin, why, at) VALUES (?, ?, ?, ?, ?, ?)', [$c, $i + 1, (string)$line, (string)$from, $v['why'], gmdate('c')]);
            $res['lessons'][] = ['line' => $line, 'from' => $from, 'why' => $v['why']];
            // Ошибка в своей записи, которая уже лежит самоизученной, — замечание (второе «нет» её извлечёт).
            if ($m->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status = 'self'", [$s, $rel, $o])) $S->flag("rel:{$s}|{$rel}|{$o}", 'Алиса при разборе: ' . $v['why'], 'auto:alice-parse');
            // «Делает так, как надо»: строка-исправление из пояснения.
            foreach ($P->read(RitaParse::correction($v['why']), $c) as [$fs, $frel, $fo]) if ($fs !== null && $fo !== null && $V->sanity($fs, $frel, $fo) === null) { $write($fs, $frel, $fo, false); $res['fixed']++; }
        }
        $m->exec('REPLACE INTO rita_parse (concept, at, run, alice, rita, third, verdict, stats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$c, gmdate('c'), $run, (string)($in['code'] ?? ''), json_encode($in['rita'] ?? [], JSON_UNESCAPED_UNICODE), json_encode($third, JSON_UNESCAPED_UNICODE),
                (string)($in['reply'] ?? ''), json_encode(['both' => $in['both'] ?? 0, 'alice_only' => $in['alice_only'] ?? 0, 'rita_only' => $in['rita_only'] ?? 0] + array_diff_key($res, ['lessons' => 1]), JSON_UNESCAPED_UNICODE)]);
        $out = $res;
        break;
    case 'weak_save':
        // Журнал слабых мест: строки {kind, example, note, concept}; вид — из списка, иное — «другое».
        $kinds = ['местоимение', 'значение слова', 'вид связи', 'род', 'лишнее', 'пропуск', 'форма слова', 'нелепость', 'гипотеза'];
        $n = 0;
        foreach ((array)($in['items'] ?? []) as $x) {
            $k = mb_strtolower(trim((string)($x['kind'] ?? '')));
            $k = in_array($k, $kinds, true) ? $k : (array_values(array_filter($kinds, fn($y) => str_contains($k, $y)))[0] ?? 'другое');
            $m->exec('INSERT INTO rita_weak (at, kind, example, note, concept, source) VALUES (?, ?, ?, ?, ?, ?)',
                [gmdate('c'), $k, mb_substr((string)($x['example'] ?? ''), 0, 400), mb_substr((string)($x['note'] ?? ''), 0, 500), $x['concept'] ?? null, (string)($in['source'] ?? 'alice')]);
            $n++;
        }
        $out = ['saved' => $n];
        break;
    case 'weak_stats':
        // Сводка журнала: виды по частоте, за всё время и за последние сутки, свежие примеры.
        $out = [];
        foreach ($m->rows("SELECT kind, COUNT(*) c, SUM(at >= ?) day FROM rita_weak GROUP BY kind ORDER BY c DESC", [gmdate('c', time() - 86400)]) as $r)
            $out[] = ['kind' => $r['kind'], 'count' => (int)$r['c'], 'day' => (int)$r['day'],
                'examples' => $m->rows('SELECT at, example, note, concept FROM rita_weak WHERE kind = ? ORDER BY id DESC LIMIT 5', [$r['kind']])];
        break;
    case 'parse_relearn':
        // Правила задним числом (D-184m): по сохранённым разборам — подтверждённые пропуски «за», отвергнутые свои — «против».
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $n = 0; $pats = 0;
        foreach ($m->rows("SELECT concept, third, verdict, stats FROM rita_parse WHERE third IS NOT NULL AND third <> '[]'") as $r) {
            $stats = json_decode((string)$r['stats'], true) ?: [];
            if (($stats['trusted'] ?? true) === false) continue;
            $text = '';
            foreach ($m->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'told' ORDER BY n", [$r['concept']]) as $t) { if (mb_strlen($text) > 700) break; $text .= trim((string)$t['note_ru']) . ' '; }
            $vs = RitaParse::verdicts((string)$r['verdict']);
            foreach ((array)json_decode((string)$r['third'], true) as $i => $t) {
                [$s1, $rel, $o, , $from] = $t + [null, null, null, null, null];
                $v = $vs[$i + 1] ?? null;
                if ($v === null || !is_string($s1) || !is_string($o) || !in_array($from, ['Алиса', 'моё'], true)) continue;
                if (($from === 'Алиса') !== $v['ok'] && $from === 'Алиса') continue;
                if ($from === 'моё' && $v['ok']) continue;
                if (($pt = $P->pattern($text, $s1, (string)$rel, $o)) !== null) { $P->learnPattern($pt, (string)$r['concept'], $from === 'Алиса'); $pats++; }
            }
            $n++;
        }
        $out = ['parses' => $n, 'patterns' => $pats, 'rules' => $m->rows("SELECT scheme, head, prep, gram, rel, support, fail, status FROM rita_extract_learn ORDER BY support DESC LIMIT 40")];
        break;
    case 'parse_reopen':
        // Уже утверждённое разбором, но выделенное только Алисой (и её исправления) — снова самоизученным, на перепроверку.
        $n = 0;
        foreach ($m->rows("SELECT concept, third FROM rita_parse WHERE third IS NOT NULL AND third <> '[]'") as $r) {
            $keep = [];
            foreach ((array)json_decode((string)$r['third'], true) as $t) if (in_array($t[4] ?? '', ['оба', 'моё'], true)) $keep["{$t[0]}|{$t[1]}|{$t[2]}"] = true;
            foreach ($m->rows("SELECT subj, rel, obj FROM rita_relation WHERE status = 'confirmed' AND source LIKE 'alice:parse:%' AND subj = ?", [$r['concept']]) as $x) {
                $k = "{$x['subj']}|{$x['rel']}|{$x['obj']}";
                if (isset($keep[$k])) continue;
                $m->exec("UPDATE rita_relation SET status = 'self', source = source || ':recheck' WHERE subj = ? AND rel = ? AND obj = ? AND source NOT LIKE '%:recheck'", [$x['subj'], $x['rel'], $x['obj']]);
                $m->exec("DELETE FROM rita_self_mark WHERE item = ? AND action = 'approve' AND by_whom = 'auto:alice-parse'", ["rel:{$k}"]);
                $m->exec("INSERT INTO rita_self_mark (item, action, by_whom, what, at) VALUES (?, 'reopen', 'claude', 'выделено и проверено одной Алисой — на перепроверку', ?)", ["rel:{$k}", gmdate('Y-m-d H:i:s')]);
                $n++;
            }
        }
        $m->touch();
        $out = ['reopened' => $n];
        break;
    case 'course_topics':
        // Курс (D-187m): темы следующего цикла — половина того, чего нет в базе (пробелы, недостающие роды), половина
        // бедно освещённого (понятия картины мира с меньше всего связями); без уже прочитанных. → [{topic, concept, why}]
        $n = (int)($in['n'] ?? 10); $done = array_flip(array_map('mb_strtolower', array_column($m->rows('SELECT topic FROM rita_lecture'), 'topic')));
        foreach ((array)($in['exclude'] ?? []) as $x) $done[mb_strtolower((string)$x)] = true;
        // Экзамен: половина A — отложенная (её темы курс не берёт: мера переноса), половина B — курс проходит её темы
        // (по две за цикл, ещё не прочитанные): мера того, учится ли Рита на лекциях (D-188m, D-191m).
        $examB = [];
        foreach ((json_decode((string)@file_get_contents($root . '/exam/exam-200.json'), true)['items'] ?? []) as $x) {
            $tp = mb_strtolower((string)$x['topic']);
            if (($x['set'] ?? 'A') === 'A') $done[$tp] = true; elseif (!isset($done[$tp])) $examB[$tp] = true;
        }
        $bTopics = [];
        foreach (array_keys($examB) as $tp) {
            if (isset($done[$tp]) || isset($rejected()[$tp])) continue;
            $bTopics[] = ['topic' => $tp, 'concept' => $w->findByName($tp, []), 'why' => 'экзамен Б']; $done[$tp] = true;
            if (count($bTopics) >= (int)($in['exam_b'] ?? 2)) break;
        }
        $n -= count($bTopics);
        $Q = new RitaQuiz($m, $w, $word, $parser);
        $new = [];
        $un = ['genus_missing' => [], 'words' => []];
        foreach ($m->rows("SELECT text FROM rita_learn WHERE kind = 'concept' AND status IN ('new', 'useful', 'review') ORDER BY seen DESC, last_at DESC LIMIT 300") as $r) $un['words'][] = (string)$r['text'];
        foreach ($un['words'] as $t) {
            $t = mb_strtolower(trim($t));
            if (isset($done[$t]) || isset($rejected()[$t]) || !preg_match('/^[а-яё-]{4,}$/u', $t) || $w->findByName($t, []) !== null || !$Q->learnable($t)) continue;   // извлечённое человеком — не тема
            if (!array_filter($word->analyze($t), fn($a) => $a['pos'] === 'NOUN' && $a['lemma'] === $t)) continue;
            $new[] = ['topic' => $t, 'concept' => null, 'why' => 'нет в базе']; $done[$t] = true;
            if (count($new) >= intdiv($n, 2)) break;
        }
        // Пробелы разговоров кончились — существительные, которые чаще всего встречаются в рассказах и лекциях Алисы,
        // а понятия для них нет (встречено не меньше трёх раз).
        if (count($new) < intdiv($n, 2)) {
            $freq = [];
            foreach ($m->rows("SELECT note_ru FROM rita_essence WHERE kind = 'told' AND source LIKE 'alice:%' ORDER BY rowid DESC LIMIT 4000") as $r)
                foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower((string)$r['note_ru'])) ?: [] as $wd) if (mb_strlen($wd) >= 4) $freq[$wd] = ($freq[$wd] ?? 0) + 1;
            arsort($freq);
            $lem = [];
            foreach (array_slice($freq, 0, 3000, true) as $wd => $k) foreach ($word->analyze($wd) as $a) if ($a['pos'] === 'NOUN') { $lem[(string)$a['lemma']] = ($lem[(string)$a['lemma']] ?? 0) + $k; break; }
            arsort($lem);
            foreach ($lem as $t => $k) {
                if ($k < 3 || isset($done[$t]) || isset($rejected()[$t]) || !preg_match('/^[а-яё-]{4,}$/u', $t) || $w->findByName($t, []) !== null || !$Q->learnable($t)) continue;
                $new[] = ['topic' => $t, 'concept' => null, 'why' => "нет в базе, встречено {$k} раз"]; $done[$t] = true;
                if (count($new) >= intdiv($n, 2)) break;
            }
        }
        $thin = [];
        foreach ($m->rows("SELECT c.id, (SELECT COUNT(*) FROM rita_relation r WHERE r.subj = c.id AND r.rel <> 'is_a') k FROM rita_concept c
            WHERE c.class = 'object' AND c.status IN ('kb', 'confirmed') AND c.id LIKE 'obj:%' AND EXISTS (SELECT 1 FROM rita_domain_member d WHERE d.concept = c.id)
            ORDER BY (CASE WHEN EXISTS (SELECT 1 FROM rita_domain_member d WHERE d.concept = c.id AND (d.domain LIKE 'dom:technology%' OR d.domain LIKE 'dom:science.physics%' OR d.domain LIKE 'dom:science.chemistry%')) THEN 0 ELSE 1 END), k, RANDOM() LIMIT 200") as $r) {
            // Бедное — сначала техника, физика, химия: этими знаниями Рита пользуется в САПР МИР 4D (D-188m).
            $t = $name((string)$r['id']);
            if (isset($done[mb_strtolower($t)]) || mb_strlen($t) < 3) continue;
            $thin[] = ['topic' => $t, 'concept' => (string)$r['id'], 'why' => 'мало связей: ' . $r['k']]; $done[mb_strtolower($t)] = true;
            if (count($new) + count($thin) >= $n) break;
        }
        $out = array_merge($bTopics, $new, $thin);
        break;
    case 'lecture_store':
        // Лекция в память: строка ленты курса, предложения — рассказом при понятии (Рита отвечает ими сразу), гипотезы Риты —
        // её чтение и аналогия с видами того же рода, до проверки. → {concept, hyp: [строки]}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        // Понятие темы — заданное или по точному имени (похожее слово — другое понятие: «спина» — не «спинка»).
        $c = (string)($in['concept'] ?? '') ?: $w->findByName(mb_strtolower(trim((string)$in['topic'])), []);
        $hyp = [];
        if ($c !== null && $w->concept($c) !== null) {
            $k = (int)$m->value('SELECT COALESCE(MAX(n), 1000) FROM rita_essence WHERE concept = ? AND n >= 1000', [$c]);
            foreach (preg_split('/(?<=[.!?…])\s+/u', trim((string)$in['text'])) ?: [] as $sn) if (mb_strlen($sn) > 15)
                $m->exec("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)", [$c, ++$k, $sn, 'alice:lecture:' . (string)$in['id']]);
            $hyp = array_merge(array_map(fn($x) => $x[3], $P->rita($c, (string)$in['text'])), array_map(fn($x) => $x[3], $P->hypotheses($c)));
            $m->touch();
        } else $c = null;
        $m->exec('REPLACE INTO rita_lecture (id, cycle, topic, concept, why, text, hyp, stats, at) VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?)',
            [(string)$in['id'], (int)$in['cycle'], (string)$in['topic'], $c, $in['why'] ?? null, (string)$in['text'], json_encode($hyp, JSON_UNESCAPED_UNICODE), gmdate('c')]);
        $out = ['concept' => $c, 'hyp' => $hyp];
        break;
    case 'lecture_done':
        $m->exec('UPDATE rita_lecture SET stats = ? WHERE id = ?', [json_encode($in['stats'] ?? [], JSON_UNESCAPED_UNICODE), (string)$in['id']]);
        $out = ['ok' => true];
        break;
    case 'revise_pick':
        // Ревизия темы: всё, что о понятии лежит в памяти, строками псевдокода, и две ловушки. → {items}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w); $c = (string)$in['concept'];
        $rels = "'" . implode("', '", RitaParse::FIELDS) . "'";
        $items = [];
        foreach ($m->rows("SELECT subj, rel, obj, status FROM rita_relation WHERE subj = ? AND rel IN ({$rels}) ORDER BY rel, n LIMIT 24", [$c]) as $r)
            $items[] = ['id' => "rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'subj' => $r['subj'], 'rel' => $r['rel'], 'obj' => $r['obj'], 'decoy' => false, 'kb' => $r['status'] === 'kb', 'line' => $P->line($r['subj'], $r['rel'], $r['obj'])];
        if ($items !== []) foreach ($V->decoysFor($c, 2) as [$ds, $drel, $do]) array_splice($items, random_int(0, count($items)), 0, [['id' => 'decoy', 'subj' => $ds, 'rel' => $drel, 'obj' => $do, 'decoy' => true, 'kb' => false, 'line' => $P->line($ds, $drel, $do)]]);
        $out = ['items' => $items];
        break;
    case 'retell':
        // Пересказ (D-187m): что Рита поняла о теме — по памяти, фраза на связь; каждая фраза помнит свою связь.
        $ph = function (string $id, string $case) use ($speak, $name) { try { return $speak->phrase($id, $case); } catch (Throwable) { return $name($id); } };
        $c = (string)$in['concept']; $X = $name($c);
        // Фраза по смыслу связи и роду предмета: вещь и живое «находятся», «работают»; отвлечённое (наука, явление, слово)
        // «встречается», «применяется»; назначение-действие — «чтобы …», назначение-предмет — «для …»; род — по понятию.
        $thing = $w->isa($c, 'obj:living') || $w->isa($c, 'obj:artifact') || $w->isa($c, 'obj:thing') || $w->isa($c, 'obj:substance');
        $g = ($w->concept($c)['gender'] ?? null) ?: 'm';
        $need = ['f' => 'нужна', 'n' => 'нужно'][$g] ?? 'нужен';
        $isAct = fn(string $o) => str_starts_with($o, 'act:');
        $say = ['is_a' => fn($o) => "{$X} — это " . $ph($o, 'nom') . '.', 'has_part' => fn($o) => "У " . $ph($c, 'gen') . " есть " . $ph($o, 'nom') . '.',
            'made_of' => fn($o) => "{$X} делают из " . $ph($o, 'gen') . '.', 'made_from' => fn($o) => "В состав " . $ph($c, 'gen') . " входит " . $ph($o, 'nom') . '.',
            'used_for' => fn($o) => $isAct($o) ? "{$X} {$need}, чтобы " . $name($o) . '.' : "{$X} {$need} для " . $ph($o, 'gen') . '.',
            'lives_in' => fn($o) => "{$X} " . ($thing ? 'находится' : 'встречается') . " в " . $ph($o, 'prep') . '.',
            'can' => fn($o) => "{$X} умеет " . $name($o) . '.', 'eats' => fn($o) => "{$X} питается " . $ph($o, 'ins') . '.',
            'works_in' => fn($o) => "{$X} " . ($w->isa($c, 'obj:human') ? 'работает' : 'применяется') . " в " . $ph($o, 'prep') . '.', 'uses_tool' => fn($o) => "{$X} использует " . $ph($o, 'acc') . '.',
            'part_of' => fn($o) => "{$X} входит в " . $ph($o, 'acc') . '.', 'has_quality' => fn($o) => "У " . $ph($c, 'gen') . " есть свойство: " . $name($o) . '.'];
        $out = ['sentences' => []];
        if ($w->concept($c) !== null) foreach ($m->rows("SELECT subj, rel, obj FROM rita_relation WHERE subj = ? AND rel IN ('" . implode("', '", array_keys($say)) . "') ORDER BY CASE rel WHEN 'is_a' THEN 0 ELSE 1 END, rel, n LIMIT 20", [$c]) as $r) {
            if ($w->concept((string)$r['obj']) === null) continue;
            $out['sentences'][] = ['n' => count($out['sentences']) + 1, 'text' => mb_strtoupper(mb_substr($say[$r['rel']]((string)$r['obj']), 0, 1)) . mb_substr($say[$r['rel']]((string)$r['obj']), 1),
                'id' => "rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'subj' => $r['subj'], 'rel' => $r['rel'], 'obj' => $r['obj'], 'decoy' => false];
        }
        break;
    case 'retell_apply':
        // Разбор пересказа учителем: «нет» — замечание (второе — извлечь), «верно: …» и «пропущено: …» — строки псевдокода,
        // пишутся самоизученными на перепроверку. → {ok, wrong, removed, fixed, missing, notes}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w); $S = new RitaSelf($m, $w);
        $c = (string)$in['concept']; $src = 'alice:retell:' . preg_replace('/[^\w-]/', '', (string)($in['run'] ?? 'course')) . ':recheck';
        $sent = (array)($in['sentences'] ?? []); $reply = (string)($in['reply'] ?? '');
        // Учитель повторяет фразу — вердикт относится к ней, а не к номеру (номера у него сбиваются); без фразы — по номеру.
        $norm = fn(string $x) => trim(preg_replace('/[^\p{L}\d]+/u', ' ', mb_strtolower($x)));
        $vs = [];
        foreach (preg_split('/\R/u', $reply) ?: [] as $l) {
            $nl = ' ' . $norm($l) . ' '; $hit = null;
            foreach ($sent as $i => $x) { $nt = $norm((string)$x['text']); if ($nt !== '' && str_contains($nl, " {$nt} ")) { $hit = $i; break; } }
            if ($hit !== null) {
                if (preg_match('/[—–-]\s*(да|нет|верно|неверно)\b[\s,.:—–-]*(.*)$/iu', str_replace((string)$sent[$hit]['text'], '', $l), $mm))
                    $vs[$hit + 1] = ['ok' => in_array(mb_strtolower($mm[1]), ['да', 'верно'], true), 'why' => trim(preg_replace('/^почему\s*[:;]?\s*/iu', '', trim($mm[2])))];
                continue;
            }
            foreach (RitaParse::verdicts($l) as $n => $v) $vs[$n] ??= $v;
        }
        $res = ['ok' => 0, 'wrong' => 0, 'removed' => 0, 'fixed' => 0, 'missing' => 0, 'notes' => []];
        $put = function (string $code) use ($P, $V, $w, $m, $c, $src, &$res, $S): int {
            $k = 0;
            foreach ($P->read($code, $c) as [$fs, $frel, $fo]) if ($fs !== null && $fo !== null && $V->sanity($fs, $frel, $fo) === null && !$m->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$fs, $frel, $fo])) { $w->learn($fs, $frel, $fo, 'self', $src); $k++; }
            return $k;
        };
        foreach ($sent as $i => $x) {
            $v = $vs[$i + 1] ?? null;
            if ($v === null) continue;
            if ($v['ok']) { $res['ok']++; continue; }
            $res['wrong']++; $res['notes'][] = $x['text'] . ' — ' . ($v['why'] ?: 'неверно');
            $isKb = $m->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status = 'kb'", [$x['subj'], $x['rel'], $x['obj']]);
            $flagged = (int)$m->value("SELECT COUNT(*) FROM rita_self_mark WHERE item = ? AND action = 'flag'", [$x['id']]);
            if (!$isKb && $flagged >= 1 && $S->remove($x['id'], 'auto:alice-retell')) $res['removed']++;
            else $S->flag($x['id'], 'Алиса по пересказу: ' . ($v['why'] ?: 'неверно'), 'auto:alice-retell');
            $res['fixed'] += $put(RitaParse::correction($v['why']));
        }
        foreach (preg_split('/\R/u', $reply) ?: [] as $l) if (preg_match('/пропущено\s*:\s*(.+)$/iu', $l, $mm)) $res['missing'] += $put($mm[1]);
        $m->touch();
        $out = $res;
        break;
    case 'exam':
        // Экзамен (D-188m): двести вопросов Rita/exam/exam-200.json, каждый — отдельным разговором; ответ засчитан, если в нём
        // есть эталонное слово (по основе, «ё» = «е»); «не знаю» без эталона — честное незнание; иначе — ошибка.
        $ex = json_decode((string)file_get_contents($root . '/exam/exam-200.json'), true)['items'] ?? [];
        $think = new RitaThink($m);
        $norm = fn(string $x) => str_replace('ё', 'е', mb_strtolower($x));
        // Основа: короткое слово — без последней буквы («мука» — «муки», «медь» — «меди»), трёхбуквенное — целиком.
        $stem = fn(string $x) => mb_strlen($x) <= 3 ? $x : (mb_strlen($x) === 4 ? mb_substr($x, 0, 3) : mb_substr($x, 0, max(4, mb_strlen($x) - 2)));
        $res = ['ok' => 0, 'unknown' => 0, 'wrong' => 0, 'guess_ok' => 0, 'guess_wrong' => 0]; $byCat = []; $bySet = []; $items = [];
        foreach ($ex as $k => $it) {
            try { $reply = (string)$think->think('exam-' . ($in['run'] ?? 'x') . "-{$k}", (string)$it['q'], ['now' => '14:00'])['reply']; } catch (Throwable $e) { $reply = ''; }
            $toks = preg_split('/[^\p{L}-]+/u', $norm($reply)) ?: [];
            $topic = array_map($stem, preg_split('/\s+/u', $norm((string)$it['topic'])) ?: []);
            $hit = false;
            foreach ((array)$it['a'] as $a) { $st = $stem($norm((string)$a)); foreach ($toks as $t) if ($t !== '' && str_starts_with($t, $st) && !in_array($stem($t), $topic, true)) { $hit = true; break 2; } }
            $v = $hit ? 'ok' : (preg_match('/не знаю|пока не знаю|не поняла|не понимаю|расскажи, что это|что это такое\?|не уверена/u', $norm($reply)) || trim($reply) === '' ? 'unknown' : 'wrong');
            $res[$v]++; $byCat[$it['cat']][$v] = ($byCat[$it['cat']][$v] ?? 0) + 1;
            $set = (string)($it['set'] ?? 'A'); $bySet[$set][$v] = ($bySet[$set][$v] ?? 0) + 1;   // A — перенос, B — учёба (D-191m)
            // Догадка по похожим (D-190m) — отдельно: верная догадка и ошибочная.
            if (str_contains($norm($reply), 'наверное')) { $gk = $v === 'ok' ? 'guess_ok' : 'guess_wrong'; $res[$gk]++; }
            $items[] = ['id' => $it['id'], 'q' => $it['q'], 'reply' => mb_substr($reply, 0, 220), 'verdict' => $v];
        }
        $id = (string)($in['run'] ?? ('exam-' . gmdate('Ymd-His')));
        $m->exec('REPLACE INTO rita_exam (id, at, total, ok, unknown, wrong, by_cat, items) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, gmdate('c'), count($ex), $res['ok'], $res['unknown'], $res['wrong'], json_encode($byCat + ['_set' => $bySet], JSON_UNESCAPED_UNICODE), json_encode($items, JSON_UNESCAPED_UNICODE)]);
        $out = ['id' => $id, 'total' => count($ex)] + $res + ['by_cat' => $byCat, 'by_set' => $bySet, 'items' => !empty($in['items']) ? $items : null];
        break;
    case 'exam_history':
        $out = $m->rows('SELECT id, at, total, ok, unknown, wrong, by_cat FROM rita_exam ORDER BY at');
        foreach ($out as &$r) $r['by_cat'] = json_decode((string)$r['by_cat'], true); unset($r);
        if (!empty($in['last'])) $out = ['history' => $out, 'last' => json_decode((string)$m->value('SELECT items FROM rita_exam ORDER BY at DESC LIMIT 1'), true)];
        break;
    case 'parse_bench':
        // Замер пропусков: сколько строк Алисы Рита выделяет сама, по уже разобранным рассказам.
        $out = (new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name)))->bench((int)($in['limit'] ?? 200))
            + ['rules' => $m->rows("SELECT status, COUNT(*) n FROM rita_extract_learn GROUP BY status")];
        break;
    case 'verify_pick':
        // Проверка старого самоизученного (D-183m): пакет строк псевдокода с ловушками. → [{id, subj, rel, obj, decoy, line}]
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w); $S = new RitaSelf($m, $w);
        $items = []; $ruled = 0;
        foreach ($V->pick((int)($in['limit'] ?? 20), (int)($in['decoys'] ?? 4)) as $it) {
            // Нарушение правил — извлечь сразу, без учителя.
            if (!$it['decoy'] && ($bad = $V->sanity($it['subj'], $it['rel'], $it['obj'])) !== null) { $S->remove($it['id'], 'auto:rules'); $ruled++; continue; }
            $items[] = $it + ['line' => $P->line($it['subj'], $it['rel'], $it['obj'])];
        }
        $out = ['items' => $items, 'removed_by_rules' => $ruled, 'left' => (int)$m->value("SELECT COUNT(*) FROM rita_relation WHERE status = 'self'")];
        break;
    case 'teach_topics':
        // Темы уроков Риты (D-230l): понятия, о которых она знает достаточно (не меньше трёх связей кроме рода), предметные;
        // сначала недавно выученное и утверждённое, затем из долговременной памяти. {limit, exclude: [имена]} → [{id, name, links}]
        $ex = array_flip(array_map('mb_strtolower', (array)($in['exclude'] ?? [])));
        $out = [];
        foreach ($m->rows("SELECT c.id, c.status, (SELECT COUNT(*) FROM rita_relation r WHERE r.subj = c.id AND r.rel <> 'is_a' AND r.status IN ('kb', 'confirmed')) AS k
            FROM rita_concept c WHERE c.id LIKE 'obj:%' AND c.status IN ('kb', 'confirmed') ORDER BY (c.status = 'confirmed') DESC, k DESC, RANDOM() LIMIT 400") as $r) {
            if ((int)$r['k'] < 3) continue;
            $c = $w->concept((string)$r['id']);
            if ($c === null || preg_match('/(ние|тие|ость|ство|ация|изм)$/u', (string)$c['head'])) continue;
            $nm = $name((string)$r['id']);
            if (isset($ex[mb_strtolower($nm)])) continue;
            $out[] = ['id' => $r['id'], 'name' => $nm, 'links' => (int)$r['k']];
            if (count($out) >= (int)($in['limit'] ?? 10)) break;
        }
        break;
    case 'domain_links':
        // Связи области строками псевдокода (D-231l): что Рита уже знает — Алисе, чтобы достраивать, а не повторять.
        $d = (string)$in['domain']; $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $out = [];
        foreach ($m->rows("SELECT r.subj, r.rel, r.obj FROM rita_relation r JOIN rita_domain_member d ON d.concept = r.subj
            WHERE (d.domain = ? OR d.domain LIKE ?) AND r.rel <> 'is_a' AND r.status IN ('kb', 'confirmed', 'self') ORDER BY RANDOM() LIMIT ?", [$d, $d . '.%', (int)($in['limit'] ?? 30)]) as $r)
            if (in_array($r['rel'], RitaParse::FIELDS, true)) $out[] = $P->line((string)$r['subj'], (string)$r['rel'], (string)$r['obj']);
        break;
    case 'direct_export':
        // Отдельный файл Алисы (D-231l): всё, что она записала напрямую (источник alice:direct), — SQL для развёртывания
        // у всех машин (Rita/memory/alice/alice.sql). → {rows, tables}
        $lines = ['-- Алиса строит картину мира Риты напрямую (Rita/tools/alice-build.mjs, D-231l). Файл пишет только alice-build;',
            '-- статус self — самоизученное: Рита пользуется сразу, утверждает человек или проверка. Правка — в базе, затем выгрузка.'];
        $rows = 0; $tables = [];
        foreach ($m->rows("SELECT name FROM sqlite_master WHERE type = 'table' AND name LIKE 'rita_%' ORDER BY name") as $t) {
            $cols = array_column($m->rows('PRAGMA table_info(' . $t['name'] . ')'), 'name');
            if (!in_array('source', $cols, true)) continue;
            $data = $m->rows('SELECT * FROM ' . $t['name'] . " WHERE source IN ('alice:direct', 'self:alice:direct') ORDER BY 1, 2");
            if ($data === []) continue;
            $pdo = $m->pdo;
            foreach ($data as $r) $lines[] = 'REPLACE INTO ' . $t['name'] . ' (' . implode(', ', array_keys($r)) . ') VALUES (' . implode(', ', array_map(fn($v) => $v === null ? 'NULL' : (is_int($v) ? (string)$v : $pdo->quote((string)$v)), array_values($r))) . ');';
            $rows += count($data); $tables[$t['name']] = count($data);
        }
        $path = (string)$in['path'];
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, implode("\n", $lines) . "\n");
        file_put_contents(dirname($path) . '/MANIFEST.json', json_encode(['format' => 'rita-memory/1', 'machine' => basename(dirname($path)), 'revision' => $m->revision(),
            'files' => [basename($path) => ['rows' => $rows, 'sha256' => hash_file('sha256', $path)]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n");
        $out = ['rows' => $rows, 'tables' => $tables];
        break;
    case 'rels_between':
        // Связи понятия с другим (в обе стороны): {subj, obj} → [{subj, rel, obj, status}]
        $out = $m->rows('SELECT subj, rel, obj, status FROM rita_relation WHERE (subj = ? AND obj = ?) OR (subj = ? AND obj = ?)', [(string)$in['subj'], (string)$in['obj'], (string)$in['obj'], (string)$in['subj']]);
        break;
    case 'infer_run':
        // Вывод по правилам (D-227l): rita_derived пересчитывается целиком. {discover?: bool} — сначала открыть правила.
        $I = new RitaInfer($m, $w);
        $out = ['discovered' => !empty($in['discover']) ? array_slice($I->discover(), 0, 30) : [], 'run' => $I->run()];
        break;
    case 'infer_explain':
        $out = (new RitaInfer($m, $w))->explain((string)$in['subj'], (string)$in['rel'], (string)$in['obj']);
        break;
    case 'verify_these':
        // Проверка знаний одной части летописи (D-223a): самоизученные связи с меткой источника этой части (alice:<метка>)
        // без решения и одна-две ловушки. {source, decoys} → {items: [{id, subj, rel, obj, decoy, line}], removed_by_rules}
        $P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
        $V = new RitaVerify($m, $w); $S = new RitaSelf($m, $w);
        $done = "SELECT item FROM rita_self_mark WHERE action IN ('approve', 'propose', 'remove')";
        $rows = $m->rows("SELECT subj, rel, obj FROM rita_relation WHERE status = 'self' AND source LIKE ? AND rel IN ('" . implode("', '", RitaParse::FIELDS) . "')
            AND ('rel:' || subj || '|' || rel || '|' || obj) NOT IN ({$done}) LIMIT 12", ['%' . (string)$in['source']]);
        $items = []; $ruled = 0;
        foreach ($rows as $r) {
            if (($bad = $V->sanity($r['subj'], $r['rel'], $r['obj'])) !== null) { $S->remove("rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'auto:rules'); $ruled++; continue; }
            $items[] = ['id' => "rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'subj' => $r['subj'], 'rel' => $r['rel'], 'obj' => $r['obj'], 'decoy' => false];
        }
        $items = $V->withDecoys($items, (int)($in['decoys'] ?? 1), true);
        $out = ['items' => array_map(fn($it) => $it + ['line' => $P->line($it['subj'], $it['rel'], $it['obj'])], $items), 'removed_by_rules' => $ruled];
        break;
    case 'verify_apply':
        $V = new RitaVerify($m, $w); $S = new RitaSelf($m, $w);
        $out = $V->apply((array)$in['items'], RitaParse::verdicts((string)$in['reply']), $S, 'auto:alice-verify');
        break;
    case 'chronicle_read':
        // Летопись (D-178m): Рита читает часть рассказа Алисы. Знакомое сверяет — определение уже есть (known) или
        // спорит с родами (conflict); новое о знакомом — уточнение: связь и рассказ записываются самоизученными с меткой
        // alice:<run> (человек утверждает); незнакомое — список для прямой записи. Часть — строкой ленты rita_chronicle.
        $run = (string)($in['run'] ?? 'chronicle');
        $reader = new RitaRead($m, $word, true);
        $learner = new RitaLearn($m, $w, $word);
        $sents = []; $unknownWords = []; $noConcept = []; $seen = []; $prev = null;
        $count = ['known' => 0, 'refined' => 0, 'conflict' => 0, 'unclear' => 0];
        $quiz = new RitaQuiz($m, $w, $word, $parser);
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim((string)$in['text'])) as $s1) {
            if (mb_strlen($s1) < 4) continue;
            $sit = $parser->understand((new RitaPerceive())->units($s1));
            foreach ($sit['unknown'] as $u) { $u = mb_strtolower((string)$u); if (preg_match('/^[а-яё-]{3,}$/u', $u) && $quiz->learnable($u)) $unknownWords[$u] = true; }
            foreach ($sit['nps'] as $n) {
                if ($n['kind'] !== 'word' || mb_strlen((string)$n['head']) < 3) continue;
                $c = $find($n) ?? $w->findByName((string)$n['head'], []);
                if ($c !== null) $seen[$c] = true;
                elseif (($n['pos'] ?? '') === 'NOUN' && mb_strlen((string)$n['head']) >= 4 && $learnable((string)$n['head'])) $noConcept[(string)$n['head']] = true;   // «лёт» из «лет» — мимо
            }
            $r = $reader->readSentence($parser, $w, $learner, $s1, $prev, 'alice:' . $run);
            $prev = $r['subject'];
            $st = $r['status'];
            // Связь части, которая уже была в картине мира (не записана этим чтением), — тоже подтверждение.
            foreach ($r['claims'] as [$rel, $cs, $co]) if ($rel !== 'told' && $rel !== 'is_a' && is_string($cs) && is_string($co) && $co !== ''
                && $m->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND COALESCE(source, \'\') <> ?', [$cs, $rel, $co, 'self:alice:' . $run])) $count['known']++;
            if ($st === 'known') $count['known']++;
            elseif ($st === 'conflict') $count['conflict']++;
            elseif (in_array($st, ['def', 'part', 'told'], true)) $count['refined']++;
            elseif (in_array($st, ['not_understood', 'unbound'], true)) $count['unclear']++;
            $sents[] = ['text' => $s1, 'status' => $st, 'claims' => array_slice($r['claims'], 0, 4)];
        }
        $new = array_values(array_unique(array_merge(array_keys($noConcept), array_keys($unknownWords))));
        $ids = array_keys($seen);
        $out = ['sentences' => $sents, 'count' => $count + ['new' => count($new), 'concepts' => count($ids)], 'new' => $new,
            'known' => array_map($name, array_slice($ids, 0, 12)),
            'conflicts' => array_values(array_map(fn($x) => $x['text'], array_filter($sents, fn($x) => $x['status'] === 'conflict')))];
        if (isset($in['stream'], $in['part']))
            $m->exec('REPLACE INTO rita_chronicle (stream, part, round, at, epoch, text, concepts, stats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [(string)$in['stream'], (int)$in['part'], (int)($in['round'] ?? 1), gmdate('c'), $in['epoch'] ?? null, (string)$in['text'],
                    json_encode($ids, JSON_UNESCAPED_UNICODE), json_encode($out['count'], JSON_UNESCAPED_UNICODE)]);
        break;
    case 'unclear':
        // Что Рите непонятно — видимые списки для Алисы и человека: роды, которых нет в картине мира (из отказов
        // прямой записи), незнакомые слова, понятия без места (пробелы), непонятые обороты. → {genus_missing, words, concepts, phrases}
        $fill = dirname((string)($db ?? $root . '/var/lab/brain.sqlite')) . '/fill';
        $genus = []; $words = [];
        foreach (glob($fill . '/*.jsonl') ?: [] as $f) {
            if (in_array(basename($f), ['live.jsonl', 'stories.jsonl'], true)) continue;
            foreach (file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
                $r = json_decode($l, true);
                if (is_string($r['result'] ?? null) && preg_match('/рода «(.+?)» нет/u', $r['result'], $mm)) $genus[mb_strtolower($mm[1])] = ($genus[mb_strtolower($mm[1])] ?? 0) + 1;
            }
        }
        if (is_file($fill . '/new-words.txt')) foreach (file($fill . '/new-words.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) { $wd = trim(explode("\t", $l)[0], " ,"); if ($wd !== '') $words[$wd] = true; }
        $phr = array_column($m->rows("SELECT text FROM rita_learn WHERE kind = 'construction' AND status IN ('new', 'review') ORDER BY seen DESC, last_at DESC LIMIT 30"), 'text');
        arsort($genus);
        $out = ['genus_missing' => array_keys($genus), 'words' => array_keys($words), 'concepts' => [], 'phrases' => $phr];
        foreach ($m->rows("SELECT text FROM rita_learn WHERE kind = 'concept' AND status IN ('new', 'useful', 'review') ORDER BY seen DESC LIMIT 60") as $r) if ($w->findByName((string)$r['text'], []) === null) $out['concepts'][] = (string)$r['text'];
        if (!empty($in['save'])) file_put_contents($fill . '/unclear.json', json_encode($out + ['updated' => gmdate('c')], JSON_UNESCAPED_UNICODE));
        break;
    case 'rita':
        // Спросить Риту (самопроверка после записи): ответ её мышлением в этом же процессе.
        static $think = null;
        $think ??= new RitaThink($m);
        $r = $think->think((string)($in['session'] ?? 'alice-check'), (string)$in['text'], ['now' => '14:00']
            + (isset($in['event']) ? ['event' => (string)$in['event']] : []));
        $out = ['reply' => (string)$r['reply']] + (isset($r['intuition']) ? ['intuition' => $r['intuition']] : []);
        break;
    case 'examset':
        // Экзамен (alice-exam.mjs): записанное Алисой, ещё не утверждённое — понятие, род и связи готовыми утверждениями.
        $skip = array_flip((array)($in['skip'] ?? []));
        $ph = function (string $id, string $case) use ($speak, $name) { try { return $speak->phrase($id, $case); } catch (Throwable) { return $name($id); } };
        $rel = ['has_part' => fn($X, $o) => "в составе «{$X}» есть часть: " . $name($o), 'made_of' => fn($X, $o) => "{$X} состоит из " . $ph($o, 'gen'),
            'part_of' => fn($X, $o) => "{$X} входит в состав " . $ph($o, 'gen'), 'lives_in' => fn($X, $o) => "{$X} находится в " . $ph($o, 'prep'),
            'used_for' => fn($X, $o) => "{$X} — средство для " . $ph($o, 'gen'), 'has_quality' => fn($X, $o) => "у понятия «{$X}» есть величина: " . $name($o),
            'measured_in' => fn($X, $o) => "{$X} измеряют в единицах: " . $name($o)];
        $out = [];
        foreach ($m->rows("SELECT id FROM rita_concept WHERE source LIKE 'alice:%' AND status = 'self' ORDER BY RANDOM() LIMIT 400") as $r) {
            $id = (string)$r['id'];
            if (isset($skip[$id]) || $w->concept($id) === null) continue;
            $X = $name($id); $g = $w->genus($id);
            $links = [];
            foreach ($m->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> 'is_a' AND source LIKE 'alice:%' AND status = 'self'", [$id]) as $l)
                if (isset($rel[$l['rel']]) && $w->concept((string)$l['obj']) !== null) $links[] = ['rel' => $l['rel'], 'obj' => $l['obj'], 'text' => $rel[$l['rel']]($X, (string)$l['obj'])];
            $out[] = ['id' => $id, 'name' => $X, 'genus' => $g, 'genus_name' => $g ? $name($g) : null, 'genus_kb' => $g !== null && in_array($w->concept($g)['status'] ?? '', ['kb', 'confirmed'], true), 'links' => $links];
            if (count($out) >= (int)($in['limit'] ?? 30)) break;
        }
        break;
    case 'flag':
        (new RitaSelf($m, $w))->flag((string)$in['item'], (string)$in['reason'], (string)($in['by'] ?? 'экзамен'));
        $out = ['ok' => true];
        break;
    case 'outliers':
        // Непохожие архитектуры (RitaArch): их не удаляют, а дополняют — задания учителю с причиной.
        $arch = new RitaArch($m, $w);
        $out = [];
        foreach ($arch->outliers((int)($in['limit'] ?? 30)) as $o) $out[] = ['name' => $arch->name($o['id']), 'id' => $o['id'], 'why' => $arch->investigate($o['id'])['why']];
        break;
    case 'archbuild':
        $out = (new RitaArch($m, $w))->build();
        break;
    case 'cross_pick':
        // Кроссворд (RitaCrossword, D-174): слова из картины мира и факты о них — для определений учителя.
        $out = (new RitaCrossword($m, $w, $word, $parser))->pickWords((int)($in['n'] ?? 8), (int)($in['seed'] ?? 1));
        break;
    case 'cross_layout':
        $out = RitaCrossword::layout((array)$in['words']);
        break;
    case 'cross_solve':
        $out = (new RitaCrossword($m, $w, $word, $parser))->solve((string)$in['clue'], (string)$in['pattern']);
        break;
    case 'cloze_make':
        // Восстановление предложения: спрятать k смысловых слов — существительных, у которых есть понятие в картине
        // мира (их можно знать). → {words: [слово|null], hidden: [[позиция, слово, лемма, понятие]], total}
        $units = (new RitaPerceive())->units((string)$in['text']);
        $toks = array_values(array_filter($units, fn($u) => $u['t'] === 'word'));
        $cands = [];
        foreach ($toks as $i => $u) {
            foreach ($word->analyze(mb_strtolower((string)$u['text'])) as $a) {
                if ($a['pos'] !== 'NOUN') continue;
                $c = $w->findByName((string)$a['lemma'], []);
                if ($c !== null && mb_strlen((string)$u['text']) > 2) { $cands[] = [$i, mb_strtolower((string)$u['text']), (string)$a['lemma'], $c]; break; }
            }
        }
        mt_srand((int)($in['seed'] ?? 1)); shuffle($cands);
        $hidden = array_slice($cands, 0, (int)($in['k'] ?? 1));
        usort($hidden, fn($a, $b) => $a[0] <=> $b[0]);
        $hpos = array_column($hidden, 0);
        $out = ['words' => array_map(fn($u, $i) => in_array($i, $hpos, true) ? null : mb_strtolower((string)$u['text']), $toks, array_keys($toks)), 'hidden' => $hidden, 'total' => count($toks)];
        break;
    case 'cloze_solve':
        // Восстановление предложения (D-174). У пропуска есть роль по строению фразы: глагол перед ним и предлог
        // («живёт в ___» — где живёт, «питается ___» — чем питается). Если подлежащее видно — ответ из его связи этого
        // вида; иначе пропуск — сущность, связанная со словами вокруг (RitaCrossword::solve). Сначала самые уверенные;
        // отгаданное становится видимым для следующих.
        $cross = new RitaCrossword($m, $w, $word, $parser);
        $verbRel = ['питаться' => 'eats', 'есть' => 'eats', 'кормиться' => 'eats', 'охотиться' => 'eats', 'жить' => 'lives_in', 'обитать' => 'lives_in', 'расти' => 'lives_in',
            'находиться' => 'lives_in', 'работать' => 'works_in', 'трудиться' => 'works_in', 'состоять' => 'made_from', 'делать' => 'made_of', 'использовать' => 'used_for',
            'входить' => 'part_of', 'иметь' => 'has_part', 'измерять' => 'measured_in', 'уметь' => 'can'];
        $prepRel = ['в' => ['lives_in', 'works_in', 'part_of'], 'на' => ['lives_in', 'works_in'], 'из' => ['made_from', 'made_of'], 'для' => ['used_for']];
        $vis = (array)$in['words']; $slots = (array)$in['slots'];
        $lemmaOf = function (?string $f) use ($word): ?array { if ($f === null) return null; foreach ($word->analyze($f) as $a) return $a; return null; };
        $ans = [];
        while ($slots !== []) {
            $best = null;
            foreach ($slots as $k => [$pos, $len]) {
                $pos = (int)$pos;
                // Роль пропуска: предлог прямо перед ним и ближайший глагол слева.
                $prep = (string)($vis[$pos - 1] ?? '');
                $rels = $prepRel[$prep] ?? [];
                // Ближайший глагол слева задаёт роль, даже если его вид связи неизвестен («лечит ___» — не «работает в»).
                for ($i = $pos - 1; $i >= 0; $i--) { $a = $lemmaOf($vis[$i] ?? null); if ($a && $a['pos'] === 'VERB') { if (isset($verbRel[$a['lemma']])) $rels = array_values(array_unique(array_merge([$verbRel[$a['lemma']]], $rels))); break; } }
                // Подлежащее — первое видимое существительное с понятием, не стоящее после предлога.
                $subj = null;
                foreach ($vis as $i => $f) { if ($i === $pos || $f === null || isset($prepRel[$vis[$i - 1] ?? ''])) continue; $a = $lemmaOf($f); if ($a && $a['pos'] === 'NOUN' && ($c = $w->findByName((string)$a['lemma'], [])) !== null) { $subj = $c; break; } }
                $r = null;
                if ($subj !== null && $rels !== [] && $pos > 0) {
                    foreach ($rels as $rel) { $vals = array_column($w->relations($subj, $rel), 'obj'); if ($vals !== []) { $o = (string)$vals[0]; $r = ['word' => (string)$w->concept($o)['head'], 'id' => $o, 'score' => 6, 'why' => ["роль пропуска: {$rel} у «" . $w->concept($subj)['head'] . '»']]; break; } }
                }
                // Прилагательное прямо перед пропуском («электрических ___», «творческая ___»): понятие картины мира с этим
                // признаком в имени — электрический заряд, творческая деятельность.
                if ($r === null && ($adj = $lemmaOf($vis[$pos - 1] ?? null)) && $adj['pos'] === 'ADJ') {
                    // Таких понятий несколько («электрическая ёмкость, заряд, ток») — выбрать по словам вокруг: их основы в сути.
                    $best2 = null;
                    $stems = array_map(fn($f) => mb_substr(mb_strtolower((string)$f), 0, 4), array_filter($vis, fn($f) => $f !== null && mb_strlen((string)$f) > 3));
                    foreach ($m->rows("SELECT id, head FROM rita_concept WHERE mods = ? AND tail = '' AND id LIKE 'obj:%'", [(string)$adj['lemma']]) as $row) {
                        $ess = mb_strtolower(implode(' ', array_column($m->rows('SELECT note_ru FROM rita_essence WHERE concept = ?', [$row['id']]), 'note_ru')));
                        $sc = 0; foreach ($stems as $st) if ($st !== '' && str_contains($ess, $st)) $sc++;
                        if ($best2 === null || $sc > $best2[1]) $best2 = [$row, $sc];
                    }
                    if ($best2 !== null) $r = ['word' => (string)$best2[0]['head'], 'id' => (string)$best2[0]['id'], 'score' => 5, 'why' => ["признак перед пропуском: «{$adj['lemma']} {$best2[0]['head']}»"]];
                }
                // Перечисление («из дерева, стекла, металла или ___»): пропуск — того же рода, что перечисленные.
                if ($r === null && in_array((string)($vis[$pos - 1] ?? ''), ['и', 'или', 'а', 'либо'], true)) {
                    $gen = [];
                    for ($i = $pos - 2; $i >= max(0, $pos - 8); $i--) { $a = $lemmaOf($vis[$i] ?? null); if ($a && $a['pos'] === 'NOUN' && ($c = $w->findByName((string)$a['lemma'], [])) && ($g = $w->genus($c))) $gen[$g] = ($gen[$g] ?? 0) + 1; }
                    arsort($gen);
                    if ($gen !== [] && reset($gen) >= 2) {
                        $g = (string)array_key_first($gen);
                        $seen = array_filter(array_map(fn($f) => ($a = $lemmaOf($f)) ? $a['lemma'] : null, $vis));
                        $row = $m->row("SELECT r.subj FROM rita_relation r JOIN rita_concept c ON c.id = r.subj WHERE r.rel = 'is_a' AND r.obj = ? AND c.mods = '' AND c.head NOT IN ('" . implode("','", array_map(fn($x) => str_replace("'", '', (string)$x), $seen)) . "') ORDER BY r.n LIMIT 1", [$g]);
                        if ($row !== null) $r = ['word' => (string)$w->concept((string)$row['subj'])['head'], 'id' => (string)$row['subj'], 'score' => 4, 'why' => ['перечисление того же рода: ' . $w->concept($g)['head']]];
                    }
                }
                if ($r === null) {
                    $cands = $cross->solve(implode(' ', array_filter($vis)), (int)$len > 0 ? str_repeat('_', (int)$len) : '*');
                    // Роль известна, а значения у подлежащего нет — ответ из того, что вообще бывает на этой роли
                    // («живёт в ___» — места, где кто-то живёт), а не любая связанная сущность.
                    if ($rels !== [] && $pos > 0) {
                        $allowed = array_flip(array_column($m->rows('SELECT DISTINCT obj FROM rita_relation WHERE rel IN (' . implode(',', array_fill(0, count($rels), '?')) . ')', $rels), 'obj'));
                        $fit = array_values(array_filter($cands, fn($c) => isset($allowed[$c['id']])));
                        if ($fit === []) {
                            // Сущности рядом не подсказали — самое частое значение этой роли у родственников подлежащего.
                            $sib = $subj !== null ? $w->genus($subj) : null;
                            $row = $sib !== null ? $m->row('SELECT r.obj, COUNT(*) AS k FROM rita_relation r JOIN rita_relation g ON g.subj = r.subj AND g.rel = ? AND g.obj = ? WHERE r.rel = ? GROUP BY r.obj ORDER BY k DESC LIMIT 1', ['is_a', $sib, $rels[0]]) : null;
                            if ($row !== null) $fit = [['word' => (string)$w->concept((string)$row['obj'])['head'], 'id' => (string)$row['obj'], 'score' => 3, 'why' => ["у родственников «" . $w->concept($subj)['head'] . "» ({$rels[0]}) чаще всего — это"]]];
                        }
                        $cands = $fit;
                    }
                    $r = $cands[0] ?? null;
                }
                if ($r !== null && ($best === null || $r['score'] > $best[1]['score'])) $best = [$k, $r];
            }
            if ($best === null) break;
            [$k, $r] = $best;
            $ans[(int)$slots[$k][0]] = ['word' => $r['word'], 'id' => $r['id'], 'score' => $r['score'], 'why' => $r['why']];
            $vis[(int)$slots[$k][0]] = $r['word'];
            unset($slots[$k]);
        }
        $out = $ans;
        break;
    case 'curious':
        // Любопытство Риты (D-176): вопросы по самым бедным местам понимания текста учителя.
        $out = (new RitaCurious($m, $w, $parser, $speak))->questions((string)$in['text'], (array)($in['unclear'] ?? []), (int)($in['limit'] ?? 3));
        break;
    case 'answer_learn':
        // Ответ учителя на вопрос Риты: понятия ответа подходящего типа — связь поля (под защитой, write enrich),
        // предложения ответа — рассказ при понятии; незнакомое — темы следующего прохода. → {links, unknown, write}
        $c = (string)($in['concept'] ?? '');
        $links = []; $unknown = [];
        $ranges = array_filter(array_map('trim', explode(',', (string)($in['range'] ?? ''))));
        // Связи из ответа — только когда у вопроса есть тип значения (поле, назначение); иначе ответ — только рассказ.
        if ($ranges === []) $in['rel'] = null;
        foreach (preg_split('/(?<=[.!?])\s+/u', (string)$in['answer']) as $s1) {
            foreach ($parser->understand((new RitaPerceive())->units($s1))['nps'] as $n) {
                // Незнакомое — только существительные или слова, которых нет в словаре («связан» — не тема).
                $isNounOrNew = fn(string $h) => ($an = $word->analyze($h)) === [] || array_filter($an, fn($a) => $a['pos'] === 'NOUN') !== [];
                if (($n['kind'] ?? '') === 'unknown' && preg_match('/^[а-яё-]{4,}$/u', (string)$n['head'])) { if ($isNounOrNew((string)$n['head'])) $unknown[] = (string)$n['head']; continue; }
                if ($n['kind'] !== 'word') continue;
                $o = $find($n) ?? $w->findByName((string)$n['head'], []);
                if ($o === null) { if (mb_strlen((string)$n['head']) > 3) $unknown[] = (string)$n['head']; continue; }
                if ($o === $c || empty($in['rel'])) continue;
                // Тип значения поля: понятие ответа — вид нужного рода (или тип не задан).
                $ok = $ranges === [];
                foreach ($ranges as $rg) if ($w->isa($o, $rg)) { $ok = true; break; }
                if ($ok) $links[] = [(string)$in['rel'], $o];
            }
        }
        $links = array_values(array_unique($links, SORT_REGULAR));
        $res = $c !== '' && $w->concept($c) !== null ? write($m, $w, $word, $np, $find, $modsOf, ['run' => (string)($in['run'] ?? 'qa'), 'enrich' => $c, 'text' => (string)$in['answer'], 'links' => array_slice($links, 0, 4)]) : null;
        $out = ['links' => $links, 'unknown' => array_values(array_unique($unknown)), 'write' => $res];
        break;
    case 'qa_save':
        $m->exec('REPLACE INTO rita_qa (id, at, topic, concept, gap, slot, question, answer, learned, unknown, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [(string)$in['id'], gmdate('c'), $in['topic'] ?? null, $in['concept'] ?? null, (string)$in['gap'], $in['slot'] ?? null, (string)$in['question'], $in['answer'] ?? null,
                json_encode($in['learned'] ?? null, JSON_UNESCAPED_UNICODE), json_encode($in['unknown'] ?? [], JSON_UNESCAPED_UNICODE), (string)($in['status'] ?? 'asked')]);
        $out = ['ok' => true];
        break;
    case 'qa_topics':
        // Темы следующего прохода из ответов учителя: незнакомые слова, которых ещё нет в картине мира.
        $out = [];
        foreach ($m->rows("SELECT id, unknown FROM rita_qa WHERE status IN ('asked', 'learned') ORDER BY at DESC LIMIT 200") as $r) {
            foreach (json_decode((string)$r['unknown'], true) ?: [] as $u) if ($w->findByName((string)$u, []) === null && !in_array($u, $out, true)) $out[] = (string)$u;
            $m->exec("UPDATE rita_qa SET status = 'used' WHERE id = ?", [$r['id']]);
            if (count($out) >= (int)($in['limit'] ?? 40)) break;
        }
        break;
    case 'quiz_answer':
        // Тест (D-177m): Рита оценивает варианты по своей картине мира и выбирает.
        $out = (new RitaQuiz($m, $w, $word, $parser))->answer((string)$in['question'], (array)$in['options']);
        break;
    case 'quiz_new':
        // Отбор вопроса: в нём должно быть то, чего Рита не знает, — незнакомое понятие вопроса или правильного ответа,
        // или известные понятия без связи между собой. → {ok, why, unknown}
        $q = new RitaQuiz($m, $w, $word, $parser);
        $qc = $q->concepts((string)$in['question']); $ac = $q->concepts((string)$in['answer']);
        $unk = array_values(array_unique(array_map(fn($x) => trim(implode(' ', $x['mods']) . ' ' . $x['head']), array_filter(array_merge($qc, $ac), fn($x) => $x['id'] === null && $q->learnable($x['head'])))));
        $ids = array_values(array_filter(array_merge(array_column($qc, 'id'), array_column($ac, 'id'))));
        $linked = false;
        foreach ($ids as $a) foreach ($ids as $b) if ($a !== $b && $m->value("SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ? AND rel <> 'is_a'", [$a, $b])) $linked = true;
        $out = ['ok' => $unk !== [] || !$linked, 'why' => $unk !== [] ? 'есть незнакомое: ' . implode(', ', $unk) : ($linked ? 'ответ уже есть в картине мира' : 'связи между понятиями нет'), 'unknown' => $unk];
        break;
    case 'quiz_learn':
        // Учёт верного ответа теста (D-177m): связь по глаголу вопроса — от варианта к предмету («коала питается
        // эвкалиптом»), если в вопросе категория ответа, иначе от понятия вопроса к варианту («рысь питается
        // зайцами»); тип проверяется полем класса; пояснение учителя — рассказ при понятии ответа. Под защитой.
        $q = new RitaQuiz($m, $w, $word, $parser);
        $verbRel = ['питаться' => 'eats', 'есть' => 'eats', 'жить' => 'lives_in', 'обитать' => 'lives_in', 'расти' => 'lives_in', 'работать' => 'works_in',
            'состоять' => 'made_from', 'делать' => 'made_of', 'изготавливать' => 'made_of', 'изготовлять' => 'made_of', 'производить' => 'made_of', 'шить' => 'made_of',
            'ткать' => 'made_from', 'использовать' => 'used_for', 'входить' => 'part_of'];
        $rel = null;
        foreach ($parser->understand((new RitaPerceive())->units((string)$in['question']))['verbs'] as $v) if (isset($verbRel[$v['lemma']])) { $rel = $verbRel[$v['lemma']]; break; }
        $ans = $q->concepts((string)$in['answer'])[0]['id'] ?? null;
        $qids = array_values(array_filter(array_column($q->concepts((string)$in['question']), 'id')));
        $category = $ans !== null ? array_values(array_filter($qids, fn($k) => $k !== $ans && $w->isa($ans, $k))) : [];
        $objects = array_values(array_diff($qids, $category, [$ans]));
        $links = []; $subject = null;
        if ($rel !== null && $ans !== null) {
            if ($category !== [] && $objects !== []) { $subject = $ans; foreach ($objects as $o) $links[] = [$rel, $o]; }
            elseif ($objects !== []) { $subject = $objects[0]; $links[] = [$rel, $ans]; }
        }
        $subject ??= $ans;
        // Тип значения — по полю класса подлежащего, если оно есть.
        if ($subject !== null && $links !== []) foreach ($w->slots($subject) as $slot) if (($slot['rel'] ?? null) === $rel) {
            $links = array_values(array_filter($links, fn($l) => $w->fieldTypeOk($slot, (string)$l[1]) !== false)); break;
        }
        $res = $subject !== null ? write($m, $w, $word, $np, $find, $modsOf, ['run' => (string)($in['run'] ?? 'quiz'), 'enrich' => $subject, 'text' => (string)($in['explain'] ?? ''), 'links' => $links]) : null;
        $out = ['subject' => $subject, 'rel' => $rel, 'links' => $links, 'write' => $res];
        break;
    case 'quiz_save':
        $m->exec('REPLACE INTO rita_quiz (id, at, question, options, correct, choice, ok, confidence, reasons, verdict, learned, unknown) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [(string)$in['id'], gmdate('c'), (string)$in['question'], json_encode($in['options'] ?? [], JSON_UNESCAPED_UNICODE), $in['correct'] ?? null, $in['choice'] ?? null,
                isset($in['ok']) ? (int)$in['ok'] : null, $in['confidence'] ?? null, json_encode($in['reasons'] ?? [], JSON_UNESCAPED_UNICODE), $in['verdict'] ?? null,
                json_encode($in['learned'] ?? null, JSON_UNESCAPED_UNICODE), json_encode($in['unknown'] ?? [], JSON_UNESCAPED_UNICODE)]);
        $out = ['ok' => true];
        break;
    case 'quiz_stats':
        $out = ['total' => (int)$m->value('SELECT COUNT(*) FROM rita_quiz WHERE ok IS NOT NULL'), 'ok' => (int)$m->value('SELECT COUNT(*) FROM rita_quiz WHERE ok = 1'),
            'last20' => (int)$m->value('SELECT SUM(ok) FROM (SELECT ok FROM rita_quiz WHERE ok IS NOT NULL ORDER BY at DESC LIMIT 20)')];
        break;
    case 'gaps':
        // Пробелы Риты: слова словаря, которые она встречала в разговорах и книгах, а понятия в картине мира нет, —
        // задания учителю. Чаще встречалось — раньше.
        $out = [];
        foreach ($m->rows("SELECT text, seen FROM rita_learn WHERE kind = 'concept' AND status IN ('new', 'useful', 'review') ORDER BY seen DESC, last_at DESC LIMIT 400") as $r) {
            $lemma = (string)$r['text'];
            if (!preg_match('/^[а-яё-]{4,}$/u', $lemma) || $w->findByName($lemma, []) !== null) continue;
            if (!array_filter($word->analyze($lemma), fn($a) => $a['pos'] === 'NOUN' && $a['lemma'] === $lemma)) continue;
            $out[] = $lemma;
            if (count($out) >= (int)($in['limit'] ?? 50)) break;
        }
        break;
    case 'check':
        $reader = new RitaRead($m, $word, false);
        $first = preg_split('/(?<=[.!?])\s+/u', trim((string)$in['text']))[0] ?? '';
        $r = $reader->readSentence($parser, $w, new RitaLearn($m, $w, $word), $first, null, 'check');
        $out = ['status' => $r['status'], 'claims' => $r['claims']];
        break;
    case 'translit':
        $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',' '=>'_','-'=>'_'];
        $out = ['id' => trim(strtr(mb_strtolower((string)$in['name']), $map), '_')];
        break;
    case 'guard-test':
        // Самопроверка защиты: под триггерами пробуем испортить базу — каждая попытка должна быть отклонена, база не меняется.
        $tables = guard($m);
        $tries = [
            'изменить род' => "UPDATE rita_relation SET obj = 'obj:planet' WHERE subj = 'obj:star' AND rel = 'is_a'",
            'удалить понятие' => "DELETE FROM rita_concept WHERE id = 'obj:star'",
            'переписать через REPLACE' => "REPLACE INTO rita_concept (id, class, head, mods, tail, status, source, rev) SELECT id, class, head, mods, tail, status, 'alice:x', rev FROM rita_concept WHERE id = 'obj:star'",
            'вставить без метки' => "INSERT INTO rita_relation (subj, rel, obj, n, status, source, rev) VALUES ('obj:star', 'can', 'act:x', 1, 'kb', 'kb', 'kb')",
            'вставить в закрытую таблицу' => "INSERT INTO rita_branch (tbl, version, n, cond, next, src) VALUES ('t', 1, 1, '*', 'out:x', 'alice:x')",
            'изменить словарь' => "UPDATE rita_lemma SET gender = 'n' WHERE 1 = 1",
        ];
        $out = [];
        foreach ($tries as $what => $sql) {
            try { $m->pdo->exec($sql); $out[$what] = 'ПРОШЛО'; } catch (Throwable $e) { $out[$what] = 'отклонено'; }
        }
        unguard($m, $tables);
        break;
    case 'write':
        $out = write($m, $w, $word, $np, $find, $modsOf, $in);
        break;
    default:
        throw new InvalidArgumentException('Команды: domains, lookup, nouns, genera, survey, filter, thin, story, unclear, gaps, check, guard-test, translit, name, linkopts, write, rita');
}
    return $out;
}

if ($cmd === 'serve') {
    // Постоянный процесс (D-156): база, словарь и картина мира загружаются один раз; запросы — строками JSON
    // {id, cmd, data} на stdin, ответ — {id, out} или {id, error} строкой на stdout. Другое место записало в базу
    // (PRAGMA data_version) или запись была здесь — картина мира перечитывается перед следующим запросом.
    $ver = $m->value('PRAGMA data_version');
    $dirty = false;
    while (($line = fgets(STDIN)) !== false) {
        $q = json_decode($line, true);
        if (!is_array($q)) continue;
        $v = $m->value('PRAGMA data_version');
        if ($dirty || $v !== $ver) { boot(); $ver = $v; $dirty = false; }
        try {
            $res = ['id' => $q['id'] ?? null, 'out' => handle((string)($q['cmd'] ?? ''), (array)($q['data'] ?? []))];
            if (in_array($q['cmd'] ?? '', ['write', 'rita'], true)) $dirty = true;
        } catch (Throwable $e) { $res = ['id' => $q['id'] ?? null, 'error' => $e->getMessage()]; }
        fwrite(STDOUT, json_encode($res, JSON_UNESCAPED_UNICODE) . "\n");
    }
    exit(0);
}
try { echo json_encode(handle($cmd, $in), JSON_UNESCAPED_UNICODE), "\n"; }
catch (InvalidArgumentException $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(2); }

/** Запись под защитой: проверки, затем одна транзакция только из вставок с меткой, под временными триггерами. */
function write(RitaMemory $m, RitaWorld $w, RitaWord $word, callable $np, callable $find, callable $modsOf, array $in): array
{
    global $rejected;
    if ($m->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') return ['ok' => false, 'errors' => ['прямая запись — только в базу лаборатории (SQLite)']];
    $src = 'alice:' . preg_replace('/[^\w-]/', '', (string)$in['run']);
    $err = [];
    $enrich = isset($in['enrich']) ? (string)$in['enrich'] : null;
    if ($enrich !== null) {
        if ($w->concept($enrich) === null) $err[] = 'понятия нет: ' . $enrich;
        $id = $enrich;
    } else {
        $n = $np((string)$in['name']);
        if ($n === null || $word->analyze((string)$n['head']) === []) $err[] = 'главного слова нет в словаре Риты';
        $id = 'obj:' . preg_replace('/[^a-z0-9_]/', '', strtolower((string)$in['id']));
        if (!preg_match('/^obj:[a-z][a-z0-9_]{2,40}$/', $id)) $err[] = 'адрес не годится: нужна латиница и подчёркивания';
        if ($w->concept($id) !== null) $err[] = 'адрес занят: ' . $id;
        if ($n !== null && ($have = $find($n)) !== null) $err[] = 'понятие уже есть: ' . $have;
        if ($w->concept((string)$in['genus']) === null) $err[] = 'рода нет в картине мира';
        elseif (!in_array($w->concept((string)$in['genus'])['status'], ['kb', 'confirmed'], true)) $err[] = 'род — не из долговременной памяти';
        if ($n !== null && isset($rejected()[mb_strtolower(trim((string)$in['name']))])) $err[] = 'понятие извлечено человеком — не писать снова';
        elseif ($n !== null && $w->concept((string)$in['genus'])['head'] === $n['head']) $err[] = 'род называется так же, как понятие: это, скорее всего, то же понятие';
        if ($m->value('SELECT 1 FROM rita_domain WHERE id = ?', [(string)$in['domain']]) === null) $err[] = 'области нет';
    }
    if ($err !== []) return ['ok' => false, 'errors' => $err];

    $tables = guard($m);
    $pdo = $m->pdo;
    $links = []; $skipped = []; $told = 0;
    $rev = $m->revision();
    $pdo->beginTransaction();
    try {
        if ($enrich === null) {
            $pdo->prepare("INSERT INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, ?, '', ?, 'self', ?, ?)")
                ->execute([$id, (string)$n['head'], implode(' ', $modsOf($n)), $word->lemma((string)$n['head'])['gender'] ?? null, $src, $rev]);
            $pdo->prepare("INSERT INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, 'is_a', ?, NULL, 1, 'self', ?, ?)")->execute([$id, (string)$in['genus'], $src, $rev]);
            $pdo->prepare('INSERT INTO rita_domain_member (domain, concept, source) VALUES (?, ?, ?)')->execute([(string)$in['domain'], $id, $src]);
        }
        foreach ((array)($in['links'] ?? []) as [$rel, $obj]) {
            if (!in_array($rel, ['has_part', 'made_of', 'made_from', 'used_for', 'part_of', 'lives_in', 'has_quality', 'measured_in', 'eats', 'works_in', 'uses_tool'], true) || $w->concept((string)$obj) === null || $obj === $id || $w->isa($id, (string)$obj) || ($enrich === null && $obj === (string)$in['genus'])) { $skipped[] = "{$rel} {$obj}"; continue; }
            if ($m->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$id, $rel, $obj])) { $skipped[] = "{$rel} {$obj} (уже есть)"; continue; }
            if (!$w->linkTypeOk($w->concept($id) !== null ? $id : (string)($in['genus'] ?? $id), $rel, (string)$obj)) { $skipped[] = "{$rel} {$obj} (не тот тип значения)"; continue; }
            if ($enrich !== null && (new RitaVerify($m, $w))->descendants($id) >= 30) { $skipped[] = "{$rel} {$obj} (общий род — решает человек)"; continue; }
            // Связь, извлечённая человеком или руководителем, снова не пишется.
            if ($m->value("SELECT 1 FROM rita_self_mark WHERE action = 'remove' AND item = ?", ["rel:{$id}|{$rel}|{$obj}"])) { $skipped[] = "{$rel} {$obj} (извлечено раньше)"; continue; }
            $k = (int)$m->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ?', [$id, $rel]) + 1;
            $pdo->prepare("INSERT INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, ?, 'self', ?, ?)")->execute([$id, $rel, $obj, $k, $src, $rev]);
            $links[] = "{$rel} {$obj}";
        }
        // Рассказ — предложения текста при понятии (Рита отвечает ими: «Мне рассказывали…»); повторы не пишутся.
        $k = (int)$m->value('SELECT COALESCE(MAX(n), 1000) FROM rita_essence WHERE concept = ? AND n >= 1000', [$id]);
        foreach (array_slice(preg_split('/(?<=[.!?])\s+/u', trim((string)($in['text'] ?? ''))) ?: [], 0, 6) as $s) {
            if (mb_strlen($s) < 12 || preg_match('/[^\p{Cyrillic}\p{N}\s.,;:!?«»"()—–\-%°]/u', $s)) continue;
            if ($m->value("SELECT 1 FROM rita_essence WHERE concept = ? AND note_ru = ?", [$id, $s])) continue;
            $pdo->prepare("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)")->execute([$id, ++$k, $s, $src]);
            $told++;
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        return ['ok' => false, 'errors' => ['запись отменена целиком: ' . $e->getMessage()]];
    } finally {
        unguard($m, $tables);
    }
    $m->touch();
    return ['ok' => true, 'id' => $id, 'enrich' => $enrich !== null, 'links' => $links, 'skipped' => $skipped, 'told' => $told];
}

/** Временные триггеры соединения: менять и удалять записанное нельзя; вставлять — только в таблицы знаний и с меткой alice. */
function guard(RitaMemory $m): array
{
    $allowed = ['rita_concept', 'rita_relation', 'rita_essence', 'rita_domain_member'];
    $tables = array_column($m->rows("SELECT name FROM sqlite_master WHERE type = 'table' AND name LIKE 'rita_%'"), 'name');
    $pdo = $m->pdo;
    $pdo->exec('PRAGMA recursive_triggers = ON');   // REPLACE удаляет строку — и это ловит триггер удаления
    foreach ($tables as $tb) {
        if (in_array($tb, ['rita_meta', 'rita_learn'], true)) continue;
        $pdo->exec("CREATE TEMP TRIGGER IF NOT EXISTS guard_u_{$tb} BEFORE UPDATE ON main.{$tb} BEGIN SELECT RAISE(ABORT, 'защита: менять записанное нельзя'); END");
        $pdo->exec("CREATE TEMP TRIGGER IF NOT EXISTS guard_d_{$tb} BEFORE DELETE ON main.{$tb} BEGIN SELECT RAISE(ABORT, 'защита: удалять записанное нельзя'); END");
        $hasSource = in_array('source', array_column($m->rows("PRAGMA table_info({$tb})"), 'name'), true);
        $pdo->exec(in_array($tb, $allowed, true) && $hasSource
            ? "CREATE TEMP TRIGGER IF NOT EXISTS guard_i_{$tb} BEFORE INSERT ON main.{$tb} WHEN NEW.source NOT LIKE 'alice:%' BEGIN SELECT RAISE(ABORT, 'защита: вставка без метки alice'); END"
            : "CREATE TEMP TRIGGER IF NOT EXISTS guard_i_{$tb} BEFORE INSERT ON main.{$tb} BEGIN SELECT RAISE(ABORT, 'защита: эта таблица модели закрыта'); END");
    }
    return $tables;
}

function unguard(RitaMemory $m, array $tables): void
{
    foreach ($tables as $tb) foreach (['u', 'd', 'i'] as $x) $m->pdo->exec("DROP TRIGGER IF EXISTS temp.guard_{$x}_{$tb}");
}
