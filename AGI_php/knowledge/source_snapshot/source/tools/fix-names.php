<?php
declare(strict_types=1);

/**
 * Имена понятий: зависимые слова — в хвост с падежом (L-164, E-99). Имя понятия = признаки (согласуемые с главным словом
 * прилагательные, леммой) + главное слово + хвост («лемма:граммема» — зависимые слова в своём падеже: «трение:gen_sg»).
 * Неверно: в признаках существительное словоформой («ребёнка | рост»), в начальной форме («оборудование | станина») или
 * с пометкой падежа («большой число:gen_pl | закон»). Рита произносит такое имя криво («Оборудование станина») и не
 * находит понятие по фразе.
 *
 *   php Rita/tools/fix-names.php [--db=база.sqlite]           — список: что неверно и как будет
 *   php Rita/tools/fix-names.php --apply                       — переписать строки rita_concept в файлах картины мира
 *   php Rita/tools/fix-names.php --from-essence [--apply]      — имя из начала сути (E-101): признаки — прилагательные до
 *        главного слова, хвост — слова после него; принимается только вариант, который речь Риты (RitaSpeak::phraseOf)
 *        произносит слово в слово как суть — обратный ход.
 *
 * Правило: прилагательное перед существительным признаков — в хвост в падеже и числе этого существительного; иное
 * прилагательное — остаётся признаком; существительное — лемма с падежом словоформы (из начальной формы — родительный
 * единственного); предлог или союз в признаках — не переносится (список «вручную» — в сомнения).
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$opt = getopt('', ['db:', 'apply', 'from-essence']);
$root = dirname(__DIR__, 2);
putenv('RITA_AUTOSYNC=off');
$db = $opt['db'] ?? null;
if ($db === null) {
    $db = sys_get_temp_dir() . '/rita-names-' . getmypid() . '.sqlite';
    @unlink($db);
    $m = RitaMemory::open($db);
    $m->deploy(null, sys_get_temp_dir() . '/rita-names-mem-' . getmypid());
    register_shutdown_function(fn() => @unlink($db));
} else $m = RitaMemory::open($db);
$w = new RitaWord($m);

$isAdj = fn(array $an) => array_filter($an, fn($a) => in_array($a['pos'], ['ADJ', 'NUM', 'PRON'], true)) !== [];
$isNoun = fn(array $an) => array_filter($an, fn($a) => $a['pos'] === 'NOUN') !== [];

$plan = []; $manual = [];
foreach ($m->rows("SELECT id, head, mods, tail, source FROM rita_concept WHERE mods <> '' AND id NOT LIKE 'new:%' ORDER BY id") as $c) {
    $toks = preg_split('/\s+/u', trim((string)$c['mods'])) ?: [];
    $an = array_map(fn($t) => str_contains($t, ':') ? [] : $w->analyze(mb_strtolower($t)), $toks);
    $bad = false;
    foreach ($toks as $i => $t) if (str_contains($t, ':') || ($an[$i] !== [] && !$isAdj($an[$i]))) $bad = true;
    if (!$bad) continue;
    $mods = []; $moved = []; $why = null;
    for ($i = 0; $i < count($toks); $i++) {
        $t = $toks[$i];
        if (str_contains($t, ':')) { $moved[] = $t; continue; }
        $a = $an[$i];
        if ($a === []) { $why = "незнакомое слово «{$t}»"; break; }
        if (array_filter($a, fn($x) => in_array($x['pos'], ['PREP', 'CONJ', 'PART'], true)) !== []) { $why = "предлог или союз «{$t}»"; break; }
        // Прилагательное перед существительным признаков — в падеже и числе этого существительного.
        $next = $toks[$i + 1] ?? null;
        $nextNoun = $next !== null && (str_contains($next, ':') || $isNoun($an[$i + 1] ?? []));
        if ($isAdj($a) && !$isNoun($a)) {
            // Начальная форма («аварийный») согласуется с главным словом — признак; в хвост — косвенная форма
            // («срезанного») или перед словом с явной пометкой падежа («большой число:gen_pl»).
            $lemmaForm = in_array(mb_strtolower($t), array_map(fn($x) => mb_strtolower((string)$x['lemma']), $a), true);
            if (!$nextNoun || ($lemmaForm && !str_contains((string)$next, ':'))) { $mods[] = $a[0]['lemma']; continue; }
            $ng = str_contains($next, ':') ? explode(':', $next, 2)[1] : null;
            if ($ng === null) {
                foreach ($an[$i + 1] as $x) if ($x['pos'] === 'NOUN' && !str_starts_with((string)$x['gram'], 'nom')) { $ng = (string)$x['gram']; break; }
                $ng ??= 'gen_sg';
            }
            $gender = null;
            $nl = str_contains($next, ':') ? explode(':', $next, 2)[0] : null;
            foreach ($w->analyze(mb_strtolower($nl ?? $next)) as $x) if ($x['pos'] === 'NOUN' && !empty($x['gender'])) { $gender = (string)$x['gender']; break; }
            $moved[] = $a[0]['lemma'] . ':' . (str_ends_with($ng, '_pl') ? $ng : $ng . '_' . ($gender ?? 'm'));
            continue;
        }
        // Существительное — только словоформа родительного с одной леммой («ребёнка» — ребёнок). Начальная форма
        // («альфа | распад», «молния | застёжка») бывает приложением, а «теста» — и «тест», и «тесто»: вручную.
        $gen = array_values(array_filter($a, fn($x) => $x['pos'] === 'NOUN' && str_starts_with((string)$x['gram'], 'gen')));
        $lemmas = array_values(array_unique(array_column($gen, 'lemma')));
        if ($gen === [] || array_filter($a, fn($x) => $x['pos'] === 'NOUN' && str_starts_with((string)$x['gram'], 'nom')) !== []) { $why = "начальная форма «{$t}» — приложение или родительный?"; break; }
        if (count($lemmas) !== 1) { $why = "«{$t}» — разные леммы: " . implode(', ', $lemmas); break; }
        $grams = array_values(array_unique(array_column($gen, 'gram')));
        $moved[] = $lemmas[0] . ':' . (count($grams) === 1 ? $grams[0] : (in_array('gen_sg', $grams, true) ? 'gen_sg' : $grams[0]));
    }
    $row = ['id' => $c['id'], 'head' => $c['head'], 'mods' => $c['mods'], 'tail' => $c['tail'], 'source' => $c['source']];
    if ($why !== null) { $manual[] = $row + ['why' => $why]; continue; }
    $row['new_mods'] = implode(' ', $mods);
    $row['new_tail'] = trim(implode(' ', $moved) . ' ' . $c['tail']);
    $plan[] = $row;
}

if (isset($opt['from-essence'])) {
    // Имя из сути: «Функция ограниченной вариации — …» → признаки и хвост, проверка обратным ходом.
    $plan = []; $manual = [];
    $tr = new RitaTrace(); $br = new RitaBranch($m, $tr); $wo = new RitaWorld($m, $tr); $br->setIsa(fn($x, $y) => $wo->isa($x, $y));
    $sp = new RitaSpeak($w, $wo, $br, $m, $tr);
    $ess = [];
    foreach ($m->rows("SELECT concept, note_ru FROM rita_essence WHERE kind = 'essential' AND n = 1") as $r) $ess[(string)$r['concept']] = (string)$r['note_ru'];
    foreach ($m->rows("SELECT id, class, head, mods, tail, gender, source FROM rita_concept WHERE id LIKE 'obj:%' AND class = 'object' ORDER BY id") as $c) {
        if (!isset($ess[$c['id']]) || !str_contains($ess[$c['id']], ' — ')) continue;
        $want = mb_strtolower(trim(explode(' — ', $ess[$c['id']], 2)[0]));
        if (mb_strtolower($sp->phrase((string)$c['id'], 'nom')) === $want) continue;
        $words = preg_split('/\s+/u', $want) ?: [];
        $row = ['id' => $c['id'], 'head' => $c['head'], 'mods' => $c['mods'], 'tail' => $c['tail'], 'source' => $c['source']];
        $hi = null;
        foreach ($words as $i => $x) if ($x === $c['head'] || in_array((string)$c['head'], array_column(array_filter($w->analyze($x), fn($a) => str_starts_with((string)$a['gram'], 'nom') || $a['gram'] === 'inv'), 'lemma'), true)) { $hi = $i; break; }
        if ($hi === null) { $manual[] = $row + ['why' => 'главного слова нет в начале сути']; continue; }
        $mods = []; $ok = true;
        foreach (array_slice($words, 0, $hi) as $x) {
            $adj = array_values(array_filter($w->analyze($x), fn($a) => in_array($a['pos'], ['ADJ', 'NUM'], true)));
            if ($adj === []) { $ok = false; break; }
            $mods[] = array_values(array_unique(array_column($adj, 'lemma')));
        }
        if (!$ok) { $manual[] = $row + ['why' => 'перед главным словом не прилагательное']; continue; }
        $tail = [];
        foreach (array_slice($words, $hi + 1) as $x) {
            $an = $w->analyze($x);
            if ($an === [] || preg_match('/\d/u', $x) || array_filter($an, fn($a) => in_array($a['pos'], ['PREP', 'CONJ'], true)) !== []) { $tail[] = [$x]; continue; }
            // Порядок предпочтения падежей: родительный, творительный, предложный, дательный, винительный, именительный —
            // у омонимичных форм («сушилки» — gen_sg и acc_pl) берётся родительный.
            $rank = function (string $g): int { $i = array_search(explode('_', $g)[0], ['gen', 'ins', 'prep', 'loc', 'dat', 'acc', 'nom'], true); return $i === false ? 9 : (int)$i; };
            $cand = array_values(array_filter($an, fn($a) => $a['gram'] !== null && $a['gram'] !== ''));
            usort($cand, fn($p, $q) => $rank((string)$p['gram']) <=> $rank((string)$q['gram']));
            $tail[] = array_values(array_unique(array_map(fn($a) => $a['lemma'] . ':' . $a['gram'], $cand))) ?: [$x];
        }
        // Варианты: произведение разборов, не больше 256.
        $combos = [[]];
        foreach (array_merge($mods, $tail) as $alts) {
            $next = [];
            foreach ($combos as $cb) foreach ($alts as $a) { $next[] = [...$cb, $a]; if (count($next) > 256) break 2; }
            $combos = $next;
        }
        $found = null;
        foreach ($combos as $cb) {
            $nm = implode(' ', array_slice($cb, 0, count($mods))); $nt = implode(' ', array_slice($cb, count($mods)));
            $say = mb_strtolower($sp->phraseOf(['class' => 'object', 'head' => $c['head'], 'mods' => $nm, 'tail' => $nt, 'gender' => $c['gender']], 'nom'));
            if ($say === $want) { $found = [$nm, $nt]; break; }
        }
        if ($found === null) { $manual[] = $row + ['why' => 'обратный ход не сходится с сутью «' . $want . '»']; continue; }
        if ($found === [(string)$c['mods'], (string)$c['tail']]) { $manual[] = $row + ['why' => 'имя то же, речь говорит иначе — ошибка речи']; continue; }
        // Только перестройка тех же слов: новое имя не добавляет и не убирает слов («среда» не становится «окружающей
        // средой» — понятие перестало бы находиться по прежнему имени).
        $content = function (string $s) use ($w): array {
            $out = [];
            foreach (preg_split('/\s+/u', trim($s)) ?: [] as $t) {
                if ($t === '' || preg_match('/\d/u', $t)) continue;
                $x = mb_strtolower(explode(':', $t)[0]);
                $an = $w->analyze($x);
                if (array_filter($an, fn($a) => in_array($a['pos'], ['PREP', 'CONJ'], true)) !== []) continue;
                $out[] = array_values(array_unique(array_merge([$x], array_column($an, 'lemma'))));
            }
            return $out;
        };
        $was = $content($c['mods'] . ' ' . $c['tail']); $now = $content($found[0] . ' ' . $found[1]);
        $same = count($was) === count($now);
        if ($same) foreach ($was as $alts) {
            $hit = null;
            foreach ($now as $k => $alts2) if (array_intersect($alts, $alts2) !== []) { $hit = $k; break; }
            if ($hit === null) { $same = false; break; }
            unset($now[$hit]);
        }
        if (!$same) { $manual[] = $row + ['why' => 'суть называет понятие другими словами — «' . $want . '»']; continue; }
        // Омоним в хвосте («теста» — тест или тесто, «белка» — белок или белка) и именительный или винительный не после
        // предлога («резина по льду», «и насыщение» — приложение или сочинение) — вручную.
        $why = null; $prevPrep = false;
        foreach (preg_split('/\s+/u', trim($found[1])) ?: [] as $t) {
            if ($t === '') continue;
            if (!str_contains($t, ':')) {
                $isPrep = array_filter($w->analyze(mb_strtolower($t)), fn($a) => $a['pos'] === 'PREP') !== [];
                if (!$isPrep && !preg_match('/\d/u', $t)) { $why = "слово хвоста без разбора «{$t}»"; break; }
                $prevPrep = $isPrep; continue;
            }
            [$l, $g] = explode(':', $t, 2);
            if (!$prevPrep && preg_match('/^(nom|acc)/', $g)) { $why = "«{$t}» — именительный или винительный без предлога"; break; }
            $prevPrep = false;
        }
        if ($why === null) foreach (array_slice($words, $hi + 1) as $x) {
            $ls = array_values(array_unique(array_column(array_filter($w->analyze($x), fn($a) => in_array($a['pos'], ['NOUN', 'ADJ'], true) && !str_starts_with((string)$a['gram'], 'nom')), 'lemma')));
            if (count($ls) > 1) { $why = "«{$x}» — разные леммы: " . implode(', ', $ls); break; }
        }
        if ($why !== null) { $manual[] = $row + ['why' => $why]; continue; }
        $plan[] = $row + ['new_mods' => $found[0], 'new_tail' => $found[1]];
    }
}

foreach ($plan as $p) printf("%-34s «%s | %s | %s» → «%s | %s | %s»\n", $p['id'], $p['mods'], $p['head'], $p['tail'], $p['new_mods'], $p['head'], $p['new_tail']);
echo "\nПеренести: ", count($plan), ", вручную: ", count($manual), "\n";
foreach ($manual as $p) printf("  вручную %-30s «%s | %s» — %s (%s)\n", $p['id'], $p['mods'], $p['head'], $p['why'], $p['source']);
if (!isset($opt['apply'])) exit(0);

// Переписать строки в файлах картины мира: ('id', 'класс', 'главное', 'признаки', 'хвост', …
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/Rita/kb', FilesystemIterator::SKIP_DOTS)) as $f) if ($f->getExtension() === 'sql') $files[] = $f->getPathname();
$q = fn(string $s) => str_replace("'", "''", $s);
$done = 0; $miss = [];
foreach ($plan as $p) {
    $re = "/\\('" . preg_quote((string)$p['id'], '/') . "', '([a-z_]+)', '" . preg_quote($q((string)$p['head']), '/') . "', '" . preg_quote($q((string)$p['mods']), '/') . "', '" . preg_quote($q((string)$p['tail']), '/') . "',/u";
    $hit = false;
    foreach ($files as $f) {
        $s = (string)file_get_contents($f);
        if (!preg_match($re, $s)) continue;
        $s = preg_replace_callback($re, fn($mm) => "('{$p['id']}', '{$mm[1]}', '" . $q((string)$p['head']) . "', '" . $q($p['new_mods']) . "', '" . $q($p['new_tail']) . "',", $s);
        file_put_contents($f, $s);
        $hit = true;
    }
    if ($hit) $done++; else $miss[] = $p['id'];
}
echo "Переписано: {$done}", $miss === [] ? '' : ', не найдено строк: ' . implode(', ', $miss), "\n";
